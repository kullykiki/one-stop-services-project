<?php 
include('../condb.php');

// echo "<pre>";
// print_r($_POST);
// print_r($_FILES);
// echo "</pre>";

// exit();


@$status = $_POST['status'];
if ($status == "add") {

	// echo "<pre>";
	// print_r($_POST);
	// echo "</pre>";

	//exit();

	// $s_code = mysqli_real_escape_string($conn,$_POST["s_code"]);
	// $s_name = mysqli_real_escape_string($conn,$_POST["s_name"]);
	$s_code = $_POST['s_code'];
	$s_name = $_POST['s_name'];
	//sql insert
    $q_status = $conn->prepare("INSERT INTO status_tbl (s_code, s_name)
    						VALUES (:s_code, :s_name)");
    $q_status->bindParam(':s_code', $s_code, PDO::PARAM_STR);
    $q_status->bindParam(':s_name', $s_name , PDO::PARAM_STR);
    $result_status = $q_status->execute();

    if($result_status){
	echo "<script type='text/javascript'>";
	//echo "alert('เพิ่มข้อมูลเรียบร้อย');";
	echo "window.location = 'status.php?status_add=status_add'; ";
	echo "</script>";
	}else{
	echo "<script type='text/javascript'>";
	echo "window.location = 'status.php?status_add_error=status_add_error'; ";
	echo "</script>";
	}

}elseif ($status == "edit") {
	echo "<pre>";
	print_r($_POST);
	echo "</pre>";
 	//exit();
 	$s_id = $_POST['s_id'];
 	$s_code = $_POST['s_code'];
	$s_name = $_POST['s_name'];


 	//sql update
	$q_status = $conn->prepare("UPDATE  status_tbl SET s_code=:s_code, s_name=:s_name WHERE s_id=:s_id");
	$q_status->bindParam(':s_id', $s_id , PDO::PARAM_INT);
	$q_status->bindParam(':s_code', $s_code , PDO::PARAM_STR);
	$q_status->bindParam(':s_name', $s_name , PDO::PARAM_STR);
	$q_status->execute();

	if($q_status->rowCount() > 0){

		echo "<script type='text/javascript'>";
		//echo "alert('แก้ไขข้อมูลเรียบร้อย');";
		echo "window.location = 'status_edit.php?s_id=$s_id&&status_edit=status_edit'; ";
		echo "</script>";


	}else{

		echo "<script type='text/javascript'>";
		echo "window.location = 'status_edit.php?s_id=$s_id&&status_edit_error=status_edit_error'; ";
		echo "</script>";

	}








	
	
}else{

	$s_id = $_GET['s_id'];
	$q_status = $conn->prepare('DELETE FROM status_tbl WHERE s_id=:s_id');
	$q_status->bindParam(':s_id', $s_id , PDO::PARAM_INT);
	$q_status->execute();

	echo "<script type='text/javascript'>";
	echo "window.location = 'status.php?status_del=status_del'; ";
	echo "</script>";
	
}
//exit();



?>