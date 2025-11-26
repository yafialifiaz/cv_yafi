<?php
session_start();
include 'includes/header.php';
include 'koneksi.php';

// cek admin
if(!isset($_SESSION['admin'])){
    header("Location: works.php");
    exit;
}

// ambil id dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ambil data karya
$result = mysqli_query($conn, "SELECT * FROM karya WHERE id = $id");
$karya = mysqli_fetch_assoc($result);

// jika form di-submit
if(isset($_POST['submit'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    // handle gambar
    if($_FILES['gambar']['name']){
        $gambar = 'assets/images/' . $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar);
    } else {
        $gambar = $karya['gambar']; // tetap pakai gambar lama
    }

$link = mysqli_real_escape_string($conn, $_POST['link']);

$update = mysqli_query($conn, "UPDATE karya SET judul='$judul', deskripsi='$deskripsi', gambar='$gambar', link='$link' WHERE id=$id");

    if($update){
        header("Location: works.php");
        exit;
    } else {
        echo "Gagal update karya.";
    }
}
?>

<section class="max-w-2xl mx-auto px-6 py-16">
    <h2 class="text-3xl font-bold mb-6">Edit Karya</h2>
    <form method="POST" enctype="multipart/form-data" class="space-y-4">
        <div>
            <label class="block mb-1">Judul</label>
            <input type="text" name="judul" value="<?= htmlspecialchars($karya['judul']) ?>" class="w-full px-4 py-2 border rounded" required>
        </div>
        <div>
            <label class="block mb-1">Deskripsi</label>
            <textarea name="deskripsi" class="w-full px-4 py-2 border rounded" required><?= htmlspecialchars($karya['deskripsi']) ?></textarea>
        </div>
        <div>
            <label class="block mb-1">Link Projek</label>
            <input type="text" name="link" value="<?= htmlspecialchars($karya['link']) ?>" class="w-full px-4 py-2 border rounded" placeholder="https://..." required>
        </div>

        <div>
            <label class="block mb-1">Gambar (biar tetap sama, kosongkan)</label>
            <input type="file" name="gambar" class="w-full">
            <img src="<?= $karya['gambar'] ?>" class="mt-2 w-48" alt="Gambar lama">
        </div>
<button type="submit" name="submit" class="px-6 py-2 bg-[#d4af37] text-white rounded hover:scale-105 transform transition">
  Update
</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
