<?php
$host = 'localhost';
$port = '5432';
$dbname = 'student_management';
$user = 'postgres';
$password = '12345';

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>