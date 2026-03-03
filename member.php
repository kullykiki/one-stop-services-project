<?php $menu = "member";?>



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
        <h3 class="card-title">ค้นหาสิทธิ ตามชื่อ-สกุล/สำนัก/ประเภทสิทธิ</h3>
        <div align="right">
          <!-- <button type="button" class="btn btn-light" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-plus"></i> เพิ่มข้อมูล บุคลากร</button> -->
        </div>
      </div>
      <br>
      <div class="card-body">
        <div class="row">
          
          <div class="col-md-12">
            <script src="http://code.jquery.com/jquery-latest.js"></script>
            <?php
              //คิวรี่ข้อมูลมาแสดงในตาราง
              
              $query_personal = $conn->prepare("
                SELECT* FROM personal_tbl AS p
                INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                ORDER BY st.st_code ASC
                ");
              $query_personal->execute();
              $result_personal = $query_personal->fetchAll();
             
            ?>



            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr class="danger">
                  <th width="5%"><center>ลำดับที่</center></th>
                  <th width="20%">ชื่อ-สกุล</th>
                  <th width="20%">ตำแหน่ง</th>
                  <th width="10%">ประเภทสิทธิ</th>
                  <th width="20%">สำนัก</th>
                 
                  
                  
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

                  
                  
                </tr>
                <?php }?>
              </tbody>
            </table>

            <div class="float-right d-none d-sm-block">
            <h1><br></h1>
                    <?php
                        echo "<b>จำนวนครั้งที่เข้ารับชม</b>"."<b> ".$_SESSION['countview']." ครั้ง</b>";
                    ?>    
            </div>

            <?php if(isset($_GET['d'])){ ?>
            <div class="flash-data" data-flashdata="<?php echo $_GET['d'];?>"></div>
            <?php } ?>
            <script>
            $('.del-btn').on('click',function(e){
            e.preventDefault();
            const href = $(this).attr('href')
            Swal.fire({
            imageUrl: 'img1.png',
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