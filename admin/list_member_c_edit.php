<?php $menu = "list_member_c_edit";?>



<?php include("header.php"); ?>
<!-- Content Header (Page header) -->

  <?php
    $ref_l_id = $_SESSION['ref_l_id'];
    if(isset($_GET['p_id'])){
      $query_p = $conn->prepare("SELECT* FROM list_member_c_tbl AS p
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
            <form action="list_member_c_db.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="member" value="edit">
                    <input type="hidden" name="p_id" value="<?php echo $row_p['p_id'];?>">
                    
                    <?php if($ref_l_id==18) { ?>
                      <input type="hidden" name="p_cross_st" value="18">
                    <?php } ?>

                    <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">โครงสร้าง </label>
                    <div class="col-sm-10">

                      <?php
                      //คิวรี่ข้อมูลมาแสดงในตาราง
                      if($ref_l_id==18){
                        $q_st = $conn->prepare("
                          SELECT* FROM structure_tbl ");
                        $q_st->execute();
                        $r_st = $q_st->fetchAll();
                      }else{
                        $q_st = $conn->prepare("
                          SELECT* FROM structure_tbl WHERE st_id='$ref_l_id'");
                        $q_st->execute();
                        $r_st = $q_st->fetchAll();
                      }
                     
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
                    <label for="" class="col-sm-2 col-form-label">ประเภทสิทธิ </label>
                    <div class="col-sm-10">

                      <?php
                      //คิวรี่ข้อมูลมาแสดงในตาราง
                      $q_t = $conn->prepare("
                      SELECT t.t_id, t.t_code, t.t_name

                      FROM personal_tbl AS p
                      INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                      INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                      WHERE p.st_id = '$ref_l_id'
                      GROUP BY t.t_id
                      ");
                      $q_t->execute();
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
                  
                  <div class="form-group row">
                      <label for="" class="col-sm-2 col-form-label">เจ้าของสิทธิ </label>
                                <div class="col-sm-10">
                                    <select name="p_owner" class="form-control" class="select2" required>
                                        <option value="">-Selectdata-</option>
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
                  <label for="" class="col-sm-2 col-form-label">ชื่อ</label>
                  <div class="col-sm-10">
                    <input required type="text" name="p_name" class="form-control" id="p_name" placeholder="" value="<?php echo $row_p['p_name'];?>">
                  </div>
                </div>

                <div class="form-group row">
                  <label for="" class="col-sm-2 col-form-label">นามสกุล</label>
                  <div class="col-sm-10">
                    <input required type="text" name="p_surname" class="form-control" id="p_surname" placeholder="" value="<?php echo $row_p['p_surname'];?>">
                  </div>
                </div>


                <div class="form-group row">
                  <label for="" class="col-sm-2 col-form-label">ตำแหน่ง</label>
                  <div class="col-sm-10">
                    <input required type="text" name="p_position" class="form-control" id="p_position" placeholder="" value="<?php echo $row_p['p_position'];?>">
                  </div>
                </div>

                <div class="form-group row">
                  <label for="" class="col-sm-2 col-form-label">อีเมลล์</label>
                  <div class="col-sm-10">
                    <input required type="text" name="p_mail" class="form-control" id="p_mail" placeholder="" value="<?php echo $row_p['p_mail'];?>">
                  </div>
                </div>

                <div class="form-group row">
                  <label for="" class="col-sm-2 col-form-label">เบอร์โทรศัพท์</label>
                  <div class="col-sm-10">
                    <input required type="text" name="p_phone" class="form-control" id="p_phone" placeholder="" value="<?php echo $row_p['p_phone'];?>">
                  </div>
                </div>

                <div class="form-group row">
                  <label for="" class="col-sm-2 col-form-label">วันที่ยืม</label>
                  <div class="col-sm-10">
                    <input required type="date" name="p_date_borrow" class="form-control" id="p_date_borrow" placeholder="" value="<?php echo $row_p['p_date_borrow'];?>">
                  </div>
                </div>

                <div class="form-group row">
                  <label for="" class="col-sm-2 col-form-label">วันที่คืน</label>
                  <div class="col-sm-10">
                    <input type="date" name="p_date_return" class="form-control" id="p_date_return" placeholder="" value="<?php echo $row_p['p_date_return'];?>">
                  </div>
                </div>

                <div class="form-group row">
                  <label for="" class="col-sm-2 col-form-label">เลขที่หนังสือ</label>
                  <div class="col-sm-10">
                    <input type="text" name="p_book_number" class="form-control" id="p_book_number" placeholder="" value="<?php echo $row_p['p_book_number'];?>">
                  </div>
                </div>

                <button type="submit" class="btn btn-danger btn-block">Update</button>

              </form>
        
              </div>
                 
              </div>


            </div>
            <div class="card-footer"></div>


              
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
  

<!-- JavaScript สำหรับดึงข้อมูลเมื่อมีการเลือก t_id -->
<script>
    const tIdSelect = document.querySelector('select[name="t_id"]');
    const pOwnerSelect = document.querySelector('select[name="p_owner"]');

    // ดึงค่า p_owner จาก URL
    const urlParams = new URLSearchParams(window.location.search);
    const defaultPOwnerValue = urlParams.get('p_owner');

    // รับค่าเริ่มต้นจากฐานข้อมูล
    fetchUserData(tIdSelect.value)
        .then(data => {
            // เรียกใช้ฟังก์ชันสำหรับแสดงข้อมูลใน select p_owner
            populatePOwnerSelect(data);
            
            // เซตค่าเริ่มต้นสำหรับ p_owner
            pOwnerSelect.value = defaultPOwnerValue;
        })
        .catch(error => {
            console.error('Error fetching data:', error);
        });

    tIdSelect.addEventListener('change', function() {
        const selectedTId = this.value;

        // เรียกใช้ฟังก์ชันที่ดึงข้อมูลจากฐานข้อมูล
        fetchUserData(selectedTId)
            .then(data => {
                // เรียกใช้ฟังก์ชันสำหรับแสดงข้อมูลใน select p_owner
                populatePOwnerSelect(data);
            })
            .catch(error => {
                console.error('Error fetching data:', error);
            });
    });

    function fetchUserData(selectedTId) {
        return fetch('list_member_c_getdata.php?t_id=' + selectedTId)
            .then(response => response.json())
            .then(data => {
                // แปลงข้อมูล JSON เป็น JavaScript object
                return data;
            });
    }

    function populatePOwnerSelect(data) {
        pOwnerSelect.innerHTML = '<option value="">-Selectdata-</option>';

        data.forEach(item => {
            const option = document.createElement('option');
            option.value = item.value; // ปรับเปลี่ยนให้ตรงกับข้อมูล
            option.textContent = item.text; // ปรับเปลี่ยนให้ตรงกับข้อมูล
            pOwnerSelect.appendChild(option);
        });
    }
</script>


</body>
</html>
