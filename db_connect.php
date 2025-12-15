<?php
// db_connect.php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=examgen;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
