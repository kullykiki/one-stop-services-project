<?php 
include('../condb.php');

// echo "<pre>";
// print_r($_POST);
// print_r($_FILES);
// echo "</pre>";

// exit();


@$personnel = $_POST['personnel'];
if ($personnel == "add") {

	// echo "<pre>";
	// print_r($_POST);
	// echo "</pre>";

	//exit();

	// $s_code = mysqli_real_escape_string($conn,$_POST["s_code"]);
	// $s_name = mysqli_real_escape_string($conn,$_POST["s_name"]);
	
	$tp_name = $_POST['tp_name'];
	//sql insert
    $q_personnel = $conn->prepare("INSERT INTO type_po_tbl (tp_name)
    						VALUES (:tp_name)");
    
    $q_personnel->bindParam(':tp_name', $tp_name , PDO::PARAM_STR);
    $result_personnel = $q_personnel->execute();

    if($result_personnel){
	echo "<script type='text/javascript'>";
	//echo "alert('เพิ่มข้อมูลเรียบร้อย');";
	echo "window.location = 'personnel.php?personnel_add=personnel_add'; ";
	echo "</script>";
	}else{
	echo "<script type='text/javascript'>";
	echo "window.location = 'personnel.php?personnel_add_error=personnel_add_error'; ";
	echo "</script>";
	}

}elseif ($personnel == "edit") {
	echo "<pre>";
	print_r($_POST);
	echo "</pre>";
 	//exit();
 	$tp_id = $_POST['tp_id'];
 	
	$tp_name = $_POST['tp_name'];


 	//sql update
	$q_personnel = $conn->prepare("UPDATE  type_po_tbl SET tp_name=:tp_name WHERE tp_id=:tp_id");
	$q_personnel->bindParam(':tp_id', $tp_id , PDO::PARAM_INT);
	
	$q_personnel->bindParam(':tp_name', $tp_name , PDO::PARAM_STR);
	$q_personnel->execute();

	if($q_personnel->rowCount() > 0){

		echo "<script type='text/javascript'>";
		//echo "alert('แก้ไขข้อมูลเรียบร้อย');";
		echo "window.location = 'personnel_edit.php?tp_id=$tp_id&&personnel_edit=personnel_edit'; ";
		echo "</script>";


	}else{

		echo "<script type='text/javascript'>";
		echo "window.location = 'personnel_edit.php?tp_id=$tp_id&&personnel_edit_edit_error=personnel_edit_edit_error'; ";
		echo "</script>";

	}








	
	
}else{

	$tp_id = $_GET['tp_id'];
	$q_personnel = $conn->prepare('DELETE FROM type_po_tbl WHERE tp_id=:tp_id');
	$q_personnel->bindParam(':tp_id', $tp_id , PDO::PARAM_INT);
	$q_personnel->execute();

	echo "<script type='text/javascript'>";
	echo "window.location = 'personnel.php?personnel_del=personnel_del'; ";
	echo "</script>";
	
}
//exit();



?>