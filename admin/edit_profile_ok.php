<?php 
include('../condb.php');

// รับค่า POST
$mem_id = $_POST["mem_id"];
$mem_username = $_POST["mem_username"];
$mem_password = sha1($_POST["mem_password"]); // เข้ารหัสรหัสผ่าน
$mem_img2 = $_POST['mem_img2'];

$date1 = date("Ymd_His");
$numrand = mt_rand();
$upload = $_FILES['mem_img']['name'];
$newname = $mem_img2; // ตั้งค่ารูปภาพเริ่มต้น

if ($upload != '') {
    // ตรวจสอบการอัปโหลดไฟล์
    $path = "../mem_img/";
    $type = strrchr($upload, ".");
    $newname = $numrand . $date1 . $type;
    $path_copy = $path . $newname;

    if (!move_uploaded_file($_FILES['mem_img']['tmp_name'], $path_copy)) {
        echo "<script>alert('Error uploading file');</script>";
        exit();
    }
}

// SQL สำหรับอัปเดตข้อมูล
try {
    $q_mem = $conn->prepare("UPDATE member_tbl SET 
        mem_username = :mem_username,
        mem_password = :mem_password,
        mem_img = :mem_img
        WHERE mem_id = :mem_id");
    $q_mem->bindParam(':mem_id', $mem_id, PDO::PARAM_INT);
    $q_mem->bindParam(':mem_username', $mem_username, PDO::PARAM_STR);
    $q_mem->bindParam(':mem_password', $mem_password, PDO::PARAM_STR);
    $q_mem->bindParam(':mem_img', $newname, PDO::PARAM_STR);

    if ($q_mem->execute()) {
        echo "<script>
                // alert('แก้ไขข้อมูลเรียบร้อย');
                window.location = 'edit_profile.php?mem_id=$mem_id&mem_edit=mem_edit';
              </script>";
    } else {
        $error = $q_mem->errorInfo();
        echo "<script>alert('Error updating profile: " . $error[2] . "');</script>";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit();
}

    





?>