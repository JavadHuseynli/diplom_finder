<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


$servername = "172.18.250.21:3306";
$username_db = "admins";
$password_db = "23234455";
$dbname = "bbu_diplom_ish";

// Create connection
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Pagination settings
$records_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

// Search query
$where_conditions = "WHERE 1=1";
if(isset($_GET['search']) && !empty($_GET['search'])) {
   $search = $conn->real_escape_string($_GET['search']);
   $where_conditions .= " AND d_is_ad LIKE '%$search%'";
}
if(isset($_GET['d_kaf']) && !empty($_GET['d_kaf'])) {
   $d_kaf = $conn->real_escape_string($_GET['d_kaf']);
   $where_conditions .= " AND d_kafedra LIKE '%$d_kaf%'";
}
if(isset($_GET['d_tarix']) && !empty($_GET['d_tarix'])) {
   $d_tarix = $conn->real_escape_string($_GET['d_tarix']);
   $where_conditions .= " AND d_tarix LIKE '%$d_tarix%'";
}

// Count total records
$count_sql = "SELECT COUNT(*) as total FROM diplom $where_conditions";
$count_result = $conn->query($count_sql);
$total_records = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);

// Get records for current page with ID sorting (ascending)
$sql = "SELECT * FROM diplom $where_conditions ORDER BY d_id ASC LIMIT $records_per_page OFFSET $offset";
$result = $conn->query($sql);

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

// Include permissions
require_once __DIR__ . '/includes/permissions.php';

// Get current user permissions
$current_user_id = getCurrentUserId($conn);
$can_write = canWrite($conn, $current_user_id);
$can_edit = canEdit($conn, $current_user_id);
$can_delete = canDelete($conn, $current_user_id);
?>
<?php
// Enable error reporting for debugging purposes

if (!isset($_SESSION['istifadeci'])) {
   // Redirect to the login page or any other page as needed
   header("Location: sing-in.html");
   exit();
 }
 

// Logout logic
if (isset($_GET['logout'])) {
  // Delete remember me token from database if exists
  if (isset($_COOKIE['remember_token'])) {
      $token = $conn->real_escape_string($_COOKIE['remember_token']);
      $delete_sql = "DELETE FROM remember_tokens WHERE rt_token = '$token'";
      $conn->query($delete_sql);

      // Clear cookies
      setcookie('remember_token', '', time() - 3600, '/');
      setcookie('remember_user', '', time() - 3600, '/');
  }

  // Unset all session variables
  unset($_SESSION['user_id']);
  unset($_SESSION['istifadeci']);
  unset($_SESSION['user_status']);

  // Destroy the session data
  session_destroy();

  // Redirect to the login page
  header("Location: sing-in.html");
  exit();
}

?>
<!doctype html>
<html lang="en">
   <head>
      <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title>DIAS</title>
      <!-- Favicon -->
      <link rel="shortcut icon" href="images/bbu.ico" />
      <!-- Bootstrap CSS -->
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <!-- Typography CSS -->
      <link rel="stylesheet" href="css/typography.css">
      <!-- Style CSS -->
      <link rel="stylesheet" href="css/style.css">
      <!-- Responsive CSS -->
      <link rel="stylesheet" href="css/responsive.css">
      <!-- Dark Mode CSS -->
      <link rel="stylesheet" href="css/dark-mode.css">
      <style>
         /* Sorting table styles */
         #diplomTable thead th {
            user-select: none;
            transition: background-color 0.3s ease;
         }
         #diplomTable thead th:hover {
            background-color: #e8f4f8 !important;
         }
         #diplomTable thead th i {
            font-size: 12px;
            opacity: 0.6;
         }
         /* Clickable row styles */
         #diplomTable tbody tr {
            cursor: pointer;
            transition: background-color 0.2s ease;
         }
         #diplomTable tbody tr:hover {
            background-color: #f8f9fa;
         }
         /* Modal styles */
         .modal-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
         }
         .modal-actions .btn {
            width: 100%;
         }

         /* Dark mode styles */
         body.dark-mode {
            background-color: #1a1a1a;
            color: #e0e0e0;
         }
         body.dark-mode .wrapper {
            background-color: #1a1a1a;
         }
         body.dark-mode .iq-card {
            background-color: #2d2d2d;
            border-color: #404040;
         }
         body.dark-mode .iq-card-header,
         body.dark-mode .iq-card-body {
            background-color: #2d2d2d;
            color: #e0e0e0;
         }
         body.dark-mode .card-title {
            color: #e0e0e0;
         }
         body.dark-mode .form-control {
            background-color: #3d3d3d;
            border-color: #505050;
            color: #e0e0e0;
         }
         body.dark-mode .form-control::placeholder {
            color: #999;
         }
         body.dark-mode .table {
            color: #e0e0e0;
            background-color: #2d2d2d;
         }
         body.dark-mode .table thead th {
            background-color: #3d3d3d;
            color: #e0e0e0;
            border-color: #505050;
         }
         body.dark-mode .table tbody tr {
            border-color: #505050;
         }
         body.dark-mode .table tbody tr:hover {
            background-color: #3d3d3d !important;
         }
         body.dark-mode #diplomTable thead th:hover {
            background-color: #4d4d4d !important;
         }
         body.dark-mode .modal-content {
            background-color: #2d2d2d;
            color: #e0e0e0;
         }
         body.dark-mode .modal-header {
            border-color: #505050;
         }
         body.dark-mode .modal-footer {
            border-color: #505050;
         }
         body.dark-mode .close {
            color: #fff;
         }
         body.dark-mode .text-muted {
            color: #999 !important;
         }
         body.dark-mode .page-link {
            background-color: #3d3d3d;
            border-color: #505050;
            color: #e0e0e0;
         }
         body.dark-mode .page-link:hover {
            background-color: #4d4d4d;
            border-color: #606060;
         }
         body.dark-mode .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
         }
         body.dark-mode .page-item.disabled .page-link {
            background-color: #2d2d2d;
            border-color: #404040;
            color: #666;
         }

         /* Theme toggle button */
         .theme-toggle {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #007bff;
            color: white;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            cursor: pointer;
            z-index: 1000;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
         }
         .theme-toggle:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 16px rgba(0,0,0,0.4);
         }
         body.dark-mode .theme-toggle {
            background-color: #ffc107;
            color: #1a1a1a;
         }
      </style>
   </head>
   <body class="sidebar-main-active right-column-fixed">
      <!-- loader Start -->
      
      <!-- loader END -->
      <!-- Wrapper Start -->
      <div class="wrapper">
         <!-- Sidebar  -->
         <div class="iq-sidebar">
            <div class="iq-navbar-logo d-flex justify-content-between">
               <a href="index.html" class="header-logo">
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
                        <a href="index.php" class="iq-waves-effect"  ><i class="las la-home iq-arrow-left"></i><span>Ana səhifə</span></a>
                        
                     </li>


                     <?php if ($can_write): ?>
                     <li >
                        <a href="#userinfo" class="iq-waves-effect" data-toggle="collapse" aria-expanded="false"><span class="ripple rippleEffect"></span><i class="las la-user-tie iq-arrow-left"></i><span>Əlavə et</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="userinfo" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" style="">

                           <li><a href="profile-edit.php"><i class="las la-edit"></i>Disertasiya İşləri</a></li>

                        </ul>
                     </li>
                     <?php endif; ?>
                     <li class="active">
                        <a href="#tables" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="ture"><i class="ri-table-line iq-arrow-left"></i><span>Axtarış</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="tables" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                           <li><a href="tables-basic.php"><i class="ri-table-line"></i>Disertasiya işin axtar</a></li>
                           <!-- <li><a href="#"><i class="ri-database-line"></i>Data Table</a></li>
                           <li><a href="#"><i class="ri-refund-line"></i>Editable Table</a></li> -->
                        </ul>
                     </li>

                     <li>
                        <a href="#profile" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="ri-user-settings-line iq-arrow-left"></i><span>Profil</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="profile" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                           <li><a href="user-management.php"><i class="ri-settings-3-line"></i>İstifadəçi İdarəetməsi</a></li>
                           <li><a href="api-config.php"><i class="ri-key-2-line"></i>API Konfiqurasiyası</a></li>
                        </ul>
                     </li>


                     <li>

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
                        <a href="index.html" class="header-logo">
                        <img src="images/logo.png" class="img-fluid rounded" alt="">
                        <span>DİAS</span>
                        </a>
                     </div>
                  </div>
                  
                  <div class="collapse navbar-collapse" id="navbarSupportedContent">
                     <ul class="navbar-nav ml-auto navbar-list">
                       
                        
                        <li class="nav-item nav-icon dropdown">
                           <a>
                          
                           </a>
                           <div class="iq-sub-dropdown">
                              <div class="iq-card shadow-none m-0">
                                 <div class="iq-card-body p-0 ">
                                    <div class="bg-primary p-3">
                                       <h5 class="mb-0 text-white">All Messages<small class="badge  badge-light float-right pt-1">5</small></h5>
                                    </div>
                                    <a href="#" class="iq-sub-card" >
                                       <div class="media align-items-center">
                                          <div class="">
                                             <img class="avatar-40 rounded" src="images/bbu.jpeg" alt="">
                                          </div>
                                          <div class="media-body ml-3">
                                             <h6 class="mb-0 ">Barry Emma Watson</h6>
                                             <small class="float-left font-size-12">13 Jun</small>
                                          </div>
                                       </div>
                                    </a>
                                    <a href="#" class="iq-sub-card" >
                                       <div class="media align-items-center">
                                          <div class="">
                                             <img class="avatar-40 rounded" src="images/user/02.jpg" alt="">
                                          </div>
                                          <div class="media-body ml-3">
                                             <h6 class="mb-0 ">Lorem Ipsum Watson</h6>
                                             <small class="float-left font-size-12">20 Apr</small>
                                          </div>
                                       </div>
                                    </a>
                                    <a href="#" class="iq-sub-card" >
                                       <div class="media align-items-center">
                                          <div class="">
                                             <img class="avatar-40 rounded" src="images/user/03.jpg" alt="">
                                          </div>
                                          <div class="media-body ml-3">
                                             <h6 class="mb-0 ">Why do we use it?</h6>
                                             <small class="float-left font-size-12">30 Jun</small>
                                          </div>
                                       </div>
                                    </a>
                                    <a href="#" class="iq-sub-card" >
                                       <div class="media align-items-center">
                                          <div class="">
                                             <img class="avatar-40 rounded" src="images/user/04.jpg" alt="">
                                          </div>
                                          <div class="media-body ml-3">
                                             <h6 class="mb-0 ">Variations Passages</h6>
                                             <small class="float-left font-size-12">12 Sep</small>
                                          </div>
                                       </div>
                                    </a>
                                    <a href="#" class="iq-sub-card" >
                                       <div class="media align-items-center">
                                          <div class="">
                                             <img class="avatar-40 rounded" src="images/user/05.jpg" alt="">
                                          </div>
                                          <div class="media-body ml-3">
                                             <h6 class="mb-0 ">Lorem Ipsum generators</h6>
                                             <small class="float-left font-size-12">5 Dec</small>
                                          </div>
                                       </div>
                                    </a>
                                 </div>
                              </div>
                           </div>
                        </li>
                     </ul>
                  </div>
                  <ul class="navbar-list">
                     <li class="line-height">
                        <a href="#" class="search-toggle iq-waves-effect d-flex align-items-center">
                           <img src="images/bbu.jpeg" class="img-fluid rounded mr-3" alt="user">
                           <div class="caption">
                              <h6 class="mb-0 line-height"><?php if (isset($_SESSION['istifadeci'])) {
                                 echo $_SESSION['istifadeci'];
                              
                              ?></h6>
                              <p class="mb-0">Manager</p>
                           </div>
                        </a>
                        <div class="iq-sub-dropdown iq-user-dropdown">
                           <div class="iq-card shadow-none m-0">
                              <div class="iq-card-body p-0 ">
                                 <div class="bg-primary p-3">
                                    <h5 class="mb-0 text-white line-height">Hello <?php  echo $_SESSION['istifadeci'];}?></h5>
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
         <!-- TOP Nav Bar END -->
         
         <!-- Page Content  -->
         <div id="content-page" class="content-page">
            <div class="container-fluid">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                           <div class="iq-header-title">
                              <h4 class="card-title">Disertasiya işini axtar</h4>
                           </div>
                        </div>
                        <div class="iq-card-body">
                           <form method="GET">
                              <div class="row">
                                 <div class="col-md-3">
                                    <div class="form-group">
                                       <label for="d_tarix">Tarixə görə:</label>
                                       <input type="text" class="form-control" name="d_tarix" id="d_tarix" placeholder="məs: 2023/2024" value="<?php echo isset($_GET['d_tarix']) ? $_GET['d_tarix'] : ''; ?>">
                                    </div>
                                 </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                       <label for="search">Mövzu adına görə:</label>
                                       <input type="text" class="form-control" name="search" id="search" placeholder="İş adı daxil edin" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                                    </div>
                                 </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                       <label for="d_kaf">Kafedraya görə:</label>
                                       <input type="text" class="form-control" name="d_kaf" id="d_kaf" placeholder="Kafedra adı" value="<?php echo isset($_GET['d_kaf']) ? $_GET['d_kaf'] : ''; ?>">
                                    </div>
                                 </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                       <label class="d-block">&nbsp;</label>
                                       <div class="d-flex">
                                          <button type="submit" class="btn btn-warning flex-fill mr-2">
                                             <i class="ri-search-line"></i> Axtar
                                          </button>
                                          <a href="tables-basic.php" class="btn btn-danger flex-fill">
                                             <i class="ri-refresh-line"></i> Təmizlə
                                          </a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </form>
                        </div>
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                           <div class="iq-header-title">
                              <h4 class="card-title">Disertasiya işlərinin siyahısı</h4>
                           </div>
                        </div>
                        <div class="iq-card-body"  style ="max-height:550px; overflow-y:auto ;">
                            <div class="table-responsive">
                              <table class="table" id="diplomTable">
                                
                              <thead style=" text-align: center;">
                                    <tr>
                                    <th scope="col" onclick="sortTable(0)" style="cursor: pointer;"># <i class="ri-arrow-up-down-line"></i></th>
                        <th scope="col" onclick="sortTable(1)" style="cursor: pointer;">Diplom iş adı <i class="ri-arrow-up-down-line"></i></th>
                        <th scope="col" onclick="sortTable(2)" style="cursor: pointer;">Tarix <i class="ri-arrow-up-down-line"></i></th>
                                                                                      <th scope="col" onclick="sortTable(3)" style="cursor: pointer;">Disertasiya iş <i class="ri-arrow-up-down-line"></i></th>
                                                                               <th scope="col" onclick="sortTable(4)" style="cursor: pointer;">Müəllif <i class="ri-arrow-up-down-line"></i></th>                        <th scope="col" onclick="sortTable(5)" style="cursor: pointer;">Diplom işinin növü <i class="ri-arrow-up-down-line"></i></th>
                        <th scope="col" onclick="sortTable(6)" style="cursor: pointer;">Kafedra <i class="ri-arrow-up-down-line"></i></th>
                        <?php if ($can_edit || $can_delete): ?>
                        <th scope="col">Əməliyyatlar</th>
                        <?php endif; ?>


                                    </tr>
                                 </thead>
                                 <tbody style=" text-align: center;">
                                    
                                 <?php
        // Your database connection code here

        // Fetch data from database
        

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr onclick='showModal(" . $row["d_id"] . ", \"" . htmlspecialchars(addslashes($row["d_is_ad"])) . "\", \"" . htmlspecialchars(addslashes($row["d_mullif"])) . "\", \"" . htmlspecialchars($row["d_tarix"]) . "\", \"" . htmlspecialchars(addslashes($row["d_ish_nov"])) . "\", \"" . htmlspecialchars(addslashes($row["d_kafedra"])) . "\", \"" . htmlspecialchars(addslashes($row["d_fayl"])) . "\")'>";
                echo "<td>" . $row["d_id"] . "</td>";
                echo "<td>" . htmlspecialchars($row["d_is_ad"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["d_tarix"]) . "</td>";
                                echo "<td>"; // Start of the combined d_fayl td
                                if (!empty($row["d_fayl"])) {
                                    echo "<span>" . htmlspecialchars($row["d_fayl"]) . "</span> "; // Display filename
                                } else {
                                    echo "Fayl yoxdur";
                                }
                                echo "</td>"; // End of the combined d_fayl td
                                echo "<td>" . htmlspecialchars($row["d_mullif"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["d_ish_nov"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["d_kafedra"]) . "</td>";

                // Show action buttons based on permissions
                if ($can_edit || $can_delete) {
                    echo "<td onclick='event.stopPropagation();'>";
                    if ($can_edit) {
                        echo "<a class='btn btn-primary btn-sm mr-1' href='update.php?id=" . $row['d_id'] . "'><i class='ri-edit-line'></i> Dəyişdir</a>";
                    }
                    if ($can_delete) {
                        echo "<a class='btn btn-danger btn-sm' href='delete.php?id=" . $row['d_id'] . "'><i class='ri-delete-bin-line'></i> Sil</a>";
                    }
                    echo "</td>";
                }

                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='9'>Heçbir məlumat tapılmayıb</td></tr>";
        }

        // Close your database connection here
        ?>
                                    </tr>
                                    
                                 </tbody>
                              </table>
                           </div>

                           <!-- Pagination -->
                           <?php if($total_pages > 1): ?>
                           <div class="d-flex justify-content-between align-items-center mt-3 px-3">
                              <div class="text-muted">
                                 Cəmi <strong><?php echo $total_records; ?></strong> nəticə,
                                 <strong><?php echo $page; ?></strong> / <strong><?php echo $total_pages; ?></strong> səhifə
                              </div>
                              <nav aria-label="Page navigation">
                                 <ul class="pagination mb-0">
                                    <?php
                                    // Build query string for pagination links
                                    $query_params = $_GET;
                                    unset($query_params['page']);
                                    $query_string = http_build_query($query_params);
                                    $query_prefix = $query_string ? '&' : '';

                                    // Previous button
                                    if($page > 1): ?>
                                       <li class="page-item">
                                          <a class="page-link" href="?<?php echo $query_string . $query_prefix; ?>page=<?php echo ($page-1); ?>">
                                             <i class="ri-arrow-left-s-line"></i> Əvvəlki
                                          </a>
                                       </li>
                                    <?php else: ?>
                                       <li class="page-item disabled">
                                          <span class="page-link"><i class="ri-arrow-left-s-line"></i> Əvvəlki</span>
                                       </li>
                                    <?php endif; ?>

                                    <?php
                                    // Page numbers
                                    $start_page = max(1, $page - 2);
                                    $end_page = min($total_pages, $page + 2);

                                    if($start_page > 1): ?>
                                       <li class="page-item">
                                          <a class="page-link" href="?<?php echo $query_string . $query_prefix; ?>page=1">1</a>
                                       </li>
                                       <?php if($start_page > 2): ?>
                                          <li class="page-item disabled"><span class="page-link">...</span></li>
                                       <?php endif; ?>
                                    <?php endif; ?>

                                    <?php for($i = $start_page; $i <= $end_page; $i++): ?>
                                       <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                          <a class="page-link" href="?<?php echo $query_string . $query_prefix; ?>page=<?php echo $i; ?>">
                                             <?php echo $i; ?>
                                          </a>
                                       </li>
                                    <?php endfor; ?>

                                    <?php if($end_page < $total_pages): ?>
                                       <?php if($end_page < $total_pages - 1): ?>
                                          <li class="page-item disabled"><span class="page-link">...</span></li>
                                       <?php endif; ?>
                                       <li class="page-item">
                                          <a class="page-link" href="?<?php echo $query_string . $query_prefix; ?>page=<?php echo $total_pages; ?>">
                                             <?php echo $total_pages; ?>
                                          </a>
                                       </li>
                                    <?php endif; ?>

                                    <!-- Next button -->
                                    <?php if($page < $total_pages): ?>
                                       <li class="page-item">
                                          <a class="page-link" href="?<?php echo $query_string . $query_prefix; ?>page=<?php echo ($page+1); ?>">
                                             Növbəti <i class="ri-arrow-right-s-line"></i>
                                          </a>
                                       </li>
                                    <?php else: ?>
                                       <li class="page-item disabled">
                                          <span class="page-link">Növbəti <i class="ri-arrow-right-s-line"></i></span>
                                       </li>
                                    <?php endif; ?>
                                 </ul>
                              </nav>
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

      <!-- Theme Toggle Button -->
      <button class="theme-toggle" id="themeToggle" onclick="toggleTheme()">
         <i class="ri-moon-line" id="themeIcon"></i>
      </button>

      <!-- Upload File Modal -->
      <div class="modal fade" id="uploadFileModal" tabindex="-1" role="dialog" aria-labelledby="uploadFileModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
               <form action="update_file.php" method="POST" enctype="multipart/form-data">
                  <div class="modal-header bg-success text-white">
                     <h5 class="modal-title" id="uploadFileModalLabel">Fayl Yüklə</h5>
                     <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                  </div>
                  <div class="modal-body">
                     <input type="hidden" name="d_id" id="upload_d_id">
                     <div class="form-group">
                        <label for="new_file">Yeni fayl seçin:</label>
                        <input type="file" class="form-control-file" id="new_file" name="new_file" required>
                     </div>
                  </div>
                  <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-dismiss="modal">Ləğv et</button>
                     <button type="submit" class="btn btn-success">Yüklə</button>
                  </div>
               </form>
            </div>
         </div>
      </div>

      <!-- Dissertation Details Modal -->
      <div class="modal fade" id="dissertationModal" tabindex="-1" role="dialog" aria-labelledby="dissertationModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
               <div class="modal-header bg-primary text-white">
                  <h5 class="modal-title" id="dissertationModalLabel">Disertasiya İşi Məlumatı</h5>
                  <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
                  </button>
               </div>
               <div class="modal-body">
                  <div class="dissertation-info">
                     <div class="info-item mb-3">
                        <strong>İş adı:</strong>
                        <p id="modal_is_ad" class="mb-0"></p>
                     </div>
                     <div class="info-item mb-3">
                        <strong>Müəllif:</strong>
                        <p id="modal_muellif" class="mb-0"></p>
                     </div>
                     <div class="info-item mb-3">
                        <strong>Tarix:</strong>
                        <p id="modal_tarix" class="mb-0"></p>
                     </div>
                     <div class="info-item mb-3">
                        <strong>İş növü:</strong>
                        <p id="modal_ish_nov" class="mb-0"></p>
                     </div>
                     <div class="info-item mb-3">
                        <strong>Kafedra:</strong>
                        <p id="modal_kafedra" class="mb-0"></p>
                     </div>
                     <div class="info-item mb-3">
                        <strong>Fayl:</strong>
                        <div id="modal_file_info" class="mb-0"></div>
                     </div>
                  </div>
               </div>
               <div class="modal-footer">
                  <div class="modal-actions w-100">
                     <a id="modal_edit_btn" href="#" class="btn btn-primary">
                        <i class="ri-edit-line"></i> Dəyişdir
                     </a>
                     <a id="modal_delete_btn" href="#" class="btn btn-danger">
                        <i class="ri-delete-bin-line"></i> Sil
                     </a>
                     <?php if ($can_edit): // Only show upload button if user can edit ?>
                     <button id="modal_upload_btn" class="btn btn-success" data-toggle='modal' data-target='#uploadFileModal'>
                        <i class="ri-upload-line"></i> Fayl Yüklə
                     </button>
                     <?php endif; ?>
                     <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="ri-close-line"></i> Bağla
                     </button>
                  </div>
               </div>
            </div>
         </div>
      </div>

       <!-- Footer -->

      <!-- Footer END -->
    
      <!-- Optional JavaScript -->
      <!-- jQuery first, then Popper.js, then Bootstrap JS -->
      <script src="js/jquery.min.js"></script>
      <script src="js/popper.min.js"></script>
      <script src="js/bootstrap.min.js"></script>
      <!-- Appear JavaScript -->
      <script src="js/jquery.appear.js"></script>
      <!-- Countdown JavaScript -->
      <script src="js/countdown.min.js"></script>
      <!-- Counterup JavaScript -->
      <script src="js/waypoints.min.js"></script>
      <script src="js/jquery.counterup.min.js"></script>
      <!-- Wow JavaScript -->
      <script src="js/wow.min.js"></script>
      <!-- Apexcharts JavaScript -->
      <script src="js/apexcharts.js"></script>
      <!-- Slick JavaScript -->
      <script src="js/slick.min.js"></script>
      <!-- Select2 JavaScript -->
      <script src="js/select2.min.js"></script>
      <!-- Owl Carousel JavaScript -->
      <script src="js/owl.carousel.min.js"></script>
      <!-- Magnific Popup JavaScript -->
      <script src="js/jquery.magnific-popup.min.js"></script>
      <!-- Smooth Scrollbar JavaScript -->
      <script src="js/smooth-scrollbar.js"></script>
      <!-- lottie JavaScript -->
      <script src="js/lottie.js"></script>
      <!-- am core JavaScript -->
      <script src="js/core.js"></script>
      <!-- am charts JavaScript -->
      <script src="js/charts.js"></script>
      <!-- am animated JavaScript -->
      <script src="js/animated.js"></script>
      <!-- am kelly JavaScript -->
      <script src="js/kelly.js"></script>
      <!-- am maps JavaScript -->
      <script src="js/maps.js"></script>
      <!-- am worldLow JavaScript -->
      <script src="js/worldLow.js"></script>
      <!-- Style Customizer -->
      <script src="js/style-customizer.js"></script>
      <!-- Chart Custom JavaScript -->
      <script src="js/chart-custom.js"></script>
      <!-- Custom JavaScript -->
      <script src="js/custom.js"></script>
      <!-- Theme Toggle Script -->
      <script src="js/theme-toggle.js"></script>

      <!-- Modal Script -->
      <script>
      function showModal(id, isAd, muellif, tarix, ishNov, kafedra, d_fayl) {
          // Set modal content
          document.getElementById('modal_is_ad').textContent = isAd;
          document.getElementById('modal_muellif').textContent = muellif;
          document.getElementById('modal_tarix').textContent = tarix;
          document.getElementById('modal_ish_nov').textContent = ishNov;
          document.getElementById('modal_kafedra').textContent = kafedra;

          // Set file info
          var fileInfoDiv = document.getElementById('modal_file_info');
          if (d_fayl) {
              fileInfoDiv.innerHTML = '<span>' + d_fayl + '</span> <a href="uploads_file/' + d_fayl + '" download class="btn btn-sm btn-primary ml-1"><i class="ri-download-line"></i> Yüklə</a>';
          } else {
              fileInfoDiv.textContent = 'Fayl yoxdur';
          }

          // Set d_id for the upload button inside this modal
          document.getElementById('modal_upload_btn').setAttribute('data-id', id);


          // Set button links
          document.getElementById('modal_edit_btn').href = 'update.php?id=' + id;
          document.getElementById('modal_delete_btn').href = 'delete.php?id=' + id;

          // Show modal
          $('#dissertationModal').modal('show');
      }

      $(document).ready(function() {
          $('#diplomTable').on('click', '.upload-file-btn', function() {
              var d_id = $(this).data('id');
              $('#upload_d_id').val(d_id);
          });
      });
      </script>

      <!-- Table Sorting Script -->
      <script>
      function sortTable(columnIndex) {
          var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
          table = document.getElementById("diplomTable");
          switching = true;
          dir = "asc"; // Set the sorting direction to ascending

          while (switching) {
              switching = false;
              rows = table.rows;

              for (i = 1; i < (rows.length - 1); i++) {
                  shouldSwitch = false;
                  x = rows[i].getElementsByTagName("TD")[columnIndex];
                  y = rows[i + 1].getElementsByTagName("TD")[columnIndex];

                  if (x && y) {
                      var xContent = x.innerHTML.toLowerCase();
                      var yContent = y.innerHTML.toLowerCase();

                      // Check if values are numbers
                      var xNum = parseFloat(xContent);
                      var yNum = parseFloat(yContent);

                      if (!isNaN(xNum) && !isNaN(yNum)) {
                          // Numeric comparison
                          if (dir == "asc") {
                              if (xNum > yNum) {
                                  shouldSwitch = true;
                                  break;
                              }
                          } else if (dir == "desc") {
                              if (xNum < yNum) {
                                  shouldSwitch = true;
                                  break;
                              }
                          }
                      } else {
                          // String comparison
                          if (dir == "asc") {
                              if (xContent > yContent) {
                                  shouldSwitch = true;
                                  break;
                              }
                          } else if (dir == "desc") {
                              if (xContent < yContent) {
                                  shouldSwitch = true;
                                  break;
                              }
                          }
                      }
                  }
              }

              if (shouldSwitch) {
                  rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
                  switching = true;
                  switchcount++;
              } else {
                  if (switchcount == 0 && dir == "asc") {
                      dir = "desc";
                      switching = true;
                  }
              }
          }
      }
      </script>
   </body>
</html>
<?php $conn->close();?>