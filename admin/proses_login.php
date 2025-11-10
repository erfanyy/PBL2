<?php
session_start();
require_once('../config/database.php');

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

$username = $_POST['username'] ?? null;
$password = $_POST['password'] ?? null;

if (empty($username) || empty($password)) {
    header("Location: index.php?error=Username dan password harus diisi.");
    exit;
}

try {
    $sql = "SELECT password FROM tbl_admin WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':username' => $username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true); 
        $_SESSION['admin_loggedin'] = true;
        $_SESSION['admin_username'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        header("Location: index.php?error=Username atau password salah.");
        exit;
    }
} catch (PDOException $e) {
    header("Location: index.php?error=Koneksi database gagal.");
    exit;
}
?>