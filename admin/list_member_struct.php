<?php $menu = "list_member_struct";?>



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
        <h3 class="card-title">จำนวนสิทธิทั้งหมด</h3>
        <div align="right">
  
        </div>
      </div>
      <br>
      <div class="card-body">
        <div class="row">
          
          <div class="col-md-12">

                <script src="../highcharts/jquery-1.12.0.min.js"></script>
                <script src="../highcharts/highcharts.js"></script>
                <script src="../highcharts/data.js"></script>
                <script src="../highcharts/exporting.js"></script>

            <?php
              //คิวรี่ข้อมูลมาแสดงในตาราง Dashboard
              $ref_l_id = $_SESSION['ref_l_id'];
              if($ref_l_id!=1){
                $query_personal = $conn->prepare("
                  SELECT t.t_code, t.t_name, COUNT(t.t_name) AS All_name

                  FROM personal_tbl AS p
                  INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                  INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                  INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                  INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                  WHERE p.st_id = '$ref_l_id'
                  GROUP BY t.t_code
                  ORDER BY All_name DESC
                  ");
                $query_personal->execute();
                $result_personal = $query_personal->fetchAll();

               //คิวรี่ข้อมูลมาแสดงในตาราง ผู้ถือครองสิทธิ
                $query_personal1 = $conn->prepare("
                  SELECT* FROM personal_tbl AS p
                  INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                  INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                  INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                  INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                  WHERE p.st_id = '$ref_l_id'
                  ORDER BY p.t_id ASC
                  ");
                $query_personal1->execute();
                $result_personal1 = $query_personal1->fetchAll();
                
              }else{
                //คิวรี่ข้อมูลมาแสดงในตาราง Dashboard
                $query_personal = $conn->prepare("
                  SELECT t.t_code, t.t_name, COUNT(t.t_name) AS All_name

                  FROM personal_tbl AS p
                  INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                  INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                  INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                  INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                  GROUP BY t.t_code
                  
                  ");
                $query_personal->execute();
                $result_personal = $query_personal->fetchAll();

                //คิวรี่ข้อมูลมาแสดงในตาราง ผู้ถือครองสิทธิ
                $query_personal1 = $conn->prepare("
                  SELECT* FROM personal_tbl AS p
                  INNER JOIN status_tbl AS s ON p.s_id = s.s_id
                  INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
                  INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
                  INNER JOIN type_tbl AS t ON p.t_id = t.t_id
                  ORDER BY p.t_id ASC
                  ");
                $query_personal1->execute();
                $result_personal1 = $query_personal1->fetchAll();
              }
            ?>


            <div id="container" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                        <br>

                <table class="table" id="datatable" >
                          <thead>
                              <tr>

                                  <th>ประเภทสิทธิ</th>
                                  <th>จำนวนสิทธิ</th>
                                  
                              </tr>
                          </thead>
                          <tbody>
                              <?php
                                  foreach($result_personal as $rs_personal){
                                      echo"<tr>";

                                          echo "<td>".$rs_personal['t_name']."</td>";
                                          echo "<td>".$rs_personal['All_name']."</td>";
                                          
                                          
                                      echo"</tr>"; 
                                  }
                              ?>
                          
                          </tbody>
                  </table>

                  <hr style="height:2px;border-width:0;color:gray;background-color:gray">
                  <table class="table table-bordered table-striped" id="datatable1" >
                          <thead>
                              <tr>
                                  <th><center>No.</center></th>
                                  <th>ผู้ครอบครองสิทธิ</th>
                                  <th>ตำแหน่ง</th>
                                  <th>ประเภทสิทธิ</th>
                                  
                              </tr>
                          </thead>
                          <tbody>
                              <?php
                                  foreach($result_personal1 as $rs_personal1){
                                      echo"<tr>";
                                          echo "<td>"."<center>".@$l+=1;
                                          echo "<td>".$rs_personal1['p_title_name'].$rs_personal1['p_name']." ".$rs_personal1['p_surname']."</td>";
                                          echo "<td>".$rs_personal1['p_position']."</td>";
                                          echo "<td>".$rs_personal1['t_name']."</td>";
                                          
                                      echo"</tr>"; 
                                  }
                              ?>
                          
                          </tbody>
                  </table>


                  <script>

                  
                  $(function () {
    
                            $('#container').highcharts({
                                data: {
                                    table: 'datatable',
                                },

                                credits: {
                                    text: 'กลุ่มข้อมูลและมาตรฐานข้อมูลดิจิทัล',
                                    style: {
                                        color: '#667eea',
                                        fontSize: '12px'
                                    }
                                },

                                chart: {
                                    type: 'column',
                                    backgroundColor: 'rgba(255, 255, 255, 0.95)',
                                    borderRadius: 15,
                                    style: {
                                        fontFamily: 'Kanit, sans-serif'
                                    },
                                    animation: {
                                        duration: 1000,
                                        easing: 'easeOutQuart'
                                    }
                                },

                                title: {
                                    text: 'Dashboard แสดงสิทธิทั้งหมด',
                                    style: {
                                        color: '#333',
                                        fontSize: '24px',
                                        fontWeight: 'bold',
                                        fontFamily: 'Kanit, sans-serif'
                                    },
                                    margin: 30
                                },

                                plotOptions: {
                                    series: {
                                        colorByPoint: true,
                                        borderWidth: 0,
                                        borderRadius: 8,
                                        dataLabels: {
                                            enabled: true,
                                            style: {
                                                color: '#333',
                                                fontSize: '14px',
                                                fontWeight: 'bold',
                                                textOutline: '1px contrast'
                                            },
                                            formatter: function() {
                                                return '<b>' + this.y + '</b>';
                                            }
                                        },
                                        animation: {
                                            duration: 1500,
                                            easing: 'easeOutBounce'
                                        },
                                        point: {
                                            events: {
                                                mouseOver: function() {
                                                    this.graphic.animate({
                                                        scaleX: 1.1,
                                                        scaleY: 1.1
                                                    }, 200);
                                                },
                                                mouseOut: function() {
                                                    this.graphic.animate({
                                                        scaleX: 1,
                                                        scaleY: 1
                                                    }, 200);
                                                }
                                            }
                                        }
                                    },
                                    column: {
                                        shadow: {
                                            color: 'rgba(0, 0, 0, 0.15)',
                                            offsetX: 2,
                                            offsetY: 2,
                                            opacity: 0.5,
                                            width: 5
                                        }
                                    }
                                },

                                // Modern gradient colors
                                colors: [
                                    {
                                        linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },
                                        stops: [
                                            [0, '#4FC3F7'],
                                            [1, '#29B6F6']
                                        ]
                                    },
                                    {
                                        linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },
                                        stops: [
                                            [0, '#81C784'],
                                            [1, '#66BB6A']
                                        ]
                                    },
                                    {
                                        linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },
                                        stops: [
                                            [0, '#FFB74D'],
                                            [1, '#FFA726']
                                        ]
                                    },
                                    {
                                        linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },
                                        stops: [
                                            [0, '#F06292'],
                                            [1, '#EC407A']
                                        ]
                                    },
                                    {
                                        linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },
                                        stops: [
                                            [0, '#7986CB'],
                                            [1, '#5C6BC0']
                                        ]
                                    },
                                    {
                                        linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },
                                        stops: [
                                            [0, '#A1887F'],
                                            [1, '#8D6E63']
                                        ]
                                    },
                                    {
                                        linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },
                                        stops: [
                                            [0, '#90A4AE'],
                                            [1, '#78909C']
                                        ]
                                    },
                                    {
                                        linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },
                                        stops: [
                                            [0, '#CE93D8'],
                                            [1, '#BA68C8']
                                        ]
                                    }
                                ],

                                xAxis: {
                                    labels: {
                                        style: {
                                            color: '#666',
                                            fontSize: '12px',
                                            fontFamily: 'Kanit, sans-serif'
                                        }
                                    },
                                    title: {
                                        text: 'ชื่อสิทธิ',
                                        style: {
                                            color: '#667eea',
                                            fontWeight: 'bold',
                                            fontSize: '14px',
                                            fontFamily: 'Kanit, sans-serif'
                                        }
                                    },
                                    gridLineColor: 'rgba(102, 126, 234, 0.1)',
                                    lineColor: 'rgba(102, 126, 234, 0.3)',
                                    tickColor: 'rgba(102, 126, 234, 0.3)'
                                },

                                yAxis: {
                                    labels: {
                                        style: {
                                            color: '#666',
                                            fontSize: '12px',
                                            fontFamily: 'Kanit, sans-serif'
                                        }
                                    },
                                    allowDecimals: false,
                                    title: {
                                        text: 'จำนวน',
                                        style: {
                                            color: '#667eea',
                                            fontWeight: 'bold',
                                            fontSize: '14px',
                                            fontFamily: 'Kanit, sans-serif'
                                        }
                                    },
                                    gridLineColor: 'rgba(102, 126, 234, 0.1)',
                                    lineColor: 'rgba(102, 126, 234, 0.3)',
                                    tickColor: 'rgba(102, 126, 234, 0.3)'
                                },

                                legend: {
                                    enabled: false // ซ่อน legend เพราะใช้ colorByPoint
                                },
                                
                                tooltip: {
                                    backgroundColor: 'rgba(255, 255, 255, 0.95)',
                                    borderColor: '#667eea',
                                    borderRadius: 10,
                                    borderWidth: 2,
                                    shadow: {
                                        color: 'rgba(0, 0, 0, 0.2)',
                                        offsetX: 3,
                                        offsetY: 3,
                                        opacity: 0.3,
                                        width: 5
                                    },
                                    style: {
                                        color: '#333',
                                        fontSize: '14px',
                                        fontFamily: 'Kanit, sans-serif'
                                    },
                                    formatter: function () {
                                        return '<div style="text-align: center; padding: 5px;">' +
                                              '<b style="color: #667eea; font-size: 16px;">' + this.point.name + '</b><br/>' +
                                              '<span style="color: #333; font-size: 14px;">จำนวน: </span>' +
                                              '<b style="color: #764ba2; font-size: 16px;">' + this.point.y + '</b>' +
                                              '</div>';
                                    }
                                },

                                // เพิ่ม responsive design
                                responsive: {
                                    rules: [{
                                        condition: {
                                            maxWidth: 500
                                        },
                                        chartOptions: {
                                            title: {
                                                style: {
                                                    fontSize: '18px'
                                                }
                                            },
                                            plotOptions: {
                                                series: {
                                                    dataLabels: {
                                                        style: {
                                                            fontSize: '12px'
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }]
                                }
                            });

                            // เพิ่มเอฟเฟกต์ Loading
                            $('#container').addClass('loading-chart');
                            
                            setTimeout(function() {
                                $('#container').removeClass('loading-chart');
                            }, 1000);

                            // เพิ่ม Animation เมื่อ Scroll
                            $(window).scroll(function() {
                                var chartPosition = $('#container').offset().top;
                                var scrollPosition = $(window).scrollTop() + $(window).height();
                                
                                if (scrollPosition > chartPosition) {
                                    $('#container').addClass('pulse');
                                    setTimeout(function() {
                                        $('#container').removeClass('pulse');
                                    }, 2000);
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