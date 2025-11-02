<?php
include 'includes/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM kamar WHERE id='$id'");
$kamar = mysqli_fetch_assoc($query);

// Nomor WhatsApp admin
$nomor_admin = "6281234567890";

$pesan = "Halo Admin KostKu 👋,%0ASaya ingin memesan kamar berikut:%0A%0A🏠 Nama Kamar: " . $kamar['nama_kamar'] .
         "%0A💰 Harga: Rp " . number_format($kamar['harga'], 0, ',', '.') . "/bulan%0A%0ASaya tertarik, apakah kamar ini masih tersedia?";
$link_wa = "https://wa.me/$nomor_admin?text=$pesan";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= $kamar['nama_kamar'] ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    function updateStatus(id) {
      fetch("update_kamar.php?id=" + id)
        .then(res => res.text())
        .then(msg => console.log(msg));
    }
  </script>
</head>
<body class="bg-gray-100">
  <div class="max-w-3xl mx-auto py-10">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
      <img src="assets/images/<?= $kamar['foto'] ?>" class="w-full h-64 object-cover">
      <div class="p-6">
        <h1 class="text-2xl font-bold mb-2"><?= $kamar['nama_kamar'] ?></h1>
        <p class="text-gray-600 mb-4"><?= $kamar['deskripsi'] ?></p>
        <p class="text-blue-600 font-bold text-lg mb-6">
          Rp <?= number_format($kamar['harga'], 0, ',', '.') ?>/bulan
        </p>

        <?php if ($kamar['status'] == 'Tersedia'): ?>
          <a href="<?= $link_wa ?>" target="_blank" onclick="updateStatus(<?= $kamar['id'] ?>)"
             class="bg-green-600 text-white px-6 py-3 rounded-lg shadow hover:bg-green-700 transition">
            💬 Pesan via WhatsApp
          </a>
        <?php else: ?>
          <button class="bg-gray-400 text-white px-6 py-3 rounded-lg cursor-not-allowed">
            ❌ Kamar Sudah Terisi
          </button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>
</html>
