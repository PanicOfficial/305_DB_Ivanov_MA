<?php
// config/db.php
$host = 'localhost';
$dbname = 'students_db';
$username = 'root'; // замените, если нужно
$password = '';     // замените, если нужно

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}