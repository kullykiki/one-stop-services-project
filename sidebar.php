<!-- Main Sidebar Container -->



  <aside class="main-sidebar sidebar-dark-gray elevation-4" >
    <!-- Brand Logo -->
    <!-- <a href="" class="brand-link bg-gray">
      <img src="../assets/img/img1.png"
           alt="AdminLTE Logo"
           class="brand-image img-circle elevation-3"
           style="opacity: .8">
      <span class="brand-text font-weight-light"></span>
    </a> -->


    <a href="" class="brand-link" style="background: rgba(86, 86, 236, 0.95) !important;">
      <img src="img1.png"
           alt="AdminLTE Logo"
           class="brand-image"
          >
      <span class="brand-text font-weight-light">ระบบบริหารจัดการสิทธิ</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        
        
      </div>



        <!-- Sidebar Menu -->
      <nav class="mt-2">
        <!-- nav-compact -->
        <ul class="nav nav-pills nav-sidebar nav-child-indent flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-header">เมนู Report</li>

         <li class="nav-item">
            <a href="index.php" class="nav-link <?php if($menu=="index"){echo "active";} ?> ">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>Report จำนวนสิทธิ ทั้งหมด</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="index2.php" class="nav-link <?php if($menu=="index2"){echo "active";} ?> ">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>Report จำนวนสิทธิ ตามสำนัก</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="index8.php" class="nav-link <?php if($menu=="index8"){echo "active";} ?> ">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>Report จำนวนสิทธิ Linkage</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="index4.php" class="nav-link <?php if($menu=="index4"){echo "active";} ?> ">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>Report จำนวนสิทธิ e-GP</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="index6.php" class="nav-link <?php if($menu=="index6"){echo "active";} ?> ">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>Report จำนวนสิทธิ GFMIS</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="index5.php" class="nav-link <?php if($menu=="index5"){echo "active";} ?> ">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>Report จำนวนสิทธิ e-LAAS</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="index3.php" class="nav-link <?php if($menu=="index3"){echo "active";} ?> ">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>Report จำนวนสิทธิ ACL</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="index7.php" class="nav-link <?php if($menu=="index7"){echo "active";} ?> ">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>Report จำนวนสิทธิ MIS</p>
            </a>
          </li>
          <!--
            <li class="nav-item">
              <a href="member.php" class="nav-link <?php if($menu=="member"){echo "active";} ?> ">
                <i class="nav-icon fa fa-users"></i>
                <p>ค้นหาสิทธิ </p>
              </a>
            </li>
          -->


        </ul>
        <hr>
        <!--   
        <ul class="nav nav-pills nav-sidebar nav-child-indent flex-column" data-widget="treeview" role="menu" data-accordion="false">
           Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library 
          <li class="nav-header">เปลี่ยนสิทธิ e-GP</li>

          <li class="nav-item">
            <a href="list_egp_p.php" class="nav-link <?php if($menu=="list_egp_p"){echo "active";} ?> ">
              <i class="nav-icon fas fa-people-arrows"></i>
              <p>รายการผู้มีสิทธิ e-GP</p>
            </a>
          </li>


          <li class="nav-item">
            <a href="list_egp_c.php" class="nav-link <?php if($menu=="list_egp_c"){echo "active";} ?> ">
              <i class="nav-icon fas fa-user-friends"></i>
              <p>รายการผู้เปลี่ยนสิทธิ e-GP</p>
            </a>
          </li>

        </ul>
        -->
     
        <hr>

       
      </nav>
      <!-- /.sidebar-menu -->
      
        <!-- Hamster Animation -->
        
        <?php include("hamster.html"); ?>
        
        <!-- End Hamster Animation -->
    </div>
    
    <!-- /.sidebar -->
  </aside>
  