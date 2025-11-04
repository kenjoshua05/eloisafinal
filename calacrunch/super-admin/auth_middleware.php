<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['is_admin'] != 1) {
    echo "Access Denied!";
    exit;
}
