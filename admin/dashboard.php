<?php
include '../includes/auth_admin.php';
include '../includes/koneksi.php';
include 'includes/header.php';
?>

<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<div class="flex">
  <?php include 'includes/sidebar.php'; ?>

  <main class="flex-1 p-8 bg-gray-50">
    <h2 class="text-2xl font-bold text-blue-700 mb-6">Selamat Datang, Admin!</h2>

    <?php
      $total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM kamar"))['jml'];
      $terisi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM kamar WHERE status='Terisi'"))['jml'];
      $tersedia = $total - $terisi;
    ?>

    <div class="grid grid-cols-3 gap-6">
      <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-gray-600">Total Kamar</h3>
        <p class="text-3xl font-bold text-blue-700"><?= $total; ?></p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-gray-600">Kamar Terisi</h3>
        <p class="text-3xl font-bold text-red-600"><?= $terisi; ?></p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-gray-600">Kamar Tersedia</h3>
        <p class="text-3xl font-bold text-green-600"><?= $tersedia; ?></p>
      </div>
    </div>
  </main>
</div>
