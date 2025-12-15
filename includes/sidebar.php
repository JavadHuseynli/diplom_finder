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
            <li class="active">
               <a href="index.php" class="iq-waves-effect"><span class="ripple rippleEffect"></span><i class="las la-home iq-arrow-left"></i><span>Ana səhifə</span></a>
            </li>

            <?php if (isset($can_write) && $can_write): ?>
            <li>
               <a href="#userinfo" class="iq-waves-effect" data-toggle="collapse" aria-expanded="false"><span class="ripple rippleEffect"></span><i class="las la-user-tie iq-arrow-left"></i><span>Əlavə et</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
               <ul id="userinfo" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                  <li><a href="profile-edit.php"><i class="las la-edit"></i>Disertasiya Əlavə et</a></li>
               </ul>
            </li>
            <?php endif; ?>

            <li>
               <a href="#tables" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="ri-table-line iq-arrow-left"></i><span>Axtarış</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
               <ul id="tables" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                  <li><a href="tables-basic.php"><i class="ri-table-line"></i>Disertasiya işini axtar</a></li>
               </ul>
            </li>

            <li>
               <a href="plagiarism-ai.php" class="iq-waves-effect"><i class="ri-robot-line iq-arrow-left"></i><span>AI Plagiat Yoxlama</span></a>
            </li>

            <?php if (isset($can_edit) && $can_edit): ?>
            <li>
               <a href="#profile" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="ri-user-settings-line iq-arrow-left"></i><span>Profil</span><i class="ri-arrow-right-s-line iq-arrow-right"></i></a>
               <ul id="profile" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                  <li><a href="user-management.php"><i class="ri-settings-3-line"></i>İstifadəçi İdarəetməsi</a></li>
                  <li><a href="api-config.php"><i class="ri-key-2-line"></i>API Konfiqurasiyası</a></li>
               </ul>
            </li>
            <?php endif; ?>
         </ul>
      </nav>
      <div class="p-3"></div>
   </div>
</div>
