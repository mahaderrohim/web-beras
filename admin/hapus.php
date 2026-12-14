<?php
require 'auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: data.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT gambar FROM beras WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($row) {
    $stmt = mysqli_prepare($conn, "DELETE FROM beras WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    if ($row['gambar'] && file_exists("../assets/img/" . $row['gambar'])) {
        unlink("../assets/img/" . $row['gambar']);
    }
}

header("Location: data.php?msg=Data berhasil dihapus");
exit;