<?php
require 'auth.php';
$judul = "Kelola Data";

$hasil = mysqli_query($conn, "SELECT * FROM beras ORDER BY id DESC");
$msg = $_GET['msg'] ?? '';

require 'header.php';
?>

<h2>Kelola Data Beras</h2>
<br>

<?php if ($msg): ?>
  <div class="alert alert-ok"><?= e($msg) ?></div>
<?php endif; ?>

<a class="btn" href="tambah.php">+ Tambah Beras</a>
<br><br>

<div class="table-wrap">
  <table>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Jenis</th>
      <th>Asal</th>
      <th>Harga</th>
      <th>Stok</th>
      <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>
    <?php while ($b = mysqli_fetch_assoc($hasil)): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= e($b['nama']) ?></td>
        <td><?= e($b['jenis']) ?></td>
        <td><?= e($b['asal']) ?></td>
        <td><?= rupiah($b['harga']) ?></td>
        <td><?= (int)$b['stok'] ?></td>
        <td>
          <a class="btn btn-sm btn-warning" href="edit.php?id=<?= (int)$b['id'] ?>">Edit</a>

          <form class="inline" method="post" action="hapus.php"
                onsubmit="return confirm('Yakin hapus data ini?')">
            <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
            <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>

  </table>
</div>

<?php require '../includes/footer.php'; ?>