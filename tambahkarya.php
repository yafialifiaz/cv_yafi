<?php
session_start();
include 'includes/header.php';
include 'koneksi.php';

// cek admin
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit;
}  

// jika form di-submit
if(isset($_POST['submit'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    // handle upload gambar
    if($_FILES['gambar']['name']){
        $gambar = 'assets/images/' . $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar);
    } else {
        $gambar = ''; // kosong kalau tidak upload
    }

$link = mysqli_real_escape_string($conn, $_POST['link']);

$insert = mysqli_query($conn, "INSERT INTO karya (judul, deskripsi, gambar, link) VALUES ('$judul', '$deskripsi', '$gambar', '$link')");

    if($insert){
        header("Location: works.php");
        exit;
    } else {
        echo "Gagal menambahkan karya.";
    }
}
?>

<section class="max-w-2xl mx-auto px-6 py-16">
    <h2 class="text-3xl font-bold mb-6">Tambah Karya</h2>
    <form method="POST" enctype="multipart/form-data" class="space-y-4">
        <div>
            <label class="block mb-1">Judul</label>
            <input type="text" name="judul" class="w-full px-4 py-2 border rounded" required>
        </div>
        <div>
            <label class="block mb-1">Deskripsi</label>
            <textarea name="deskripsi" class="w-full px-4 py-2 border rounded" required></textarea>
        </div>
                <div>
            <label class="block mb-1">Link Projek</label>
            <input type="text" name="link" class="w-full px-4 py-2 border rounded" placeholder="https://..." required>
        </div>

        <div>
            <label class="block mb-1">Gambar</label>
            <input type="file" name="gambar" class="w-full">
        </div>
<button type="submit" name="submit" class="px-6 py-2 bg-[#d4af37] text-white rounded hover:scale-105 transform transition">
  Tambah
</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
