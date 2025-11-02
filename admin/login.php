<?php
session_start();
include '../includes/koneksi.php';

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['admin'])) {
  header("Location: dashboard.php");
  exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = mysqli_real_escape_string($koneksi, $_POST['username']);
  $password = md5($_POST['password']);

  $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
  $admin = mysqli_fetch_assoc($query);

  if ($admin) {
    $_SESSION['admin'] = $admin['username'];
    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Username atau password salah!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - KostKu</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-700 via-indigo-800 to-purple-900 min-h-screen flex items-center justify-center">

  <div class="bg-white/10 backdrop-blur-lg p-8 rounded-2xl w-full max-w-md text-white shadow-2xl">
    <h2 class="text-3xl font-bold text-center mb-6">Login Admin 🧭</h2>
    <?php if ($error): ?>
      <p class="bg-red-500/70 text-white text-center py-2 rounded mb-4"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <div>
        <label class="block text-sm mb-1">Username</label>
        <input type="text" name="username" required
               class="w-full p-3 rounded bg-white/20 text-white placeholder-gray-300 focus:ring-2 focus:ring-blue-400">
      </div>
      <div>
        <label class="block text-sm mb-1">Password</label>
        <input type="password" name="password" required
               class="w-full p-3 rounded bg-white/20 text-white placeholder-gray-300 focus:ring-2 focus:ring-blue-400">
      </div>
      <button type="submit"
              class="w-full bg-blue-500 hover:bg-blue-600 transition py-3 rounded font-semibold mt-4">
        Login Sekarang
      </button>
    </form>
  </div>
</body>
</html>
