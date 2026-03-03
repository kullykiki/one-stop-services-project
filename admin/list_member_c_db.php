<?php 
include("header.php");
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
	$tp_id = $_POST['tp_id'];
	$p_title_name = $_POST['p_title_name'];
	$p_name = $_POST['p_name'];
	$p_surname = $_POST['p_surname'];
	$p_position = $_POST['p_position'];
	$p_mail = $_POST['p_mail'];
	$p_phone = $_POST['p_phone'];
	$p_date_borrow = $_POST['p_date_borrow'];
	$p_date_return = $_POST['p_date_return'];
	$p_book_number = $_POST['p_book_number'];
	$p_owner = $_POST['p_owner'];
	$p_cross_st = $_POST['p_cross_st'];
	//sql insert
    $q_mem = $conn->prepare("INSERT INTO list_member_c_tbl (st_id, t_id, tp_id, p_title_name, p_name, p_surname, p_position, p_mail, p_phone, p_date_borrow, p_date_return, p_book_number, p_owner, p_cross_st)
    						VALUES (:st_id, :t_id, :tp_id, :p_title_name, :p_name, :p_surname, :p_position, :p_mail, :p_phone, :p_date_borrow, :p_date_return, :p_book_number, :p_owner, :p_cross_st)");
    
    $q_mem->bindParam(':st_id', $st_id , PDO::PARAM_INT);
    $q_mem->bindParam(':t_id', $t_id , PDO::PARAM_INT);
    $q_mem->bindParam(':tp_id', $tp_id , PDO::PARAM_INT);
    $q_mem->bindParam(':p_title_name', $p_title_name , PDO::PARAM_STR);
    $q_mem->bindParam(':p_name', $p_name , PDO::PARAM_STR);
    $q_mem->bindParam(':p_surname', $p_surname , PDO::PARAM_STR);
    $q_mem->bindParam(':p_position', $p_position , PDO::PARAM_STR);
    $q_mem->bindParam(':p_mail', $p_mail , PDO::PARAM_STR);
	$q_mem->bindParam(':p_phone', $p_phone , PDO::PARAM_STR);
    $q_mem->bindParam(':p_date_borrow', $p_date_borrow , PDO::PARAM_STR);
	$q_mem->bindParam(':p_date_return', $p_date_return , PDO::PARAM_STR);
	$q_mem->bindParam(':p_book_number', $p_book_number , PDO::PARAM_STR);
	$q_mem->bindParam(':p_owner', $p_owner , PDO::PARAM_STR);
	$q_mem->bindParam(':p_cross_st', $p_cross_st , PDO::PARAM_STR);


    $result_mem = $q_mem->execute();

    if($result_mem){
		echo "<script type='text/javascript'>";
		//echo "alert('เพิ่มข้อมูลเรียบร้อย');";
		echo "window.location = 'list_member_c.php?mem_add=mem_add'; ";
		echo "</script>";
	}else{
		echo "<script type='text/javascript'>";
		echo "window.location = 'list_member_c.php?mem_add_error=mem_add_error'; ";
		echo "</script>";
	}

}elseif ($member == "edit") {
	echo "<pre>";
	print_r($_POST);
	echo "</pre>";
	
 	//exit();
 	$p_id = $_POST['p_id'];
	$st_id = $_POST['st_id'];
	$t_id = $_POST['t_id'];
	$tp_id = $_POST['tp_id'];
	$p_title_name = $_POST['p_title_name'];
	$p_name = $_POST['p_name'];
	$p_surname = $_POST['p_surname'];
	$p_position = $_POST['p_position'];
	$p_mail = $_POST['p_mail'];
	$p_phone = $_POST['p_phone'];
	$p_date_borrow = $_POST['p_date_borrow'];
	$p_date_return = $_POST['p_date_return'];
	$p_book_number = $_POST['p_book_number'];
	$p_owner = $_POST['p_owner'];
	$p_cross_st = $_POST['p_cross_st'];


 	//sql update
	$q_mem = $conn->prepare("UPDATE list_member_c_tbl SET st_id=:st_id, t_id=:t_id, tp_id=:tp_id, p_title_name=:p_title_name, p_name=:p_name, p_surname=:p_surname, p_position=:p_position, p_mail=:p_mail, p_phone=:p_phone, p_date_borrow=:p_date_borrow, p_date_return=:p_date_return, p_owner=:p_owner ,p_book_number=:p_book_number ,p_cross_st=:p_cross_st WHERE p_id=:p_id");
	$q_mem->bindParam(':p_id', $p_id , PDO::PARAM_INT);
	$q_mem->bindParam(':st_id', $st_id , PDO::PARAM_INT);
    $q_mem->bindParam(':t_id', $t_id , PDO::PARAM_INT);
    $q_mem->bindParam(':tp_id', $tp_id , PDO::PARAM_INT);
    $q_mem->bindParam(':p_title_name', $p_title_name , PDO::PARAM_STR);
    $q_mem->bindParam(':p_name', $p_name , PDO::PARAM_STR);
    $q_mem->bindParam(':p_surname', $p_surname , PDO::PARAM_STR);
    $q_mem->bindParam(':p_position', $p_position , PDO::PARAM_STR);
	$q_mem->bindParam(':p_mail', $p_mail , PDO::PARAM_STR);
	$q_mem->bindParam(':p_phone', $p_phone , PDO::PARAM_STR);
    $q_mem->bindParam(':p_date_borrow', $p_date_borrow , PDO::PARAM_STR);
	$q_mem->bindParam(':p_date_return', $p_date_return , PDO::PARAM_STR);
	$q_mem->bindParam(':p_book_number', $p_book_number , PDO::PARAM_STR);
	$q_mem->bindParam(':p_owner', $p_owner , PDO::PARAM_STR);
	$q_mem->bindParam(':p_cross_st', $p_cross_st , PDO::PARAM_STR);

	$q_mem->execute();

	//exit();

	if ($q_mem) {
		echo "<script type='text/javascript'>";
		echo "Swal.fire({
			icon: 'success',
			title: 'แก้ไขข้อมูลสำเร็จ',
			showConfirmButton: false,
			timer: 1000 ,// วินาที
			width: '400px',
		}).then(function() {
			window.location = 'list_member_c.php';
		});";
		echo "</script>";
	}else{

		echo "<script type='text/javascript'>";
		echo "window.location = 'list_member_c_edit.php?p_id=$p_id&&mem_edit_edit_error=mem_edit_edit_error'; ";
		echo "</script>";

	}


	
	
	}else{
		// echo "<pre>";
		// print_r($_GET);
		// echo "</pre>";
		// exit();
		$p_id = $_GET['p_id'];
		$q_mem = $conn->prepare('DELETE FROM list_member_c_tbl WHERE p_id=:p_id');
		$q_mem->bindParam(':p_id', $p_id , PDO::PARAM_INT);
		$q_mem->execute();

		echo "<script type='text/javascript'>";
		echo "window.location = 'list_member_c.php?mem_del=mem_del'; ";
		echo "</script>";
	

	
}
//exit();



?>