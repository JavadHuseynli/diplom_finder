<?php
// Enable error reporting for debugging purposes
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set session save path to project directory
$session_path = __DIR__ . '/sessions';
if (!file_exists($session_path)) {
    mkdir($session_path, 0777, true);
}
session_save_path($session_path);

// Start the session (if not already started)
session_start();

if (!isset($_SESSION['istifadeci'])) {
   // Redirect to the login page or any other page as needed
   header("Location: sing-in.html");
   exit();
 }

// Database connection for permission check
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
$can_write = canWrite($conn, $current_user_id);

// Check if user has write permission
if (!$can_write) {
    echo "<script>alert('Bu səhifəyə giriş icazəniz yoxdur!'); window.location.href = 'index.php';</script>";
    exit();
}

$conn->close();
 

// Logout logic
if (isset($_GET['logout'])) {
  // Unset all session variables (replace 'user_id' and 'istifadeci' with your actual session variable names)
  unset($_SESSION['user_id']);
  unset($_SESSION['istifadeci']);

  // Destroy the session data
  session_destroy();

  // Redirect to the login page or any other page you want (replace 'login.php' with your actual login page path)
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
      <title> DIAS</title>
      <link rel="shortcut icon" href="images/bbu.ico" />
      <!-- Favicon -->
      <!-- <link rel="shortcut icon" href="images/favicon.ico" /> -->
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
   </head>
   <body class="sidebar-main-active right-column-fixed">
      <!-- loader Start -->
      <div id="">
         <div id="">
         </div>
      </div>
      <!-- loader END -->
      <!-- Wrapper Start -->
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
            <!-- //menu -->
            <div id="sidebar-scrollbar">
               <nav class="iq-sidebar-menu">
                  <ul id="iq-sidebar-toggle" class="iq-menu">
                     <li >
                        <a href="index.php" class="iq-waves-effect"  aria-expanded="false"><span class="ripple rippleEffect"></span><i class="las la-home iq-arrow-left"></i><span>Ana səhifə</span></a>
                        
                     </li>
                                       
                     <li class="active">
                        <a href="#userinfo" class="iq-waves-effect" data-toggle="collapse" aria-expanded="true"><span class="ripple rippleEffect"></span><i class="las la-user-tie iq-arrow-left"></i><span>Əlavə et</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="userinfo" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" style="">
                           
                           <li><a href="profile-edit.php"><i class="las la-edit"></i>Disertasiya İşləri</a></li>
                           
                        </ul>
                     </li>
                     <li>
                        <a href="#tables" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="ri-table-line iq-arrow-left"></i><span>Axtarış</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="tables" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                           <li><a href="tables-basic.php"><i class="ri-table-line"></i>Disertasiya işin axtar</a></li>
                              <!-- <li><a href="#"><i class="ri-database-line"></i>Data Table</a></li>
                              <li><a href="#"><i class="ri-refund-line"></i>Editable Table</a></li> -->
                        </ul>
                     </li>
                     <li>
                        <a href="#profile" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="ri-user-settings-line iq-arrow-left"></i><span>Profil</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
                        <ul id="profile" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                           <li><a href="user-management.php"><i class='ri-settings-3-line'></i>İstifadəçi İdarəetməsi</a></li>
                           <li><a href="api-config.php"><i class='ri-key-2-line'></i>API Konfiqurasiyası</a></li>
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
                        <img src="images/bbu.jpeg" class="img-fluid rounded" alt="">
                        <span>DİAS</span>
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
                        
                        <li class="nav-item nav-icon">
                           <a ></a>
                        </li>
                       
                     </ul>
                  </div>
                  <ul class="navbar-list">
                     <li class="line-height">
                        <a href="#" class="search-toggle iq-waves-effect d-flex align-items-center">
                           <img src="images/bbu.jpeg" class="img-fluid rounded mr-3" alt="user">
                           <div class="caption">
                              <h6 class="mb-0 line-height">
                                 <?php 
                               if (isset($_SESSION['istifadeci'])) {
                                 echo $_SESSION['istifadeci'];
                              }
                              ?>
                              </h6>
                              <p class="mb-0">Manager</p>
                           </div>
                        </a>
                        <div class="iq-sub-dropdown iq-user-dropdown">
                           <div class="iq-card shadow-none m-0">
                              <div class="iq-card-body p-0 ">
                                 <div class="bg-primary p-3">
                                    <h5 class="mb-0 text-white line-height">Hello Admin</h5>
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
                  <div class="col-lg-12">
                     <div class="iq-card">
                        <div class="iq-card-body p-0">
                           <div class="iq-edit-list">
                              <ul class="iq-edit-profile d-flex nav nav-pills">
                              <li class="col-md-3 p-0">
                                    <a class="nav-link active" data-toggle="pill" href="#chang-pwd">
                                  Disertasiya İşləri Yüklə
                                    </a>
                                 </li>
                                 <!-- <li class="col-md-3 p-0">
                                    <a class="nav-link " data-toggle="pill" href="#personal-information">
                                    Kafedra 
                                    </a>
                                 </li> -->
                                 
                                 <!-- <li class="col-md-3 p-0">
                                    <a class="nav-link" data-toggle="pill" href="#emailandsms">
                                   Bildirişlər
                                    </a>
                                 </li>
                                 <li class="col-md-3 p-0">
                                    <a class="nav-link" data-toggle="pill" href="#manage-contact">
                                    Dəyişikliklər
                                    </a>
                                 </li> -->
                              </ul>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-12">
                     <div class="iq-edit-list-data">
                        <div class="tab-content">
                           <div class="tab-pane fade  " id="personal-information" role="tabpanel">
                              <div class="iq-card">
                                 <div class="iq-card-header d-flex justify-content-between">
                                    <div class="iq-header-title">
                                       <h4 class="card-title">Personal Information</h4>
                                    </div>
                                 </div>
                                 <div class="iq-card-body">
                                    <form >
                                       <div class="form-group row align-items-center">
                                          <div class="col-md-12">
                                             <div class="profile-img-edit">
                                                <img class="profile-pic" src="images/bbu.jpeg" alt="profile-pic">
                                                <div class="p-image">
                                                   <i class="ri-pencil-line upload-button"></i>
                                                   <input class="file-upload" type="file" accept="image/*"/>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <div class=" row align-items-center">
                                          <div class="form-group col-sm-6">
                                             <label for="fname">First Name:</label>
                                             <input type="text" class="form-control " id="fname" value="Barry" disabled>
                                          </div>
                                          <div class="form-group col-sm-6">
                                             <label for="lname">Last Name:</label>
                                             <input type="text" class="form-control" id="lname" value="Tech" disabled>
                                          </div>
                                          <div class="form-group col-sm-6">
                                             <label for="uname">User Name:</label>
                                             <input type="text" class="form-control" id="uname" value="Barry@01" disabled>
                                          </div>
                                          <div class="form-group col-sm-6">
                                             <label for="cname">City:</label>
                                             <input type="text" class="form-control" id="cname" value="Atlanta" disabled>
                                          </div>
                                          <div class="form-group col-sm-6">
                                             <label class="d-block">Gender:</label>
                                             <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadio6" name="customRadio1" class="custom-control-input" checked="" disabled>
                                                <label class="custom-control-label" for="customRadio6" disabled> Male </label>
                                             </div>
                                             <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadio7" name="customRadio1" class="custom-control-input" disabled>
                                                <label class="custom-control-label" for="customRadio7" disabled> Female </label>
                                             </div>
                                          </div>
                                          <div class="form-group col-sm-6">
                                             <label for="dob">Date Of Birth:</label>
                                             <input  class="form-control" id="dob" value="1984-01-24" disabled>
                                          </div>
                                          <div class="form-group col-sm-6">
                                             <label>Marital Status:</label>
                                             <select class="form-control" id="exampleFormControlSelect1" disabled>
                                                <option selected="">Single</option>
                                                <option>Married</option>
                                                <option>Widowed</option>
                                                <option>Divorced</option>
                                                <option>Separated </option>
                                             </select>
                                          </div>
                                          <div class="form-group col-sm-6">
                                             <label>Age:</label>
                                             <select class="form-control" id="exampleFormControlSelect2" disabled>
                                                <option>12-18</option>
                                                <option>19-32</option>
                                                <option selected="">33-45</option>
                                                <option>46-62</option>
                                                <option>63 > </option>
                                             </select>
                                          </div>
                                          <div class="form-group col-sm-6">
                                             <label>Country:</label>
                                             <select class="form-control" id="exampleFormControlSelect3" disabled>
                                                <option>Caneda</option>
                                                <option>Noida</option>
                                                <option selected="">USA</option>
                                                <option>India</option>
                                                <option>Africa</option>
                                             </select>
                                          </div>
                                          <div class="form-group col-sm-6">
                                             <label>State:</label>
                                             <select class="form-control" id="exampleFormControlSelect4" disabled>
                                                <option>California</option>
                                                <option>Florida</option>
                                                <option selected="">Georgia</option>
                                                <option>Connecticut</option>
                                                <option>Louisiana</option>
                                             </select>
                                          </div>
                                          <div class="form-group col-sm-12" disabled>
                                             <label>Address:</label>
                                             <textarea class="form-control" name="address" rows="5" style="line-height: 22px;">
                                             37 Cardinal Lane
                                             Petersburg, VA 23803
                                             United States of America
                                             Zip Code: 85001
                                             </textarea>
                                          </div>
                                       </div>
                                       <button type="submit" class="btn btn-primary mr-2" disabled>Submit</button>
                                       <button type="reset" class="btn iq-bg-danger" disabled>Cancel</button>
                                    </form>
                                 </div>
                              </div>
                           </div>
                           <div class="tab-pane fade active show" id="chang-pwd" role="tabpanel">
                              <div class="iq-card">
                                 <div class="iq-card-header d-flex justify-content-between">
                                    <div class="iq-header-title">
                                       <h4 class="card-title">Disertasiya işləri</h4>
                                    </div>
                                 </div>
                                 <div class="iq-card-body">
                                    <form action="upload.php" method="post" enctype="multipart/form-data">
                                       <div class="form-group col-sm-6">
                                             <label >Disertasiya işin adı:</label>
                                             <input type="text" class="form-control" name="d_is" placeholder=" Azərbaycanın ikşaf tarixi." value="">
                                         
                                          </div>
                                       <div class="form-group col-sm-6">
                                          <label for="cpass">İşin verilmə Tarixi:</label>
                                          <select name="d_tarix" class="form-control" id="exampleFormControlSelect1">
                                                <option selected="">Seçimin et</option>
                                                <option value="2029/2030">2029 / 2030</option>
                                                <option value="2028/2029">2028 / 2029</option>
                                                <option value="2027/2028">2027 / 2028</option>
                                                <option value="2026/2027">2026 / 2027</option>
                                                <option value="2025/2026">2025 / 2026</option>
                                                <option value="2024/2025">2024 / 2025</option>
                                                <option value="2023/2024">2023 / 2024</option>
                                                <option value="2022/2023">2022 / 2023</option>
                                                <option value="2021/2022">2021 / 2022</option>
                                                <option value="2020/2021">2020 / 2021</option>
                                                <option value="2019/2020">2019 / 2020</option>
                                                <option value="2018/2019">2018 / 2019</option>
                                                <option value="2017/2018">2017 / 2018</option>
                                                <option value="2016/2017">2016 / 2017</option>
                                                <option value="2015/2016">2015 / 2016</option>
                                                <option value="2014/2015">2014 / 2015</option>
                                                <option value="2013/2014">2013 / 2014</option>
  
                                             </select>
                                                                                 </div>
                                       <div class="form-group col-sm-6">
                                          <label for="npass">Disertasiya işin müəllifi:</label>
                                          <input type="text" class="form-control" placeholder='Rahim Abbasov' name="d_muellif" id="npass" value="">
                                       </div>
                                       <div class="form-group col-sm-6">
                                          <label for="vpass">Təhsil növü:</label>
                                         
                                          <select name="d_is_nov" class="form-control" id="exampleFormControlSelect1">
                                                <option selected="">Seçimin et</option>
                                           
                                                <option value="Magistr">Magistr</option>
                                                <option value="Doktorant">Doktorant</option>
                                                <option value="Diger">Digər. </option>
                                             </select>
                                       </div>
                                       <div class="form-group col-sm-6">
                                          <label for="vpass">Kafedra:</label>
                                         
                                          <select name="d_kafedra" class="form-control" id="exampleFormControlSelect1">
                                          <option selected>Kafedra seçin</option>
                                    <option value="Mühasibat uçotu və audit">  Mühasibat uçotu və audit   kafedrası</option>
                                    <option value="Menecment və marketinq">  Menecment və marketinq   kafedrası</option>
                                    <option value="Maliyyə">  Maliyyə   kafedrası</option>
                                    <option value="İqtisadi nəzəriyyə">  İqtisadi nəzəriyyə   kafedrası</option>
                                    <option value="Biznesin təşkili və bələdiyyə idarəetməsi">  Biznesin təşkili və bələdiyyə idarəetməsi   kafedrası</option>
                                    <option value="Humanitar elmlər">  Humanitar elmlər   kafedrası</option>
                                    <option value="Ali riyaziyyat">  Ali riyaziyyat   kafedrası</option>
                                    <option value="İnformasiya texnologiyaları">  İnformasiya texnologiyaları   kafedrası</option>
                                    <option value="  Dillər  ">  Dillər   kafedrası</option>
                                    
                                             </select>
                                       </div>
                                       <div class="form-group col-sm-6">
                                          <label for="vpass">Disertasiya işin faylı:</label>
                                          <input type="file" class="custom-file" name="d_file" accept=".doc, .docx" id="customFile">
                                       </div>
                                       <div class="form-group col-sm-6">
                                       <button type="submit" class="btn btn-primary mr-2" name="save">Yaddaşa ver</button>
                                       <button type="submit" class="btn iq-bg-danger" name="cancel">İmtina et</button></div>
                                    </form>
                                 </div>
                              </div>
                           </div>
                           <div class="tab-pane fade" id="emailandsms" role="tabpanel">
                              <div class="iq-card">
                                 <div class="iq-card-header d-flex justify-content-between">
                                    <div class="iq-header-title">
                                       <h4 class="card-title">Email and SMS</h4>
                                    </div>
                                 </div>
                                 <div class="iq-card-body">
                                    <form>
                                       <div class="form-group row align-items-center">
                                          <label class="col-md-3" for="emailnotification">Email Notification:</label>
                                          <div class="col-md-9 custom-control custom-switch">
                                             <input type="checkbox" class="custom-control-input" id="emailnotification" checked="">
                                             <label class="custom-control-label" for="emailnotification"></label>
                                          </div>
                                       </div>
                                       <div class="form-group row align-items-center">
                                          <label class="col-md-3" for="smsnotification">SMS Notification:</label>
                                          <div class="col-md-9 custom-control custom-switch">
                                             <input type="checkbox" class="custom-control-input" id="smsnotification" checked="">
                                             <label class="custom-control-label" for="smsnotification"></label>
                                          </div>
                                       </div>
                                       <div class="form-group row align-items-center">
                                          <label class="col-md-3" for="npass">When To Email</label>
                                          <div class="col-md-9">
                                             <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="email01">
                                                <label class="custom-control-label" for="email01">You have new notifications.</label>
                                             </div>
                                             <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="email02">
                                                <label class="custom-control-label" for="email02">You're sent a direct message</label>
                                             </div>
                                             <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="email03" checked="">
                                                <label class="custom-control-label" for="email03">Someone adds you as a connection</label>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="form-group row align-items-center">
                                          <label class="col-md-3" for="npass">When To Escalate Emails</label>
                                          <div class="col-md-9">
                                             <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="email04">
                                                <label class="custom-control-label" for="email04"> Upon new order.</label>
                                             </div>
                                             <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="email05">
                                                <label class="custom-control-label" for="email05"> New membership approval</label>
                                             </div>
                                             <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="email06" checked="">
                                                <label class="custom-control-label" for="email06"> Member registration</label>
                                             </div>
                                          </div>
                                       </div>
                                       <button type="submit" class="btn btn-primary mr-2">Submit</button>
                                       <button type="reset" class="btn iq-bg-danger">Cancel</button>
                                    </form>
                                 </div>
                              </div>
                           </div>
                           <div class="tab-pane fade" id="manage-contact" role="tabpanel">
                              <div class="iq-card">
                                 <div class="iq-card-header d-flex justify-content-between">
                                    <div class="iq-header-title">
                                       <h4 class="card-title">Manage Contact</h4>
                                    </div>
                                 </div>
                                 <div class="iq-card-body">
                                    <form>
                                       <div class="form-group">
                                          <label for="cno">Contact Number:</label>
                                          <input type="text" class="form-control" id="cno" value="001 2536 123 458">
                                       </div>
                                       <div class="form-group">
                                          <label for="email">Email:</label>
                                          <input type="text" class="form-control" id="email" value="Barryjone@demo.com">
                                       </div>
                                       <div class="form-group">
                                          <label for="url">Url:</label>
                                          <input type="text" class="form-control" id="url" value="https://getbootstrap.com">
                                       </div>
                                       <button type="submit" class="btn btn-primary mr-2">Submit</button>
                                       <button type="reset" class="btn iq-bg-danger">Cancel</button>
                                    </form>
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