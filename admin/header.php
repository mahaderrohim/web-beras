<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul ?? 'Admin') ?> - Admin Beras</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/script.js" defer></script>
</head>
<body>

<header class="navbar">
  <div class="container">
    <a class="logo" href="dashboard.php">⚙️ Admin Beras</a>
    <button class="menu-toggle" type="button" aria-label="Buka menu">&#9776;</button>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="data.php">Kelola Data</a>
      <a href="tambah.php">Tambah</a>
      <a href="../index.php" target="_blank">Lihat Situs</a>
      <a href="logout.php">Logout (<?= e($_SESSION['admin_user']) ?>)</a>
    </nav>
  </div>
</header>

<main class="container">