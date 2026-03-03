<?php require_once __DIR__ . '/session_bootstrap.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>ระบบบริหารจัดการสิทธิสำนักงานการตรวจเงินแผ่นดิน</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="" href="img1.png" />
  <!-- Font Awesome -->
 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- iCheck for checkboxes and radio inputs -->
  <link rel="stylesheet" href="assets/icheck-bootstrap.min.css">
  <!-- DataTables -->

  <link rel="stylesheet" href="assets/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="assets/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="assets/buttons.bootstrap4.min.css">
  
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">

  <!-- jQuery และ Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- <link rel="stylesheet" href="assets/dataTables.bootstrap4.css"> -->
  <!-- Custom CSS -->
  
  <link rel="stylesheet" href="assets/adminlte.min.css">
  <link rel="stylesheet" href="assets/custom.css">
  <!-- เพิ่ม cache busting parameter ในไฟล์ HTML -->
  <link rel="stylesheet" href="assets/custom.css?v=1.1">

  <!-- Hamster CSS -->
  <link rel="stylesheet" href="assets/hamster.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="assets/select2.min.css">
  <link rel="stylesheet" href="assets/select2-bootstrap4.min.css">

  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

  <link href="https://fonts.googleapis.com/css?family=Kanit:400" rel="stylesheet">

  <link href="assets/tagsinput.css?v=11" rel="stylesheet" type="text/css">

  <!-- ckeditor -->
  <script src="assets/ckeditor.js"></script>



  <style type="text/css">
    body {
      font-family: 'Kanit', sans-serif;
      font-size: 14px;
      
    }
    @media print{
      .btn{
        display: none; /* ซ่อน  */
      }
    }
  
  </style>

</head>


<?php

include('condb.php')


//clear session
//unset($_SESSION['mem_name']);//clear session บางตัว
// session_destroy();
?>