<?php $menu = "index5";?>



<?php include("header.php"); ?>
<!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <h1><br> </h1>
    </div><!-- /.container-fluid -->
  </section>
  <!-- Main content -->
  <section class="content">
    <div class="card card-gray">
      <div class="card-header ">
        <h3 class="card-title">จำนวน (สิทธิ e-LAAS)</h3>
        <div align="right">
  
        </div>
      </div>
      <br>
      <div class="card-body">
        <div class="row">
          
          <div class="col-md-12">

                <script src="highcharts/jquery-1.12.0.min.js"></script>
                <script src="highcharts/highcharts.js"></script>
                <script src="highcharts/data.js"></script>
                <script src="highcharts/exporting.js"></script>

            <?php
              //คิวรี่ข้อมูลมาแสดงใน dashboard
              
              $query_personal = $conn->prepare("
                SELECT st.st_code, st.st_zone, COUNT(st.st_zone) AS All_name

                FROM personal_tbl AS p
                INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                WHERE t.t_code = 'Ac001'
                GROUP BY st.st_zone
                
                
                ");
              $query_personal->execute();
              $result_personal = $query_personal->fetchAll();

             //คิวรี่ข้อมูลมาแสดงในตาราง
              
             $query_personaldashboard = $conn->prepare("
             SELECT  st.st_code, st.st_zone, COUNT(st.st_zone) AS All_name

             FROM personal_tbl AS p
             INNER JOIN status_tbl AS s ON p.s_id = s.s_id
             INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
             INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
             INNER JOIN type_tbl AS t ON p.t_id = t.t_id
             WHERE t.t_code = 'Ac001'
             GROUP BY st.st_zone
             ORDER BY st.st_code
             
             ");
           $query_personaldashboard->execute();
           $result_personaldashboard = $query_personaldashboard->fetchAll();
            ?>


            <div id="container" style="min-width: 310px; height: 410px; margin: 0 auto"></div>
                        <br>

                <table class="table" id="datatable" style="display: none">
                          <thead>
                              <tr>
                        
                                 
                                  <th>ชื่อสำนัก</th>
                                  <th>จำนวนสิทธิตามสำนัก (สิทธิ e-LAAS)</th>
                                  
                              </tr>
                          </thead>
                          <tbody>
                              <?php
                                  foreach($result_personal as $rs_personal){
                                      echo"<tr>";

                                        
                                          echo "<td>".$rs_personal['st_zone']."</td>";
                                          echo "<td>".$rs_personal['All_name']."</td>";
                                          
                                          
                                      echo"</tr>";
                                  }
                              ?>
                          
                          </tbody>
                  </table>

                  <table class="table" id="datatable1" >
                          <thead>
                              <tr>
                        
                                 
                                  <th>ชื่อสำนัก</th>
                                  <th>จำนวนสิทธิตามสำนัก (สิทธิ e-LAAS)</th>
                                  
                              </tr>
                          </thead>
                          <tbody>
                              <?php
                                  foreach($result_personaldashboard as $rs_personaldashboard){
                                      echo"<tr>";

                                        
                                          echo "<td style=width:60%>".$rs_personaldashboard['st_zone']."</td>";
                                          echo "<td>".$rs_personaldashboard['All_name']."</td>";
                                          
                                          
                                      echo"</tr>";
                                  }
                              ?>
                          
                          </tbody>
                  </table>
                  <div class="float-right d-none d-sm-block">
                    <?php
                        echo "<b>จำนวนครั้งที่เข้ารับชม</b>"."<b> ".$_SESSION['countview']." ครั้ง</b>";
                    ?>    
                  </div>

                  <script>

                  
                  $(function () {
                      
                      $('#container').highcharts({
                          data: {
                              table: 'datatable',

                          },

                          credits: {
                              text: 'กลุ่มข้อมูลและมาตรฐานข้อมูลดิจิทัล',
                              //color: '#fff',
                          //enabled: false
                            },



                          chart: {
                              type: 'pie', // column, line, pie, areaspline
                              //backgroundColor: '#2b3034',
                          },
                          title: {
                              text: 'Dashboard แสดงจำนวนสิทธิตามสำนัก (สิทธิ e-LAAS)',
                                style: {
                              //color: '#fff'
                              
                                }

                          },

                          plotOptions: {

                          series: {
                            colorByPoint: true, //ทำให้ เป็นสี ตามแท่ง
                              
                              borderWidth: 2,
                              dataLabels: {
                                  enabled: true,
                                  //format: '{point.y:.1f}%', //แสดง%

                                  style: {
                                //color: '#fff',
                                //borderColor: '#fff',
                                //font: '11px Trebuchet MS, Verdana, sans-serif'
                             },


                              }

                          }
                      },

                          //colors:["#FF5A5E", "#5AD3D1", "#FFC870", "#A8B3C5", "#616774"],//สำหรับเปลี่ยนสี

                          xAxis: {
                          //gridLineWidth: 1,
                          labels: {
                             style: {
                                //color: '#fff',
                                font: '11px Trebuchet MS, Verdana, sans-serif'
                             }
                          },
                          title: {
                            text: 'สำนัก',
                             style: {
                                //color: '#fff',
                                fontWeight: 'bold',
                                fontSize: '12px',
                                fontFamily: 'Trebuchet MS, Verdana, sans-serif'

                             }            
                          }
                       },





                          yAxis: {
                            labels: {
                             style: {
                                //color: '#fff',
                                font: '11px Trebuchet MS, Verdana, sans-serif'
                             }
                          },
                              allowDecimals: false,
                              title: {
                                  text: 'จำนวน',

                                  style: {
                              //color: '#fff'
                              
                                }


                                
                              }
                          },

                          legend: {
                          itemStyle: {

                              //color: '#fff',
                              fontWeight: 'bold'
                          }
                      },
                         
                          
                          tooltip: {

                              formatter: function () {
                                  return '<b>' + this.series.name + '</b><br/>' +
                                      this.point.y + ' ' + this.point.name.toLowerCase();
                              }
                          }

                      });
                  });
                  
                  </script>





            

           
            
      
          </div>
          
        </div>
      </div>
      <div class="card-footer">
        
      </div>
      
    </div>
    
    
    
    
  </section>
  <!-- /.content -->
  
  
  <?php include('footer2.php'); ?>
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
