<?php
//echo "<pre>";
//print_r($_SESSION);
//echo "</pre>";
//exit();
require_once __DIR__ . '/session_bootstrap.php';
    if(isset($_POST['mem_username']) && isset($_POST['mem_password'])){
    
    echo '
    <script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';

    require_once 'condb.php';
    
    $mem_username = $_POST['mem_username'];
    $mem_password = sha1($_POST['mem_password']);

    $stmt = $conn->prepare("SELECT mem_id, mem_level, ref_l_id, mem_name, mem_username, mem_img FROM member_tbl WHERE mem_username = :mem_username AND mem_password = :mem_password");
    $stmt->bindParam(':mem_username', $mem_username, PDO::PARAM_STR);
    $stmt->bindParam(':mem_password', $mem_password, PDO::PARAM_STR);
    $stmt->execute();

    if($stmt->rowCount() == 1){
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        session_regenerate_id(true);
        
        $_SESSION['mem_id'] = $row['mem_id'];
        $_SESSION['mem_level'] = $row['mem_level'];
        $_SESSION['ref_l_id'] = $row['ref_l_id'];
        $_SESSION['mem_name'] = $row['mem_name'];
        $_SESSION['mem_img'] = $row['mem_img'];

        // ตรวจสอบ level และ redirect
        if(!empty($_SESSION["ref_l_id"]) && $_SESSION['mem_level'] == "1"){
            header("Location: admin/index.php");
            exit();
        }
        elseif(!empty($_SESSION["ref_l_id"]) && $_SESSION['mem_level'] == "2"){
            header("Location: admin/member.php");
            exit();
        }
        elseif(!empty($_SESSION["ref_l_id"]) && $_SESSION['mem_level'] == "3"){
            header("Location: admin/list_member_struct.php");
            exit();
        }
        else{
            // กรณีที่ไม่ตรงเงื่อนไขใดๆ
            echo '<script>
                setTimeout(function() {
                    swal({
                        title: "เกิดข้อผิดพลาด",
                        text: "ไม่สามารถระบุสิทธิ์การใช้งานได้",
                        type: "warning"
                    }, function() {
                        window.location = "index.php";
                    });
                }, 100);
            </script>';
        }
        
    } else {
        // Username หรือ Password ไม่ถูกต้อง
        echo '<script>
            setTimeout(function() {
                swal({
                    title: "เกิดข้อผิดพลาด",
                    text: "Username หรือ Password ไม่ถูกต้อง ลองใหม่อีกครั้ง",
                    type: "warning"
                }, function() {
                    window.location = "index.php";
                });
            }, 100);
        </script>';
    }
    
    $conn = null;
}

?>