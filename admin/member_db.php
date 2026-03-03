<?php
session_start();
include('../condb.php');

// echo "<pre>";
// print_r($_POST);
// print_r($_FILES);
// echo "</pre>";

// exit();


@$member = $_POST['member'];

if ($member == "add") {

	// echo "<pre>";
	// print_r($_POST);
	// echo "</pre>";

	// exit();

	
    

	// $s_code = mysqli_real_escape_string($conn,$_POST["s_code"]);
	// $s_name = mysqli_real_escape_string($conn,$_POST["s_name"]);
	
	$st_id = $_POST['st_id'];
	$t_id = $_POST['t_id'];
	$s_id = $_POST['s_id'];
	$tp_id = $_POST['tp_id'];
	$p_serial_number = $_POST['p_serial_number'];
	$p_title_name = $_POST['p_title_name'];
	$p_status = $_POST['p_status'];
	$p_name = $_POST['p_name'];
	$p_surname = $_POST['p_surname'];
	$p_position = $_POST['p_position'];
	$p_email = $_POST['p_email'];
	$p_username = $_POST['p_username'];
	$p_password = $_POST['p_password'];
	//sql insert
    $q_mem = $conn->prepare("INSERT INTO personal_tbl (st_id, t_id, s_id, tp_id, p_serial_number ,p_title_name, p_name, p_surname, p_position, p_email, p_username, p_password, p_status)
    						VALUES (:st_id, :t_id, :s_id, :tp_id, :p_serial_number, :p_title_name, :p_name, :p_surname, :p_position, :p_email, :p_username, :p_password, :p_status)");
    
    $q_mem->bindParam(':st_id', $st_id , PDO::PARAM_INT);
    $q_mem->bindParam(':t_id', $t_id , PDO::PARAM_INT);
    $q_mem->bindParam(':s_id', $s_id , PDO::PARAM_INT);
    $q_mem->bindParam(':tp_id', $tp_id , PDO::PARAM_INT);
	$q_mem->bindParam(':p_serial_number', $p_serial_number , PDO::PARAM_STR);
    $q_mem->bindParam(':p_title_name', $p_title_name , PDO::PARAM_STR);
    $q_mem->bindParam(':p_name', $p_name , PDO::PARAM_STR);
    $q_mem->bindParam(':p_surname', $p_surname , PDO::PARAM_STR);
    $q_mem->bindParam(':p_position', $p_position , PDO::PARAM_STR);
    $q_mem->bindParam(':p_email', $p_email , PDO::PARAM_STR);
    $q_mem->bindParam(':p_username', $p_username , PDO::PARAM_STR);
    $q_mem->bindParam(':p_password', $p_password , PDO::PARAM_STR);
    $q_mem->bindParam(':p_status', $p_status , PDO::PARAM_STR);


    $result_mem = $q_mem->execute();

    if($result_mem){
		if ($_SESSION['ref_l_id'] == 1){
			echo "<script type='text/javascript'>";
			//echo "alert('เพิ่มข้อมูลเรียบร้อย');";
			echo "window.location = 'member.php?mem_add=mem_add'; ";
			echo "</script>";
		}else{
			
			echo "<script type='text/javascript'>";
			//echo "alert('เพิ่มข้อมูลเรียบร้อย');";
			echo "window.location = 'member_struct.php?mem_add=mem_add'; ";
			echo "</script>";
		}
	}else{
		if ($_SESSION['ref_l_id'] == 1){
			echo "<script type='text/javascript'>";
			echo "window.location = 'member.php?mem_add_error=mem_add_error'; ";
			echo "</script>";
		}else{
			echo "<script type='text/javascript'>";
			echo "window.location = 'member_struct.php?mem_add_error=mem_add_error'; ";
			echo "</script>";
		}
	}


}else if ($member == "edit") {
	echo "<pre>";
	print_r($_POST);
	echo "</pre>";
 	//exit();
 	$p_id = $_POST['p_id'];
	$st_id = $_POST['st_id'];
	$t_id = $_POST['t_id'];
	$s_id = $_POST['s_id'];
	$tp_id = $_POST['tp_id'];
	$p_serial_number = $_POST['p_serial_number'];
	$p_title_name = $_POST['p_title_name'];
	$p_name = $_POST['p_name'];
	$p_surname = $_POST['p_surname'];
	$p_position = $_POST['p_position'];
	$p_email = $_POST['p_email'];
	$p_username = $_POST['p_username'];
	$p_password = $_POST['p_password'];
	$p_status = $_POST['p_status'];


 	//sql update
	$q_mem = $conn->prepare("UPDATE personal_tbl SET st_id=:st_id, t_id=:t_id, s_id=:s_id, tp_id=:tp_id, p_serial_number=:p_serial_number, p_title_name=:p_title_name, p_name=:p_name, p_surname=:p_surname, p_position=:p_position, p_email=:p_email, p_username=:p_username, p_password=:p_password, p_status=:p_status  WHERE p_id=:p_id");
	$q_mem->bindParam(':p_id', $p_id , PDO::PARAM_INT);
	$q_mem->bindParam(':st_id', $st_id , PDO::PARAM_INT);
    $q_mem->bindParam(':t_id', $t_id , PDO::PARAM_INT);
    $q_mem->bindParam(':s_id', $s_id , PDO::PARAM_INT);
    $q_mem->bindParam(':tp_id', $tp_id , PDO::PARAM_INT);
	$q_mem->bindParam(':p_serial_number', $p_serial_number , PDO::PARAM_STR);
    $q_mem->bindParam(':p_title_name', $p_title_name , PDO::PARAM_STR);
    $q_mem->bindParam(':p_name', $p_name , PDO::PARAM_STR);
    $q_mem->bindParam(':p_surname', $p_surname , PDO::PARAM_STR);
    $q_mem->bindParam(':p_position', $p_position , PDO::PARAM_STR);
    $q_mem->bindParam(':p_email', $p_email , PDO::PARAM_STR);
    $q_mem->bindParam(':p_username', $p_username , PDO::PARAM_STR);
    $q_mem->bindParam(':p_password', $p_password , PDO::PARAM_STR);
    $q_mem->bindParam(':p_status', $p_status , PDO::PARAM_STR);

	$q_mem->execute();

	//exit();

	if($q_mem->rowCount() > 0){

		echo "<script type='text/javascript'>";
		//echo "alert('แก้ไขข้อมูลเรียบร้อย');";
		echo "window.location = 'member_edit.php?p_id=$p_id&&mem_edit=mem_edit'; ";
		echo "</script>";


	}else{

		echo "<script type='text/javascript'>";
		echo "window.location = 'member_edit.php?p_id=$p_id&&mem_edit_edit_error=mem_edit_edit_error'; ";
		echo "</script>";

	}


	
	
}else{
	// echo "<pre>";
	// print_r($_GET);
	// echo "</pre>";
	// exit();
	$p_id = $_GET['p_id'];
	$q_mem = $conn->prepare('DELETE FROM personal_tbl WHERE p_id=:p_id');
	$q_mem->bindParam(':p_id', $p_id , PDO::PARAM_INT);
	$q_mem->execute();
	if ($_SESSION['ref_l_id'] == 1){
		echo "<script type='text/javascript'>";
		echo "window.location = 'member.php?mem_del=mem_del'; ";
		echo "</script>";
	}else{
		echo "<script type='text/javascript'>";
		echo "window.location = 'member_struct.php?mem_del=mem_del'; ";
		echo "</script>";
	}
}
?>