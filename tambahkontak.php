<?php
session_start();
include 'includes/header.php';
include 'koneksi.php';

// cek admin
if(!isset($_SESSION['admin'])){
    header("Location: contact.php");
    exit;
}

// jika form di-submit
if(isset($_POST['submit'])){
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);

    $insert = mysqli_query($conn, "INSERT INTO kontak (jenis, isi) VALUES ('$jenis', '$isi')");

    if($insert){
        header("Location: contact.php");
        exit;
    } else {
        echo "Gagal menambahkan kontak.";
    }
}
?>

<section class="max-w-2xl mx-auto px-6 py-16">
  <h2 class="text-3xl font-bold mb-6">Tambah Kontak</h2>
  <form method="POST" class="space-y-4">
    <div>
      <label class="block mb-1">Jenis</label>
      <input type="text" name="jenis" placeholder="Contoh: Email / No HP / Instagram" class="w-full px-4 py-2 border rounded" required>
    </div>
    <div>
      <label class="block mb-1">Isi</label>
      <input type="text" name="isi" placeholder="Isi kontak" class="w-full px-4 py-2 border rounded" required>
    </div>
    <button type="submit" name="submit" class="px-6 py-2 bg-green-500 text-white rounded">Tambah</button>
  </form>
</section>

<?php include 'includes/footer.php'; ?>
