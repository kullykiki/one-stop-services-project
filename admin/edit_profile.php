<?php 
$menu = ""
?>
<?php include("header.php"); ?>

<?php 

  // ตรวจสอบว่า session mem_id ถูกตั้งค่าไว้หรือไม่
  if (!isset($_SESSION['mem_id'])) {
      header('Location: index.php');
      exit();
  }

  // รับค่า mem_id จาก session
  $mem_id = $_SESSION['mem_id'];
  //echo $mem_id;
  try {
      // ใช้ SQL แบบ bind parameter
      $query_p = $conn->prepare("SELECT * FROM member_tbl WHERE mem_id = :mem_id");
      $query_p->bindParam(':mem_id', $mem_id, PDO::PARAM_INT);
      $query_p->execute();
      $row_p = $query_p->fetch(PDO::FETCH_ASSOC);

      // ถ้าไม่เจอข้อมูลผู้ใช้ ให้กลับไปหน้า index
      if ($query_p->rowCount() < 1) {
          header('Location: index.php');
          exit();
      }
  } catch (PDOException $e) {
      // แสดงข้อผิดพลาดหาก SQL ล้มเหลว
      echo "Error: " . $e->getMessage();
      exit();
  }

?>
<script src="http://code.jquery.com/jquery-latest.js"></script>
      <script type="text/javascript">
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#blah').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
      </script>


    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <h1>Profile</h1>
      </div><!-- /.container-fluid -->
    </section>



    <!-- Main content -->
    <section class="content">

    <div class="card card-gray">
            <div class="card-header ">
              <h3 class="card-title">Edit Profile</h3>
              
            </div>
            <br>
            <div class="card-body">

              <div class="row">
                 
                 <div class="col-md-8">
                   <form action="edit_profile_ok.php" method="POST" enctype="multipart/form-data">
                   <!--  <input type="hidden" name="member" value="edit_profile"> -->
                    <input type="hidden" name="mem_id" value="<?php echo $row_p['mem_id'];?>">

                    

                  


                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">ชื่อ </label>
                    <div class="col-sm-10">
                      <input type="text" name="mem_name" readonly class="form-control" id="mem_name" placeholder="" value="<?php echo $row_p['mem_name'];?>">
                    </div>
                  </div>


                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">Username </label>
                    <div class="col-sm-10">
                      <input type="text" name="mem_username" readonly class="form-control" id="mem_username" placeholder="" value="<?php echo $row_p['mem_username'];?>">
                    </div>
                  </div>

                  <div class="form-group row">
                      <label for="mem_password" class="col-sm-2 col-form-label">Password</label>
                      <div class="col-sm-10">
                          <div class="input-group">
                              <input type="password" name="mem_password" class="form-control" id="mem_password" 
                                    placeholder="รหัสผ่านต้องมีความยาวอย่างน้อย 5 ตัวอักษร" 
                                    required 
                                    value="">
                              <div class="input-group-append">
                                  <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                      <i class="fas fa-eye"></i>
                                  </button>
                              </div>
                          </div>
                          <div id="passwordHelp" class="form-text text-danger d-none">รหัสผ่านต้องมีความยาวอย่างน้อย 5 ตัวอักษร</div>
                      </div>
                  </div>


                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">img</label>
                    <div class="col-sm-10">
                     
                  
                  
            
                  ภาพเก่า<br>

                        <img src="../mem_img/<?php echo $row_p['mem_img'];?>" width="150px">
                        <input type="hidden" name="mem_img2" value="<?php echo $row_p['mem_img'];?>">
                        <br><br>


                   

                    </div>
                  </div>



                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">img</label>
                    <div class="col-sm-10">
                     
                  
                  
            
                        เลือกไฟล์ใหม่<br>


                        <div class="custom-file">
                                <input type="file" class="custom-file-input" id="mem_img" name="mem_img" onchange="readURL(this);" >
                                <label class="custom-file-label" for="file">Choose file</label>
                        </div>
                              <br><br>


                      <img id="blah" src="#" alt="your image" width="300" />


                    </div>
                  </div>




                  <button type="submit" class="btn btn-danger btn-block">Update</button>



                  </form>

                    

                  
                 
            
                    
                 </div>
                 
              </div>


            </div>
            <div class="card-footer">
                     
            </div>


              
    </div>



          

          
        

          



    </section>
    <!-- /.content -->





    

    
<?php include('footer.php'); ?>

<script>
  $(function () {
    $(".datatable").DataTable();
    // $('#example2').DataTable({
    //   "paging": true,
    //   "lengthChange": false,
    //   "searching": false,
    //   "ordering": true,
    //   "info": true,
    //   "autoWidth": false,
    // });
  });

  // Toggle password visibility
  document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('mem_password');
    const icon = this.querySelector('i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash'); // สำหรับ Font Awesome
        // หรือสำหรับ Bootstrap Icons:
        // icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye'); // สำหรับ Font Awesome
        // หรือสำหรับ Bootstrap Icons:
        // icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
  }); 
  // Validate password length
  // ตรวจสอบเมื่อผู้ใช้พิมพ์
  document.getElementById('mem_password').addEventListener('input', function() {
      const passwordHelp = document.getElementById('passwordHelp');
      if (this.value.length < 5 && this.value.length > 0) {
          passwordHelp.classList.remove('d-none');
          this.setCustomValidity("รหัสผ่านต้องมีความยาวอย่างน้อย 5 ตัวอักษร");
      } else {
          passwordHelp.classList.add('d-none');
          this.setCustomValidity("");
      }
  });

  // ตรวจสอบเมื่อคลิกปุ่มส่งฟอร์ม
  document.querySelector('form').addEventListener('submit', function(e) {
      const passwordInput = document.getElementById('mem_password');
      if (passwordInput.value.length < 5) {
          e.preventDefault();
          document.getElementById('passwordHelp').classList.remove('d-none');
          passwordInput.focus();
      }
  });
</script>
  
</body>
</html>

