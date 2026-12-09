<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek sudah login
if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] !== true) {
    header("Location: ../login.php");
    exit;
}

// Cek role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'frontoffice') {
    header("Location: ../login.php");
    exit;
}