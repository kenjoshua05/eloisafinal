<?php
session_start();
require_once "../db.php"; // your DB connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // fetch user
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['is_admin'] = $user['is_admin'];
        $_SESSION['user_name'] = $user['name'];

        if ($user['is_admin']) {
            header("Location: dashboard.php");
        } else {
            header("Location: ../index.php");
        }
        exit;
    } else {
        $_SESSION['error'] = "Invalid credentials!";
        header("Location: login.php");
        exit;
    }
}
