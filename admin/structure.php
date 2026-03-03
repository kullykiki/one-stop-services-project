<?php $menu = "structure";?>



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
        <h3 class="card-title">จัดการโครงสร้าง</h3>
        <div align="right">
          <button type="button" class="btn btn-light" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-plus"></i> เพิ่มข้อมูล Structure</button>
        </div>
      </div>
      <br>
      <div class="card-body">
        <div class="row">
          
          <div class="col-md-12">
            <script src="http://code.jquery.com/jquery-latest.js"></script>
            <?php
              //คิวรี่ข้อมูลมาแสดงในตาราง
              
              $query_structure = $conn->prepare("SELECT* FROM structure_tbl");
              $query_structure->execute();
              $result_structure = $query_structure->fetchAll();
             
            ?>



            <table id="example1" class="table table-bordered  table-hover table-striped">
              <thead>
                <tr class="danger">
                  <th width="5%"><center>No.</center></th>
                  <th width="10%">รหัสโครงสร้าง </th>
                  <th width="35%">ชื่อโครงสร้าง</th>
                  <th width="20%">edit</th>
                  <th width="20%">del</th>
                  
                </tr>
              </thead>
              <tbody>
                <?php foreach ($result_structure as $rs_structure) { ?>
                
                
                <tr>
                  <td><?php echo @$l+=1; ?></td>
                  <td><?php echo $rs_structure['st_code'];?></td>
                  <td><?php echo $rs_structure['st_name'];?></td>
                  <td>


                    <p style="margin-bottom: 10px;">
                      <a href="structure_edit.php?st_id=<?php echo $rs_structure['st_id']; ?>" class="btn btn-warning"><i class="fas fa-pencil-alt"></i> edit</a>
                    </p>
                    
                    <!-- <a href="level.php?ace=edit&l_id=<?php echo $row_level['l_id'];?>" class="btn btn-warning btn-xs"> edit</a> -->
                  </td>
                  <td><a href="structure_db.php?st_id=<?php echo $rs_structure['st_id']; ?>&&member=del" class="del-btn btn btn-danger"  ><i class="fas fas fa-trash"></i> del</a></td>
                  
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
      <form action="structure_db.php" method="POST" enctype="multipart/form-data">
        
        <input type="hidden" name="structure" value="add">

        <div class="modal-content">
          <div class="modal-header bg-dark">
            <h5 class="modal-title" id="exampleModalLabel">เพิ่มข้อมูล Structure</h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">

            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">รหัสโครงสร้าง </label>
              <div class="col-sm-10">
                <input required type="text" name="st_code" class="form-control" id="st_code" placeholder="" value="">
              </div>
            </div>
           
            
            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">ชื่อโครงสร้าง </label>
              <div class="col-sm-10">
                <input required type="text" name="st_name" class="form-control" id="st_name" placeholder="" value="">
              </div>
            </div>

            <div class="form-group row">
              <label for="" class="col-sm-2 col-form-label">ชื่อย่อโครงสร้าง </label>
              <div class="col-sm-10">
                <input required type="text" name="st_shortname" class="form-control" id="st_shortname" placeholder="" value="">
              </div>
            </div>
            
          </span>
          
          
          
          
          
          
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">ปิด</button>
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> ยืนยัน</button>
        </div>
      </div>
    </form>
  </div>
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