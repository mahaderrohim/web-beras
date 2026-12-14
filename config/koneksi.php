<?php

session_start();

$conn = mysqli_connect("localhost", "root", "", "db_beras");
if (!$conn) {
    die("koneksi database gagal");
}

mysqli_set_charset($conn, "utf8mb4");

function e($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}