<?php 
include('../condb.php');
echo "<pre>";
print_r($_POST);
//print_r($_FILES);
echo "</pre>";


//exit();
	$p_id = $_POST['p_id'];

	$st_id = $_POST['st_id'];
	$st_id_2 = $_POST['st_id_2'];


	$t_id = $_POST['t_id'];
	

	$s_id = $_POST['s_id'];
	$s_id_2 = $_POST['s_id_2'];

	$tp_id = $_POST['tp_id'];
	$tp_id_2 = $_POST['tp_id_2'];

	$p_title_name = $_POST['p_title_name'];
	$p_title_name_2 = $_POST['p_title_name_2'];

	$p_status = $_POST['p_status'];

	$p_name = $_POST['p_name'];
	$p_name_2 = $_POST['p_name_2'];

	$p_surname = $_POST['p_surname'];
	$p_surname_2 = $_POST['p_surname_2'];

	$p_position = $_POST['p_position'];
	$p_position_2 = $_POST['p_position_2'];

	$p_email = $_POST['p_email'];
	$p_email_2 = $_POST['p_email_2'];

	$p_username = $_POST['p_username'];
	$p_username_2 = $_POST['p_username_2'];

	$p_password = $_POST['p_password'];
	$p_password_2 = $_POST['p_password_2'];


	echo $p_id;

	//sql update
	$q_mem = $conn->prepare("UPDATE personal_tbl SET st_id=:st_id_2, t_id=:t_id, s_id=:s_id_2, tp_id=:tp_id_2, p_title_name=:p_title_name_2, p_name=:p_name_2, p_surname=:p_surname_2, p_position=:p_position_2, p_email=:p_email_2, p_username=:p_username_2, p_password=:p_password_2, p_status=:p_status  WHERE p_id=:p_id");
	$q_mem->bindParam(':p_id', $p_id , PDO::PARAM_INT);
	$q_mem->bindParam(':st_id_2', $st_id_2 , PDO::PARAM_INT);
    $q_mem->bindParam(':t_id', $t_id , PDO::PARAM_INT);
    $q_mem->bindParam(':s_id_2', $s_id_2 , PDO::PARAM_INT);
    $q_mem->bindParam(':tp_id_2', $tp_id_2 , PDO::PARAM_INT);
    $q_mem->bindParam(':p_title_name_2', $p_title_name_2 , PDO::PARAM_STR);
    $q_mem->bindParam(':p_name_2', $p_name_2 , PDO::PARAM_STR);
    $q_mem->bindParam(':p_surname_2', $p_surname_2 , PDO::PARAM_STR);
    $q_mem->bindParam(':p_position_2', $p_position_2 , PDO::PARAM_STR);
    $q_mem->bindParam(':p_email_2', $p_email_2 , PDO::PARAM_STR);
    $q_mem->bindParam(':p_username_2', $p_username_2 , PDO::PARAM_STR);
    $q_mem->bindParam(':p_password_2', $p_password_2 , PDO::PARAM_STR);
    $q_mem->bindParam(':p_status', $p_status , PDO::PARAM_STR);
	$q_mem->execute();






	$q_mem_add = $conn->prepare("INSERT INTO egp_listmem_tbl (p_id, st_id, st_id_2, t_id, s_id, s_id_2, tp_id, tp_id_2, p_title_name, p_title_name_2, p_status, p_name, p_name_2, p_surname, p_surname_2, p_position, p_position_2, p_email, p_email_2, p_username, p_username_2, p_password, p_password_2)
    						VALUES (:p_id, :st_id, :st_id_2, :t_id, :s_id, :s_id_2, :tp_id, :tp_id_2,
    					 :p_title_name, :p_title_name_2, :p_status, :p_name, :p_name_2, :p_surname, :p_surname_2, :p_position, :p_position_2, :p_email, :p_email_2, :p_username, :p_username_2, :p_password, :p_password_2)");
    
    $q_mem_add->bindParam(':p_id', $p_id , PDO::PARAM_INT);
    $q_mem_add->bindParam(':st_id', $st_id , PDO::PARAM_INT);
    $q_mem_add->bindParam(':st_id_2', $st_id_2 , PDO::PARAM_INT);

    $q_mem_add->bindParam(':t_id', $t_id , PDO::PARAM_INT);
    $q_mem_add->bindParam(':s_id', $s_id , PDO::PARAM_INT);
    $q_mem_add->bindParam(':s_id_2', $s_id_2 , PDO::PARAM_INT);

    $q_mem_add->bindParam(':tp_id', $tp_id , PDO::PARAM_INT);
    $q_mem_add->bindParam(':tp_id_2', $tp_id_2 , PDO::PARAM_INT);

    $q_mem_add->bindParam(':p_title_name', $p_title_name , PDO::PARAM_STR);
    $q_mem_add->bindParam(':p_title_name_2', $p_title_name_2 , PDO::PARAM_STR);
    $q_mem_add->bindParam(':p_status', $p_status , PDO::PARAM_STR);

    $q_mem_add->bindParam(':p_name', $p_name , PDO::PARAM_STR);
    $q_mem_add->bindParam(':p_name_2', $p_name_2 , PDO::PARAM_STR);

    $q_mem_add->bindParam(':p_surname', $p_surname , PDO::PARAM_STR);
    $q_mem_add->bindParam(':p_surname_2', $p_surname_2 , PDO::PARAM_STR);

    $q_mem_add->bindParam(':p_position', $p_position , PDO::PARAM_STR);
    $q_mem_add->bindParam(':p_position_2', $p_position_2 , PDO::PARAM_STR);

    $q_mem_add->bindParam(':p_email', $p_email , PDO::PARAM_STR);
    $q_mem_add->bindParam(':p_email_2', $p_email_2 , PDO::PARAM_STR);

    $q_mem_add->bindParam(':p_username', $p_username , PDO::PARAM_STR);
    $q_mem_add->bindParam(':p_username_2', $p_username_2 , PDO::PARAM_STR);
    $q_mem_add->bindParam(':p_password', $p_password , PDO::PARAM_STR);
    $q_mem_add->bindParam(':p_password_2', $p_password_2 , PDO::PARAM_STR);
    


    $result_mem = $q_mem_add->execute();








	//exit();

	if($q_mem->rowCount() > 0){

		echo "<script type='text/javascript'>";
		//echo "alert('แก้ไขข้อมูลเรียบร้อย');";
		echo "window.location = 'member_edit_egp.php?p_id=$p_id&&mem_edit=mem_edit'; ";
		echo "</script>";


	}else{

		echo "<script type='text/javascript'>";
		echo "window.location = 'member_edit_egp.php?p_id=$p_id&&mem_edit_edit_error=mem_edit_edit_error'; ";
		echo "</script>";

	}


	

exit();



?>