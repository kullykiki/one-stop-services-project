<?php 
include('../condb.php');
// echo "<pre>";
// print_r($_POST);
// print_r($_FILES);
// echo "</pre>";

//exit();


	


	$mem_id = $_POST["mem_id"];
	$ref_l_id = $_POST["ref_l_id"];
	
	$mem_name = $_POST["mem_name"];
	
	$mem_username = $_POST["mem_username"];
	$mem_password = (sha1($_POST["mem_password"]));
	$mem_img2 = $_POST['mem_img2'];

	$date1 = date("Ymd_His");
	$numrand = (mt_rand());
	$mem_img = (isset($_POST['mem_img']) ? $_POST['mem_img'] : '');
	$upload=$_FILES['mem_img']['name'];
	if($upload !='') { 

		$path="../mem_img/";
		$type = strrchr($_FILES['mem_img']['name'],".");
		$newname =$numrand.$date1.$type;
		$path_copy=$path.$newname;
		// $path_link="mem_img/".$newname;
		move_uploaded_file($_FILES['mem_img']['tmp_name'],$path_copy);  
	}else{
		$newname=$mem_img2;
	}

	echo $mem_id;

	//sql Update
    $q_mem = $conn->prepare("UPDATE member_tbl SET 
    	ref_l_id=:ref_l_id, 
    	mem_name=:mem_name, 
    	mem_username=:mem_username, 
    	mem_password=:mem_password,
    	mem_img='$newname'
    	WHERE mem_id=:mem_id");

    $q_mem->bindParam(':mem_id', $mem_id , PDO::PARAM_INT);
	$q_mem->bindParam(':ref_l_id', $ref_l_id , PDO::PARAM_INT);
    $q_mem->bindParam(':mem_name', $mem_name , PDO::PARAM_STR);
    $q_mem->bindParam(':mem_username', $mem_username , PDO::PARAM_STR);
    $q_mem->bindParam(':mem_password', $mem_password , PDO::PARAM_STR);
    //$q_mem->bindParam(':mem_img', $mem_img , PDO::PARAM_STR);
    $q_mem->execute();

    //exit();


    if($q_mem->rowCount() > 0){

		echo "<script type='text/javascript'>";
		//echo "alert('แก้ไขข้อมูลเรียบร้อย');";
		echo "window.location = 'edit_profile.php?mem_id=$mem_id&&mem_edit=mem_edit'; ";
		echo "</script>";


	}else{

		echo "<script type='text/javascript'>";
		echo "window.location = 'edit_profile.php?mem_id=$mem_id&&mem_edit_edit_error=mem_edit_edit_error'; ";
		echo "</script>";

	}

    





?>