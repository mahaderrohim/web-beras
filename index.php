<?php
$judul = "Home";
require 'includes/header.php';

$hasil = mysqli_query($conn, "SELECT * FROM beras ORDER BY created_at DESC LIMIT 3");
?>

<section class="hero">
  <h1>Beras Berkualitas dari Seluruh Nusantara</h1>
  <p>Kenali jenis, asal, dan harga beras pilihan untuk keluarga Anda.</p>
  <br>
  <a class="btn" href="daftar.php">Lihat Semua Beras</a>
</section>

<h2>Beras Terbaru</h2>
<br>

<div class="grid">
  <?php 
  while ($b = mysqli_fetch_assoc($hasil)): 
  ?>

    <div class="card">

      <?php 
      if ($b['gambar']): 
      ?>
        <img src="assets/img/<?= e($b['gambar']) ?>" alt="<?= e($b['nama']) ?>">
      <?php 
    else: 
    ?>
        <div class="noimg">Tanpa gambar</div>
      <?php 
    endif; 
    ?>

      <div class="card-body">
        <h3><?= e($b['nama']) ?></h3>
        <span class="badge"><?= e($b['jenis']) ?></span>
        <p class="harga"><?= rupiah($b['harga']) ?> / kg</p>
        <a class="btn btn-sm" href="detail.php?id=<?= (int)$b['id'] ?>">Detail</a>
      </div>

    </div>

  <?php 
endwhile; 
?>
</div>

<?php require 'includes/footer.php'; ?>