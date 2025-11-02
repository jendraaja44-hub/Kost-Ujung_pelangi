<?php
include '../includes/koneksi.php';
header('Content-Type: application/json');

// Ambil semua data kamar terbaru
$result = mysqli_query($koneksi, "SELECT * FROM kamar ORDER BY id DESC");

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
  // Jika foto ada, tambahkan path lengkap
  if (!empty($row['foto'])) {
    $row['foto_url'] = '../assets/images/' . $row['foto'];
  } else {
    // Foto default jika belum diupload
    $row['foto_url'] = '../assets/images/default.jpg';
  }

  // Format harga (biar bisa langsung dipakai di frontend)
  $row['harga_format'] = number_format($row['harga'], 0, ',', '.');

  $data[] = $row;
}

// Kirimkan data dalam bentuk JSON
echo json_encode($data, JSON_UNESCAPED_UNICODE);
