<?php
session_start();
include 'includes/header.php';
include 'koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: contact.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = mysqli_query($conn, "SELECT * FROM kontak WHERE id = $id");
$kontak = mysqli_fetch_assoc($result);

if(!$kontak){
    echo "Kontak tidak ditemukan.";
    exit;
}

if(isset($_POST['submit'])){
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);

    $update = mysqli_query($conn, "UPDATE kontak SET jenis='$jenis', isi='$isi' WHERE id=$id");

    if($update){
        header("Location: contact.php");
        exit;
    } else {
        echo "Gagal update kontak.";
    }
}
?>

<section class="max-w-2xl mx-auto px-6 py-16">
  <h2 class="text-3xl font-bold mb-6">Edit Kontak</h2>
  <form method="POST" class="space-y-4">
    <div>
      <label class="block mb-1">Jenis</label>
      <input type="text" name="jenis" value="<?= htmlspecialchars($kontak['jenis']) ?>" class="w-full px-4 py-2 border rounded" required>
    </div>
    <div>
      <label class="block mb-1">Isi</label>
      <input type="text" name="isi" value="<?= htmlspecialchars($kontak['isi']) ?>" class="w-full px-4 py-2 border rounded" required>
    </div>
    <button type="submit" name="submit" class="px-6 py-2 bg-blue-500 text-white rounded">Update</button>
</section>