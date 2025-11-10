<?php
$host = 'localhost';
$port = '5432';
$dbname = 'db_inlet_lab';
$user = 'postgres';
$password = '12345';
$dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
try {
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Koneksi ke database gagal: " . $e->getMessage());
}
?>
