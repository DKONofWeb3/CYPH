<?php
$host = 'localhost';
$dbname = 'cyphcoin_custom_db'; // your actual DB name
$username = 'konofweb3_cyphcoin_db_user'; // your DB user
$password = '_0_0$r5Io=F;^0_9'; // the correct DB password

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
