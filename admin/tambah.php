<?php
require 'auth.php';
require 'upload.php';

$judul = "Tambah Beras";
$err = '';

$d = [
    'nama'      => '',
    'jenis'     => '',
    'asal'      => '',
    'harga'     => '',
    'stok'      => '',
    'deskripsi' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($d as $k => $v) {
        $d[$k] = trim($_POST[$k] ?? '');
    }

    if ($d['nama'] === '' || $d['jenis'] === '') {
        $err = "Nama dan jenis wajib diisi.";
    } elseif (!ctype_digit($d['harga']) || !ctype_digit($d['stok'])) {
        $err = "Harga dan stok harus berupa angka positif.";
    } else {
        $gambar = upload_gambar($_FILES['gambar']);

        if ($gambar === false) {
            $err = "Gambar tidak valid (jpg/png/webp, maks 2MB).";
        } else {
            $harga = (int)$d['harga'];
            $stok  = (int)$d['stok'];

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO beras (nama, jenis, asal, harga, stok, deskripsi, gambar)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sssiiss",
                $d['nama'],
                $d['jenis'],
                $d['asal'],
                $harga,
                $stok,
                $d['deskripsi'],
                $gambar
            );

            mysqli_stmt_execute($stmt);

            header("Location: data.php?msg=Data berhasil ditambahkan");
            exit;
        }
    }
}

require 'header.php';
require 'form.php';
require '../includes/footer.php';