<?php 
include('../condb.php');

// echo "<pre>";
// print_r($_POST);
// print_r($_FILES);
// echo "</pre>";

// exit();


@$admin = $_POST['admin'];
if ($admin == "add") {

	echo "<pre>";
	print_r($_POST);
	print_r($_FILES);
	echo "</pre>";

	//exit();

	
    

	// $s_code = mysqli_real_escape_string($conn,$_POST["s_code"]);
	// $s_name = mysqli_real_escape_string($conn,$_POST["s_name"]);
	
	$ref_l_id = $_POST["st_id_2"];
	$mem_level = $_POST["mem_level"];

	$mem_name = $_POST["mem_name"];
	$mem_username = $_POST["mem_username"];
	$mem_password = sha1($_POST["mem_password"]);
	

	$date1 = date("Ymd_His");
	$numrand = (mt_rand());
	$mem_img = (isset($_POST['mem_img']) ? $_POST['mem_img'] : '');
	$upload=$_FILES['mem_img']['name'];
	if($upload !='') {

		$path="../mem_img/";  // ใช้ path ของโฟลเดอร์ mem_img บน server
		$type = strrchr($_FILES['mem_img']['name'], "."); // ดึงนามสกุลไฟล์
		$newname = $numrand . $date1 . $type;
		$path_copy = $path . $newname;
		move_uploaded_file($_FILES['mem_img']['tmp_name'], $path_copy);  
	}else{
		$newname='';
	}

	//check duplicat
      $stmt = $conn->prepare("SELECT mem_id FROM member_tbl WHERE mem_username = :mem_username");
      //$stmt->bindParam(':username', $username , PDO::PARAM_STR);
      $stmt->execute(array(':mem_username' => $mem_username));
      //ถ้า username ซ้ำ ให้เด้งกลับไปหน้าจัดการผู้ดูแลระบบ ปล.ข้อความใน sweetalert
      if($stmt->rowCount() > 0){
          	echo "<script type='text/javascript'>";
			//echo "alert('เพิ่มข้อมูลเรียบร้อย');";
			echo "window.location = 'admin.php?admin_dup=admin_dup'; ";
			echo "</script>";
      }


      //exit();




	//sql insert
    $q_mem = $conn->prepare("INSERT INTO member_tbl 
    				(ref_l_id, mem_level, mem_name, mem_username, mem_password, mem_img)
    				VALUES 
    				(:ref_l_id, :mem_level, :mem_name, :mem_username, :mem_password, '$newname')");
    
    $q_mem->bindParam(':ref_l_id', $ref_l_id , PDO::PARAM_INT);
	$q_mem->bindParam(':mem_level', $mem_level , PDO::PARAM_INT);
    $q_mem->bindParam(':mem_name', $mem_name , PDO::PARAM_STR);
    $q_mem->bindParam(':mem_username', $mem_username , PDO::PARAM_STR);
    $q_mem->bindParam(':mem_password', $mem_password , PDO::PARAM_STR);


    $result_mem = $q_mem->execute();

    if($result_mem){
	echo "<script type='text/javascript'>";
	//echo "alert('เพิ่มข้อมูลเรียบร้อย');";
	echo "window.location = 'admin.php?admin_add=admin_add'; ";
	echo "</script>";
	}else{
	echo "<script type='text/javascript'>";
	echo "window.location = 'admin.php?admin_add_error=admin_add_error'; ";
	echo "</script>";
	}

}elseif ($admin == "edit") {
	echo "<pre>";
	print_r($_POST);
	print_r($_FILES);
	echo "</pre>";
 	//exit();
 	$mem_id = $_POST["mem_id"];
	$ref_l_id = $_POST["st_id_2"];
	
	$mem_name = $_POST["mem_name"];
	
	$mem_username = $_POST["mem_username"];
	$mem_password = (sha1($_POST["mem_password"]));
	$mem_img2 = $_POST['mem_img2'];

	$date1 = date("Ymd_His");
	$numrand = (mt_rand());
	$mem_img = (isset($_POST['mem_img']) ? $_POST['mem_img'] : '');

	$upload=$_FILES['mem_img']['name'];
	if($upload !='') { 

		$path="../mem_img/";  // ใช้ path ของโฟลเดอร์ mem_img บน server
		$type = strrchr($_FILES['mem_img']['name'], "."); // ดึงนามสกุลไฟล์
		$newname = $numrand . $date1 . $type;
		$path_copy = $path . $newname;
		move_uploaded_file($_FILES['mem_img']['tmp_name'], $path_copy); 
	}else{
		$newname=$mem_img2;
	}
	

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
    $result = $q_mem->execute();

	//exit();

	if($result)
	{

		echo "<script type='text/javascript'>";
		//echo "alert('แก้ไขข้อมูลเรียบร้อย');";
		echo "window.location = 'admin_edit.php?mem_id=$mem_id&&mem_edit=mem_edit'; ";
		echo "</script>";


	}else{

		echo "<script type='text/javascript'>";
		echo "window.location = 'admin_edit.php?mem_id=$mem_id&&admin_edit_edit_error=admin_edit_edit_error'; ";
		echo "</script>";

	}


	
	
}else{
	// echo "<pre>";
	// print_r($_GET);
	// echo "</pre>";
	// exit();
	$mem_id = $_GET['mem_id'];
	$q_mem = $conn->prepare('DELETE FROM member_tbl WHERE mem_id=:mem_id');
	$q_mem->bindParam(':mem_id', $mem_id , PDO::PARAM_INT);
	$q_mem->execute();

	echo "<script type='text/javascript'>";
	echo "window.location = 'admin.php?mem_del=mem_del'; ";
	echo "</script>";
	

	
}
//exit();



?>