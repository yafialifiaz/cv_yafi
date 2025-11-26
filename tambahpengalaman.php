<?php
session_start();
include 'includes/header.php';
include 'koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: experience.php");
    exit;
}

if(isset($_POST['submit'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // upload gambar
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){
        $filename = time().'_'.$_FILES['gambar']['name'];
        $target = 'assets/images/'.$filename;
        if(move_uploaded_file($_FILES['gambar']['tmp_name'], $target)){
            $gambarPath = $target;
        } else {
            echo "Gagal upload gambar.";
            exit;
        }
    } else {
        echo "Gambar wajib diisi.";
        exit;
    }

    $insert = mysqli_query($conn, "INSERT INTO pengalaman (judul, deskripsi, gambar) VALUES ('$judul', '$deskripsi', '$gambarPath')");
    if($insert){
        header("Location: experience.php");
        exit;
    } else {
        echo "Gagal menambahkan pengalaman.";
    }
}
?>

<section class="max-w-2xl mx-auto px-6 py-16">
  <h2 class="text-3xl font-bold mb-6">Tambah Pengalaman</h2>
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
      <label class="block mb-1">Gambar</label>
      <input type="file" name="gambar" accept="image/*" class="w-full" required>
    </div>
    <button type="submit" name="submit" class="px-6 py-2 bg-green-500 text-white rounded">Tambah</button>
  </form>
</section>

<?php include 'includes/footer.php'; ?>
