<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KostKu | Pemesanan Kamar Kost Online</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* 🌿 Emerald Gradient */
    .bg-gradient {
      background: linear-gradient(135deg, #10b981, #059669, #34d399);
      background-size: 300% 300%;
      animation: gradientMove 10s ease infinite;
    }
    @keyframes gradientMove {
      0%, 100% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
    }

    /* 💎 Glass Effect */
    .glass {
      backdrop-filter: blur(16px);
      background-color: rgba(255, 255, 255, 0.15);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* 🖼️ Hero Background */
    .hero {
      background: url('assets/images/bg-kost1.jpg') center/cover no-repeat;
      position: relative;
    }
    .hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(16, 185, 129, 0.7), rgba(5, 150, 105, 0.7));
      backdrop-filter: brightness(0.8);
    }
    .hero-content {
      position: relative;
      z-index: 10;
    }

    /* 📞 Kontak Background */
    .contact-section {
      background: url('assets/images/bg-kontak.jpg') center/cover no-repeat;
      position: relative;
    }
    .contact-section::before {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(6, 95, 70, 0.8); /* overlay emerald gelap */
      backdrop-filter: brightness(0.9);
    }
    .contact-content {
      position: relative;
      z-index: 10;
    }
  </style>
</head>

<body class="bg-gradient text-white min-h-screen flex flex-col">

  <!-- 🧭 Navbar -->
  <header class="flex justify-between items-center px-8 py-5 glass shadow-lg sticky top-0 z-50 rounded-b-2xl">
    <h1 class="text-2xl font-bold text-emerald-100">
      🏠 Kost Putri Ujung Pelangi<span class="text-emerald-300"></span>
    </h1>
    <nav class="space-x-6 text-lg hidden md:block">
      <a href="#fitur" class="hover:text-emerald-200 transition">Fitur</a>
      <a href="kamar.php" class="hover:text-emerald-200 transition">Kamar</a>
      <a href="#kontak" class="hover:text-emerald-200 transition">Kontak</a>
      <a href="admin/login.php" class="hover:text-emerald-200 transition">Admin</a>
    </nav>
  </header>

  <!-- 🌆 Hero Section -->
  <section class="hero flex-grow flex items-center justify-center text-center px-6 py-32 rounded-b-[3rem] shadow-2xl">
    <div class="hero-content max-w-2xl glass rounded-3xl p-10 shadow-xl">
      <h2 class="text-4xl font-bold mb-4 text-emerald-50 leading-snug drop-shadow-lg">
        Temukan Kamar Kost Impianmu 🌿
      </h2>
      <p class="text-lg text-emerald-100 mb-8">
        Booking kamar kost kini lebih mudah — pilih kamar, pesan via WhatsApp!
      </p>
      <a href="kamar.php"
         class="bg-white text-emerald-700 font-semibold px-8 py-3 rounded-full btn-anim">
         🔍 Lihat Kamar Sekarang
      </a>
    </div>
  </section>

  <!-- 💡 Fitur Section -->
  <section id="fitur" class="py-24 bg-white text-gray-800 rounded-t-3xl">
    <div class="max-w-6xl mx-auto text-center px-6">
      <h3 class="text-4xl font-bold mb-14 text-emerald-700">
        Mengapa Pilih <span class="text-emerald-500">KostKu?</span>
      </h3>
      <div class="grid md:grid-cols-3 gap-10">
        <div class="bg-emerald-50 p-8 rounded-2xl shadow hover:shadow-xl transition">
          <div class="text-5xl mb-4">⚡</div>
          <h4 class="font-semibold text-xl mb-2 text-emerald-700">Pesan Instan via WhatsApp</h4>
          <p class="text-gray-600">Langsung terhubung ke admin tanpa ribet, cukup satu klik untuk pesan kamar.</p>
        </div>
        <div class="bg-emerald-50 p-8 rounded-2xl shadow hover:shadow-xl transition">
          <div class="text-5xl mb-4">📡</div>
          <h4 class="font-semibold text-xl mb-2 text-emerald-700">Status Realtime</h4>
          <p class="text-gray-600">Ketika kamar dipesan, status langsung berubah otomatis di semua tampilan.</p>
        </div>
        <div class="bg-emerald-50 p-8 rounded-2xl shadow hover:shadow-xl transition">
          <div class="text-5xl mb-4">🔒</div>
          <h4 class="font-semibold text-xl mb-2 text-emerald-700">Admin Panel</h4>
          <p class="text-gray-600">Admin bisa mengatur kamar dan memantau pesanan dengan tampilan interaktif.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 📞 Kontak Section dengan Background, Card & Maps -->
  <section id="kontak" class="contact-section py-24 text-white text-center rounded-t-3xl relative">
    <div class="contact-content max-w-4xl mx-auto px-6">
      <div class="glass rounded-3xl p-10 shadow-2xl">
        <h3 class="text-3xl font-semibold mb-6 text-emerald-100">Hubungi Kami</h3>
        <p class="text-emerald-200 mb-8">📍 Palangkaraya, Kalimantan Tengah</p>

        <!-- Tombol WhatsApp -->
        <a href="https://wa.me/6281234567890" target="_blank"
           class="bg-emerald-500 hover:bg-emerald-600 text-white px-8 py-3 rounded-full inline-block mb-10 font-semibold shadow-lg transition">
           💬 Chat via WhatsApp
        </a>

        <!-- 🗺️ Google Maps Embed -->
        <div class="rounded-2xl overflow-hidden border border-emerald-400 shadow-lg">
		  <iframe
			src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3983.1895228352197!2d113.8830184749723!3d-2.228503997783672!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dfcb39acc548e59%3A0xa334a540a77da760!2sUjung%20Pelangi!5e0!3m2!1sid!2sid!4v1730433069451!5m2!1sid!2sid"
			width="100%"
			height="350"
			style="border:0;"
			allowfullscreen=""
			loading="lazy"
			referrerpolicy="no-referrer-when-downgrade">
		  </iframe>
		</div>
      </div>
    </div>
  </section>

  <!-- ⚓ Footer -->
  <footer class="text-center py-6 glass mt-auto rounded-t-3xl border-t border-emerald-300/20">
    <p class="text-emerald-100">&copy; <?= date('Y') ?> Kost Putri Ujung Pelangi.</p>
  </footer>
</body>
</html>
