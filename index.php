<?php
require_once 'config/database.php';

echo "<h2>Koneksi ke database berhasil!</h2>";

// Contoh: tampilkan semua data dari tabel users
$stmt = $pdo->query("SELECT * FROM users");

echo "<pre>";
print_r($stmt->fetchAll());
echo "</pre>";
?>
