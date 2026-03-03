<?php 
include('../condb.php');

// echo "<pre>";
// print_r($_POST);
// print_r($_FILES);
// echo "</pre>";

// exit();


@$structure = $_POST['structure'];
if ($structure == "add") {

	// echo "<pre>";
	// print_r($_POST);
	// echo "</pre>";

	//exit();

	// $s_code = mysqli_real_escape_string($conn,$_POST["s_code"]);
	// $s_name = mysqli_real_escape_string($conn,$_POST["s_name"]);
	$st_code = $_POST['st_code'];
	$st_name = $_POST['st_name'];
	$st_shortname = $_POST['st_shortname'];
	//sql insert
    $q_structure = $conn->prepare("INSERT INTO structure_tbl (st_code, st_name,st_shortname)
    						VALUES (:st_code, :st_name, :st_shortname)");
    $q_structure->bindParam(':st_code', $st_code, PDO::PARAM_STR);
    $q_structure->bindParam(':st_name', $st_name , PDO::PARAM_STR);
	$q_structure->bindParam(':st_shortname', $st_shortname , PDO::PARAM_STR);
    $result_structure = $q_structure->execute();

    if($result_structure){
	echo "<script type='text/javascript'>";
	//echo "alert('เพิ่มข้อมูลเรียบร้อย');";
	echo "window.location = 'structure.php?structure_add=structure_add'; ";
	echo "</script>";
	}else{
	echo "<script type='text/javascript'>";
	echo "window.location = 'structure.php?structure_add_error=structure_add_error'; ";
	echo "</script>";
	}

}elseif ($structure == "edit") {
	echo "<pre>";
	print_r($_POST);
	echo "</pre>";
 	//exit();
 	$st_id = $_POST['st_id'];
 	$st_code = $_POST['st_code'];
	$st_name = $_POST['st_name'];
	$st_shortname = $_POST['st_shortname'];

 	//sql update
	$q_structure = $conn->prepare("UPDATE  structure_tbl SET st_code=:st_code, st_name=:st_name, st_shortname=:st_shortname WHERE st_id=:st_id");
	$q_structure->bindParam(':st_id', $st_id , PDO::PARAM_INT);
	$q_structure->bindParam(':st_code', $st_code , PDO::PARAM_STR);
	$q_structure->bindParam(':st_name', $st_name , PDO::PARAM_STR);
	$q_structure->bindParam(':st_shortname', $st_shortname , PDO::PARAM_STR);
	$q_structure->execute();

	if($q_structure->rowCount() > 0){

		echo "<script type='text/javascript'>";
		//echo "alert('แก้ไขข้อมูลเรียบร้อย');";
		echo "window.location = 'structure_edit.php?st_id=$st_id&&structure_edit=structure_edit'; ";
		echo "</script>";


	}else{

		echo "<script type='text/javascript'>";
		echo "window.location = 'structure_edit.php?st_id=$st_id&&structure_edit_error=structure_edit_error'; ";
		echo "</script>";

	}








	
	
}else{

	$st_id = $_GET['st_id'];
	$q_structure = $conn->prepare('DELETE FROM structure_tbl WHERE st_id=:st_id');
	$q_structure->bindParam(':st_id', $st_id , PDO::PARAM_INT);
	$q_structure->execute();

	echo "<script type='text/javascript'>";
	echo "window.location = 'structure.php?structure_del=structure_del'; ";
	echo "</script>";
	
}
//exit();



?>