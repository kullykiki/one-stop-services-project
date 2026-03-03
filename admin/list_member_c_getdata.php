<?php 
    session_start();
    include('../condb.php');

    $ref_l_id = $_SESSION['ref_l_id'];
    $selectedTId = $_GET['t_id'];

        $q_pt = $conn->prepare("
            SELECT * FROM personal_tbl AS p
            INNER JOIN status_tbl AS s ON p.s_id = s.s_id
            INNER JOIN structure_tbl AS st ON p.st_id = st.st_id
            INNER JOIN type_po_tbl AS tp ON p.tp_id = tp.tp_id
            INNER JOIN type_tbl AS t ON p.t_id = t.t_id
            WHERE p.st_id = '$ref_l_id' AND p.t_id = :selected_t_id
            
        ");

        $q_pt->bindParam(':selected_t_id', $selectedTId);
        $q_pt->execute();
        $pt = $q_pt->fetchAll();

        $data = [];
        foreach ($pt as $row) {
            $data[] = [
                'value' => $row['p_id'],
                'text' => $row['p_title_name'] . $row['p_name'] . ' ' . $row['p_surname'],
            ];
        }

        // ส่งข้อมูลกลับในรูปแบบ JSON
        header('Content-Type: application/json');
        echo json_encode($data);
                   
?>


