<?php
include 'includes/koneksi.php';
$id = $_GET['id'];
mysqli_query($koneksi, "UPDATE kamar SET status='Terisi' WHERE id='$id'");
echo "Status kamar #$id diperbarui menjadi Terisi";
?>
