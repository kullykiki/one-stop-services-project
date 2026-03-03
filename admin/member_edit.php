<?php $menu = "member";?>



<?php include("header.php"); ?>
<!-- Content Header (Page header) -->

  <?php
    if(isset($_GET['p_id'])){
      $query_p = $conn->prepare("SELECT* FROM personal_tbl AS p
                INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                INNER JOIN type_tbl AS t ON p.t_id = t.t_id WHERE p_id=?");
      $query_p->execute([$_GET['p_id']]);
      $row_p = $query_p->fetch(PDO::FETCH_ASSOC);
      //ถ้าคิวรี่ผิดพลาดให้กลับไปหน้า index
      if($query_p->rowCount() < 1){
          header('Location: index.php');
          exit();
      }
    }//isset
    ?>


<section class="content-header">
  <div class="container-fluid">
    <h1>บุคลากร</h1>
    </div><!-- /.container-fluid -->
  </section>
  <!-- Main content -->
  <section class="content">
    <div class="card card-gray">
            <div class="card-header ">
              <h3 class="card-title">แก้ไข บุคลากร</h3>
              
            </div>
            <br>
            <div class="card-body">

              <div class="row">
                 
                 <div class="col-md-8">
                   <form action="member_db.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="member" value="edit">
                    <input type="hidden" name="p_id" value="<?php echo $row_p['p_id'];?>">


                    <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">โครงสร้าง </label>
                    <div class="col-sm-10">

                      <?php
                      //คิวรี่ข้อมูลมาแสดง
                      //ถ้าเป็นผู้ดูแลระบบให้แสดงข้อมูลทั้งหมด
                      if ($_SESSION['ref_l_id'] == 1) {
                        $q_st = $conn->prepare("
                        SELECT* FROM structure_tbl");
                        $q_st->execute();
                      } else {//ถ้าไม่ใช่ให้แสดงเฉพาะโครงสร้างที่ผู้ใช้มีสิทธิ์เข้าถึง
                        $q_st = $conn->prepare("
                        SELECT* FROM structure_tbl WHERE st_id = ?");
                        $q_st->execute([$_SESSION['ref_l_id']]);
                      }
                      $r_st = $q_st->fetchAll();
                 
                      ?>  
                      
                      <select name="st_id" class="form-control" class="select2" required="">
                        <option value="<?php echo $row_p['st_id'];?>"><?php echo $row_p['st_name'];?></option>
                        <option disabled>-Selectdata-</option>

                        <?php foreach ($r_st as $rst) {?>
                      
                        <option value="<?php echo $rst['st_id'];?>"><?php echo $rst['st_name'];?></option>

                        <?php }?>
                        
                      </select>
                      
                    </div>
                  </div>


                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">ประเภทสิทธิ์ </label>
                    <div class="col-sm-10">

                      <?php
                      //คิวรี่ข้อมูลมาแสดงในตาราง
                      //ถ้าเป็นผู้ดูแลระบบให้แสดงข้อมูลทั้งหมด
                      if ($_SESSION['ref_l_id'] == 1) {
                        $q_t = $conn->prepare("
                        SELECT* FROM type_tbl");
                        $q_t->execute();
                      } else {//ถ้าไม่ใช่ให้แสดงเฉพาะโครงสร้างที่ผู้ใช้มีสิทธิ์เข้าถึง
                        $ref_l_id = $_SESSION['ref_l_id'];
                        $q_t = $conn->prepare("
                                    SELECT t.t_id, t.t_code, t.t_name

                                    FROM personal_tbl AS p
                                    INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                                    INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                                    where p.st_id = '$ref_l_id'
                                    GROUP BY t.t_id
                                    ");
                        $q_t->execute();
                      }
                      $r_t = $q_t->fetchAll();
                     
                      ?>  
                      
                      <select name="t_id" class="form-control" class="select2" required="">
                        <option value="<?php echo $row_p['t_id'];?>"><?php echo $row_p['t_name'];?></option>
                        <option disabled>-Selectdata-</option>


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
                                  <input type="text" name="p_serial_number" class="form-control" id="p_serial_number" placeholder="กรุณาใส่หมายเลข:ID เฉพาะกรณีสิทธิ GFMIS/MIS/ACL" value="<?php echo $row_p['p_serial_number'];?>">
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
                      
                      <select name="s_id" class="form-control" class="select2" required="">
                        <option value="<?php echo $row_p['s_id'];?>"><?php echo $row_p['s_name'];?></option>
                        <option disabled>-Selectdata-</option>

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
                      
                      <select name="tp_id" class="form-control" class="select2" required="">
                        <option value="<?php echo $row_p['tp_id'];?>"><?php echo $row_p['tp_name'];?></option>
                        <option disabled>-Selectdata-</option>

                        <?php foreach ($r_tp as $rtp) {?>
                          
                      
                        <option value="<?php echo $rtp['tp_id'];?>"><?php echo $rtp['tp_name'];?></option>

                      <?php }?>
                        
                      </select>
                      
                    </div>
                  </div>

                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">คำนำหน้า </label>
                    <div class="col-sm-10">

                     
                      
                      <select name="p_title_name" class="form-control" class="select2" required="">
                        <option value="<?php echo $row_p['p_title_name'];?>"><?php echo $row_p['p_title_name'];?></option>
                        <option disabled>-Selectdata-</option>

                       
                        <option value="นางสาว">นางสาว</option>  
                        <option value="นาง">นาง</option>
                        <option value="นาย">นาย</option>

                      
                        
                      </select>
                      
                    </div>
                  </div>


                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">สถานะการใช้งาน </label>
                    <div class="col-sm-10">

                     
                      
                      <select name="p_status" class="form-control" class="select2" required="">
                        <option value="<?php echo $row_p['p_status'];?>">

                          <?php if ($row_p['p_status'] == "a") {?>
                            ใช้งาน
                          <?php }elseif ($row_p['p_status'] == "b") { ?>
                             ไม่ได้ใช้งาน
                          <?php }else{ ?>

                          <?php }?>
                            
                          </option>
                        <option disabled>-Selectdata-</option>

                       
                        <option value="a">ใช้งาน</option>  
                        <option value="b">ไม่ใช้งาน</option>

                      
                        
                      </select>
                      
                    </div>
                  </div>


                  <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">ชื่อ</label>
              <div class="col-sm-10">
                <input type="text" name="p_name" class="form-control" id="p_name" placeholder="" value="<?php echo $row_p['p_name'];?>">
              </div>
            </div>

            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">นามสกุล</label>
              <div class="col-sm-10">
                <input type="text" name="p_surname" class="form-control" id="p_surname" placeholder="" value="<?php echo $row_p['p_surname'];?>">
              </div>
            </div>


            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">ตำแหน่ง</label>
              <div class="col-sm-10">
                <input type="text" name="p_position" class="form-control" id="p_position" placeholder="" value="<?php echo $row_p['p_position'];?>">
              </div>
            </div>

            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">E-mail</label>
              <div class="col-sm-10">
                <input type="text" name="p_email" class="form-control" id="p_email" placeholder="" value="<?php echo $row_p['p_email'];?>">
              </div>
            </div>

            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">Username</label>
              <div class="col-sm-10">
                <input type="text" name="p_username" class="form-control" id="p_username" placeholder="" value="<?php echo $row_p['p_username'];?>">
              </div>
            </div>


            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">Password</label>
              <div class="col-sm-10">
                <input type="text" name="p_password" class="form-control" id="p_password" placeholder="" value="<?php echo $row_p['p_password'];?>">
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
  </script>

  <script>
    const tIdSelect = document.querySelector('select[name="t_id"]');
    const serialNumberField = document.getElementById('serialNumberField');
    const p_serial_number = document.getElementById('p_serial_number');

    tIdSelect.addEventListener('change', function() {
        if (this.value === '3' || this.value === '4' || this.value === '5') {
            serialNumberField.style.display = 'block';
            p_serial_number.setAttribute('required', 'required');
        } else {
            serialNumberField.style.display = 'none';
            p_serial_number.removeAttribute('required');
        }
    });

    // Check initial value on page load
    if (tIdSelect.value === '3' || tIdSelect.value === '4' || tIdSelect.value === '5') {
        serialNumberField.style.display = 'block';
        p_serial_number.setAttribute('required', 'required');
    }
</script>

</body>
</html>
