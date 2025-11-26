<?php
session_start();
include 'includes/header.php';
include 'koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: strengths.php");
    exit;
}

if(isset($_POST['submit'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $insert = mysqli_query($conn, "INSERT INTO kelebihan (judul, deskripsi) VALUES ('$judul', '$deskripsi')");

    if($insert){
        header("Location: strengths.php");
        exit;
    } else {
        echo "Gagal menambahkan kelebihan.";
    }
}
?>

<section class="max-w-2xl mx-auto px-6 py-16">
  <h2 class="text-3xl font-bold mb-6">Tambah Kelebihan</h2>
  <form method="POST" class="space-y-4">
    <div>
      <label class="block mb-1">Judul</label>
      <input type="text" name="judul" class="w-full px-4 py-2 border rounded" required>
    </div>
    <div>
      <label class="block mb-1">Deskripsi</label>
      <textarea name="deskripsi" class="w-full px-4 py-2 border rounded" required></textarea>
    </div>
    <button type="submit" name="submit" class="px-6 py-2 bg-green-500 text-white rounded">Tambah</button>
  </form>
</section>

<?php include 'includes/footer.php'; ?>
