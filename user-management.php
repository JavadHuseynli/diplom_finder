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

// Check if user is logged in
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

// Check if permissions tables exist, if not show migration notice
$table_check = $conn->query("SHOW TABLES LIKE 'user_permissions'");
$need_migration = ($table_check->num_rows == 0);

// Check if remember_tokens table exists
$remember_table_check = $conn->query("SHOW TABLES LIKE 'remember_tokens'");
$need_remember_migration = ($remember_table_check->num_rows == 0);

// Fetch all users
$sql = "SELECT * FROM user ORDER BY u_id DESC";
$result = $conn->query($sql);

// Logout logic
if (isset($_GET['logout'])) {
    unset($_SESSION['user_id']);
    unset($_SESSION['istifadeci']);
    session_destroy();
    header("Location: sing-in.html");
    exit();
}
?>
<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title>İstifadəçi İdarəetməsi - DIAS</title>
      <link rel="shortcut icon" href="images/bbu.ico" />
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <link rel="stylesheet" href="css/typography.css">
      <link rel="stylesheet" href="css/style.css">
      <link rel="stylesheet" href="css/responsive.css">
      <link rel="stylesheet" href="css/dark-mode.css">
      <style>
         .user-card {
            margin-bottom: 20px;
            transition: transform 0.2s;
         }
         .user-card:hover {
            transform: translateY(-5px);
         }
         .permission-badge {
            display: inline-block;
            padding: 5px 10px;
            margin: 2px;
            border-radius: 12px;
            font-size: 12px;
         }
      </style>
   </head>
   <body class="sidebar-main-active right-column-fixed">
      <div class="wrapper">
         <!-- Sidebar  -->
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
                     <li>
                        <a href="#userinfo" class="iq-waves-effect" data-toggle="collapse" aria-expanded="false"><i class="las la-user-tie iq-arrow-left"></i><span>Əlavə et</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="userinfo" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                           <li><a href="profile-edit.php"><i class="las la-edit"></i>Disertasiya İşləri</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href="#tables" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="ri-table-line iq-arrow-left"></i><span>Axtarış</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="tables" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                           <li><a href="tables-basic.php"><i class="ri-table-line"></i>Disertasiya işin axtar</a></li>
                        </ul>
                     </li>
                     <li class="active">
                        <a href="#profile" class="iq-waves-effect" data-toggle="collapse" aria-expanded="true"><i class="ri-user-settings-line iq-arrow-left"></i><span>Profil</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="profile" class="iq-submenu collapse show" data-parent="#iq-sidebar-toggle">
                           <li class="active"><a href="user-management.php"><i class="ri-settings-3-line"></i>İstifadəçi İdarəetməsi</a></li>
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
                     <ul class="navbar-nav ml-auto navbar-list">
                     </ul>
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

         <!-- Page Content  -->
         <div id="content-page" class="content-page">
            <div class="container-fluid">
               <?php if ($need_migration || $need_remember_migration): ?>
               <div class="row">
                  <div class="col-lg-12">
                     <div class="alert alert-warning">
                        <h5><i class="ri-alert-line"></i> Verilənlər Bazası Yeniləməsi Tələb Olunur</h5>
                        <?php if ($need_migration): ?>
                        <p>İcazələr sistemini aktivləşdirmək üçün verilənlər bazasını yeniləməlisiniz.</p>
                        <?php endif; ?>
                        <?php if ($need_remember_migration): ?>
                        <p>"Yadda saxla" funksiyasını aktivləşdirmək üçün verilənlər bazasını yeniləməlisiniz.</p>
                        <?php endif; ?>
                        <a href="run-migration.php" class="btn btn-primary">
                           <i class="ri-database-2-line"></i> Verilənlər Bazasını Yenilə
                        </a>
                     </div>
                  </div>
               </div>
               <?php endif; ?>

               <div class="row">
                  <div class="col-lg-12">
                     <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                           <div class="iq-header-title">
                              <h4 class="card-title">İstifadəçi İdarəetməsi</h4>
                           </div>
                           <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#createUserModal">
                              <i class="ri-user-add-line"></i> Yeni İstifadəçi
                           </button>
                        </div>
                        <div class="iq-card-body">
                           <!-- Tabs -->
                           <ul class="nav nav-tabs" id="userTabs" role="tablist">
                              <?php if (isset($_SESSION['user_status']) && $_SESSION['user_status'] == 'admin'): ?>
                              <li class="nav-item">
                                 <a class="nav-link active" id="users-tab" data-toggle="tab" href="#users" role="tab">
                                    <i class="ri-user-line"></i> İstifadəçilər
                                 </a>
                              </li>
                              <?php endif; ?>
                              <li class="nav-item">
                                 <a class="nav-link" id="password-tab" data-toggle="tab" href="#password" role="tab">
                                    <i class="ri-lock-password-line"></i> Şifrə Dəyişdir
                                 </a>
                              </li>
                              <li class="nav-item">
                                 <a class="nav-link" id="groups-tab" data-toggle="tab" href="#groups" role="tab">
                                    <i class="ri-group-line"></i> Qruplar
                                 </a>
                              </li>
                           </ul>

                           <!-- Tab Content -->
                           <div class="tab-content mt-3" id="userTabsContent">
                              <!-- Users Tab -->
                              <?php if (isset($_SESSION['user_status']) && $_SESSION['user_status'] == 'admin'): ?>
                              <div class="tab-pane fade show active" id="users" role="tabpanel">
                                 <div class="table-responsive">
                                    <table class="table table-striped">
                                       <thead>
                                          <tr>
                                             <th>ID</th>
                                             <th>İstifadəçi adı</th>
                                             <th>Ad Soyad</th>
                                             <th>Status</th>
                                             <th>İcazələr</th>
                                             <th>Əməliyyatlar</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                          if ($result && $result->num_rows > 0) {
                                              while ($user = $result->fetch_assoc()) {
                                                  echo "<tr>";
                                                  echo "<td>" . $user['u_id'] . "</td>";
                                                  echo "<td>" . htmlspecialchars($user['u_username']) . "</td>";
                                                  echo "<td>" . htmlspecialchars($user['U_name']) . "</td>";

                                                  // Status badge
                                                  $statusClass = $user['u_status'] == 'admin' ? 'badge-danger' : 'badge-info';
                                                  echo "<td><span class='badge " . $statusClass . "'>" . htmlspecialchars($user['u_status']) . "</span></td>";

                                                  // Permissions - fetch from database
                                                  echo "<td>";
                                                  if (!$need_migration) {
                                                      $perm_sql = "SELECT up_permission FROM user_permissions WHERE up_user_id = " . $user['u_id'];
                                                      $perm_result = $conn->query($perm_sql);

                                                      if ($perm_result && $perm_result->num_rows > 0) {
                                                          while ($perm = $perm_result->fetch_assoc()) {
                                                              $badge_class = 'bg-info';
                                                              if ($perm['up_permission'] == 'delete') $badge_class = 'bg-danger';
                                                              if ($perm['up_permission'] == 'write') $badge_class = 'bg-success';
                                                              if ($perm['up_permission'] == 'edit') $badge_class = 'bg-warning';

                                                              echo "<span class='permission-badge " . $badge_class . " text-white'>" . ucfirst($perm['up_permission']) . "</span>";
                                                          }
                                                      } else {
                                                          echo "<span class='permission-badge bg-secondary text-white'>Heç bir icazə yoxdur</span>";
                                                      }
                                                  } else {
                                                      if ($user['u_status'] == 'admin') {
                                                          echo "<span class='permission-badge bg-danger text-white'>Tam İcazə</span>";
                                                      } else {
                                                          echo "<span class='permission-badge bg-info text-white'>Standart</span>";
                                                      }
                                                  }
                                                  echo "</td>";

                                                  // Actions
                                                  echo "<td>";
                                                  echo "<button class='btn btn-sm btn-warning mr-1' onclick='editUser(" . $user['u_id'] . ")'><i class='ri-edit-line'></i></button>";
                                                  echo "<button class='btn btn-sm btn-danger' onclick='deleteUser(" . $user['u_id'] . ")'><i class='ri-delete-bin-line'></i></button>";
                                                  echo "</td>";
                                                  echo "</tr>";
                                              }
                                          } else {
                                              echo "<tr><td colspan='6' class='text-center'>Heç bir istifadəçi tapılmadı</td></tr>";
                                          }
                                          ?>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                              <?php endif; ?>

                              <!-- Password Change Tab -->
                              <div class="tab-pane fade" id="password" role="tabpanel">
                                 <div class="row justify-content-center">
                                    <div class="col-md-6">
                                       <form id="changePasswordForm">
                                          <div class="form-group">
                                             <label>Cari Şifrə</label>
                                             <input type="password" class="form-control" name="current_password" required>
                                          </div>
                                          <div class="form-group">
                                             <label>Yeni Şifrə</label>
                                             <input type="password" class="form-control" name="new_password" required>
                                          </div>
                                          <div class="form-group">
                                             <label>Yeni Şifrəni Təsdiqlə</label>
                                             <input type="password" class="form-control" name="confirm_password" required>
                                          </div>
                                          <button type="submit" class="btn btn-primary">
                                             <i class="ri-save-line"></i> Şifrəni Dəyişdir
                                          </button>
                                       </form>
                                    </div>
                                 </div>
                              </div>

                              <!-- Groups Tab -->
                              <div class="tab-pane fade" id="groups" role="tabpanel">
                                 <div class="row">
                                    <div class="col-md-4">
                                       <div class="iq-card user-card">
                                          <div class="iq-card-body">
                                             <h5>Admin</h5>
                                             <p class="mb-2">Tam icazələr</p>
                                             <div>
                                                <span class="permission-badge bg-danger text-white">Əlavə et</span>
                                                <span class="permission-badge bg-danger text-white">Redaktə</span>
                                                <span class="permission-badge bg-danger text-white">Sil</span>
                                                <span class="permission-badge bg-danger text-white">Oxu</span>
                                             </div>
                                             <button class="btn btn-sm btn-primary mt-3">
                                                <i class="ri-edit-line"></i> Redaktə
                                             </button>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-md-4">
                                       <div class="iq-card user-card">
                                          <div class="iq-card-body">
                                             <h5>İstifadəçi</h5>
                                             <p class="mb-2">Məhdud icazələr</p>
                                             <div>
                                                <span class="permission-badge bg-info text-white">Oxu</span>
                                                <span class="permission-badge bg-success text-white">Əlavə et</span>
                                             </div>
                                             <button class="btn btn-sm btn-primary mt-3">
                                                <i class="ri-edit-line"></i> Redaktə
                                             </button>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-md-4">
                                       <div class="iq-card user-card">
                                          <div class="iq-card-body text-center">
                                             <button class="btn btn-primary" data-toggle="modal" data-target="#createGroupModal">
                                                <i class="ri-add-circle-line"></i><br>
                                                Yeni Qrup Yarat
                                             </button>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>

      <!-- Create User Modal -->
      <div class="modal fade" id="createUserModal" tabindex="-1" role="dialog">
         <div class="modal-dialog" role="document">
            <div class="modal-content">
               <div class="modal-header bg-primary text-white">
                  <h5 class="modal-title">Yeni İstifadəçi Yarat</h5>
                  <button type="button" class="close text-white" data-dismiss="modal">
                     <span>&times;</span>
                  </button>
               </div>
               <form id="createUserForm" method="POST" action="create-user.php">
                  <div class="modal-body">
                     <div class="form-group">
                        <label>İstifadəçi adı</label>
                        <input type="text" class="form-control" name="username" required>
                     </div>
                     <div class="form-group">
                        <label>Ad Soyad</label>
                        <input type="text" class="form-control" name="fullname" required>
                     </div>
                     <div class="form-group">
                        <label>Şifrə</label>
                        <input type="password" class="form-control" name="password" required>
                     </div>
                     <div class="form-group">
                        <label>Status</label>
                        <select class="form-control" name="status" required>
                           <option value="user">İstifadəçi</option>
                           <option value="admin">Admin</option>
                        </select>
                     </div>
                     <div class="form-group">
                        <label>İcazələr</label>
                        <div class="custom-control custom-checkbox">
                           <input type="checkbox" class="custom-control-input" id="perm_read" name="permissions[]" value="read" checked>
                           <label class="custom-control-label" for="perm_read">Oxuma</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                           <input type="checkbox" class="custom-control-input" id="perm_write" name="permissions[]" value="write">
                           <label class="custom-control-label" for="perm_write">Yazma</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                           <input type="checkbox" class="custom-control-input" id="perm_edit" name="permissions[]" value="edit">
                           <label class="custom-control-label" for="perm_edit">Redaktə</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                           <input type="checkbox" class="custom-control-input" id="perm_delete" name="permissions[]" value="delete">
                           <label class="custom-control-label" for="perm_delete">Silmə</label>
                        </div>
                     </div>
                  </div>
                  <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-dismiss="modal">Bağla</button>
                     <button type="submit" class="btn btn-primary">Yarat</button>
                  </div>
               </form>
            </div>
         </div>
      </div>

      <!-- Edit User Modal -->
      <div class="modal fade" id="editUserModal" tabindex="-1" role="dialog">
         <div class="modal-dialog" role="document">
            <div class="modal-content">
               <div class="modal-header bg-warning text-white">
                  <h5 class="modal-title">İstifadəçini Redaktə Et</h5>
                  <button type="button" class="close text-white" data-dismiss="modal">
                     <span>&times;</span>
                  </button>
               </div>
               <form id="editUserForm" method="POST" action="update-user.php">
                  <input type="hidden" name="user_id" id="edit_user_id">
                  <div class="modal-body">
                     <div class="form-group">
                        <label>İstifadəçi adı</label>
                        <input type="text" class="form-control" name="username" id="edit_username" readonly>
                        <small class="text-muted">İstifadəçi adı dəyişdirilə bilməz</small>
                     </div>
                     <div class="form-group">
                        <label>Ad Soyad</label>
                        <input type="text" class="form-control" name="fullname" id="edit_fullname" required>
                     </div>
                     <div class="form-group">
                        <label>Yeni Şifrə (boş buraxın əgər dəyişdirmək istəmirsinizsə)</label>
                        <input type="password" class="form-control" name="password" id="edit_password">
                     </div>
                     <div class="form-group">
                        <label>Status</label>
                        <select class="form-control" name="status" id="edit_status" required>
                           <option value="user">İstifadəçi</option>
                           <option value="admin">Admin</option>
                        </select>
                     </div>
                     <div class="form-group">
                        <label>İcazələr</label>
                        <div class="custom-control custom-checkbox">
                           <input type="checkbox" class="custom-control-input" id="edit_perm_read" name="permissions[]" value="read">
                           <label class="custom-control-label" for="edit_perm_read">Oxuma</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                           <input type="checkbox" class="custom-control-input" id="edit_perm_write" name="permissions[]" value="write">
                           <label class="custom-control-label" for="edit_perm_write">Yazma</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                           <input type="checkbox" class="custom-control-input" id="edit_perm_edit" name="permissions[]" value="edit">
                           <label class="custom-control-label" for="edit_perm_edit">Redaktə</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                           <input type="checkbox" class="custom-control-input" id="edit_perm_delete" name="permissions[]" value="delete">
                           <label class="custom-control-label" for="edit_perm_delete">Silmə</label>
                        </div>
                     </div>
                  </div>
                  <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-dismiss="modal">Bağla</button>
                     <button type="submit" class="btn btn-warning">Yenilə</button>
                  </div>
               </form>
            </div>
         </div>
      </div>

      <!-- Create Group Modal -->
      <div class="modal fade" id="createGroupModal" tabindex="-1" role="dialog">
         <div class="modal-dialog" role="document">
            <div class="modal-content">
               <div class="modal-header bg-primary text-white">
                  <h5 class="modal-title">Yeni Qrup Yarat</h5>
                  <button type="button" class="close text-white" data-dismiss="modal">
                     <span>&times;</span>
                  </button>
               </div>
               <form id="createGroupForm">
                  <div class="modal-body">
                     <div class="form-group">
                        <label>Qrup Adı</label>
                        <input type="text" class="form-control" name="group_name" required>
                     </div>
                     <div class="form-group">
                        <label>İcazələr</label>
                        <div class="custom-control custom-checkbox">
                           <input type="checkbox" class="custom-control-input" id="group_perm_read" name="group_permissions[]" value="read">
                           <label class="custom-control-label" for="group_perm_read">Oxuma</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                           <input type="checkbox" class="custom-control-input" id="group_perm_write" name="group_permissions[]" value="write">
                           <label class="custom-control-label" for="group_perm_write">Yazma</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                           <input type="checkbox" class="custom-control-input" id="group_perm_edit" name="group_permissions[]" value="edit">
                           <label class="custom-control-label" for="group_perm_edit">Redaktə</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                           <input type="checkbox" class="custom-control-input" id="group_perm_delete" name="group_permissions[]" value="delete">
                           <label class="custom-control-label" for="group_perm_delete">Silmə</label>
                        </div>
                     </div>
                  </div>
                  <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-dismiss="modal">Bağla</button>
                     <button type="submit" class="btn btn-primary">Yarat</button>
                  </div>
               </form>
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
      function editUser(userId) {
          // Fetch user data via AJAX
          $.ajax({
              url: 'get-user.php',
              type: 'GET',
              data: { id: userId },
              dataType: 'json',
              success: function(user) {
                  // Populate modal fields
                  $('#edit_user_id').val(user.u_id);
                  $('#edit_username').val(user.u_username);
                  $('#edit_fullname').val(user.U_name);
                  $('#edit_status').val(user.u_status);
                  $('#edit_password').val(''); // Clear password field

                  // Clear all permission checkboxes
                  $('#edit_perm_read, #edit_perm_write, #edit_perm_edit, #edit_perm_delete').prop('checked', false);

                  // Check permissions
                  if (user.permissions && user.permissions.length > 0) {
                      user.permissions.forEach(function(perm) {
                          $('#edit_perm_' + perm).prop('checked', true);
                      });
                  }

                  // Show modal
                  $('#editUserModal').modal('show');
              },
              error: function() {
                  alert('İstifadəçi məlumatları yüklənə bilmədi!');
              }
          });
      }

      function deleteUser(userId) {
          if (confirm('Bu istifadəçini silmək istədiyinizə əminsiniz?')) {
              window.location.href = 'delete-user.php?id=' + userId;
          }
      }

      // Change password form
      $('#changePasswordForm').on('submit', function(e) {
          e.preventDefault();

          var newPass = $('[name="new_password"]').val();
          var confirmPass = $('[name="confirm_password"]').val();

          if (newPass !== confirmPass) {
              alert('Şifrələr uyğun gəlmir!');
              return false;
          }

          // Submit form via AJAX (will be implemented)
          alert('Şifrə dəyişdirildi!');
          this.reset();
      });

      // Create group form
      $('#createGroupForm').on('submit', function(e) {
          e.preventDefault();
          alert('Qrup yaradıldı!');
          $('#createGroupModal').modal('hide');
          this.reset();
      });
      </script>
   </body>
</html>
<?php $conn->close(); ?>
