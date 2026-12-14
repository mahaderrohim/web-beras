<?php
require 'auth.php';
$judul = "Dashboard";

$sql = "SELECT COUNT(*) AS n, COALESCE(SUM(stok), 0) AS stok FROM beras";
$total = mysqli_fetch_assoc(mysqli_query($conn, $sql));

$terbaru = mysqli_query($conn, "SELECT * FROM beras ORDER BY created_at DESC LIMIT 5");

require 'header.php';
?>

<h2>Dashboard</h2>
<br>

<div class="stats">
  <div class="stat">
    <b><?= (int)$total['n'] ?></b>
    Jenis Beras
  </div>
  <div class="stat">
    <b><?= (int)$total['stok'] ?> kg</b>
    Total Stok
  </div>
</div>

<h3>5 Data Terbaru</h3>
<br>

<div class="table-wrap">
  <table>
    <tr>
      <th>Nama</th>
      <th>Jenis</th>
      <th>Harga</th>
      <th>Stok</th>
    </tr>

    <?php while ($b = mysqli_fetch_assoc($terbaru)): ?>
      <tr>
        <td><?= e($b['nama']) ?></td>
        <td><?= e($b['jenis']) ?></td>
        <td><?= rupiah($b['harga']) ?></td>
        <td><?= (int)$b['stok'] ?> kg</td>
      </tr>
    <?php endwhile; ?>

  </table>
</div>

<?php require '../includes/footer.php'; ?>