<?php $menu = "member_report";?>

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
        <h3 class="card-title">ส่งออกข้อมูลสิทธิในครอบครอง</h3>
      </div><br>
      <div class="card-body">
        <div class="row">
          
          <div class="col-md-12">
            <script src="http://code.jquery.com/jquery-latest.js"></script>

                <?php $ref_l_id = $_SESSION['ref_l_id'];
                      @$search = $_POST['search'];
                      @$type = $_POST['t_id'];
                      @$structure = $_POST['st_id'];
                ?>
            <form action="" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="search" value="search">
                      <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                          <div class="modal-header bg-dark">
                            <h5 class="modal-title" id="exampleModalLabel">กรุณาเลือกเงื่อนไขการส่งออก</h5>
                          </div>
                            <div class="modal-body">

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">โครงสร้าง </label>
                                  <div class="col-sm-10">

                                    <?php
                                      //คิวรี่ข้อมูลมาแสดงในตาราง
                                        $q_st = $conn->prepare("
                                          SELECT* FROM structure_tbl ");
                                        $q_st->execute();
                                        $r_st = $q_st->fetchAll();
                                      
                                    ?>
                                    
                                    <select name="st_id" class="form-control select2" required>
                                    
                                        <option value="" disabled selected>-Selectdata-</option>
                                        <option value="0" <?php if ($structure == '0') echo 'selected'; ?>>ส่วนราชการทั้งหมด</option>
                                      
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

                                    $q_t = $conn->prepare("
                                    SELECT t.t_id, t.t_code, t.t_name

                                    FROM personal_tbl AS p
                                    INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                                    INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                                    GROUP BY t.t_id
                                    ");
                                    $q_t->execute();
                                    $r_t = $q_t->fetchAll();

                                  ?>  
                                  
                                  <select name="t_id" class="form-control select2" required>
                                    <option value="">-Selectdata-</option>
                                    <option value="0" <?php if ($type == '0') echo 'selected'; ?>>ทั้งหมด</option>
                                    
                                    <?php foreach ($r_t as $rt) { ?>

                                    <option value="<?php echo $rt['t_id']; ?>" <?php if ($type == $rt['t_id']) echo 'selected'; ?>><?php echo $rt['t_name']; ?></option>

                                    <?php } ?>

                                  </select>

                                  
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
                          
                                if($search=="search"){
                                  
                                    //คิวรี่ข้อมูลรายการสิทธิในครอบครองมาแสดงในตาราง/แบ่งสำนัก/ทั้งกรม

                                    if(in_array($ref_l_id, [1, 2, 4, 8, 9]) and $type=='0'){ //แสดงรายการสิทธิในครอบครองทั้งหมดในส่วนราชการ ทุกประเภทสิทธิ
                                      $query_personal = $conn->prepare("
                                      SELECT* FROM personal_tbl AS p
                                      INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                                      INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                                      INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                                      INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                                      WHERE p.p_status = 'a'
                                      ORDER BY st.st_id ASC
                                        ");
                                      $query_personal->execute();
                                      $result_personal = $query_personal->fetchAll();

                                    }else if(in_array($ref_l_id, [1, 2, 4, 8, 9]) and $type!='0'){ //แสดงรายการสิทธิในครอบครองทั้งหมดในส่วนราชการ แยกประเภทสิทธิ
                                      $query_personal = $conn->prepare("
                                      SELECT* FROM personal_tbl AS p
                                      INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                                      INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                                      INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                                      INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                                      WHERE t.t_id = '$type' and p.p_status = 'a'
                                      ORDER BY st.st_id ASC
                                      ");
                                      $query_personal->execute();
                                      $result_personal = $query_personal->fetchAll();

                                    }else if(in_array($ref_l_id, [1, 2, 4, 8, 9]) and $type=='0'){ //แสดงรายการสิทธิในครอบครองแยกสำนัก แสดงสิทธิทั้งหมด
                                      $query_personal = $conn->prepare("
                                      SELECT* FROM personal_tbl AS p
                                      INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                                      INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                                      INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                                      INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                                      WHERE p.st_id = '$structure' and p.p_status = 'a'
                                      ORDER BY st.st_id ASC
                                      ");
                                      $query_personal->execute();
                                      $result_personal = $query_personal->fetchAll();

                                    }else if(in_array($ref_l_id, [1, 2, 4, 8, 9]) and $type!='0'){ //แสดงรายการสิทธิแยกสำนัก แยกประเภทสิทธิ
                                      $query_personal = $conn->prepare("
                                      SELECT* FROM personal_tbl AS p
                                      INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                                      INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                                      INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                                      INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                                      WHERE p.st_id = '$structure' AND t.t_id = '$type' and p.p_status = 'a'
                                      ORDER BY st.st_id ASC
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
                                            <?php if ($type == 3 or $type == 4) { ?>
                                              <th width="15%">หมายเลข:ID</th>
                                            <?php } ?>
                                          <th width="20%">โครงสร้างสำนัก</th>
                                        
                                        </tr>
                                      </thead>
                                      <tbody>

                                        <?php foreach ($result_personal as $rs_personal) { ?>
                                        
                                          <tr>
                                            <td><?php echo @$l+=1; ?></td>
                                            <td><?php echo $rs_personal['p_title_name'];?> <?php echo $rs_personal['p_name'];?> <?php echo $rs_personal['p_surname'];?></td>
                                            <td><?php echo $rs_personal['p_position'];?></td>
                                            <td><?php echo $rs_personal['t_name'];?></td>
                                            <?php if ($type == 3 or $type == 4) { ?>
                                                <td><?php echo $rs_personal['p_serial_number'];?></td>
                                            <?php } ?>
                                            <td><?php echo $rs_personal['st_name'];?></td>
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