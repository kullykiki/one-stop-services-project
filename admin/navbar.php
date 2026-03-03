  <nav class="main-header  navbar navbar-expand navbar-gray navbar-dark">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php if ($menu == "index"){echo "active";} ?>"  href="index.php"><i class="fas fa-home"></i> Home</a>
      </li>
      
    </ul>


    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto d-flex">
      <!-- Dropdown แนวปฏิบัติการที่เกี่ยวข้อง -->
      <li class="nav-item dropdown">
        <span class="nav-link dropdown-toggle" id="manualDropdown">
          <i class="fas fa-book"></i> แนวปฏิบัติการที่เกี่ยวข้อง
        </span>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="manualDropdown">
          <a class="dropdown-item" href="../Manual/guidelines_New-GFMIS-Thai.pdf" target="_blank">แนวปฏิบัติ New GFMS Thai</a>
          <!-- <a class="dropdown-item" href="Manual/NewGFMISThai.pdf" target="_blank">คู่มือแนวปฏิบัติเกี่ยวกับสิทธิการใช้งานระบบ (New GFMIS Thai)</a> -->
          <a class="dropdown-item" href="../Manual/guidelines_New-eLAAS.pdf" target="_blank">แนวปฏิบัติ New e-LAAS</a>
        </div>

      </li>
            
      <!-- Dropdown หนังสือเวียน -->
      <li class="nav-item dropdown">
        <span class="nav-link dropdown-toggle" id="manualDropdown">
          <i class="fas fa-book"></i> หนังสือเวียน
        </span>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="manualDropdown">
          <a class="dropdown-item" href="../Manual/e-Office-New-GFMIS-Thai.pdf" target="_blank">หนังสือเวียน New GFMIS Thai</a>
          <a class="dropdown-item" href="../Manual/e-Office-New-eLAAS.pdf" target="_blank">หนังสือเวียน New e-LAAS</a>
          <a class="dropdown-item" href="../Manual/e-Office-e-GP.pdf" target="_blank">หนังสือเวียน e-GP</a>
        </div>
      </li>

      <!-- Dropdown คู่มือการใช้งาน -->
      <li class="nav-item dropdown">
        <span class="nav-link dropdown-toggle" id="manualDropdown">
          <i class="fas fa-book"></i> คู่มือการใช้งาน
        </span>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="manualDropdown">
          <a class="dropdown-item" href="../Manual/user_manual_V2.pdf" target="_blank">คู่มือการใช้งานระบบบริหารจัดการสิทธิ</a>
          <a class="dropdown-item" href="../Manual/NewGFMISThai.pdf" target="_blank">คู่มือแนวปฏิบัติเกี่ยวกับสิทธิการใช้งานระบบ (New GFMIS Thai)</a>
          <a class="dropdown-item" href="../Manual/e-GP.pdf" target="_blank">คู่มือการลงทะเบียนและเข้าใช้งานระบบ (e-GP)</a>
          <a class="dropdown-item" href="../Manual/SoftToken_Version1.1.pdf" target="_blank">คู่มือการลงทะเบียนและใช้งาน Soft Token</a>
        </div>
      </li>
      
      <!-- Logout -->
      <li class="nav-item ">
        <a href="../logout.php" class="nav-link ">
          <i class="fa fa-power-off"></i> Logout
        </a>
        
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->
   
  <script>
  $(document).ready(function() {
    $('.nav-item.dropdown').hover(function() {
      $(this).find('.dropdown-menu').stop(true, true).delay(100).fadeIn(200);
    }, function() {
      $(this).find('.dropdown-menu').stop(true, true).delay(100).fadeOut(200);
    });
  });
</script>

<script>
  $(document).ready(function() {
    $('.dropdown-item').hover(
      function() {
        $(this).css({'background-color': '#008080', 'color': 'white'}); // เปลี่ยนสีเมื่อชี้
      },
      function() {
        $(this).css({'background-color': '', 'color': ''}); // คืนค่าสีเดิม
      }
    );
  });
</script>
