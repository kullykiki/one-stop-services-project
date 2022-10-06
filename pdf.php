


<?php 

$menu = "pdf";

include("header.php"); 
?>
  <script
  src="https://code.jquery.com/jquery-3.5.1.min.js"
  integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0="
  crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <h1>Report</h1>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

     
              
          





          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Report</h3>
            </div>
            <br>
            <div class="card-body p-1">

              <div class="row">
                <div class="col-md-1">

                 
                  
                </div>


                <div class="col-md-10">

                  <table id="example1" class="table table-bordered table-striped dataTable" role="grid" aria-describedby="example1_info">
                                    <thead>
                                        <tr role="row" class="info">
                                            <th  tabindex="0" rowspan="1" colspan="1" style="width: 7%;">ลำดับ</th>
                                            <th  tabindex="0" rowspan="1" colspan="1" style="width: 15%;">ชื่อ</th>
                                            <th  tabindex="0" rowspan="1" colspan="1" style="width: 15%;">หัวเรื่อง</th>

                                            <th  tabindex="0" rowspan="1" colspan="1" style="width: 5%;">รูป</th>
                                            <th  tabindex="0" rowspan="1" colspan="1" style="width: 20%;">Print</th>

                                            <th  tabindex="0" rowspan="1" colspan="1" style="width: 20%;">Del sweet alert </th>
                                            
                                            
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                        <tr>
                                                <td>
                                                Test
                                                </td>

                                                <td>
                                                   Test1
                                                </td>

                                                <td>
                                                  Test
                                                </td>

                                                <td>
                                                   <img src="f.png" width="50" class="img-circle elevation-2" alt="User Image">
                                                </td>

                                                <td>
                                                  <a class="btn btn-primary btn-sm" href="index2.php" target="_banks">
                                                  <i class="fas fa-file-pdf">
                                                  </i>
                                                  Print
                                              </a>
                                              
                                                </td>
                                                <td> <a class="del-btn btn btn-danger btn-sm" href="del_test.php">
                                                  <i class="fas fa-trash">
                                                  </i>
                                                  Delete 
                                              </a></td>

                                               
                                               
                                            </tr>


                                            <tr>
                                                <td>
                                                Test
                                                </td>

                                                <td>
                                                   Test
                                                </td>

                                                <td>
                                                  Test
                                                </td>

                                                <td>
                                                   <img src="f.png" class="img-circle elevation-2" width="50" alt="User Image">
                                                </td>

                                                <td>
                                                  <a class="btn btn-primary btn-sm" href="index2.php" target="_banks">
                                                  <i class="fas fa-file-pdf">
                                                  </i>
                                                  Print
                                              </a>
                                               
                                                
                                                </td>
                                                </td>
                                                <td> <a class="del-btn btn btn-danger btn-sm" href="del_test.php">
                                                  <i class="fas fa-trash">
                                                  </i>
                                                  Delete 
                                              </a></td>

                                                
                                               
                                            </tr>




                                           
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
                // imageUrl: '../logo',
                imageWidth: 250,
                //imageHeight: 100,
                title: 'Are you sure to delete?',
                text: "You won't be able to revert this!",
                icon: 'warning',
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


                <div class="col-md-1">
                  
                </div>

            </div>

            </div>
              
          </div>



          

          
        

          


        </div>
        <!-- /.col -->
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
