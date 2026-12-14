<?php
require 'auth.php';
require 'upload.php';

$judul = "Edit Beras";
$err = '';

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT * FROM beras WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$lama) {
    header("Location: data.php?msg=Data tidak ditemukan");
    exit;
}

$d = $lama;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach (['nama', 'jenis', 'asal', 'harga', 'stok', 'deskripsi'] as $k) {
        $d[$k] = trim($_POST[$k] ?? '');
    }

    if ($d['nama'] === '' || $d['jenis'] === '') {
        $err = "Nama dan jenis wajib diisi.";
    } elseif (!ctype_digit((string)$d['harga']) || !ctype_digit((string)$d['stok'])) {
        $err = "Harga dan stok harus berupa angka positif.";
    } else {
        $baru = upload_gambar($_FILES['gambar']);

        if ($baru === false) {
            $err = "Gambar tidak valid (jpg/png/webp, maks 2MB).";
        } else {
            // pakai gambar baru jika ada, kalau tidak pakai gambar lama
            $gambar = $baru ?? $lama['gambar'];
            $harga  = (int)$d['harga'];
            $stok   = (int)$d['stok'];

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE beras
                 SET nama = ?, jenis = ?, asal = ?, harga = ?, stok = ?, deskripsi = ?, gambar = ?
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sssiissi",
                $d['nama'],
                $d['jenis'],
                $d['asal'],
                $harga,
                $stok,
                $d['deskripsi'],
                $gambar,
                $id
            );

            mysqli_stmt_execute($stmt);

            // hapus file gambar lama jika diganti
            if ($baru && $lama['gambar'] && file_exists("../assets/img/" . $lama['gambar'])) {
                unlink("../assets/img/" . $lama['gambar']);
            }

            header("Location: data.php?msg=Data berhasil diubah");
            exit;
        }
    }
}

require 'header.php';
require 'form.php';
require '../includes/footer.php';