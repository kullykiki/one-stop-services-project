<?php 
include('../condb.php');

// echo "<pre>";
// print_r($_POST);
// print_r($_FILES);
// echo "</pre>";

// exit();


@$type = $_POST['type'];
if ($type == "add") {

	// echo "<pre>";
	// print_r($_POST);
	// echo "</pre>";

	//exit();

	// $s_code = mysqli_real_escape_string($conn,$_POST["s_code"]);
	// $s_name = mysqli_real_escape_string($conn,$_POST["s_name"]);
	
	$t_code = $_POST['t_code'];
	$t_name = $_POST['t_name'];
	//sql insert
    $q_type = $conn->prepare("INSERT INTO type_tbl (t_code, t_name)
    						VALUES (:t_code, :t_name)");
    
    $q_type->bindParam(':t_code', $t_code , PDO::PARAM_STR);
    $q_type->bindParam(':t_name', $t_name , PDO::PARAM_STR);
    $result_type = $q_type->execute();

    if($result_type){
	echo "<script type='text/javascript'>";
	//echo "alert('เพิ่มข้อมูลเรียบร้อย');";
	echo "window.location = 'type.php?type_add=type_add'; ";
	echo "</script>";
	}else{
	echo "<script type='text/javascript'>";
	echo "window.location = 'type.php?type_add_error=type_add_error'; ";
	echo "</script>";
	}

}elseif ($type == "edit") {
	echo "<pre>";
	print_r($_POST);
	echo "</pre>";
 	//exit();
 	$t_id = $_POST['t_id'];
 	
	$t_code = $_POST['t_code'];
	$t_name = $_POST['t_name'];


 	//sql update
	$q_type = $conn->prepare("UPDATE  type_tbl SET t_code=:t_code, t_name=:t_name WHERE t_id=:t_id");
	$q_type->bindParam(':t_id', $t_id , PDO::PARAM_INT);
	$q_type->bindParam(':t_code', $t_code , PDO::PARAM_STR);
	
	$q_type->bindParam(':t_name', $t_name , PDO::PARAM_STR);
	$q_type->execute();

	if($q_type->rowCount() > 0){

		echo "<script type='text/javascript'>";
		//echo "alert('แก้ไขข้อมูลเรียบร้อย');";
		echo "window.location = 'type_edit.php?t_id=$t_id&&type_edit=type_edit'; ";
		echo "</script>";


	}else{

		echo "<script type='text/javascript'>";
		echo "window.location = 'type_edit.php?t_id=$t_id&&type_edit_edit_error=type_edit_edit_error'; ";
		echo "</script>";

	}








	
	
}else{

	$t_id = $_GET['t_id'];
	$q_type = $conn->prepare('DELETE FROM type_tbl WHERE t_id=:t_id');
	$q_type->bindParam(':t_id', $t_id , PDO::PARAM_INT);
	$q_type->execute();

	echo "<script type='text/javascript'>";
	echo "window.location = 'type.php?type_del=type_del'; ";
	echo "</script>";
	
}
//exit();



?>