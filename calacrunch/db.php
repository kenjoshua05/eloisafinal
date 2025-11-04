<?php
$host = "localhost";
$dbname = "calacrunch";   // the DB you created in phpMyAdmin
$user = "root";            // Laragon default user
$pass = "";                // Laragon default has no password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "✅ Database connected"; // (optional test)
} catch (PDOException $e) {
    die("❌ Connection failed: " . $e->getMessage());
}
