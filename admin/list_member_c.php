<?php $menu = "list_member_c";?>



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
        <h3 class="card-title">รายการยืมสิทธิการใช้งาน</h3>
        <div align="right">
          <button type="button" class="btn btn-light" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-plus"></i> เพิ่มรายการผู้ยืม</button>
        </div>
      </div>
      <br>
      <div class="card-body">
        <div class="row">
          
          <div class="col-md-12">
            <script src="http://code.jquery.com/jquery-latest.js"></script>
            <?php
              //คิวรี่ข้อมูลมาแสดงในตาราง check แบ่งสำนัก/ทั้งกรม
              $ref_l_id = $_SESSION['ref_l_id'];
              if($ref_l_id!=18 AND $ref_l_id!=1){
                $query_personal = $conn->prepare("
                SELECT
                  p.*,
                  p.p_title_name AS list_member_c_p_title_name,
                  p.p_name AS list_member_c_p_name,
                  p.p_surname AS list_member_c_p_surname,
                  person.p_title_name AS personal_p_title_name,
                  person.p_name AS personal_p_name,
                  person.p_surname AS personal_p_surname,
                  t.t_name,st.st_shortname
                  FROM list_member_c_tbl AS p
                  INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                  INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                  INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                  INNER JOIN personal_tbl AS person ON p.p_owner = person.p_id
                  WHERE p.st_id = '$ref_l_id'
                  ORDER BY p_date_borrow DESC
                  ");
                $query_personal->execute();
                $result_personal = $query_personal->fetchAll();
                
              }else if($ref_l_id==18 AND $ref_l_id!=1){
                $query_personal = $conn->prepare("
                SELECT
                  p.*,
                  p.p_title_name AS list_member_c_p_title_name,
                  p.p_name AS list_member_c_p_name,
                  p.p_surname AS list_member_c_p_surname,
                  p.p_cross_st AS list_member_c_p_cross_st,
                  person.p_title_name AS personal_p_title_name,
                  person.p_name AS personal_p_name,
                  person.p_surname AS personal_p_surname,
                  t.t_name,st.st_shortname
                  FROM list_member_c_tbl AS p
                  INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                  INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                  INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                  INNER JOIN personal_tbl AS person ON p.p_owner = person.p_id
                  WHERE p.st_id = '$ref_l_id' OR p.p_cross_st = '18'
                  ORDER BY p_date_borrow DESC
                  ");
                $query_personal->execute();
                $result_personal = $query_personal->fetchAll();
              }else{
                $query_personal = $conn->prepare("
                SELECT
                  p.*,
                  p.p_title_name AS list_member_c_p_title_name,
                  p.p_name AS list_member_c_p_name,
                  p.p_surname AS list_member_c_p_surname,
                  person.p_title_name AS personal_p_title_name,
                  person.p_name AS personal_p_name,
                  person.p_surname AS personal_p_surname,
                  t.t_name,st.st_shortname
                  FROM list_member_c_tbl AS p
                  INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                  INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                  INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                  INNER JOIN personal_tbl AS person ON p.p_owner = person.p_id
                  ORDER BY p_date_borrow DESC
                  ");
                $query_personal->execute();
                $result_personal = $query_personal->fetchAll();
              }
            ?>


            
            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr class="danger">
                  <th width="5%"><center>No.</center></th>
                  <th width="15%"><center>ชื่อ-สกุล</center></th>
                  <th width="15%"><center>ตำแหน่ง</center></th>
                  <th width="5%"><center>ประเภทสิทธิ</center></th>
                  <th width="15%"><center>เจ้าของสิทธิ</center></th>
                  <th width="5%"><center>สำนัก</center></th>
                  <th width="10%"><center>วันที่ยืม</center></th>
                  <th width="10%"><center>วันที่คืน</center></th>
                  <th width="5%"><center>เบอร์ติดต่อ</center></th>
                  <th width="5%"><center>เลขที่หนังสือ</center></th>
                  <th width="5%"><center>edit</center></th>
                  <?php if($ref_l_id==1){ ?>
                    <th width="5%"><center>del</center></th>
                  <?php } ?>

                </tr>
              </thead>
              <tbody>

                <?php foreach ($result_personal as $rs_personal) { ?>
                
                <tr>
                  <td><center><?php echo @$l+=1; ?></center></td>
                  <td><?php echo $rs_personal['list_member_c_p_title_name'];?> <?php echo $rs_personal['list_member_c_p_name'];?> <?php echo $rs_personal['list_member_c_p_surname'];?></td>
                  <td><?php echo $rs_personal['p_position'];?></td>
                  <td><?php echo $rs_personal['t_name'];?></td>
                  <td><?php echo $rs_personal['personal_p_title_name'].$rs_personal['personal_p_name']." ".$rs_personal['personal_p_surname'];?></td>
                  <td><?php echo $rs_personal['st_shortname'];?></td>
                  <td><?php echo DateThai($rs_personal['p_date_borrow']);?></td>
                  <td><?php if($rs_personal['p_date_return']=="0000-00-00"){
                                echo "รอส่งคืน";
                            } else{
                              echo DateThai($rs_personal['p_date_return']);
                            }?>
                  </td>
                  <td><?php echo $rs_personal['p_phone'];?></td>
                  <td><?php echo $rs_personal['p_book_number'];?></td>
                  <td>

                    <p style="margin-bottom: 10px;">
                      <!--<a href="list_member_c_edit.php?p_id=<?php echo $rs_personal['p_id']; ?>" class="btn btn-warning"><i class="fas fa-pencil-alt"></i> edit</a>-->
                      <a href="list_member_c_edit.php?p_id=<?php echo $rs_personal['p_id']; ?>&t_id=<?php echo $rs_personal['t_id']; ?>&p_owner=<?php echo $rs_personal['p_owner']; ?>" class="btn btn-warning"><i class="fas fa-pencil-alt"></i> edit</a>

                    </p>
                  </td>
                  <?php if($ref_l_id==1){ ?>
                    <td>
                      <a href="list_member_c_db.php?p_id=<?php echo $rs_personal['p_id']; ?>&&mem=del" class="del-btn btn btn-danger"  ><i class="fas fas fa-trash"></i> del</a>
                    </td>
                  
                  <?php } ?>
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
      <form action="list_member_c_db.php" method="POST" enctype="multipart/form-data">
        
        <input type="hidden" name="member" value="add">

        <?php if($ref_l_id==18) { ?>
          <input type="hidden" name="p_cross_st" value="18">
        <?php } ?>


        <div class="modal-content">
          <div class="modal-header bg-dark">
            <h5 class="modal-title" id="exampleModalLabel">เพิ่มข้อมูล บุคลากร ในรายการยืมสิทธิ</h5>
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
                            // คิวรี่ข้อมูลมาแสดงในตาราง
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
                            <select name="t_id" class="form-control" class="select2" required>
                                <option value="" >-Selectdata-</option>
                                <?php foreach ($r_t as $rt) { ?>
                                    <option value="<?php echo $rt['t_id']; ?>"><?php echo $rt['t_name']; ?></option>
                                <?php } ?>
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
                      
                      <select name="tp_id" class="form-control" class="select2" required>
                        <option value="" >-Selectdata-</option>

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
                        <option value="" >-Selectdata-</option>

                       
                        <option value="นางสาว">นางสาว</option>  
                        <option value="นาง">นาง</option>
                        <option value="นาย">นาย</option>

                      
                        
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
              <label for="" class="col-sm-2 col-form-label">อีเมลล์</label>
              <div class="col-sm-10">
                <input type="text" name="p_mail" class="form-control" id="p_mail" placeholder="" value="">
              </div>
            </div>

            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">เบอร์โทรศัพท์</label>
              <div class="col-sm-10">
                <input type="text" name="p_phone" class="form-control" id="p_phone" placeholder="" value="">
              </div>
            </div>

            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">วันที่ยืม</label>
              <div class="col-sm-10">
                <input required type="date" name="p_date_borrow" class="form-control" id="p_date_borrow" placeholder="" value="">
              </div>
            </div>
            
            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">วันที่คืน</label>
              <div class="col-sm-10">
                <input type="date" name="p_date_return" class="form-control" id="p_date_return" placeholder="" value="">
              </div>
            </div>

            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">เลขที่หนังสือ</label>
              <div class="col-sm-10">
                <input type="text" name="p_book_number" class="form-control" id="p_book_number" placeholder="เลขที่หนังสือ (ถ้ามี)" value="">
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

  <?php
    function DateThai($strDate)
    {
      $strYear = date("Y",strtotime($strDate))+543;
      $strMonth= date("n",strtotime($strDate));
      $strDay= date("j",strtotime($strDate));
      $strMonthCut = Array("","ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย.","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค.");
      $strMonthThai=$strMonthCut[$strMonth];
      return "$strDay $strMonthThai $strYear";
    }
  ?> 
  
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