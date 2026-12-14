<?php
$judul = "Daftar Beras";
require 'includes/header.php';

$q = trim($_GET['q'] ?? '');
$like = "%" . $q . "%";

$stmt = mysqli_prepare($conn, "SELECT * FROM beras WHERE nama LIKE ? OR jenis LIKE ? ORDER BY nama");
mysqli_stmt_bind_param($stmt, "ss", $like, $like);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
?>

<h2>Daftar Beras</h2>
<br>

<form class="search" method="get">
  <input type="text" name="q" placeholder="Cari nama atau jenis beras..." value="<?= e($q) ?>">
  <button class="btn" type="submit">Cari</button>
</form>

<div class="grid">

  <?php if (mysqli_num_rows($hasil) === 0): ?>
    <p>Data tidak ditemukan.</p>
  <?php endif; ?>

  <?php while ($b = mysqli_fetch_assoc($hasil)): ?>

    <div class="card">

      <?php if ($b['gambar']): ?>
        <img src="assets/img/<?= e($b['gambar']) ?>" alt="<?= e($b['nama']) ?>">
      <?php else: ?>
        <div class="noimg">Tanpa gambar</div>
      <?php endif; ?>

      <div class="card-body">
        <h3><?= e($b['nama']) ?></h3>
        <span class="badge"><?= e($b['jenis']) ?></span>
        <p class="harga"><?= rupiah($b['harga']) ?> / kg</p>
        <a class="btn btn-sm" href="detail.php?id=<?= (int)$b['id'] ?>">Detail</a>
      </div>

    </div>

  <?php endwhile; ?>

</div>

<?php require 'includes/footer.php'; ?>