<?php $menu = "list_member_c_report";?>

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
        <h3 class="card-title">รายงานรายการยืม</h3>
      </div><br>
      <div class="card-body">
        <div class="row">
          
          <div class="col-md-12">
            <script src="http://code.jquery.com/jquery-latest.js"></script>

                <?php $ref_l_id = $_SESSION['ref_l_id'];
                      @$search = $_POST['search'];
                      @$type = $_POST['t_id'];
                      @$structure = $_POST['st_id'];
                      $p_date_start = isset($_POST['p_date_start']) ? $_POST['p_date_start'] : '';
                      $p_date_end = isset($_POST['p_date_end']) ? $_POST['p_date_end'] : '';
                ?>
            <form action="" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="search" value="search">
                      <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                          <div class="modal-header bg-dark">
                            <h5 class="modal-title" id="exampleModalLabel">กรุณาเลือกเงื่อนไขการเรียกดูข้อมูล</h5>
                          </div>
                            <div class="modal-body">

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">โครงสร้าง </label>
                                  <div class="col-sm-10">

                                    <?php
                                    //คิวรี่ข้อมูลมาแสดงในตาราง
                                      if($ref_l_id !=1){
                                        $q_st = $conn->prepare("
                                          SELECT* FROM structure_tbl WHERE st_id='$ref_l_id'");
                                        $q_st->execute();
                                        $r_st = $q_st->fetchAll();
                                      }else{
                                        $q_st = $conn->prepare("
                                          SELECT* FROM structure_tbl ");
                                        $q_st->execute();
                                        $r_st = $q_st->fetchAll();
                                      }
                                    ?>
                                    
                                    <select name="st_id" class="form-control" class="select2" required>
                                    

                                      <?php if ($ref_l_id == 1) { ?>
                                        <option value="">-Selectdata-</option>
                                        <option value="0" <?php if ($structure == '0') echo 'selected'; ?>>ส่วนราชการทั้งหมด</option>
                                      <?php }else{ ?>
                                            <option disabled>-Selectdata-</option>
                                      <?php } ?>
                                      
                                      <?php foreach ($r_st as $rst) {?>
                                  
                                        <option value="<?php echo $rst['st_id']; ?>" <?php if ($structure == $rst['st_id']) echo 'selected'; ?>><?php echo $rst['st_name']; ?></option>
                                      <?php } ?>
                                    </select>
                                  
                                  </div>
                                </div>


                              <div class="form-group row">
                                <label for="" class="col-sm-2 col-form-label">ประเภทสิทธิ </label>
                                <div class="col-sm-10">

                                  <?php
                                  //คิวรี่ข้อมูลมาแสดงในตาราง
                                  if($ref_l_id !=1){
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
                                  }else{
                                    $q_t = $conn->prepare("
                                    SELECT t.t_id, t.t_code, t.t_name

                                    FROM personal_tbl AS p
                                    INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                                    INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                                    GROUP BY t.t_id
                                    ");
                                    $q_t->execute();
                                    $r_t = $q_t->fetchAll();
                                  }
                                  
                                
                                  ?>  
                                  
                                  <select name="t_id" class="form-control" class="select2" required>
                                    <option value="">-Selectdata-</option>
                                    <option value="0" <?php if ($type == '0') echo 'selected'; ?>>ทั้งหมด</option>
                                    <?php foreach ($r_t as $rt) { ?>

                                    <option value="<?php echo $rt['t_id']; ?>" <?php if ($type == $rt['t_id']) echo 'selected'; ?>><?php echo $rt['t_name']; ?></option>

                                    <?php } ?>

                                  </select>

                                  
                                </div>
                              </div>

                              <div class="form-group row">
                                  <label for="" class="col-sm-2 col-form-label">ช่วงเวลา </label>
                                  <div class="col-sm-10">
                                      <div class="input-group">
                                          <input type="date" name="p_date_start" class="form-control" id="p_date_start" placeholder="" value="<?php echo $p_date_start; ?>">
                                          <div class="input-group-append input-group-prepend">
                                              <span class="input-group-text">ถึง</span>
                                          </div>
                                          <input type="date" name="p_date_end" class="form-control" id="p_date_end" placeholder="" value="<?php echo $p_date_end; ?>">
                                      </div>
                                  </div>
                              </div>


                              <div class="modal-footer">
                                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> ค้นหา</button>
                              </div>
                            </div>
                        </div>
                    </div>
            </form>
                          <?php
                          
                                if(isset($_POST['search'])){
                                  // รับค่าจากฟอร์ม
                                    $p_date_start = $_POST['p_date_start'];
                                    $p_date_end = $_POST['p_date_end'];

                                    // ตรวจสอบและจัดรูปแบบวันที่
                                    if (!empty($p_date_start)) {
                                        $p_date_start = date("Y-m-d", strtotime($p_date_start));
                                    }
                                    if (!empty($p_date_end)) {
                                        $p_date_end = date("Y-m-d", strtotime($p_date_end));
                                    }

                                    // เพิ่มเงื่อนไขช่วงเวลาลงใน query
                                    $date_condition = "";
                                    if (!empty($p_date_start) && !empty($p_date_end)) {
                                        $date_condition = "AND p.p_date_borrow BETWEEN '$p_date_start' AND '$p_date_end'";
                                    } elseif (!empty($p_date_start)) {
                                        $date_condition = "AND p.p_date_borrow >= '$p_date_start'";
                                    } elseif (!empty($p_date_end)) {
                                        $date_condition = "AND p.p_date_borrow <= '$p_date_end'";
                                    }
                                  
                                    //คิวรี่ข้อมูลรายการยืมสิทธิมาแสดงในตาราง check แบ่งสำนัก/ประเภทสิทธิ/user
                                  
                                    if($ref_l_id!=1 and $type!='0'){ // แสดงรายการยืมสิทธิแยกสำนัก/แยกประเภทสิทธิในสำนัก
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
                                      WHERE p.st_id = '$ref_l_id' AND t.t_id = '$type' $date_condition
                                      ORDER BY p_date_borrow DESC
                                      ");
                                  
                                      $query_personal->execute();
                                      $result_personal = $query_personal->fetchAll();
                                      
                                    }else if($ref_l_id!=1 and $type=='0'){ //แสดงรายการยืมสิทธิแยกสำนัก/แยกประเภทสิทธิในสำนัก/ทุกประเภทสิทธิ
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
                                      WHERE p.st_id = '$ref_l_id' $date_condition
                                      ORDER BY p_date_borrow DESC
                                      ");
                                      $query_personal->execute();
                                      $result_personal = $query_personal->fetchAll();

                                    //คิวรี่ข้อมูลรายการยืมสิทธิมาแสดงในตาราง check แบ่งสำนัก/ประเภทสิทธิ/admin
                                    }else if($ref_l_id==1 and $structure=='0' and $type=='0'){ //แสดงรายการยืมสิทธิทั้งหมดในส่วนราชการ ทุกประเภทสิทธิ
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
                                      $date_condition
                                      ORDER BY p_date_borrow DESC
                                      ");
                                      $query_personal->execute();
                                      $result_personal = $query_personal->fetchAll();

                                    }else if($ref_l_id==1 and $structure=='0' and $type!='0'){ //แสดงรายการยืมสิทธิทั้งหมดในส่วนราชการ แยกประเภทสิทธิ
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
                                      WHERE t.t_id = '$type' $date_condition
                                      ORDER BY p_date_borrow DESC
                                      ");
                                      $query_personal->execute();
                                      $result_personal = $query_personal->fetchAll();

                                    }else if($ref_l_id==1 and $structure!='0' and $type=='0'){ //แสดงรายการยืมสิทธิแยกสำนัก/ทุกประเภทสิทธิ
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
                                      WHERE p.st_id = '$structure' $date_condition
                                      ORDER BY p_date_borrow DESC
                                      ");
                                      $query_personal->execute();
                                      $result_personal = $query_personal->fetchAll();

                                    }else if($ref_l_id==1 and $structure!='0' and $type!='0'){ //แสดงรายการยืมสิทธิแยกสำนัก แยกประเภทสิทธิ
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
                                      WHERE p.st_id = '$structure' AND t.t_id = '$type' $date_condition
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
                                        <th width="25%"><center>ชื่อ-สกุล</center></th>
                                        <th width="20%"><center>ตำแหน่ง</center></th>
                                        <th width="5%"><center>ประเภทสิทธิ</center></th>
                                        <th width="10%"><center>เจ้าของสิทธิ</center></th>
                                        <th width="5%"><center>สำนัก</center></th>
                                        <th width="10%"><center>วันที่ยืม</center></th>
                                        <th width="10%"><center>วันที่คืน</center></th>
                                        <th width="10%"><center>เบอร์ติดต่อ</center></th>
                                        

                                      </tr>
                                    </thead>
                                    <tbody>

                                    <?php foreach ($result_personal as $rs_personal) { ?>
                                      
                                      <tr>
                                        <td><center><?php echo @$l+=1; ?></center></td>
                                        <td><?php echo $rs_personal['list_member_c_p_title_name'];?> <?php echo $rs_personal['list_member_c_p_name'];?> <?php echo $rs_personal['list_member_c_p_surname'];?></td>
                                        <td><?php echo $rs_personal['p_position'];?></td>
                                        <td><?php echo $rs_personal['t_name'];?></td>
                                        <td><?php echo $rs_personal['personal_p_title_name'];?> <?php echo $rs_personal['personal_p_name'];?> <?php echo $rs_personal['personal_p_surname'];?></td>
                                        <td><?php echo $rs_personal['st_shortname'];?></td>
                                        <td><?php echo DateThai($rs_personal['p_date_borrow']);?></td>
                                        <td><?php if($rs_personal['p_date_return']=="0000-00-00"){
                                                      echo "รอส่งคืน";
                                                  } else{
                                                    echo DateThai($rs_personal['p_date_return']);
                                                  }?>
                                        </td>
                                        <td><?php echo $rs_personal['p_phone'];?></td>
                                      </tr>
                                    <?php }?>

                                    </tbody>
                                  </table>
                          <?php }?>
                          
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
      <div class="card-footer"></div>
      
    </div>

  </section>
  <!-- /.content -->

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
  
</body>
</html>