<!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-gray elevation-4">
    <!-- Brand Logo -->
    <!-- <a href="" class="brand-link bg-gray">
      <img src="../assets/img/img1.png"
           alt="AdminLTE Logo"
           class="brand-image img-circle elevation-3"
           style="opacity: .8">
      <span class="brand-text font-weight-light">FD22 | POS System</span>
    </a> -->


    <a href="" class="brand-link bg-gray">
      <img src="../img1.png"
           alt="AdminLTE Logo"
           class="brand-image"
          >
      <span class="brand-text font-weight-light">ระบบบริหารจัดการสิทธิ</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
           <img src="../mem_img/<?php echo $_SESSION['mem_img'];?>" class="img-circle elevation-2" alt="User Image"> 
        </div>
        <div class="info">
          <a href="##" target="" class="d-block"> <?php echo $_SESSION['mem_name'];?> | Edit Profile</a>
        </div>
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
            <a href="index3.php" class="nav-link <?php if($menu=="index3"){echo "active";} ?> ">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>Report จำนวนสิทธิ ACL</p>
            </a>
          </li>


          <li class="nav-item">
            <a href="index4.php" class="nav-link <?php if($menu=="index4"){echo "active";} ?> ">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>Report จำนวนสิทธิ e-GP</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="index5.php" class="nav-link <?php if($menu=="index5"){echo "active";} ?> ">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>Report จำนวนสิทธิ e-LAAS</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="index6.php" class="nav-link <?php if($menu=="index6"){echo "active";} ?> ">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>Report จำนวนสิทธิ GFMIS</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="index7.php" class="nav-link <?php if($menu=="index7"){echo "active";} ?> ">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>Report จำนวนสิทธิ MIS</p>
            </a>
          </li>
        </ul>
        <hr>

        




        <ul class="nav nav-pills nav-sidebar nav-child-indent flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-header">ตั้งค่าข้อมูลระบบ</li>

          <li class="nav-item">
            <a href="admin.php" class="nav-link <?php if($menu=="admin"){echo "active";} ?> ">
              <i class="nav-icon fas fa-user-cog"></i>
              <p>ผู้ดูแลระบบ </p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="member.php" class="nav-link <?php if($menu=="member"){echo "active";} ?> ">
              <i class="nav-icon fa fa-users"></i>
              <p>ข้อมูลผู้ถือครองสิทธิ </p>
            </a>
          </li>


          <li class="nav-item">
            <a href="status.php" class="nav-link <?php if($menu=="status"){echo "active";} ?> ">
              <i class="nav-icon fa fa-copy"></i>
              <p>Status </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="structure.php" class="nav-link <?php if($menu=="structure"){echo "active";} ?> ">
              <i class="nav-icon fa fa-copy"></i>

              <p>สำนัก/โครงสร้าง </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="personnel.php" class="nav-link <?php if($menu=="personnel"){echo "active";} ?> ">
              <i class="nav-icon fa fa-copy"></i>
              <p>ประเภทบุคลากร </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="type.php" class="nav-link <?php if($menu=="type"){echo "active";} ?> ">
              <i class="nav-icon fa fa-copy"></i>
              <p>ประเภทสิทธิ </p>
            </a>
          </li>




        </ul>
        <hr>


<ul class="nav nav-pills nav-sidebar nav-child-indent flex-column" data-widget="treeview" role="menu" data-accordion="false">

          <li class="nav-item">
            <a href="../logout.php" class="nav-link text-danger">
              <i class="nav-icon fas fa-power-off"></i>
              <p>ออกจากระบบ</p>
            </a>
          </li>
         
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>