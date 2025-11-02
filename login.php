<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KostKu | Pemesanan Kamar Kost Online</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* ✨ Animasi lembut */
    @keyframes fadeInUp {
      0% { opacity: 0; transform: translateY(20px); }
      100% { opacity: 1; transform: translateY(0); }
    }
    .fade-in-up { animation: fadeInUp 1s ease-out forwards; }

    /* 🌈 Gradient background + glass effect */
    .bg-gradient {
      background: linear-gradient(135deg, #2563eb, #1e3a8a, #9333ea);
      background-size: 400% 400%;
      animation: gradientShift 10s ease infinite;
    }
    @keyframes gradientShift {
      0%, 100% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
    }
    .glass {
      backdrop-filter: blur(16px);
      background-color: rgba(255, 255, 255, 0.15);
    }
  </style>
</head>

<body class="bg-gradient text-white min-h-screen flex flex-col">

  <!-- 🧭 Navbar -->
  <header class="flex justify-between items-center px-8 py-5 glass shadow-lg">
    <h1 class="text-2xl font-bold">🏠 Kost<span class="text-blue-200">Ku</span></h1>
    <nav class="space-x-6 text-lg hidden md:block">
      <a href="#fitur" class="hover:text-blue-300">Fitur</a>
      <a href="kamar.php" class="hover:text-blue-300">Kamar</a>
      <a href="kontak.php" class="hover:text-blue-300">Kontak</a>
      <a href="admin/login.php" class="hover:text-blue-300">Admin</a>
    </nav>
  </header>

  <!-- 🎯 Hero Section -->
  <section class="flex-grow flex items-center justify-center text-center px-6">
    <div class="max-w-2xl glass rounded-2xl p-10 shadow-2xl fade-in-up">
      <h2 class="text-4xl font-bold mb-4">Temukan Kamar Kost Impianmu</h2>
      <p class="text-lg text-blue-100 mb-8">Booking kamar kost kini lebih mudah — pilih kamar, pesan via WhatsApp, dan pantau status secara realtime!</p>
      <a href="kamar.php"
         class="bg-white text-blue-700 font-semibold px-6 py-3 rounded-full hover:bg-blue-100 transition transform hover:scale-105">
         🔍 Lihat Kamar Sekarang
      </a>
    </div>
  </section>

  <!-- 💡 Fitur Section -->
  <section id="fitur" class="py-20 bg-white text-gray-800">
    <div class="max-w-6xl mx-auto text-center px-6">
      <h3 class="text-3xl font-bold mb-12">Mengapa Pilih <span class="text-blue-600">KostKu?</span></h3>
      <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-gray-50 p-6 rounded-xl shadow hover:shadow-lg transition">
          <div class="text-5xl mb-3">⚡</div>
          <h4 class="font-semibold text-xl mb-2">Pesan Instan via WhatsApp</h4>
          <p>Pemesanan kamar langsung terhubung ke admin tanpa ribet, cukup satu klik.</p>
        </div>
        <div class="bg-gray-50 p-6 rounded-xl shadow hover:shadow-lg transition">
          <div class="text-5xl mb-3">📡</div>
          <h4 class="font-semibold text-xl mb-2">Status Realtime</h4>
          <p>Ketika kamar dipesan, status langsung berubah otomatis di semua tampilan.</p>
        </div>
        <div class="bg-gray-50 p-6 rounded-xl shadow hover:shadow-lg transition">
          <div class="text-5xl mb-3">🔒</div>
          <h4 class="font-semibold text-xl mb-2">Admin Panel</h4>
          <p>Admin bisa memantau dan mengatur semua kamar dengan tampilan interaktif.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 📞 Kontak -->
  <section id="kontak" class="py-16 text-center bg-gray-900 text-white">
    <h3 class="text-3xl font-semibold mb-6">Hubungi Kami</h3>
    <p class="text-blue-200 mb-4">📍 Palangkaraya, Kalimantan Tengah</p>
    <a href="https://wa.me/6281234567890"
       class="bg-green-500 hover:bg-green-600 text-white px-5 py-3 rounded-full inline-block">
       💬 Chat via WhatsApp
    </a>
  </section>

  <!-- ⚓ Footer -->
  <footer class="text-center py-6 glass mt-auto">
    <p class="text-blue-100">&copy; <?= date('Y') ?> KostKu. Semua Hak Dilindungi.</p>
  </footer>

</body>
</html>
