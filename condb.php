<?php
$servername = getenv('DB_HOST') ?: "localhost";
$dbport = getenv('DB_PORT') ?: "3306";
$dbname = getenv('DB_NAME') ?: "report";
$username = getenv('DB_USER') ?: "root";
$password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : ""; //ไม่ได้ตั้งรหัสผ่านก็ลบ  yourpassword ออก
$appDebug = strtolower(getenv('APP_DEBUG') ?: 'false') === 'true';

try {
  $conn = new PDO(
    "mysql:host=$servername;port=$dbport;dbname=$dbname;charset=utf8mb4",
    $username,
    $password,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ]
  );
} catch(PDOException $e) {
  error_log('Database connection failed: ' . $e->getMessage());
  if ($appDebug) {
    echo "Connection failed: " . $e->getMessage();
  } else {
    http_response_code(500);
    echo "Application connection error.";
  }
  exit;
}
//Set ว/ด/ป เวลา ให้เป็นของประเทศไทย
    date_default_timezone_set('Asia/Bangkok');
?>