<?php $menu = "list_egp_p";?>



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
    <h1>บุคลากร e-GP</h1>
    </div><!-- /.container-fluid -->
  </section>
  <!-- Main content -->
  <section class="content">
    <div class="card card-gray">
            <div class="card-header ">
              <h3 class="card-title">แก้ไข บุคลากร e-GP</h3>
              
            </div>
            <br>
            <div class="card-body">


              <form action="member_db_egp.php" method="POST" enctype="multipart/form-data">
              <div class="row">
                <div class="col-md-12">
                  


                    <input type="hidden" name="member" value="edit">
                    <input type="hidden" name="p_id" value="<?php echo $row_p['p_id'];?>">


                    <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">โครงสร้าง เดิม </label>
                    <div class="col-sm-4">

                      

                      <input type="hidden" name="st_id" value="<?php echo $row_p['st_id'];?>">
                      <input type="text" readonly class="form-control" value="<?php echo $row_p['st_name'];?>">  
                      
                      
                      
                    </div>



                    <label for="" class="col-sm-2 col-form-label">เลือกโครงสร้างใหม่ </label>
                    <div class="col-sm-4">

                      <?php
                      /*คิวรี่ข้อมูลมาแสดงในตาราง
                    
                      $q_st_2 = $conn->prepare("
                        SELECT* FROM structure_tbl");
                      $q_st_2->execute();
                      $r_st_2 = $q_st_2->fetchAll();
                     */
                      ?>  
                      
                      <select name="st_id_2" class="form-control select2" required="">
                      <option value="<?php echo $row_p['st_id'];?>"><?php echo $row_p['st_name'];?></option>
                        <!--<option disabled>-Selectdata-</option>-->

                        <?php //foreach ($r_st_2 as $rst_2) {?>
                          
                        <!--<option value="<?php echo $rst_2['st_id'];?>"><?php echo $rst_2['st_name'];?></option>-->

                      <?php //}?>
                        
                      </select>
                      
                    </div>




                  </div>









                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">ประเภทสิทธิ์ </label>
                    <div class="col-sm-10">



                      <input type="hidden" name="t_id" value="<?php echo $row_p['t_id'];?>">
                      <input type="text" readonly class="form-control" value="รหัส :<?php echo $row_p['t_code'];?> | ชื่อ :<?php echo $row_p['t_name'];?>"> 

                     
                      
                     
                      
                    </div>
                  </div>

                  <div class="form-group row">

                    <label for="" class="col-sm-2 col-form-label">Status เดิม</label>
                    <div class="col-sm-4">

                      <input type="hidden" name="s_id" value="<?php echo $row_p['s_id'];?>">
                      <input type="text" readonly class="form-control" value="<?php echo $row_p['s_name'];?>"> 

                      
                      
                    </div>


                    <label for="" class="col-sm-2 col-form-label">Status ใหม่</label>
                    <div class="col-sm-4">

                      <?php
                      /*คิวรี่ข้อมูลมาแสดงในตาราง
                      
                      $q_s = $conn->prepare("
                        SELECT* FROM status_tbl");
                      $q_s->execute();
                      $r_s = $q_s->fetchAll();
                     */
                      ?>
                      
                      <select name="s_id_2" class="form-control select2" required="">
                        <option value="<?php echo $row_p['s_id'];?>"><?php echo $row_p['s_name'];?></option>
                        <!--<option disabled>-Selectdata-</option>

                        <?php //foreach ($r_s as $rs) {?>
                          
                      
                        <option value="<?php //echo $rs['s_id'];?>">รหัส :<?php //echo $rs['s_code'];?> | ชื่อ :<?php //echo $rs['s_name'];?></option> -->

                      <?php //}?>
                        
                      </select>
                      
                    </div>
                  </div>


                    
                  

                  <div class="form-group row">

                    <label for="" class="col-sm-2 col-form-label">ประเภทบุคลากร เดิม</label>
                    <div class="col-sm-4">

                      <input type="hidden" name="tp_id" value="<?php echo $row_p['tp_id'];?>">
                      <input type="text" readonly class="form-control" value="<?php echo $row_p['tp_name'];?>"> 

                    </div>

                    <label for="" class="col-sm-2 col-form-label">ประเภทบุคลากร ใหม่</label>
                    <div class="col-sm-4">

                      <?php
                      /*คิวรี่ข้อมูลมาแสดงในตาราง
                      
                      $q_tp = $conn->prepare("
                        SELECT* FROM type_po_tbl");
                      $q_tp->execute();
                      $r_tp = $q_tp->fetchAll();
                     */
                      ?>  
                      
                      <select  name="tp_id_2" class="form-control select2" required="">
                        <option value="<?php echo $row_p['tp_id'];?>"><?php echo $row_p['tp_name'];?></option>
                        <!--<option disabled>-Selectdata-</option>-->

                        <?php //foreach ($r_tp as $rtp) {?>
                          
                      
                        <!--<option value="<?php //echo $rtp['tp_id'];?>"> ชื่อ :<?php //echo $rtp['tp_name'];?></option>-->

                      <?php //}?>
                        
                      </select>
                      
                    </div>

                  </div>


                  <div class="form-group row">

                    <label for="" class="col-sm-2 col-form-label">คำนำหน้า เดิม</label>
                    <div class="col-sm-4">

                      <input type="hidden" name="p_title_name" value="<?php echo $row_p['p_title_name'];?>">
                      <input type="text" readonly class="form-control" value="<?php echo $row_p['p_title_name'];?>">


                    </div>



                    <label for="" class="col-sm-2 col-form-label">คำนำหน้า ใหม่</label>
                    <div class="col-sm-4">

                     
                      
                      <select name="p_title_name_2" class="form-control select2" required="">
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
                        <!--<option disabled>-Selectdata-</option>

                        <option value="a">ใช้งาน</option>  
                        <option value="b">ไม่ใช้งาน</option>-->

                      
                        
                      </select>
                      
                    </div>
                  </div>


                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">ชื่อผู้ใช้ เดิม</label>
                    <div class="col-sm-4">
                      <input type="hidden" name="p_name" value="<?php echo $row_p['p_name'];?>">
                      <input type="text" readonly class="form-control" value="<?php echo $row_p['p_name'];?>">
                    </div>
                    <label for="" class="col-sm-2 col-form-label">ชื่อผู้ใช้ ใหม่</label>
                    <div class="col-sm-4">
                      <input required type="text" name="p_name_2" class="form-control" id="p_name_2" placeholder="" value="">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">นามสกุลผู้ใช้เดิม</label>
                    <div class="col-sm-4">
                      <input type="hidden" name="p_surname" value="<?php echo $row_p['p_surname'];?>">
                      <input type="text" readonly class="form-control" value="<?php echo $row_p['p_surname'];?>">
                    </div>
                    <label for="" class="col-sm-2 col-form-label">นามสกุลผู้ใช้ใหม่</label>
                    <div class="col-sm-4">
                      <input required type="text" name="p_surname_2" class="form-control" id="p_surname_2" placeholder="" value="">
                    </div>
                  </div>


                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">ตำแหน่งผู้ใช้เดิม</label>
                    <div class="col-sm-4">
                      <input type="hidden" name="p_position" value="<?php echo $row_p['p_position'];?>">
                      <input type="text" readonly class="form-control" value="<?php echo $row_p['p_position'];?>">
                    </div>
                    <label for="" class="col-sm-2 col-form-label">ตำแหน่งผู้ใช้ใหม่</label>
                    <div class="col-sm-4">
                      <input required type="text" name="p_position_2" class="form-control" id="p_position_2" placeholder="" value="">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">E-mail เดิม</label>
                    <div class="col-sm-4">
                      <input type="hidden" name="p_email" value="<?php echo $row_p['p_email'];?>">
                      <input type="text" readonly class="form-control" value="<?php echo $row_p['p_email'];?>">

                    </div>
                    <label for="" class="col-sm-2 col-form-label">E-mail ใหม่</label>
                    <div class="col-sm-4">
                      <input type="text" name="p_email_2" class="form-control" id="p_email_2" placeholder="" value="">
                    </div>
                  </div>

                  <div class="form-group row">
                    <!--<label for="" class="col-sm-2 col-form-label">Username เดิม</label>-->
                    <div class="col-sm-4">
                      <input type="hidden" name="p_username" value="<?php echo $row_p['p_username'];?>">
                      <input type="hidden" readonly class="form-control" value="<?php echo $row_p['p_username'];?>">
                    </div>
                    <!--<label for="" class="col-sm-2 col-form-label">Username ใหม่</label>-->
                    <div class="col-sm-4">
                      <input  type="hidden" name="p_username_2" class="form-control" id="p_username_2" placeholder="" value="">
                    </div>
                  </div>


                  <div class="form-group row">
                    <!--<label for="" class="col-sm-2 col-form-label">Password เดิม</label>-->
                    <div class="col-sm-4">
                      <input type="hidden" name="p_password" value="<?php echo $row_p['p_password'];?>">
                      <input type="hidden" readonly class="form-control" value="<?php echo $row_p['p_password'];?>">
                    </div>
                    <!--<label for="" class="col-sm-2 col-form-label">Password ใหม่</label>-->
                    <div class="col-sm-4">
                      <input  type="hidden" name="p_password_2" class="form-control" id="p_password_2" placeholder="" value="">
                    </div>
                  </div>





    
                </div>
                <button type="submit" class="btn btn-danger btn-block">เปลี่ยนสิทธิ</button>
                </form>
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
  
</body>
</html>
