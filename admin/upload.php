<?php
// Hasil fungsi:
//   nama file  = upload sukses
//   null       = tidak ada file yang diunggah
//   false      = file tidak valid
function upload_gambar($file)
{
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        return false;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
        return false;
    }

    if (!getimagesize($file['tmp_name'])) {
        return false;
    }

    $nama = uniqid('beras_') . '.' . $ext;
    move_uploaded_file($file['tmp_name'], __DIR__ . '/../assets/img/' . $nama);

    return $nama;
}