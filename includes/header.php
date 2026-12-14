<?php 
require_once __DIR__ . '/../config/koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul ?? 'Toko Beras') ?> - Beras Nusantara</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/script.js" defer></script>
</head>
<body>
<header class="navbar">
  <div class="container">
    <a class="logo" href="index.php">🌾 Beras Nusantara</a>
    <button class="menu-toggle" type="button" aria-label="Buka menu">&#9776;</button>
    <nav>
      <a href="index.php">Home</a>
      <a href="daftar.php">Daftar Beras</a>
      <a href="admin/login.php">Admin</a>
    </nav>
  </div>
</header>
<main class="container">