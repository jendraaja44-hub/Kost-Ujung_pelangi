<?php
include 'includes/koneksi.php';
$result = mysqli_query($koneksi, "SELECT * FROM kamar");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Kamar Kost</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* ✨ Efek glass */
    .glass {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* ✨ Animasi fade-in */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(15px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .fade-in {
      animation: fadeInUp 0.8s ease-out forwards;
    }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-emerald-100 via-white to-emerald-200">
  <!-- 🌿 Navbar -->
  <header class="flex justify-between items-center px-8 py-5 glass shadow-lg sticky top-0 z-50 rounded-b-2xl backdrop-blur-md">
    <h1 class="text-2xl font-bold text-emerald-700">
      🏠 Kost Putri Ujung Pelangi<span class="text-emerald-400"></span>
    </h1>
    <nav class="space-x-6 text-lg hidden md:block">
      <a href="index.php" class="text-gray-700 hover:text-emerald-600 transition">Beranda</a>
      <a href="kamar.php" class="text-gray-700 hover:text-emerald-600 transition">Kamar</a>
      <a href="admin/login.php" class="text-gray-700 hover:text-emerald-600 transition">Admin</a>
    </nav>
  </header>

  <!-- 🏘️ Daftar Kamar -->
  <div class="max-w-6xl mx-auto py-12 px-4">
    <h1 class="text-4xl font-bold text-center mb-10 text-emerald-700 fade-in">🏡 Daftar Kamar Kost</h1>

    <div class="grid md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-8">
      <?php while ($kamar = mysqli_fetch_assoc($result)) : ?>
        <div class="bg-white/70 backdrop-blur-md shadow-lg rounded-2xl overflow-hidden hover:shadow-2xl transition transform hover:-translate-y-2 fade-in">
          <img src="assets/images/<?= $kamar['foto'] ?>" class="w-full h-52 object-cover hover:scale-105 transition duration-500" alt="Foto Kamar">
          <div class="p-5">
            <h2 class="text-xl font-semibold text-gray-800 mb-1"><?= $kamar['nama_kamar'] ?></h2>
            <p class="text-gray-600 mb-2 text-sm"><?= $kamar['deskripsi'] ?></p>
            <p class="text-emerald-600 font-bold mb-4 text-lg">Rp <?= number_format($kamar['harga'], 0, ',', '.') ?>/bulan</p>
            <a href="detail_kamar.php?id=<?= $kamar['id'] ?>" class="inline-block bg-emerald-600 text-white px-5 py-2 rounded-lg hover:bg-emerald-700 hover:shadow-md transition">
              Lihat Detail
            </a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

  <!-- 🌿 Footer -->
  <footer class="text-center py-6 text-gray-600 mt-10">
    <p>© <?= date('Y') ?> <span class="text-emerald-600 font-semibold">Kost Putri Ujung Pelangi</span>.</p>
  </footer>
</body>
</html>
