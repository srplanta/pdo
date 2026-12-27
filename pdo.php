<?php

$dsn = "mysql:host=localhost;dbname=db_course;charset=utf8mb4";
$db_username = "root";
$db_password = "";
$db_error_attr = array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION);

try {
    $pdo = new PDO($dsn, $db_username, $db_password, $db_error_attr);
    // $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected to database db_course";
} catch (PDOException $e) {
    die("Failed to connect: " . $e->getMessage());
}
