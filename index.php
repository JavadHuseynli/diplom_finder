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

$sql = "SELECT d_kafedra, COUNT(d_id) AS total_count FROM Diplom GROUP BY d_kafedra";

// Execute query
$result = $conn->query($sql);

// Initialize variables to store counts for each category
$managementCount = 0;
$economicsCount = 0;
$maliye = 0;
$muhasibat = 0 ;
$belediye  =0;
$humanitar = 0;
$riyaz = 0 ;
$IT = 0 ;
$diller = 0;
// Iterate over the result set
while ($row = $result->fetch_assoc()) {
    if ($row["d_kafedra"] == "Menecment və marketinq") {
        $managementCount = $row["total_count"];
    } elseif ($row["d_kafedra"] == "İqtisadi nəzəriyyə") {
        $economicsCount = $row["total_count"];
    }elseif ($row["d_kafedra"] == "Maliyyə") {
        $maliye = $row["total_count"];
    }
    elseif ($row["d_kafedra"] == "Mühasibat uçotu və audit") {
      $muhasibat = $row["total_count"];
  }
   elseif ($row["d_kafedra"] == "Biznesin təşkili və bələdiyyə idarəetməsi") {
      $belediye = $row["total_count"];
   }elseif ($row["d_kafedra"] == "Humanitar elmlər") {
      $humanitar = $row["total_count"];
   }elseif ($row["d_kafedra"] == "Ali riyaziyyat") {
      $riyaz = $row["total_count"];
   }elseif ($row["d_kafedra"] == "İnformasiya texnologiyaları") {
      $IT = $row["total_count"];
   }elseif ($row["d_kafedra"] == "Dillər") {
      $diller = $row["total_count"];
   }
}

// Set session save path to project directory BEFORE any output
$session_path = __DIR__ . '/sessions';
if (!file_exists($session_path)) {
    mkdir($session_path, 0777, true);
}
session_save_path($session_path);

// Start the session (if not already started)
session_start();

// Try auto-login if not logged in
if (!isset($_SESSION['istifadeci'])) {
   require_once __DIR__ . '/includes/auto-login.php';
}

if (!isset($_SESSION['istifadeci'])) {
   // Redirect to the login page or any other page as needed
   header("Location: sing-in.html");
   exit();
 }

// Include permissions
require_once __DIR__ . '/includes/permissions.php';

// Get current user permissions
$current_user_id = getCurrentUserId($conn);
$can_write = canWrite($conn, $current_user_id);
$can_edit = canEdit($conn, $current_user_id);
$can_delete = canDelete($conn, $current_user_id);

// Close the database connection

?><?php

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
      <!-- Full calendar -->
      <link href='fullcalendar/core/main.css' rel='stylesheet' />
      <link href='fullcalendar/daygrid/main.css' rel='stylesheet' />
      <link href='fullcalendar/timegrid/main.css' rel='stylesheet' />
      <link href='fullcalendar/list/main.css' rel='stylesheet' />

      <link rel="stylesheet" href="css/flatpickr.min.css">

   </head>
   <body>
      <!-- loader Start -->
      <div id="loading">
         <div id="loading-center">
         </div>
      </div>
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
                     <li class="active">
                        <a href="#dashboard" class="iq-waves-effect" data-toggle="collapse" aria-expanded="true"><span class="ripple rippleEffect"></span><i class="las la-home iq-arrow-left"></i><span>Ana səhifə</span></a>
                        
                     </li>
                                       
                     <?php if ($can_write): ?>
                     <li>
                        <a href="#userinfo" class="iq-waves-effect" data-toggle="collapse" aria-expanded="false"><span class="ripple rippleEffect"></span><i class="las la-user-tie iq-arrow-left"></i><span>Əlavə et</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="userinfo" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" style="">

                           <li><a href="profile-edit.php"><i class="las la-edit"></i>Disertasiya Əlavə et</a></li>

                        </ul>
                     </li>
                     <?php endif; ?>
                     <li>
                        <a href="#tables" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="ri-table-line iq-arrow-left"></i><span>Axtarış</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="tables" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                           <li><a href="tables-basic.php"><i class="ri-table-line"></i>Disertasiya işini axtar</a></li>
                           <!-- <li><a href="data-table.html"><i class="ri-database-line"></i>Data Table</a></li>
                           <li><a href="table-editable.html"><i class="ri-refund-line"></i>Editable Table</a></li> -->
                        </ul>
                     </li>
                    
                     <li>
                        <a href="#profile" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="ri-user-settings-line iq-arrow-left"></i><span>Profil</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="profile" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                           <li><a href="user-management.php"><i class="ri-settings-3-line"></i>İstifadəçi İdarəetməsi</a></li>
                           <li><a href="api-config.php"><i class="ri-key-2-line"></i>API Konfiqurasiyası</a></li>
                        </ul>
                     </li>
                     <!-- <li>
                        <a href="#ui-elements" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="lab la-elementor iq-arrow-left"></i><span>Tezliklə</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="ui-elements" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                           
                           <li><a href="#"><i class="las la-keyboard"></i>Tezliklə</a></li>
                           
                        </ul>
                     </li> -->
                    
                     <!-- <li>
                        <a href="#wizard-form" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="ri-archive-drawer-line iq-arrow-left"></i><span>Tezliklə</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="wizard-form" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                           <li><a href="#"><i class="ri-clockwise-line"></i>Simple Wizard</a></li>
                           <li><a href="#"><i class="ri-clockwise-2-line"></i>Validate Wizard</a></li>
                           <li><a href="#"><i class="ri-anticlockwise-line"></i>Vertical Wizard</a></li>
                        </ul>
                     </li> -->
                    
                     <!-- <li>
                        <a href="#charts" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="ri-pie-chart-box-line iq-arrow-left"></i><span>Tezliklə</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="charts" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                          
                           <li><a href="#"><i class="ri-folder-chart-2-line"></i>Tezliklə</a></li>
                        </ul>
                     </li>
                      -->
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
                        <img src="images/bbu.jpeg" class="img-fluid rounded" alt="">
                        <span>DIAS</span>
                        </a>
                     </div>
                  </div>
                  <div class="iq-search-bar">
                     <form action="#" class="searchbox">
                        <input type="text" class="text search-input" placeholder="Type here to search...">
                        <a class="search-link" href="#"><i class="ri-search-line"></i></a>
                     </form>
                  </div>
                  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"  aria-label="Toggle navigation">
                  <i class="ri-menu-3-line"></i>
                  </button>
                  <div class="collapse navbar-collapse" id="navbarSupportedContent">
                     <ul class="navbar-nav ml-auto navbar-list">
                        
                      
                        <li class="nav-item nav-icon search-toggle iq-waves-effect dropdown">
                           <a>
                          
                           </a>
                           
                        </li>
                     </ul>
                  </div>
                  <ul class="navbar-list">
                     <li class="line-height">
                        <a href="#" class="search-toggle iq-waves-effect d-flex align-items-center">
                           <img src="images/bbu.jpeg" class="img-fluid rounded mr-3" alt="user">
                           <div class="caption">
                              <h6 class="mb-0 line-height"><?php 
                               if (isset($_SESSION['istifadeci'])) {
                                 echo $_SESSION['istifadeci'];
                              
                              ?></h6>
                              <p class="mb-0"></p>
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
                  <div class="col-sm-6 col-md-6 col-lg-3">
                     <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                        <div class="iq-card-body iq-box-relative">
                           <div class="iq-box-absolute icon iq-icon-box rounded-circle iq-bg-primary">
                              <i class="ri-pantone-line"></i>
                           </div>
                           <p class="text-secondary">Menecment və marketinq </p>
                           <div class="d-flex align-items-center justify-content-between">
                              <h4><b><?php
                            echo "Cəmi: " . $managementCount . " iş";
                            ?></b></h4>
                              
                              <!-- <span class="text-primary"><b> +14% <i class="ri-arrow-up-fill"></i></b></span> -->
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-sm-6 col-md-6 col-lg-3">
                     <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                        <div class="iq-card-body iq-box-relative">
                           <div class="iq-box-absolute icon iq-icon-box rounded-circle iq-bg-danger">
                              <i class="ri-pie-chart-2-line"></i>
                           </div>
                           <p class="text-secondary">Mühasibat uçotu və audit </p>
                           <div class="d-flex align-items-center justify-content-between">
                              <h4><b><?php
                          
                          echo "Cəmi: ". $muhasibat. " iş";
                            ?> </b></h4>
                             
                              <!-- <span class="text-danger"><b> -6% <i class="ri-arrow-down-fill"></i></b></span> -->
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-sm-6 col-md-6 col-lg-3">
                     <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                        <div class="iq-card-body iq-box-relative">
                           <div class="iq-box-absolute icon iq-icon-box rounded-circle iq-bg-primary">
                              <i class="ri-pie-chart-2-line"></i>
                           </div>
                           <p class="text-secondary">Maliyyə </p>
                           <div class="d-flex align-items-center justify-content-between">
                              <h4><b><?php
                          
                          echo "Cəmi: ". $maliye. " iş";
                            ?></b></h4>
                            
                              <!-- <span class="text-success"><b> +0.36% <i class="ri-arrow-up-fill"></i></b></span> -->
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-sm-6 col-md-6 col-lg-3">
                     <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                        <div class="iq-card-body iq-box-relative">
                           <div class="iq-box-absolute icon iq-icon-box rounded-circle iq-bg-success">
                              <i class="ri-pantone-line"></i>
                           </div>
                           <p class="text-secondary">İqtisadi nəzəriyyə </p>
                           <div class="d-flex align-items-center justify-content-between">
                              <h4><b><?php
                          
                          echo "Cəmi: ". $economicsCount. " iş";
                            ?></b></h4>
                              <!-- <div id="iq-chart-box4"></div>
                              <span class="text-warning"><b> +0.45% <i class="ri-arrow-up-fill"></i></b></span> -->
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-sm-6 col-md-6 col-lg-3">
                     <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                        <div class="iq-card-body iq-box-relative">
                           <div class="iq-box-absolute icon iq-icon-box rounded-circle iq-bg-warning">
                              <i class="ri-pie-chart-2-line"></i>
                           </div>
                           <p class="text-secondary">Biznesin təşkili və bələdiyyə idarəetməsi  </p>
                           <div class="d-flex align-items-center justify-content-between">
                              <h4><b><?php
                          
                          echo "Cəmi: ". $belediye. " iş";
                            ?></b></h4>
                              <!-- <div id="iq-chart-box4"></div>
                              <span class="text-warning"><b> +0.45% <i class="ri-arrow-up-fill"></i></b></span> -->
                           </div>
                        </div>
                     </div>
                  </div>
                                   
                  <div class="col-sm-6 col-md-6 col-lg-3">
                     <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                        <div class="iq-card-body iq-box-relative">
                           <div class="iq-box-absolute icon iq-icon-box rounded-circle iq-bg-primary">
                              <i class="ri-focus-2-line"></i>
                           </div>
                           <p class="text-secondary">Humanitar elmlər</p>
                           <div class="d-flex align-items-center justify-content-between">
                              <h4><b><?php
                            echo "Cəmi: " . $humanitar . " iş";
                            ?></b></h4>
                              
                              <!-- <span class="text-primary"><b> +14% <i class="ri-arrow-up-fill"></i></b></span> -->
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-sm-6 col-md-6 col-lg-3">
                     <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                        <div class="iq-card-body iq-box-relative">
                           <div class="iq-box-absolute icon iq-icon-box rounded-circle iq-bg-danger">
                              <i class="ri-pantone-line"></i>
                           </div>
                           <p class="text-secondary">Ali riyaziyyat </p>
                           <div class="d-flex align-items-center justify-content-between">
                              <h4><b><?php
                          
                          echo "Cəmi: ". $riyaz. " iş";
                            ?> </b></h4>
                             
                              <!-- <span class="text-danger"><b> -6% <i class="ri-arrow-down-fill"></i></b></span> -->
                           </div>
                        </div>
                     </div>
                  </div>
                  
                  <div class="col-sm-6 col-md-6 col-lg-3">
                     <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                        <div class="iq-card-body iq-box-relative">
                           <div class="iq-box-absolute icon iq-icon-box rounded-circle iq-bg-primary">
                              <i class="ri-database-2-line"></i>
                           </div>
                           <p class="text-secondary">İnformasiya texnologiyaları  </p>
                           <div class="d-flex align-items-center justify-content-between">
                              <h4><b><?php
                          
                          echo "Cəmi: ". $IT. " iş";
                            ?></b></h4>
                              <!-- <div id="iq-chart-box4"></div>
                              <span class="text-warning"><b> +0.45% <i class="ri-arrow-up-fill"></i></b></span> -->
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-sm-6 col-md-6 col-lg-3">
                     <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                        <div class="iq-card-body iq-box-relative">
                           <div class="iq-box-absolute icon iq-icon-box rounded-circle iq-bg-danger">
                           <i class="ri-pantone-line"></i>
                           </div>
                           <p class="text-secondary">Dillər     </p>
                           <div class="d-flex align-items-center justify-content-between">
                              <h4><b><?php
                          
                          echo "Cəmi: ". $diller. " iş";
                            ?></b></h4>
                              <!-- <div id="iq-chart-box4"></div>
                              <span class="text-warning"><b> +0.45% <i class="ri-arrow-up-fill"></i></b></span> -->
                           </div>
                        </div>
                     </div>
                  </div>
                </div>
                
                  <!-- <div class="col-lg-4">
                     <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                        <div class="iq-card-body">
                           <div class="d-flex align-items-center mt-3">
                              <div class="icon iq-icon-box rounded iq-bg-danger mr-3">
                                 <i class="ri-shopping-bag-line"></i>
                              </div>
                              <div class="iq-details col-sm-9 p-0">
                                 <div class="d-flex align-items-center justify-content-between">
                                    <span class="title text-dark">Dailly expenses</span>
                                    <div class="percentage"><b><span>$</span> 620 </b></div>
                                 </div>
                                 <div class="iq-progress-bar-linear d-inline-block w-100">
                                    <div class="iq-progress-bar">
                                       <span class="bg-danger" data-percent="67"></span>
                                    </div>
                                 </div>
                                 <div class="d-flex align-items-center justify-content-between">
                                    <span class="">45 Transaction</span>
                                    <div class="percentage">67<span>%</span></div>
                                 </div>
                              </div>
                           </div>
                           <hr class="mt-4 mb-4">
                           <div class="d-flex align-items-center">
                              <div class="icon iq-icon-box rounded iq-bg-warning mr-3">
                                 <i class="ri-home-8-line"></i>
                              </div>
                              <div class="iq-details col-sm-9 p-0">
                                 <div class="d-flex align-items-center justify-content-between">
                                    <span class="title text-dark">House, bills</span>
                                    <div class="percentage"><b><span>$</span> 230 </b></div>
                                 </div>
                                 <div class="iq-progress-bar-linear d-inline-block w-100">
                                    <div class="iq-progress-bar">
                                       <span class="bg-warning" data-percent="32"></span>
                                    </div>
                                 </div>
                                 <div class="d-flex align-items-center justify-content-between">
                                    <span class="">38 Transaction</span>
                                    <div class="percentage">32<span>%</span></div>
                                 </div>
                              </div>
                           </div>
                           <hr class="mt-4 mb-4">
                           <div class="d-flex align-items-center">
                              <div class="icon iq-icon-box rounded iq-bg-success mr-3">
                                 <i class="ri-camera-lens-line"></i>
                              </div>
                              <div class="iq-details col-sm-9 p-0">
                                 <div class="d-flex align-items-center justify-content-between">
                                    <span class="title text-dark">Children</span>
                                    <div class="percentage float-right"><b><span>$</span> 120 </b></div>
                                 </div>
                                 <div class="iq-progress-bar-linear d-inline-block w-100">
                                    <div class="iq-progress-bar">
                                       <span class="bg-success" data-percent="20"></span>
                                    </div>
                                 </div>
                                 <div class="d-flex align-items-center justify-content-between">
                                    <span class="">9 Transaction</span>
                                    <div class="percentage float-right">20<span>%</span></div>
                                 </div>
                              </div>
                           </div>
                           <hr class="mt-4 mb-4">
                           <div class="d-flex align-items-center">
                              <div class="icon iq-icon-box rounded iq-bg-primary mr-3">
                                 <i class="ri-hospital-line"></i>
                              </div>
                              <div class="iq-details col-sm-9 p-0">
                                 <div class="d-flex align-items-center justify-content-between">
                                    <span class="title text-dark">Health</span>
                                    <div class="percentage float-right"><b><span>$</span> 80 </b></div>
                                 </div>
                                 <div class="iq-progress-bar-linear d-inline-block w-100">
                                    <div class="iq-progress-bar">
                                       <span class="bg-primary" data-percent="30"></span>
                                    </div>
                                 </div>
                                 <div class="d-flex align-items-center justify-content-between">
                                    <span class="">18 Transaction</span>
                                    <div class="percentage">30<span>%</span></div>
                                 </div>
                              </div>
                           </div>
                           <hr class="mt-4 mb-4">
                           <div class="d-flex align-items-center">
                              <div class="icon iq-icon-box rounded iq-bg-info mr-3">
                                 <i class="ri-bank-line"></i>
                              </div>
                              <div class="iq-details col-sm-9 p-0">
                                 <div class="d-flex align-items-center justify-content-between">
                                    <span class="title text-dark">Banking</span>
                                    <div class="percentage float-right"><b><span>$</span> 110 </b></div>
                                 </div>
                                 <div class="iq-progress-bar-linear d-inline-block w-100">
                                    <div class="iq-progress-bar">
                                       <span class="bg-info" data-percent="60"></span>
                                    </div>
                                 </div>
                                 <div class="d-flex align-items-center justify-content-between">
                                    <span class="">50 Transaction</span>
                                    <div class="percentage">60<span>%</span></div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div> -->
               </div>
            </div>
         </div>
      </div>
      <!-- Wrapper END -->

      <!-- Theme Toggle Button -->
      <button class="theme-toggle" id="themeToggle" onclick="toggleTheme()">
         <i class="ri-moon-line" id="themeIcon"></i>
      </button>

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
      <!-- Raphael-min JavaScript -->
      <script src="js/raphael-min.js"></script>
      <!-- Morris JavaScript -->
      <script src="js/morris.js"></script>
      <!-- Morris min JavaScript -->
      <script src="js/morris.min.js"></script>
      <!-- Flatpicker Js -->
      <script src="js/flatpickr.js"></script>
      <!-- Style Customizer -->
      <script src="js/style-customizer.js"></script>
      <!-- Chart Custom JavaScript -->
      <script src="js/chart-custom.js"></script>
      <!-- Custom JavaScript -->
      <script src="js/custom.js"></script>
      <!-- Theme Toggle Script -->
      <script src="js/theme-toggle.js"></script>
   </body>
</html>
<?php $conn->close();?>