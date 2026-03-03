<?php $menu = "member";
session_start();
?>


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
        <h3 class="card-title">จัดการบุคลากร</h3>
        <div align="right">
          <button type="button" class="btn btn-light" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-plus"></i> เพิ่มข้อมูล บุคลากร</button>
        </div>
      </div>
      <br>
      <div class="card-body">
        <div class="row">
          
          <div class="col-md-12">
            <script src="http://code.jquery.com/jquery-latest.js"></script>
            <?php
            if($_SESSION['mem_level'] == 1 and $_SESSION['ref_l_id'] == 1){
              //คิวรี่ข้อมูลมาแสดงในตาราง ทั้งหมด
              $query_personal = $conn->prepare("
                SELECT* FROM personal_tbl AS p
                INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                WHERE p_status = 'a'
                ORDER BY st.st_code ASC
                ");
              $query_personal->execute();
              $result_personal = $query_personal->fetchAll();
            }elseif($_SESSION['mem_level'] == 2 and $_SESSION['ref_l_id'] == 2){
              //คิวรี่ข้อมูลมาแสดงในตาราง e-GP and New GFMIS Thai ACL
              $query_personal = $conn->prepare("
                SELECT* FROM personal_tbl AS p
                INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                WHERE t.t_id = 2 and p_status = 'a' or t.t_id = 3 or t.t_id = 4
                ORDER BY st.st_code ASC
                ");
              $query_personal->execute();
              $result_personal = $query_personal->fetchAll();
            }elseif($_SESSION['mem_level'] == 2 and $_SESSION['ref_l_id'] == 4){
              //คิวรี่ข้อมูลมาแสดงในตาราง ACL
              $query_personal = $conn->prepare("
                SELECT* FROM personal_tbl AS p
                INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                WHERE t.t_id = 4 and p_status = 'a'
                ORDER BY st.st_code ASC
                ");
              $query_personal->execute();
              $result_personal = $query_personal->fetchAll();
            }elseif($_SESSION['mem_level'] == 2 and $_SESSION['ref_l_id'] == 8){
              //คิวรี่ข้อมูลมาแสดงในตาราง Sao Linkage
              $query_personal = $conn->prepare("
                SELECT* FROM personal_tbl AS p
                INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                WHERE t.t_id = 8 and p_status = 'a'
                ORDER BY st.st_code ASC
                ");
              $query_personal->execute();
              $result_personal = $query_personal->fetchAll();
            }elseif($_SESSION['mem_level'] == 2 and $_SESSION['ref_l_id'] == 9){
              //คิวรี่ข้อมูลมาแสดงในตาราง New e-LAAS
              $query_personal = $conn->prepare("
                SELECT* FROM personal_tbl AS p
                INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                WHERE t.t_id = 9 and p_status = 'a'
                ORDER BY st.st_code ASC
                ");
              $query_personal->execute();
              $result_personal = $query_personal->fetchAll();
            }
            ?>



            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr class="danger">
                  <th width="5%"><center>No.</center></th>
                  <th width="20%">ชื่อ-สกุล</th>
                  <th width="20%">ตำแหน่ง</th>
                  <th width="10%">ประเภทสิทธิ</th>
                  <th width="20%">โครงสร้างสำนัก</th>
                 
                  <th width="5%">edit</th>
                  <th width="5%">del</th>
                  
                </tr>
              </thead>
              <tbody>

                <?php foreach ($result_personal as $rs_personal) { ?>
                
                <tr>
                  <td><?php echo @$l+=1; ?></td>
                  <td><?php echo $rs_personal['p_title_name'];?> <?php echo $rs_personal['p_name'];?> <?php echo $rs_personal['p_surname'];?></td>
                  <td><?php echo $rs_personal['p_position'];?></td>
                  <td><?php echo $rs_personal['t_name'];?></td>
                  <td><?php echo $rs_personal['st_name'];?></td>

                  <td>


                    <p style="margin-bottom: 10px;">
                      <a href="member_edit.php?p_id=<?php echo $rs_personal['p_id']; ?>" class="btn btn-warning"><i class="fas fa-pencil-alt"></i> edit</a>
                    </p>
                    
                    <!-- <a href="level.php?ace=edit&l_id=<?php echo $row_level['l_id'];?>" class="btn btn-warning btn-xs"> edit</a> -->
                  </td>
                  <td><a href="member_db.php?p_id=<?php echo $rs_personal['p_id']; ?>&&mem=del" class="del-btn btn btn-danger"  ><i class="fas fas fa-trash"></i> del</a></td>
                  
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
            imageUrl: '../img1.png',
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
      <form action="member_db.php" method="POST" enctype="multipart/form-data">
        
        <input type="hidden" name="member" value="add">

        <div class="modal-content">
          <div class="modal-header bg-dark">
            <h5 class="modal-title" id="exampleModalLabel">เพิ่มข้อมูล บุคลากร</h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">


            <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">โครงสร้าง </label>
                    <div class="col-sm-10">

                      <?php
                      //คิวรี่ข้อมูลมาแสดงในตาราง
                      
                      $q_st = $conn->prepare("
                        SELECT* FROM structure_tbl");
                      $q_st->execute();
                      $r_st = $q_st->fetchAll();
                     
                      ?>  
                      
                      <select name="st_id" class="form-control" class="select2" required>
                        <option value="">-Selectdata-</option>

                        <?php foreach ($r_st as $rst) {?>
                          
                      
                          <option value="<?php echo $rst['st_id'];?>"><?php echo $rst['st_name'];?></option>

                        <?php }?>
                        
                      </select>
                      
                    </div>
                  </div>


                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">ประเภทสิทธิ </label>
                    <div class="col-sm-10">

                      <?php
                      //คิวรี่ข้อมูลมาแสดงในตาราง
                      
                      $q_t = $conn->prepare("
                        SELECT* FROM type_tbl");
                      $q_t->execute();
                      $r_t = $q_t->fetchAll();
                     
                      ?>  
                      
                      <select name="t_id" class="form-control" class="select2" required>
                        <option value="">-Selectdata-</option>

                        <?php foreach ($r_t as $rt) {?>
                          
                      
                        <option value="<?php echo $rt['t_id'];?>"><?php echo $rt['t_name'];?></option>

                      <?php }?>
                        
                      </select>
                      
                    </div>
                  </div>

                    <div class="form-group row" id="serialNumberField" style="display: none;">
                      <div class="col-sm-12">
                          <div class="form-group row">
                              <label for="" class="col-sm-2 col-form-label">หมายเลข:ID </label>
                              <div class="col-sm-10">
                                  <input type="text" name="p_serial_number" class="form-control" id="p_serial_number" placeholder="กรุณาใส่หมายเลข:ID เฉพาะกรณีสิทธิ GFMIS/MIS/ACL" value="">
                              </div>
                          </div>
                      </div>
                    </div>


                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">Status </label>
                    <div class="col-sm-10">

                      <?php
                      //คิวรี่ข้อมูลมาแสดงในตาราง
                      
                      $q_s = $conn->prepare("
                        SELECT* FROM status_tbl");
                      $q_s->execute();
                      $r_s = $q_s->fetchAll();
                     
                      ?>  
                      
                      <select name="s_id" class="form-control" class="select2" required>
                        <option value="">-Selectdata-</option>

                        <?php foreach ($r_s as $rs) {?>
                          
                      
                        <option value="<?php echo $rs['s_id'];?>"><?php echo $rs['s_name'];?></option>

                      <?php }?>
                        
                      </select>
                      
                    </div>
                  </div>

                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">ประเภทบุคลากร </label>
                    <div class="col-sm-10">

                      <?php
                      //คิวรี่ข้อมูลมาแสดงในตาราง
                      
                      $q_tp = $conn->prepare("
                        SELECT* FROM type_po_tbl");
                      $q_tp->execute();
                      $r_tp = $q_tp->fetchAll();
                     
                      ?>  
                      
                      <select name="tp_id" class="form-control" class="select2" required>
                        <option value="">-Selectdata-</option>

                        <?php foreach ($r_tp as $rtp) {?>
                          
                      
                        <option value="<?php echo $rtp['tp_id'];?>"><?php echo $rtp['tp_name'];?></option>

                      <?php }?>
                        
                      </select>
                      
                    </div>
                  </div>



                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">คำนำหน้า </label>
                    <div class="col-sm-10">

                     
                      
                      <select name="p_title_name" class="form-control" class="select2" required>
                        <option value="">-Selectdata-</option>

                       
                        <option value="นางสาว">นางสาว</option>  
                        <option value="นาง">นาง</option>
                        <option value="นาย">นาย</option>

                      
                        
                      </select>
                      
                    </div>
                  </div>

                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">สถานะการใช้งาน </label>
                    <div class="col-sm-10">

                     
                      
                      <select name="p_status" class="form-control" class="select2" required>
                        <option value="">-Selectdata-</option>

                       
                        <option value="a">ใช้งาน</option>  
                        <option value="b">ไม่ใช้งาน</option>
                        

                      
                        
                      </select>
                      
                    </div>
                  </div>

            
           
            
            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">ชื่อ</label>
              <div class="col-sm-10">
                <input required type="text" name="p_name" class="form-control" id="p_name" placeholder="" value="">
              </div>
            </div>

            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">นามสกุล</label>
              <div class="col-sm-10">
                <input required type="text" name="p_surname" class="form-control" id="p_surname" placeholder="" value="">
              </div>
            </div>


            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">ตำแหน่ง</label>
              <div class="col-sm-10">
                <input required type="text" name="p_position" class="form-control" id="p_position" placeholder="" value="">
              </div>
            </div>

            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">E-mail</label>
              <div class="col-sm-10">
                <input type="text" name="p_email" class="form-control" id="p_email" placeholder="" value="">
              </div>
            </div>

            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">Username</label>
              <div class="col-sm-10">
                <input type="text" name="p_username" class="form-control" id="p_username" placeholder="" value="">
              </div>
            </div>


            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">Password</label>
              <div class="col-sm-10">
                <input type="text" name="p_password" class="form-control" id="p_password" placeholder="" value="">
              </div>
            </div>
            
          </span>
          
          

          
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

<script>
    document.querySelector('select[name="t_id"]').addEventListener('change', function() {
        const serialNumberField = document.getElementById('serialNumberField');
        const p_serial_number = document.getElementById('p_serial_number');
        
        if (this.value === '3' || this.value === '4' || this.value === '5') {
            serialNumberField.style.display = 'block';
            p_serial_number.setAttribute('required', 'required'); // ใส่ required ถ้าต้องการให้เป็นข้อมูลบังคับ
        } else {
            serialNumberField.style.display = 'none';
            p_serial_number.removeAttribute('required'); // ลบ required ถ้าไม่เลือก 
        }
    });
</script>

</body>
</html>