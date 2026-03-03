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
    
    <a href="" class="brand-link" style="background: rgba(86, 86, 236, 0.95) !important;">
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
          <a href="edit_profile.php" target="" class="text-primary"> <h6 class="font-weight-bold" id="text-blink"><?php echo $_SESSION['mem_name'];?></h6></a>
        </div>
      </div>



        <!-- Sidebar Menu -->
      <nav class="mt-2">
        <!-- nav-compact -->
        
    <?php if($_SESSION["ref_l_id"]=="1" and $_SESSION['mem_level']=="1"){?> <!-- View ALL -->
      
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
                  
                  <li class="nav-header">การบริหารสิทธิ</li>
                  <li class="nav-item">
                    <a href="member.php" class="nav-link <?php if($menu=="member"){echo "active";} ?> ">
                      <i class="nav-icon fa fa-users"></i>
                      <p>ข้อมูลผู้ถือครองสิทธิ </p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="member_report.php" class="nav-link <?php if($menu=="member_report"){echo "active";} ?> ">
                      <i class="nav-icon fas fa-thin fa-cloud-arrow-down"></i>
                      <p>ส่งออกข้อมูลผู้ถือครองสิทธิ</p>
                    </a>
                  </li>
        </ul>
        <hr>
        
          <ul class="nav nav-pills nav-sidebar nav-child-indent flex-column" data-widget="treeview" role="menu" data-accordion="false">

                  <li class="nav-header">การบริหารสิทธิการยืม</li>

                  <li class="nav-item">
                    <a href="list_member_c.php" class="nav-link <?php if($menu=="list_member_c"){echo "active";} ?> ">
                      <i class="nav-icon fas fa-user-friends"></i>
                      <p>รายการยืมสิทธิการใช้งาน</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="list_member_c_report.php" class="nav-link <?php if($menu=="list_member_c_report"){echo "active";} ?> ">
                      <i class="nav-icon fas fa-thin fa-cloud-arrow-down"></i>
                      <p>ส่งออกข้อมูลรายงานรายการยืม</p>
                    </a>
                  </li>
          </ul>
          <hr>

          <ul class="nav nav-pills nav-sidebar nav-child-indent flex-column" data-widget="treeview" role="menu" data-accordion="false">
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
        <hr>
    <?php } ?>

      <?php if($_SESSION["ref_l_id"]=="2" and $_SESSION['mem_level']=="2"){?> <!-- View e-GP and New GFMIS Thai -->
        <ul class="nav nav-pills nav-sidebar nav-child-indent flex-column" data-widget="treeview" role="menu" data-accordion="false">
                  
                  <li class="nav-header">การบริหารสิทธิ</li>
                  <li class="nav-item">
                    <a href="member.php" class="nav-link <?php if($menu=="member"){echo "active";} ?> ">
                      <i class="nav-icon fa fa-users"></i>
                      <p>ข้อมูลผู้ถือครองสิทธิ </p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="member_report.php" class="nav-link <?php if($menu=="member_report"){echo "active";} ?> ">
                      <i class="nav-icon fas fa-thin fa-cloud-arrow-down"></i>
                      <p>ส่งออกข้อมูลผู้ถือครองสิทธิ</p>
                    </a>
                  </li>
        </ul>
        <hr>
     <?php }elseif($_SESSION["ref_l_id"]=="4" and $_SESSION['mem_level']=="2"){?> <!-- View ACL -->
      <ul class="nav nav-pills nav-sidebar nav-child-indent flex-column" data-widget="treeview" role="menu" data-accordion="false">
                  
                  <li class="nav-header">การบริหารสิทธิ</li>
                  <li class="nav-item">
                    <a href="member.php" class="nav-link <?php if($menu=="member"){echo "active";} ?> ">
                      <i class="nav-icon fa fa-users"></i>
                      <p>ข้อมูลผู้ถือครองสิทธิ </p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="member_report.php" class="nav-link <?php if($menu=="member_report"){echo "active";} ?> ">
                      <i class="nav-icon fas fa-thin fa-cloud-arrow-down"></i>
                      <p>ส่งออกข้อมูลผู้ถือครองสิทธิ</p>
                    </a>
                  </li>
        </ul>
        <hr>
      <?php }elseif($_SESSION["ref_l_id"]=="8" and $_SESSION['mem_level']=="2"){?> <!-- View Sao Linkage -->
        <ul class="nav nav-pills nav-sidebar nav-child-indent flex-column" data-widget="treeview" role="menu" data-accordion="false">
                  
                  <li class="nav-header">การบริหารสิทธิ</li>
                  <li class="nav-item">
                    <a href="member.php" class="nav-link <?php if($menu=="member"){echo "active";} ?> ">
                      <i class="nav-icon fa fa-users"></i>
                      <p>ข้อมูลผู้ถือครองสิทธิ </p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="member_report.php" class="nav-link <?php if($menu=="member_report"){echo "active";} ?> ">
                      <i class="nav-icon fas fa-thin fa-cloud-arrow-down"></i>
                      <p>ส่งออกข้อมูลผู้ถือครองสิทธิ</p>
                    </a>
                  </li>
        </ul>
        <hr>
      <?php }elseif($_SESSION["ref_l_id"]=="9" and $_SESSION['mem_level']=="2"){?> <!-- View New e-LAAS -->
        <ul class="nav nav-pills nav-sidebar nav-child-indent flex-column" data-widget="treeview" role="menu" data-accordion="false">
                  
                  <li class="nav-header">การบริหารสิทธิ</li>
                  <li class="nav-item">
                    <a href="member.php" class="nav-link <?php if($menu=="member"){echo "active";} ?> ">
                      <i class="nav-icon fa fa-users"></i>
                      <p>ข้อมูลผู้ถือครองสิทธิ </p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="member_report.php" class="nav-link <?php if($menu=="member_report"){echo "active";} ?> ">
                      <i class="nav-icon fas fa-thin fa-cloud-arrow-down"></i>
                      <p>ส่งออกข้อมูลผู้ถือครองสิทธิ</p>
                    </a>
                  </li>
        </ul>
        <hr>
      <?php } ?>

    <?php if($_SESSION["ref_l_id"]!=="1" and $_SESSION['mem_level']=="3"){?>

      <ul class="nav nav-pills nav-sidebar nav-child-indent flex-column" data-widget="treeview" role="menu" data-accordion="false">
      
      <li class="nav-header">การบริหารสิทธิ</li>

      <li class="nav-item">
        <a href="list_member_struct.php" class="nav-link <?php if($menu=="list_member_struct"){echo "active";} ?> ">
          <i class="nav-icon fas fa-people-arrows"></i>
          <p>Dashboard แสดงจำนวนสิทธิ</p>
        </a>
      </li>

      <li class="nav-item">
        <a href="member_struct.php" class="nav-link <?php if($menu=="member_struct"){echo "active";} ?> ">
          <i class="nav-icon fas fa-people-arrows"></i>
          <p>ข้อมูลผู้ถือครองสิทธิ</p>
        </a>
      </li>

      <li class="nav-item">
        <a href="list_member_c.php" class="nav-link <?php if($menu=="list_member_c"){echo "active";} ?> ">
          <i class="nav-icon fas fa-user-friends"></i>
          <p>การบันทึกยืมสิทธิ</p>
        </a>
      </li>

      <li class="nav-item">
        <a href="list_member_c_report.php" class="nav-link <?php if($menu=="list_member_c_report"){echo "active";} ?> ">
        <i class="nav-icon fas fa-thin fa-cloud-arrow-down"></i>
          <p>รายงานรายการยืม</p>
        </a>
      </li>

      <li class="nav-item">
        <a href="member_report_struct.php" class="nav-link <?php if($menu=="member_report_struct"){echo "active";} ?> ">
        <i class="nav-icon fas fa-thin fa-cloud-arrow-down"></i>
          <p>ส่งออกข้อมูลผู้ถือครองสิทธิ</p>
        </a>
      </li>
      
      </ul>
      <hr>
    <?php } ?>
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