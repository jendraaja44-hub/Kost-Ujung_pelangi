<?php
include '../includes/koneksi.php';

// 🟢 TAMBAH KAMAR
if (isset($_POST['tambah'])) {
  $nama_kamar = $_POST['nama_kamar'];
  $harga = $_POST['harga'];
  $deskripsi = $_POST['deskripsi'];
  $status = $_POST['status'];

  // Upload foto
  $foto = '';
  if (!empty($_FILES['foto']['name'])) {
    $foto = time() . '_' . $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/images/$foto");
  }

  $query = "INSERT INTO kamar (nama_kamar, harga, deskripsi, foto, status) 
            VALUES ('$nama_kamar', '$harga', '$deskripsi', '$foto', '$status')";
  mysqli_query($koneksi, $query);

  header("Location: kelola_kamar.php");
  exit;
}

// 🟡 HAPUS KAMAR
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];

  // Hapus foto jika ada
  $q = mysqli_query($koneksi, "SELECT foto FROM kamar WHERE id='$id'");
  $data = mysqli_fetch_assoc($q);
  if (!empty($data['foto']) && file_exists("../assets/images/" . $data['foto'])) {
    unlink("../assets/images/" . $data['foto']);
  }

  mysqli_query($koneksi, "DELETE FROM kamar WHERE id='$id'");
  header("Location: kelola_kamar.php");
  exit;
}

// 🟠 EDIT FORM
if (isset($_GET['edit'])) {
  $id = $_GET['edit'];
  $query = mysqli_query($koneksi, "SELECT * FROM kamar WHERE id='$id'");
  $data = mysqli_fetch_assoc($query);

  if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
  }
  ?>
  <!DOCTYPE html>
  <html lang="id">
  <head>
    <meta charset="UTF-8">
    <title>Edit Kamar</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="bg-emerald-50 flex justify-center items-center min-h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-lg">
      <h1 class="text-2xl font-bold text-emerald-700 mb-6">✏️ Edit Data Kamar</h1>
      <form action="proses_kamar.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <label class="block mb-2 font-semibold text-emerald-700">Nama Kamar</label>
        <input type="text" name="nama_kamar" value="<?= htmlspecialchars($data['nama_kamar']); ?>" required
          class="w-full border rounded-lg p-3 mb-4 focus:ring-2 focus:ring-emerald-400">

        <label class="block mb-2 font-semibold text-emerald-700">Harga (Rp)</label>
        <input type="number" name="harga" value="<?= htmlspecialchars($data['harga']); ?>" required
          class="w-full border rounded-lg p-3 mb-4 focus:ring-2 focus:ring-emerald-400">

        <label class="block mb-2 font-semibold text-emerald-700">Deskripsi</label>
        <textarea name="deskripsi" rows="3" class="w-full border rounded-lg p-3 mb-4 focus:ring-2 focus:ring-emerald-400"><?= htmlspecialchars($data['deskripsi']); ?></textarea>

        <label class="block mb-2 font-semibold text-emerald-700">Foto Kamar</label>
        <input type="file" name="foto" accept="image/*" class="w-full border rounded-lg p-3 mb-4 focus:ring-2 focus:ring-emerald-400">
        <?php if (!empty($data['foto'])): ?>
          <img src="../assets/images/<?= $data['foto']; ?>" class="w-32 rounded-lg mb-4 shadow">
        <?php endif; ?>

        <label class="block mb-2 font-semibold text-emerald-700">Status</label>
        <select name="status" class="w-full border rounded-lg p-3 mb-4 focus:ring-2 focus:ring-emerald-400">
          <option value="Tersedia" <?= $data['status'] == 'Tersedia' ? 'selected' : ''; ?>>Tersedia</option>
          <option value="Terisi" <?= $data['status'] == 'Terisi' ? 'selected' : ''; ?>>Terisi</option>
        </select>

        <div class="flex justify-between mt-6">
          <a href="kelola_kamar.php" class="bg-gray-200 px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-300">← Kembali</a>
          <button type="submit" name="update" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg">
            💾 Simpan
          </button>
        </div>
      </form>
    </div>
  </body>
  </html>
  <?php
  exit;
}

// 🔵 UPDATE DATA
if (isset($_POST['update'])) {
  $id = $_POST['id'];
  $nama_kamar = $_POST['nama_kamar'];
  $harga = $_POST['harga'];
  $deskripsi = $_POST['deskripsi'];
  $status = $_POST['status'];

  // Upload foto baru (jika ada)
  $foto = '';
  if (!empty($_FILES['foto']['name'])) {
    $foto = time() . '_' . $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/images/$foto");

    // Hapus foto lama
    $old = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT foto FROM kamar WHERE id='$id'"));
    if (!empty($old['foto']) && file_exists("../assets/images/" . $old['foto'])) {
      unlink("../assets/images/" . $old['foto']);
    }

    $updateFoto = ", foto='$foto'";
  } else {
    $updateFoto = '';
  }

  $query = "UPDATE kamar SET nama_kamar='$nama_kamar', harga='$harga', deskripsi='$deskripsi', status='$status' $updateFoto WHERE id='$id'";
  mysqli_query($koneksi, $query);

  header("Location: kelola_kamar.php");
  exit;
}
?>
