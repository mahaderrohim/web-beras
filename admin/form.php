<div class="box">

  <h2><?= e($judul) ?></h2>

  <?php if ($err): ?>
    <div class="alert alert-error"><?= e($err) ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">

    <label>Nama Beras</label>
    <input type="text" name="nama" value="<?= e($d['nama']) ?>" required>

    <label>Jenis</label>
    <select name="jenis" required>
      <?php foreach (['Premium', 'Medium', 'Sehat', 'Ketan', 'Organik'] as $j): ?>
        <option value="<?= $j ?>" <?= $d['jenis'] === $j ? 'selected' : '' ?>>
          <?= $j ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>Asal Daerah</label>
    <input type="text" name="asal" value="<?= e($d['asal']) ?>">

    <label>Harga per kg (Rp)</label>
    <input type="number" name="harga" min="0" value="<?= e($d['harga']) ?>" required>

    <label>Stok (kg)</label>
    <input type="number" name="stok" min="0" value="<?= e($d['stok']) ?>" required>

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="4"><?= e($d['deskripsi']) ?></textarea>

    <label>Gambar (jpg/png/webp, maks 2MB)</label>
    <input type="file" name="gambar" accept="image/*">

    <br><br>
    <button class="btn" type="submit">Simpan</button>
    <a class="btn btn-danger" href="data.php">Batal</a>

  </form>

</div>