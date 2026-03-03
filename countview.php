<?php
    //session_start();
    if (in_array($menu, ["index", "index2", "index3", "index4", "index5", "index6", "index7"])) {
      // Update counter in the database
      $sql = $conn->prepare("UPDATE countview SET visit = visit + 1 WHERE visit_id = 1");
      $result = $sql->execute();

      // Retrieve the current counter value
      $q_count = $conn->prepare("SELECT visit FROM countview WHERE visit_id = 1");
      $q_count->execute();
      $result_count = $q_count->fetch(PDO::FETCH_ASSOC);

      // เก็บค่าที่ดึงได้ใน $_SESSION
      $_SESSION['countview'] = $result_count['visit'];

      // Display the number of views
      echo "<b>จำนวนครั้งที่เข้ารับชม</b><b> " . $result_count['visit'] . " ครั้ง</b>";
     }
?>