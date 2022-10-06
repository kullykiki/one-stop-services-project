<?php $menu = "type";?>



<?php include("header.php"); ?>
<!-- Content Header (Page header) -->

  <?php
    if(isset($_GET['t_id'])){
      $query_type = $conn->prepare("SELECT* FROM type_tbl WHERE t_id=?");
      $query_type->execute([$_GET['t_id']]);
      $row_type = $query_type->fetch(PDO::FETCH_ASSOC);
      //ถ้าคิวรี่ผิดพลาดให้กลับไปหน้า index
      if($query_type->rowCount() < 1){
          header('Location: index.php');
          exit();
      }
    }//isset
    ?>


<section class="content-header">
  <div class="container-fluid">
    <h1>ประเภทสิทธิ</h1>
    </div><!-- /.container-fluid -->
  </section>
  <!-- Main content -->
  <section class="content">
    <div class="card card-gray">
            <div class="card-header ">
              <h3 class="card-title">แก้ไข ประเภทสิทธิ์</h3>
              
            </div>
            <br>
            <div class="card-body">

              <div class="row">
                 
                 <div class="col-md-8">
                   <form action="type_db.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="type" value="edit">
                    <input type="hidden" name="t_id" value="<?php echo $row_type['t_id'];?>">
                    


                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label"> รหัส ประเภทสิทธิ์ </label>
                    <div class="col-sm-10">
                      <input type="text" name="t_code" class="form-control" id="t_code" placeholder="" readonly="" value="<?php echo $row_type['t_code'];?>">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label"> ชื่อประเภทสิทธ์ </label>
                    <div class="col-sm-10">
                      <input type="text" name="t_name" class="form-control" id="t_name" placeholder="" value="<?php echo $row_type['t_name'];?>">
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
  
</body>
</html>