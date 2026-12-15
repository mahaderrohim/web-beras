<?php
require 'config/koneksi.php';

$username_baru = 'hammud';
$password_baru = password_hash('hammud136', PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn, "UPDATE admin SET username = ?, password = ? WHERE id = 1");
mysqli_stmt_bind_param($stmt, "ss", $username_baru, $password_baru);
mysqli_stmt_execute($stmt);

echo "Akun admin berhasil diganti. HAPUS file ini sekarang!";