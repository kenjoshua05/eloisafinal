<?php
require_once "auth_middleware.php";
require_once "../db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    header("Location: users.php?status=error");
    exit;
}

$user_id = (int) $_POST['id'];

try {
    // Prevent deletion of admin accounts
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id AND is_admin = 0");
    $stmt->execute(['id' => $user_id]);

    if ($stmt->rowCount() > 0) {
        header("Location: users.php?status=deleted");
    } else {
        header("Location: users.php?status=error");
    }
} catch (Exception $e) {
    header("Location: users.php?status=error");
}
exit;
