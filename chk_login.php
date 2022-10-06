<?php

  //print_r($_POST); //ตรวจสอบมี input อะไรบ้าง และส่งอะไรมาบ้าง 
 //ถ้ามีค่าส่งมาจากฟอร์ม
session_start();
    if(isset($_POST['mem_username']) && isset($_POST['mem_password']) ){
    // sweet alert 
    echo '
    <script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';

    //ไฟล์เชื่อมต่อฐานข้อมูล
    require_once 'condb.php';
    //ประกาศตัวแปรรับค่าจากฟอร์ม
    $mem_username = $_POST['mem_username'];
    $mem_password = sha1($_POST['mem_password']); //เก็บรหัสผ่านในรูปแบบ sha1 

    //check username  & password
      $stmt = $conn->prepare("SELECT mem_id, ref_l_id, mem_name, mem_img FROM member_tbl WHERE mem_username = :mem_username AND mem_password = :mem_password");
      $stmt->bindParam(':mem_username', $mem_username , PDO::PARAM_STR);
      $stmt->bindParam(':mem_password', $mem_password , PDO::PARAM_STR);
      $stmt->execute();//สั่งให้ทำงาน

      //กรอก username & password ถูกต้อง
      if($stmt->rowCount() == 1){
        //fetch เพื่อเรียกคอลัมภ์ที่ต้องการไปสร้างตัวแปร session
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        //สร้างตัวแปร session
        $_SESSION['mem_id'] = $row['mem_id'];
        $_SESSION['ref_l_id'] = $row['ref_l_id'];
        $_SESSION['mem_name'] = $row['mem_name'];
        $_SESSION['mem_img'] = $row['mem_img'];

        //เช็คว่ามีตัวแปร session อะไรบ้าง
        // echo "<pre>";
        // print_r($_SESSION);
        // echo "</pre>";
        //exit();

          if($_SESSION["ref_l_id"]=="1"){ //ถ้าเป็น admin ให้กระโดดไปหน้า admin_page.php
                                    //echo "Are Your Admin";
                                    //exit();
          Header("Location: admin/index.php");

          }
          elseif($_SESSION["ref_l_id"]=="2"){  

          Header("Location: admin/");
          }

      }else{ //ถ้า username or password ไม่ถูกต้อง

         echo '<script>
                       setTimeout(function() {
                        swal({
                            title: "เกิดข้อผิดพลาด",
                             text: "Username หรือ Password ไม่ถูกต้อง ลองใหม่อีกครั้ง",
                            type: "warning"
                        }, function() {
                            window.location = "index.php"; //หน้าที่ต้องการให้กระโดดไป
                        });
                      }, 100);
                  </script>';
              $conn = null; //close connect db
            } //else
    } //isset 
   
    ?>