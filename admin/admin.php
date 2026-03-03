<?php $menu = "admin";?>



<?php include("header.php"); ?>
<!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <h1><br></h1>
    </div><!-- /.container-fluid -->
  </section>
  <!-- Main content -->
  <section class="content">
    <div class="card card-gray">
      <div class="card-header ">
        <h3 class="card-title">จัดการผู้ดูแลระบบ</h3>
        <div align="right">
          <button type="button" class="btn btn-light" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-plus"></i> เพิ่มข้อมูล ผู้ดูแลระบบ</button>
        </div>
      </div>
      <br>
      <div class="card-body">
        <div class="row">
          
          <div class="col-md-12">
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
            <?php
              //คิวรี่ข้อมูลมาแสดงในตาราง
              
              $query_admin = $conn->prepare("
                SELECT* FROM member_tbl as m
                inner join structure_tbl as s on m.ref_l_id = s.st_id
                where mem_level = 1 or mem_level = 2 or mem_level = 3
                order by ref_l_id asc
              
               
                ");
              $query_admin->execute();
              $result_admin = $query_admin->fetchAll();
             
            ?>



            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr class="danger">
                  <th width="5%"><center>No.</center></th>
                  <th width="20%">name</th>
                  <th width="20%">img</th>
                  <th width="30%">structure</th>                 
                  <th width="5%">edit</th>
                  <th width="5%">del</th>
                  
                </tr>
              </thead>
              <tbody>
                <?php foreach ($result_admin as $rs_admin) { ?>
                
                
                <tr>
                  <td><?php echo @$l+=1; ?></td>
                  <td><?php echo $rs_admin['mem_name'];?></td>
                  <td><img width="30%" src="../mem_img/<?php echo $rs_admin['mem_img'];?>"></td>
                  <td><?php echo $rs_admin['st_name'];?></td>

                  <td>


                    <p style="margin-bottom: 10px;">
                      <a href="admin_edit.php?mem_id=<?php echo $rs_admin['mem_id']; ?>" class="btn btn-warning"><i class="fas fa-pencil-alt"></i> edit</a>
                    </p>
                    
                    <!-- <a href="level.php?ace=edit&l_id=<?php echo $row_level['l_id'];?>" class="btn btn-warning btn-xs"> edit</a> -->
                  </td>
                  <td><a href="admin_db.php?mem_id=<?php echo $rs_admin['mem_id']; ?>&&mem=del" class="del-btn btn btn-danger"  ><i class="fas fas fa-trash"></i> del</a></td>
                  
                </tr>
                <?php }?>
              </tbody>
            </table>

            <?php if(isset($_GET['d'])){ ?>
            <div class="flash-data" data-flashdata="<?php echo $_GET['d'];?>"></div>
            <?php } ?>
            <script>
            $('.del-btn').on('click',function(e){
            e.preventDefault();
            const href = $(this).attr('href')
            Swal.fire({
            imageUrl: '../logo_oag.png',
            imageWidth: 250,
            //imageHeight: 100,
            title: 'Are you sure to delete?',
            text: "You won't be able to revert this!",
            // icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
            if (result.value) {
            document.location.href = href;
            
            }
            })
            })
            const flashdata = $('.flash-data').data('flashdata')
            if(flashdata){
            swal.fire({
            type : 'success',
            title : 'Record Deleted',
            text : 'Record has been deleted',
            icon: 'success'
            })
            }
            </script>


            
      
          </div>
          
        </div>
      </div>
      <div class="card-footer">
        
      </div>
      
    </div>
    
    
    
    
  </section>
  <!-- /.content -->


  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg" role="document">
      <form action="admin_db.php" method="POST" enctype="multipart/form-data">
        
        <input type="hidden" name="admin" value="add">
        <!--<input type="hidden" name="ref_l_id" value="1">-->

        <div class="modal-content">
          <div class="modal-header bg-dark">
            <h5 class="modal-title" id="exampleModalLabel">เพิ่มข้อมูล สมาชิก</h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            
            
            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">ชื่อ </label>
              <div class="col-sm-10">
                <input type="text" name="mem_name" class="form-control" id="mem_name" placeholder="" value="">
              </div>
            </div>
            
          </span>
          <div class="form-group row">
            <label for="" class="col-sm-2 col-form-label">Username </label>
            <div class="col-sm-10">
              <input type="text" name="mem_username" class="form-control" id="mem_username" placeholder="" value="">
            </div>
          </div>
          <div class="form-group row">
            <label for="" class="col-sm-2 col-form-label">Password </label>
            <div class="col-sm-10">
              <input type="text" name="mem_password" class="form-control" id="mem_password" placeholder="ใส่รหัสผ่านก่อนกดบันทึก" value="" required>
            </div>
          </div>
          <div class="form-group row">
          <label for="" class="col-sm-2 col-form-label">ระดับผู้ใช้งาน</label>
            <div class="col-sm-6">
              <select name="mem_level" class="form-control select2" required>
                <option value="" disabled selected>-เลือกกลุ่มผู้ใช้งาน-</option>
                <option value="1">กลุ่มผู้ดูแลระบบระดับกรม</option>
                <option value="2">กลุ่มผู้ดูแลสิทธิ์ได้รับมอบหมาย</option>
                <option value="3">กลุ่มผู้ดูแลระบบระดับสำนัก</option>
              </select>
            </div>
          </div>
          <div class="form-group row">
          <label for="" class="col-sm-2 col-form-label">สำนัก </label>
                    <div class="col-sm-6">

                      <?php
                      //คิวรี่ข้อมูลมาแสดงในตาราง
                      
                      $q_st_2 = $conn->prepare("
                        SELECT* FROM structure_tbl");
                      $q_st_2->execute();
                      $r_st_2 = $q_st_2->fetchAll();
                     
                      ?>  
                      
                      <select name="st_id_2" class="form-control select2" required>
                        
                      <option value="" disabled selected>-เลือกโครงสร้างสำนัก-</option>

                      <?php foreach ($r_st_2 as $rst_2) {?>
                          
                        <option value="<?php echo $rst_2['st_id'];?>"><?php echo $rst_2['st_name'];?></option>

                      <?php }?>
                        
                      </select>
                      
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
          
          
          
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">ปิด</button>
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> ยืนยัน</button>
        </div>
      </div>
    </form>
  </div>
</div>


  
  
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
  </script>
  
</body>
</html>