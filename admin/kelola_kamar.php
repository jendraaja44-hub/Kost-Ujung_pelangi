<?php include '../includes/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Kamar</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-emerald-50">
  <div class="max-w-6xl mx-auto py-10">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-emerald-700">🌿 Admin - Kelola Kamar</h1>
      <a href="dashboard.php" 
         class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg shadow transition">
        ⬅️ Kembali ke Dashboard
      </a>
    </div>

    <!-- Form Tambah Kamar -->
    <form action="proses_kamar.php" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-lg p-6 mb-8">
      <h2 class="text-lg font-semibold mb-4 text-emerald-700">Tambah Kamar Baru</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <input type="text" name="nama_kamar" placeholder="Nama Kamar" required class="border rounded-lg p-3 focus:ring-2 focus:ring-emerald-400">
        <input type="number" name="harga" placeholder="Harga (Rp)" required class="border rounded-lg p-3 focus:ring-2 focus:ring-emerald-400">
        <textarea name="deskripsi" placeholder="Deskripsi kamar..." rows="3" class="border rounded-lg p-3 focus:ring-2 focus:ring-emerald-400 md:col-span-2"></textarea>
        <input type="file" name="foto" accept="image/*" class="border rounded-lg p-3 focus:ring-2 focus:ring-emerald-400">
        <select name="status" class="border rounded-lg p-3 focus:ring-2 focus:ring-emerald-400">
          <option value="Tersedia">Tersedia</option>
          <option value="Terisi">Terisi</option>
        </select>
      </div>
      <button type="submit" name="tambah" class="mt-4 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg">
        Tambah Kamar
      </button>
    </form>

    <!-- Tabel Data Kamar -->
    <div class="overflow-x-auto">
      <table class="w-full bg-white rounded-lg shadow-lg overflow-hidden">
        <thead class="bg-emerald-600 text-white">
          <tr>
            <th class="p-3 text-left">Foto</th>
            <th class="p-3 text-left">Nama Kamar</th>
            <th class="p-3 text-center">Harga</th>
            <th class="p-3 text-center">Status</th>
            <th class="p-3 text-left">Deskripsi</th>
            <th class="p-3 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody id="tabelKamar"></tbody>
      </table>
    </div>
  </div>

  <script>
    async function loadData() {
      const res = await fetch('update_status.php');
      const data = await res.json();
      const tbody = document.getElementById('tabelKamar');
      tbody.innerHTML = data.map(kamar => `
        <tr class="border-b hover:bg-emerald-50 transition">
          <td class="p-3 text-center">
            ${kamar.foto 
              ? `<img src="../assets/images/${kamar.foto}" class="w-20 h-16 object-cover rounded-lg mx-auto shadow">` 
              : '<span class="text-gray-400 italic">Tidak ada</span>'}
          </td>
          <td class="p-3 font-medium">${kamar.nama_kamar}</td>
          <td class="p-3 text-center">Rp ${Number(kamar.harga).toLocaleString()}</td>
          <td class="p-3 text-center font-semibold ${kamar.status === 'Tersedia' ? 'text-emerald-600' : 'text-red-600'}">
            ${kamar.status}
          </td>
          <td class="p-3 text-gray-600">${kamar.deskripsi || '-'}</td>
          <td class="p-3 text-center">
            <a href="proses_kamar.php?edit=${kamar.id}" class="text-blue-600 hover:underline mx-2">Edit</a>
            <a href="proses_kamar.php?hapus=${kamar.id}" onclick="return confirm('Hapus kamar ini?')" class="text-red-600 hover:underline mx-2">Hapus</a>
          </td>
        </tr>
      `).join('');
    }

    loadData();
    setInterval(loadData, 5000);
  </script>
</body>
</html>
