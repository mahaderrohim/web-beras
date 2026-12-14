<?php
$judul = "Detail Beras";
require 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT * FROM beras WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$b = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$b) {
    echo "<p>Data tidak ditemukan.</p>";
    echo "<br>";
    echo "<a class='btn' href='daftar.php'>Kembali</a>";
    require 'includes/footer.php';
    exit;
}
?>

<div class="detail">

  <div>
    <?php if ($b['gambar']): ?>
      <img src="assets/img/<?= e($b['gambar']) ?>" alt="<?= e($b['nama']) ?>">
    <?php else: ?>
      <div class="noimg">Tanpa gambar</div>
    <?php endif; ?>
  </div>

  <div>
    <h1><?= e($b['nama']) ?></h1>
    <span class="badge"><?= e($b['jenis']) ?></span>
    <p class="harga"><?= rupiah($b['harga']) ?> / kg</p>
    <p><b>Asal:</b> <?= e($b['asal']) ?></p>
    <p><b>Stok:</b> <?= (int)$b['stok'] ?> kg</p>
    <br>
    <p><?= nl2br(e($b['deskripsi'])) ?></p>
    <br>
    <a class="btn" href="daftar.php">&laquo; Kembali</a>
  </div>

</div>

<?php require 'includes/footer.php'; ?>