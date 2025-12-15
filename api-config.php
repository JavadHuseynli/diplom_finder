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
$can_edit = canEdit($conn, $current_user_id);

// Only admins can configure API keys
if (!$can_edit) {
    header("Location: index.php");
    exit();
}

$success_message = '';
$error_message = '';

// Load current configuration
$config_file = __DIR__ . '/config/api_config.php';
$current_openai_key = '';
$current_gemini_key = '';
$current_provider = 'gemini';

if (file_exists($config_file)) {
    include $config_file;
    $current_openai_key = defined('OPENAI_API_KEY') ? OPENAI_API_KEY : '';
    $current_gemini_key = defined('GEMINI_API_KEY') ? GEMINI_API_KEY : '';
    $current_provider = defined('DEFAULT_API_PROVIDER') ? DEFAULT_API_PROVIDER : 'gemini';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $openai_key = trim($_POST['openai_key'] ?? '');
    $gemini_key = trim($_POST['gemini_key'] ?? '');
    $provider = $_POST['api_provider'] ?? 'gemini';

    // Validate at least one key is provided
    if (empty($openai_key) && empty($gemini_key)) {
        $error_message = 'Ən azı bir API açarı daxil edin.';
    } else {
        // Create config directory if it doesn't exist
        $config_dir = __DIR__ . '/config';
        if (!file_exists($config_dir)) {
            mkdir($config_dir, 0755, true);
        }

        // Generate configuration file content
        $config_content = "<?php\n";
        $config_content .= "// API Configuration for Plagiarism Detection\n";
        $config_content .= "// Auto-generated on " . date('Y-m-d H:i:s') . "\n\n";

        if (!empty($openai_key)) {
            $config_content .= "define('OPENAI_API_KEY', '" . addslashes($openai_key) . "');\n";
        } else {
            $config_content .= "define('OPENAI_API_KEY', '');\n";
        }

        if (!empty($gemini_key)) {
            $config_content .= "define('GEMINI_API_KEY', '" . addslashes($gemini_key) . "');\n";
        } else {
            $config_content .= "define('GEMINI_API_KEY', '');\n";
        }

        $config_content .= "define('DEFAULT_API_PROVIDER', '" . addslashes($provider) . "');\n";
        $config_content .= "?>";

        // Write configuration file
        if (file_put_contents($config_file, $config_content)) {
            $success_message = 'API konfiqurasiyası uğurla saxlanıldı!';

            // Update current values
            $current_openai_key = $openai_key;
            $current_gemini_key = $gemini_key;
            $current_provider = $provider;
        } else {
            $error_message = 'Konfiqurasiya faylı saxlanılarkən xəta baş verdi.';
        }
    }
}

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
  session_destroy();
  header("Location: sing-in.html");
  exit();
}
?>
<!doctype html>
<html lang="az">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>API Konfiqurasiyası | DIAS</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="images/favicon.ico" />
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/typography.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/dark-mode.css">
</head>
<body>
    <!-- loader START -->
    <div id="loading">
        <div id="loading-center"></div>
    </div>
    <!-- loader END -->

    <!-- Wrapper Start -->
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>

        <!-- TOP Nav Bar -->
        <div id="content-page" class="content-page">
            <?php include 'includes/navbar.php'; ?>

            <!-- Page content -->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="iq-card">
                            <div class="iq-card-header d-flex justify-content-between">
                                <div class="iq-header-title">
                                    <h4 class="card-title">API Konfiqurasiyası</h4>
                                </div>
                            </div>
                            <div class="iq-card-body">
                                <?php if (!empty($success_message)): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="ri-checkbox-circle-line"></i> <?php echo htmlspecialchars($success_message); ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <?php endif; ?>

                                <?php if (!empty($error_message)): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="ri-error-warning-line"></i> <?php echo htmlspecialchars($error_message); ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <?php endif; ?>

                                <div class="alert alert-info">
                                    <h5><i class="ri-information-line"></i> Məlumat</h5>
                                    <p>AI əsaslı plagiat yoxlaması üçün API açarları lazımdır. İki xidmət seçimi mövcuddur:</p>
                                    <ul>
                                        <li><strong>Google Gemini</strong> - Pulsuz (məhdudiyyətlərlə), qeydiyyat: <a href="https://makersuite.google.com/app/apikey" target="_blank">makersuite.google.com</a></li>
                                        <li><strong>OpenAI GPT-4</strong> - Ödənişli, daha dəqiq, qeydiyyat: <a href="https://platform.openai.com/api-keys" target="_blank">platform.openai.com</a></li>
                                    </ul>
                                    <p class="mb-0">API açarlarınız təhlükəsiz şəkildə <code>config/api_config.php</code> faylında saxlanılır.</p>
                                </div>

                                <form method="POST" action="">
                                    <div class="form-row">
                                        <div class="col-md-12 mb-3">
                                            <label for="api_provider">Varsayılan API Provayderi</label>
                                            <select class="form-control" id="api_provider" name="api_provider" required>
                                                <option value="gemini" <?php echo $current_provider === 'gemini' ? 'selected' : ''; ?>>
                                                    Google Gemini (Pulsuz)
                                                </option>
                                                <option value="openai" <?php echo $current_provider === 'openai' ? 'selected' : ''; ?>>
                                                    OpenAI GPT-4 (Ödənişli)
                                                </option>
                                            </select>
                                            <small class="form-text text-muted">
                                                Plagiat yoxlama səhifəsində varsayılan olaraq seçiləcək provayder
                                            </small>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="col-md-12 mb-3">
                                            <label for="gemini_key">
                                                <i class="ri-google-fill"></i> Google Gemini API Key
                                                <span class="badge badge-success">Pulsuz</span>
                                            </label>
                                            <input type="text"
                                                   class="form-control"
                                                   id="gemini_key"
                                                   name="gemini_key"
                                                   value="<?php echo htmlspecialchars($current_gemini_key); ?>"
                                                   placeholder="AIza...">
                                            <small class="form-text text-muted">
                                                Gemini API açarı almaq üçün <a href="https://makersuite.google.com/app/apikey" target="_blank">buraya klikləyin</a>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="col-md-12 mb-3">
                                            <label for="openai_key">
                                                <i class="ri-openai-fill"></i> OpenAI API Key
                                                <span class="badge badge-warning">Ödənişli</span>
                                            </label>
                                            <input type="text"
                                                   class="form-control"
                                                   id="openai_key"
                                                   name="openai_key"
                                                   value="<?php echo htmlspecialchars($current_openai_key); ?>"
                                                   placeholder="sk-...">
                                            <small class="form-text text-muted">
                                                OpenAI API açarı almaq üçün <a href="https://platform.openai.com/api-keys" target="_blank">buraya klikləyin</a>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="ri-save-line"></i> Saxla
                                        </button>
                                        <a href="plagiarism-ai.php" class="btn btn-secondary">
                                            <i class="ri-arrow-left-line"></i> Geri
                                        </a>
                                    </div>
                                </form>

                                <!-- Test API Connection -->
                                <?php if (!empty($current_gemini_key) || !empty($current_openai_key)): ?>
                                <hr class="mt-5 mb-4">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5>API Bağlantısını Test Et</h5>
                                        <p class="text-muted">Konfiqurasiya edilmiş API açarlarının düzgün işlədiyini yoxlayın</p>

                                        <?php if (!empty($current_gemini_key)): ?>
                                        <button class="btn btn-outline-success mb-2" onclick="testAPI('gemini')">
                                            <i class="ri-google-fill"></i> Gemini Test Et
                                        </button>
                                        <?php endif; ?>

                                        <?php if (!empty($current_openai_key)): ?>
                                        <button class="btn btn-outline-primary mb-2" onclick="testAPI('openai')">
                                            <i class="ri-openai-fill"></i> OpenAI Test Et
                                        </button>
                                        <?php endif; ?>

                                        <div id="test-result" class="mt-3"></div>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Wrapper END -->

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Optional JavaScript -->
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
    <script src="js/chart-custom.js"></script>
    <script src="js/custom.js"></script>
    <script src="js/theme-toggle.js"></script>

    <script>
    function testAPI(provider) {
        const resultDiv = document.getElementById('test-result');
        resultDiv.innerHTML = '<div class="alert alert-info"><i class="ri-loader-4-line"></i> Test edilir...</div>';

        // Simple test - just verify the key format
        fetch('test-api.php?provider=' + provider)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    resultDiv.innerHTML = '<div class="alert alert-success"><i class="ri-checkbox-circle-line"></i> ' + data.message + '</div>';
                } else {
                    resultDiv.innerHTML = '<div class="alert alert-danger"><i class="ri-error-warning-line"></i> ' + data.message + '</div>';
                }
            })
            .catch(error => {
                resultDiv.innerHTML = '<div class="alert alert-danger"><i class="ri-error-warning-line"></i> Xəta: ' + error.message + '</div>';
            });
    }
    </script>
</body>
</html>
<?php
// Close connection at the end
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>
