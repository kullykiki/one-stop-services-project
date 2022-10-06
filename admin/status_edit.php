<?php $menu = "status";?>



<?php include("header.php"); ?>
<!-- Content Header (Page header) -->

  <?php
    if(isset($_GET['s_id'])){
      $query_status = $conn->prepare("SELECT* FROM status_tbl WHERE s_id=?");
      $query_status->execute([$_GET['s_id']]);
      $row_status = $query_status->fetch(PDO::FETCH_ASSOC);
      //ถ้าคิวรี่ผิดพลาดให้กลับไปหน้า index
      if($query_status->rowCount() < 1){
          header('Location: index.php');
          exit();
      }
    }//isset
    ?>


<section class="content-header">
  <div class="container-fluid">
    <h1>Ststus</h1>
    </div><!-- /.container-fluid -->
  </section>
  <!-- Main content -->
  <section class="content">
    <div class="card card-gray">
            <div class="card-header ">
              <h3 class="card-title">แก้ไข</h3>
              
            </div>
            <br>
            <div class="card-body">

              <div class="row">
                 
                 <div class="col-md-8">
                   <form action="status_db.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="status" value="edit">
                    <input type="hidden" name="s_id" value="<?php echo $row_status['s_id'];?>">
                    


                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">Status Code </label>
                    <div class="col-sm-10">
                      <input type="text" name="s_code" class="form-control" id="s_code" placeholder="" readonly="" value="<?php echo $row_status['s_code'];?>">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">Status Name </label>
                    <div class="col-sm-10">
                      <input type="text" name="s_name" class="form-control" id="s_name" placeholder="" value="<?php echo $row_status['s_name'];?>">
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
