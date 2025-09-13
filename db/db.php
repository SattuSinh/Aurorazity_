<?php
error_reporting(E_ERROR | E_PARSE); 
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host     = 'localhost';
$username = 'root';       
$password = '';            
$dbname   = 'aurora';      // ✅ Correct DB name
$port     = 3306;

$conn = new mysqli($host, $username, $password, $dbname, $port);

if ($conn->connect_errno) {
    die('Database connection failed: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
?>
