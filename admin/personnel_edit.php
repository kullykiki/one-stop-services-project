<?php $menu = "personnel";?>



<?php include("header.php"); ?>
<!-- Content Header (Page header) -->

  <?php
    if(isset($_GET['tp_id'])){
      $query_personnel = $conn->prepare("SELECT* FROM type_po_tbl WHERE tp_id=?");
      $query_personnel->execute([$_GET['tp_id']]);
      $row_personnel = $query_personnel->fetch(PDO::FETCH_ASSOC);
      //ถ้าคิวรี่ผิดพลาดให้กลับไปหน้า index
      if($query_personnel->rowCount() < 1){
          header('Location: index.php');
          exit();
      }
    }//isset
    ?>


<section class="content-header">
  <div class="container-fluid">
    <h1>ประภทบุคลากร</h1>
    </div><!-- /.container-fluid -->
  </section>
  <!-- Main content -->
  <section class="content">
    <div class="card card-gray">
            <div class="card-header ">
              <h3 class="card-title">แก้ไข ประภทบุคลากร</h3>
              
            </div>
            <br>
            <div class="card-body">

              <div class="row">
                 
                 <div class="col-md-8">
                   <form action="personnel_db.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="personnel" value="edit">
                    <input type="hidden" name="tp_id" value="<?php echo $row_personnel['tp_id'];?>">
                    


                  

                  <div class="form-group row">
                    <label for="" class="col-sm-2 col-form-label">ชื่อประเภทบุคลากร </label>
                    <div class="col-sm-10">
                      <input type="text" name="tp_name" class="form-control" id="tp_name" placeholder="" value="<?php echo $row_personnel['tp_name'];?>">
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