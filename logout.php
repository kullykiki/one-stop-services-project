<?php 
require_once __DIR__ . '/session_bootstrap.php';
session_destroy(); //เคลียร์ค่า session
 header('Location: index.php'); //Logout เรียบร้อยและกระโดดไปหน้าตามที่ต้องการ
?>