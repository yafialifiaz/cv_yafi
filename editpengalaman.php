<?php
session_start();
include 'includes/header.php';
include 'koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: experience.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = mysqli_query($conn, "SELECT * FROM pengalaman WHERE id=$id");
$pengalaman = mysqli_fetch_assoc($result);

if(!$pengalaman){
    echo "Pengalaman tidak ditemukan.";
    exit;
}

if(isset($_POST['submit'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $gambarPath = $pengalaman['gambar']; // default gambar lama

    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){
        $filename = time().'_'.$_FILES['gambar']['name'];
        $target = 'assets/images/'.$filename;
        if(move_uploaded_file($_FILES['gambar']['tmp_name'], $target)){
            $gambarPath = $target;
        } else {
            echo "Gagal upload gambar.";
            exit;
        }
    }

    $update = mysqli_query($conn, "UPDATE pengalaman SET judul='$judul', deskripsi='$deskripsi', gambar='$gambarPath' WHERE id=$id");
    if($update){
        header("Location: experience.php");
        exit;
    } else {
        echo "Gagal update pengalaman.";
    }
}
?>

<section class="max-w-2xl mx-auto px-6 py-16">
  <h2 class="text-3xl font-bold mb-6">Edit Pengalaman</h2>
  <form method="POST" enctype="multipart/form-data" class="space-y-4">
    <div>
      <label class="block mb-1">Judul</label>
      <input type="text" name="judul" value="<?= htmlspecialchars($pengalaman['judul']) ?>" class="w-full px-4 py-2 border rounded" required>
    </div>
    <div>
      <label class="block mb-1">Deskripsi</label>
      <textarea name="deskripsi" class="w-full px-4 py-2 border rounded" required><?= htmlspecialchars($pengalaman['deskripsi']) ?></textarea>
    </div>
    <div>
      <label class="block mb-1">Gambar</label>
      <input type="file" name="gambar" accept="image/*" class="w-full">
      <p class="text-sm mt-1">Biarkan kosong jika tidak ingin mengganti gambar.</p>
      <img src="<?= $pengalaman['gambar'] ?>" alt="<?= $pengalaman['judul'] ?>" class="w-32 h-32 mt-2 object-cover rounded-full">
    </div>
    <button type="submit" name="submit" class="px-6 py-2 bg-blue-500 text-white rounded">Update</button>
  </form>
</section>

<?php include 'includes/footer.php'; ?>
