<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set session save path to project directory
$session_path = __DIR__ . '/sessions';
if (!file_exists($session_path)) {
    mkdir($session_path, 0777, true);
}
session_save_path($session_path);
session_start();

// Try auto-login if not logged in
if (!isset($_SESSION['istifadeci'])) {
   require_once __DIR__ . '/includes/auto-login.php';
}

if (!isset($_SESSION['istifadeci'])) {
   header("Location: sing-in.html");
   exit();
}

// Database connection
$servername = "172.18.250.21:3306";
$username_db = "admins";
$password_db = "23234455";
$dbname = "bbu_diplom_ish";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Include permissions
require_once __DIR__ . '/includes/permissions.php';

// Get current user permissions
$current_user_id = getCurrentUserId($conn);

// Logout logic
if (isset($_GET['logout'])) {
  if (isset($_COOKIE['remember_token'])) {
      $token = $conn->real_escape_string($_COOKIE['remember_token']);
      $delete_sql = "DELETE FROM remember_tokens WHERE rt_token = '$token'";
      $conn->query($delete_sql);
      setcookie('remember_token', '', time() - 3600, '/');
      setcookie('remember_user', '', time() - 3600, '/');
  }
  unset($_SESSION['user_id']);
  unset($_SESSION['istifadeci']);
  unset($_SESSION['user_status']);
  session_destroy();
  header("Location: sing-in.html");
  exit();
}

// Load API configuration
$config_file = __DIR__ . '/config/api_config.php';
$api_key = '';
$api_provider = 'gemini'; // Default: gemini (free), openai (paid)

if (file_exists($config_file)) {
    include $config_file;
}

$plagiarism_results = [];
$check_text = '';
$ai_analysis = '';
$error_message = '';

// Handle plagiarism check
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_ai_plagiarism'])) {
    $check_text = trim($_POST['check_text']);
    $api_provider = $_POST['api_provider'] ?? 'gemini';

    if (!empty($check_text)) {
        // Fetch all dissertations
        $sql = "SELECT d_id, d_is_ad, d_mullif, d_kafedra, d_tarix FROM diplom ORDER BY d_id ASC";
        $result = $conn->query($sql);

        $dissertations = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $dissertations[] = $row;
            }
        }

        // Check plagiarism using AI
        if ($api_provider === 'openai' && !empty($OPENAI_API_KEY)) {
            $ai_result = checkPlagiarismOpenAI($check_text, $dissertations, $OPENAI_API_KEY);
            $plagiarism_results = $ai_result['results'];
            $ai_analysis = $ai_result['analysis'];
            $error_message = $ai_result['error'] ?? '';
        } elseif ($api_provider === 'gemini' && !empty($GEMINI_API_KEY)) {
            $ai_result = checkPlagiarismGemini($check_text, $dissertations, $GEMINI_API_KEY);
            $plagiarism_results = $ai_result['results'];
            $ai_analysis = $ai_result['analysis'];
            $error_message = $ai_result['error'] ?? '';
        } else {
            $error_message = "API açarı təyin edilməyib. Zəhmət olmasa config/api_config.php faylını yaradın.";
        }
    }
}

/**
 * Check plagiarism using OpenAI API
 */
function checkPlagiarismOpenAI($text, $dissertations, $api_key) {
    $results = [];
    $analysis = '';
    $error = '';

    try {
        // Create dissertation list for AI
        $dissertation_list = "";
        foreach ($dissertations as $idx => $diss) {
            $dissertation_list .= ($idx + 1) . ". " . $diss['d_is_ad'] . " (Müəllif: " . $diss['d_mullif'] . ")\n";
        }

        // AI Prompt
        $prompt = "Sən plagiat yoxlama sistemisən. Aşağıdakı mətni mövcud disertasiya işləri ilə müqayisə et və oxşarlıq faizini təyin et.

Yoxlanılacaq mətn:
\"$text\"

Mövcud disertasiya işləri:
$dissertation_list

Tapşırıq:
1. Hər bir disertasiya işi ilə oxşarlığı faizlə (0-100) təyin et
2. 50%-dən yuxarı oxşarlıq olan işləri sırala
3. Ümumi plagiat təhlili ver

JSON formatında cavab ver:
{
    \"matches\": [
        {\"id\": 1, \"similarity\": 85, \"reason\": \"səbəb\"},
        {\"id\": 3, \"similarity\": 72, \"reason\": \"səbəb\"}
    ],
    \"overall_analysis\": \"Ümumi təhlil mətni\",
    \"is_plagiarized\": true/false,
    \"confidence\": 95
}";

        // OpenAI API request
        $ch = curl_init('https://api.openai.com/v1/chat/completions');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $api_key
        ]);

        $data = [
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => 'Sən peşəkar plagiat yoxlama sistemidir. Azərbaycan dilində cavab ver.'],
                ['role' => 'user', 'content' => $prompt]
            ],
            'temperature' => 0.3
        ];

        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code === 200) {
            $result = json_decode($response, true);
            $ai_response = $result['choices'][0]['message']['content'] ?? '';

            // Parse JSON from AI response
            $json_start = strpos($ai_response, '{');
            $json_end = strrpos($ai_response, '}');
            if ($json_start !== false && $json_end !== false) {
                $json_str = substr($ai_response, $json_start, $json_end - $json_start + 1);
                $parsed = json_decode($json_str, true);

                if ($parsed) {
                    $analysis = $parsed['overall_analysis'] ?? '';

                    foreach ($parsed['matches'] ?? [] as $match) {
                        $diss_id = $match['id'] - 1;
                        if (isset($dissertations[$diss_id])) {
                            $results[] = [
                                'id' => $dissertations[$diss_id]['d_id'],
                                'title' => $dissertations[$diss_id]['d_is_ad'],
                                'author' => $dissertations[$diss_id]['d_mullif'],
                                'department' => $dissertations[$diss_id]['d_kafedra'],
                                'date' => $dissertations[$diss_id]['d_tarix'],
                                'similarity' => $match['similarity'],
                                'reason' => $match['reason'] ?? ''
                            ];
                        }
                    }
                }
            }
        } else {
            $error = "OpenAI API xətası: HTTP $http_code";
        }
    } catch (Exception $e) {
        $error = "Xəta: " . $e->getMessage();
    }

    return [
        'results' => $results,
        'analysis' => $analysis,
        'error' => $error
    ];
}

/**
 * Check plagiarism using Google Gemini API
 */
function checkPlagiarismGemini($text, $dissertations, $api_key) {
    $results = [];
    $analysis = '';
    $error = '';

    try {
        // Create dissertation list
        $dissertation_list = "";
        foreach ($dissertations as $idx => $diss) {
            $dissertation_list .= ($idx + 1) . ". " . $diss['d_is_ad'] . " (Müəllif: " . $diss['d_mullif'] . ")\n";
        }

        // AI Prompt
        $prompt = "Sən plagiat yoxlama sistemisən. Aşağıdakı mətni mövcud disertasiya işləri ilə müqayisə et.

Yoxlanılacaq mətn:
\"$text\"

Mövcud disertasiya işləri:
$dissertation_list

JSON formatında cavab ver:
{
    \"matches\": [
        {\"id\": 1, \"similarity\": 85, \"reason\": \"səbəb\"}
    ],
    \"overall_analysis\": \"Ümumi təhlil\",
    \"is_plagiarized\": true/false
}";

        // Gemini API request
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=" . $api_key;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

        $data = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ]
        ];

        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code === 200) {
            $result = json_decode($response, true);
            $ai_response = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';

            // Parse JSON
            $json_start = strpos($ai_response, '{');
            $json_end = strrpos($ai_response, '}');
            if ($json_start !== false && $json_end !== false) {
                $json_str = substr($ai_response, $json_start, $json_end - $json_start + 1);
                $parsed = json_decode($json_str, true);

                if ($parsed) {
                    $analysis = $parsed['overall_analysis'] ?? '';

                    foreach ($parsed['matches'] ?? [] as $match) {
                        $diss_id = $match['id'] - 1;
                        if (isset($dissertations[$diss_id])) {
                            $results[] = [
                                'id' => $dissertations[$diss_id]['d_id'],
                                'title' => $dissertations[$diss_id]['d_is_ad'],
                                'author' => $dissertations[$diss_id]['d_mullif'],
                                'department' => $dissertations[$diss_id]['d_kafedra'],
                                'date' => $dissertations[$diss_id]['d_tarix'],
                                'similarity' => $match['similarity'],
                                'reason' => $match['reason'] ?? ''
                            ];
                        }
                    }
                }
            }
        } else {
            $error = "Gemini API xətası: HTTP $http_code - " . $response;
        }
    } catch (Exception $e) {
        $error = "Xəta: " . $e->getMessage();
    }

    return [
        'results' => $results,
        'analysis' => $analysis,
        'error' => $error
    ];
}
?>
<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title>AI Plagiat Yoxlama - DIAS</title>
      <link rel="shortcut icon" href="images/bbu.ico" />
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <link rel="stylesheet" href="css/typography.css">
      <link rel="stylesheet" href="css/style.css">
      <link rel="stylesheet" href="css/responsive.css">
      <link rel="stylesheet" href="css/dark-mode.css">
      <style>
         .similarity-bar {
            height: 25px;
            border-radius: 12px;
            transition: width 0.3s ease;
            display: flex;
            align-items: center;
            padding: 0 10px;
            color: white;
            font-weight: bold;
         }
         .similarity-high {
            background: linear-gradient(90deg, #dc3545 0%, #ff6b6b 100%);
         }
         .similarity-medium {
            background: linear-gradient(90deg, #ffc107 0%, #ffdd57 100%);
         }
         .similarity-low {
            background: linear-gradient(90deg, #28a745 0%, #48c774 100%);
         }
         .ai-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
         }
         .analysis-box {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-left: 4px solid #667eea;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
         }
         body.dark-mode .analysis-box {
            background: linear-gradient(135deg, #2d2d2d 0%, #3d3d3d 100%);
            color: #e0e0e0;
         }
         .api-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
         }
         .api-option {
            flex: 1;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
         }
         .api-option:hover {
            border-color: #667eea;
            transform: translateY(-2px);
         }
         .api-option.active {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
         }
         .api-option input[type="radio"] {
            display: none;
         }
      </style>
   </head>
   <body class="sidebar-main-active right-column-fixed">
      <div class="wrapper">
         <!-- Sidebar -->
         <div class="iq-sidebar">
            <div class="iq-navbar-logo d-flex justify-content-between">
               <a href="index.php" class="header-logo">
                  <img src="images/bbu.jpeg" class="img-fluid rounded" alt="">
                  <span>DİAS</span>
               </a>
               <div class="iq-menu-bt align-self-center">
                  <div class="wrapper-menu">
                     <div class="main-circle"><i class="ri-menu-line"></i></div>
                     <div class="hover-circle"><i class="ri-close-fill"></i></div>
                  </div>
               </div>
            </div>
            <div id="sidebar-scrollbar">
               <nav class="iq-sidebar-menu">
                  <ul id="iq-sidebar-toggle" class="iq-menu">
                     <li>
                        <a href="index.php" class="iq-waves-effect"><i class="las la-home iq-arrow-left"></i><span>Ana səhifə</span></a>
                     </li>
                     <?php
                     $can_write = canWrite($conn, $current_user_id);
                     if ($can_write): ?>
                     <li>
                        <a href="#userinfo" class="iq-waves-effect" data-toggle="collapse" aria-expanded="false"><i class="las la-user-tie iq-arrow-left"></i><span>Əlavə et</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="userinfo" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                           <li><a href="profile-edit.php"><i class="las la-edit"></i>Disertasiya İşləri</a></li>
                        </ul>
                     </li>
                     <?php endif; ?>
                     <li>
                        <a href="#tables" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="ri-table-line iq-arrow-left"></i><span>Axtarış</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="tables" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                           <li><a href="tables-basic.php"><i class="ri-table-line"></i>Disertasiya işin axtar</a></li>
                        </ul>
                     </li>
                     <li class="active">
                        <a href="#plagiarism" class="iq-waves-effect" data-toggle="collapse" aria-expanded="true"><i class="ri-shield-check-line iq-arrow-left"></i><span>Plagiat Yoxlama</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="plagiarism" class="iq-submenu collapse show" data-parent="#iq-sidebar-toggle">
                           <li><a href="plagiarism-check.php"><i class="ri-file-search-line"></i>Sadə Yoxlama</a></li>
                           <li class="active"><a href="plagiarism-ai.php"><i class="ri-robot-line"></i>AI Yoxlama</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href="#profile" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="ri-user-settings-line iq-arrow-left"></i><span>Profil</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="profile" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                           <li><a href="user-management.php"><i class="ri-settings-3-line"></i>İstifadəçi İdarəetməsi</a></li>
                           <li><a href="api-config.php"><i class="ri-key-2-line"></i>API Konfiqurasiyası</a></li>
                        </ul>
                     </li>
                  </ul>
               </nav>
               <div class="p-3"></div>
            </div>
         </div>

         <!-- TOP Nav Bar -->
         <div class="iq-top-navbar">
            <div class="iq-navbar-custom">
               <nav class="navbar navbar-expand-lg navbar-light p-0">
                  <div class="iq-menu-bt d-flex align-items-center">
                     <div class="wrapper-menu">
                        <div class="main-circle"><i class="ri-menu-line"></i></div>
                        <div class="hover-circle"><i class="ri-close-fill"></i></div>
                     </div>
                     <div class="iq-navbar-logo d-flex justify-content-between ml-3">
                        <a href="index.php" class="header-logo">
                        <img src="images/logo.png" class="img-fluid rounded" alt="">
                        <span>DİAS</span>
                        </a>
                     </div>
                  </div>
                  <div class="collapse navbar-collapse" id="navbarSupportedContent">
                     <ul class="navbar-nav ml-auto navbar-list"></ul>
                  </div>
                  <ul class="navbar-list">
                     <li class="line-height">
                        <a href="#" class="search-toggle iq-waves-effect d-flex align-items-center">
                           <img src="images/bbu.jpeg" class="img-fluid rounded mr-3" alt="user">
                           <div class="caption">
                              <h6 class="mb-0 line-height"><?php echo $_SESSION['istifadeci']; ?></h6>
                              <p class="mb-0">Manager</p>
                           </div>
                        </a>
                        <div class="iq-sub-dropdown iq-user-dropdown">
                           <div class="iq-card shadow-none m-0">
                              <div class="iq-card-body p-0">
                                 <div class="bg-primary p-3">
                                    <h5 class="mb-0 text-white line-height">Hello <?php echo $_SESSION['istifadeci']; ?></h5>
                                    <span class="text-white font-size-12">Available</span>
                                 </div>
                                 <div class="d-inline-block w-100 text-center p-3">
                                    <a class="bg-primary iq-sign-btn" href="?logout=1" role="button">Sign out<i class="ri-login-box-line ml-2"></i></a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </li>
                  </ul>
               </nav>
            </div>
         </div>

         <!-- Page Content -->
         <div id="content-page" class="content-page">
            <div class="container-fluid">
               <?php if (!empty($error_message)): ?>
               <div class="row">
                  <div class="col-lg-12">
                     <div class="alert alert-danger">
                        <i class="ri-error-warning-line"></i> <?php echo htmlspecialchars($error_message); ?>
                        <a href="api-config.php" class="btn btn-sm btn-light ml-3">API Konfiqurasiyası</a>
                     </div>
                  </div>
               </div>
               <?php endif; ?>

               <div class="row">
                  <div class="col-lg-12">
                     <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                           <div class="iq-header-title">
                              <h4 class="card-title">
                                 <i class="ri-robot-line"></i> AI Plagiat Yoxlama Sistemi
                                 <span class="ai-badge">POWERED BY AI</span>
                              </h4>
                           </div>
                        </div>
                        <div class="iq-card-body">
                           <form method="POST">
                              <div class="form-group">
                                 <label>AI Model Seçimi:</label>
                                 <div class="api-selector">
                                    <label class="api-option <?php echo ($api_provider === 'gemini') ? 'active' : ''; ?>">
                                       <input type="radio" name="api_provider" value="gemini" <?php echo ($api_provider === 'gemini') ? 'checked' : ''; ?>>
                                       <i class="ri-google-line" style="font-size: 24px;"></i>
                                       <h6>Google Gemini</h6>
                                       <small class="text-success">FREE</small>
                                    </label>
                                    <label class="api-option <?php echo ($api_provider === 'openai') ? 'active' : ''; ?>">
                                       <input type="radio" name="api_provider" value="openai" <?php echo ($api_provider === 'openai') ? 'checked' : ''; ?>>
                                       <i class="ri-openai-line" style="font-size: 24px;"></i>
                                       <h6>OpenAI GPT-4</h6>
                                       <small class="text-warning">PAID</small>
                                    </label>
                                 </div>
                              </div>

                              <div class="form-group">
                                 <label for="check_text">Yoxlanılacaq Mətn:</label>
                                 <textarea class="form-control" name="check_text" id="check_text" rows="8" required placeholder="Disertasiya mövzusunu və ya tam mətni daxil edin..."><?php echo htmlspecialchars($check_text); ?></textarea>
                                 <small class="text-muted">AI model mətnin semantic məna oxşarlığını analiz edəcək</small>
                              </div>

                              <button type="submit" name="check_ai_plagiarism" class="btn btn-primary">
                                 <i class="ri-robot-line"></i> AI ilə Plagiat Yoxla
                              </button>
                              <a href="plagiarism-ai.php" class="btn btn-secondary">
                                 <i class="ri-refresh-line"></i> Təmizlə
                              </a>
                              <a href="api-config.php" class="btn btn-info">
                                 <i class="ri-settings-3-line"></i> API Parametrləri
                              </a>
                           </form>
                        </div>
                     </div>
                  </div>
               </div>

               <?php if (!empty($ai_analysis)): ?>
               <div class="row">
                  <div class="col-lg-12">
                     <div class="analysis-box">
                        <h5><i class="ri-brain-line"></i> AI Təhlili:</h5>
                        <p><?php echo nl2br(htmlspecialchars($ai_analysis)); ?></p>
                     </div>
                  </div>
               </div>
               <?php endif; ?>

               <?php if (!empty($plagiarism_results)): ?>
               <div class="row">
                  <div class="col-lg-12">
                     <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                           <div class="iq-header-title">
                              <h4 class="card-title">AI Yoxlama Nəticələri</h4>
                           </div>
                           <span class="badge badge-danger">Tapıldı: <?php echo count($plagiarism_results); ?> oxşar iş</span>
                        </div>
                        <div class="iq-card-body">
                           <div class="table-responsive">
                              <table class="table table-hover">
                                 <thead>
                                    <tr>
                                       <th style="width: 200px;">AI Oxşarlıq</th>
                                       <th>Disertasiya İşi</th>
                                       <th>Müəllif</th>
                                       <th>Səbəb</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php foreach ($plagiarism_results as $result):
                                       $similarity_class = 'similarity-low';
                                       if ($result['similarity'] >= 80) {
                                          $similarity_class = 'similarity-high';
                                       } elseif ($result['similarity'] >= 60) {
                                          $similarity_class = 'similarity-medium';
                                       }
                                    ?>
                                    <tr>
                                       <td>
                                          <div class="similarity-bar <?php echo $similarity_class; ?>" style="width: <?php echo $result['similarity']; ?>%">
                                             <?php echo $result['similarity']; ?>%
                                          </div>
                                       </td>
                                       <td>
                                          <strong><?php echo htmlspecialchars($result['title']); ?></strong><br>
                                          <small class="text-muted"><?php echo htmlspecialchars($result['department']); ?> • <?php echo htmlspecialchars($result['date']); ?></small>
                                       </td>
                                       <td><?php echo htmlspecialchars($result['author']); ?></td>
                                       <td><small><?php echo htmlspecialchars($result['reason']); ?></small></td>
                                    </tr>
                                    <?php endforeach; ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error_message)): ?>
               <div class="row">
                  <div class="col-lg-12">
                     <div class="alert alert-success">
                        <i class="ri-checkbox-circle-line"></i> <strong>Təbriklər!</strong> AI təhlili nəticəsində heç bir oxşar mətn tapılmadı. Mətn unikaldır.
                     </div>
                  </div>
               </div>
               <?php endif; ?>
            </div>
         </div>
      </div>

      <!-- Theme Toggle Button -->
      <button class="theme-toggle" id="themeToggle" onclick="toggleTheme()">
         <i class="ri-moon-line" id="themeIcon"></i>
      </button>

      <!-- Scripts -->
      <script src="js/jquery.min.js"></script>
      <script src="js/popper.min.js"></script>
      <script src="js/bootstrap.min.js"></script>
      <script src="js/jquery.appear.js"></script>
      <script src="js/countdown.min.js"></script>
      <script src="js/waypoints.min.js"></script>
      <script src="js/jquery.counterup.min.js"></script>
      <script src="js/wow.min.js"></script>
      <script src="js/apexcharts.js"></script>
      <script src="js/slick.min.js"></script>
      <script src="js/select2.min.js"></script>
      <script src="js/owl.carousel.min.js"></script>
      <script src="js/jquery.magnific-popup.min.js"></script>
      <script src="js/smooth-scrollbar.js"></script>
      <script src="js/lottie.js"></script>
      <script src="js/core.js"></script>
      <script src="js/charts.js"></script>
      <script src="js/animated.js"></script>
      <script src="js/kelly.js"></script>
      <script src="js/maps.js"></script>
      <script src="js/worldLow.js"></script>
      <script src="js/style-customizer.js"></script>
      <script src="js/chart-custom.js"></script>
      <script src="js/custom.js"></script>
      <script src="js/theme-toggle.js"></script>

      <script>
      // API option selection
      $('.api-option').click(function() {
          $('.api-option').removeClass('active');
          $(this).addClass('active');
          $(this).find('input[type="radio"]').prop('checked', true);
      });
      </script>
   </body>
</html>
<?php
// Close connection at the end
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>
