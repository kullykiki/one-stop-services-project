<?php $menu = "structure";?>



<?php include("header.php"); ?>
<!-- Content Header (Page header) -->

  <?php
    if(isset($_GET['st_id'])){
      $query_structure = $conn->prepare("SELECT* FROM structure_tbl WHERE st_id=?");
      $query_structure->execute([$_GET['st_id']]);
      $row_structure = $query_structure->fetch(PDO::FETCH_ASSOC);
      //ถ้าคิวรี่ผิดพลาดให้กลับไปหน้า index
      if($query_structure->rowCount() < 1){
          header('Location: index.php');
          exit();
      }
    }//isset
    ?>


<section class="content-header">
  <div class="container-fluid">
    <h1>Structure (โครงสร้าง)</h1>
    </div><!-- /.container-fluid -->
  </section>
  <!-- Main content -->
  <section class="content">
    <div class="card card-gray">
            <div class="card-header ">
              <h3 class="card-title">แก้ไข โครงสร้าง</h3>
              
            </div>
            <br>
            <div class="card-body">

              <div class="row">
                 
                 <div class="col-md-8">
                   <form action="structure_db.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="structure" value="edit">
                    <input type="hidden" name="st_id" value="<?php echo $row_structure['st_id'];?>">
                    


                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">Status Code </label>
                    <div class="col-sm-10">
                      <input type="text" name="st_code" class="form-control" id="st_code" placeholder="" readonly="" value="<?php echo $row_structure['st_code'];?>">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">ชื่อโครงสร้าง </label>
                    <div class="col-sm-10">
                      <input type="text" name="st_name" class="form-control" id="st_name" placeholder="" value="<?php echo $row_structure['st_name'];?>">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">ชื่อย่อ </label>
                    <div class="col-sm-10">
                      <input type="text" name="st_shortname" class="form-control" id="st_shortname" placeholder="" value="<?php echo $row_structure['st_shortname'];?>">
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