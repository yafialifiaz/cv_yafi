<?php
session_start();
include 'includes/header.php';
include 'koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: strengths.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = mysqli_query($conn, "SELECT * FROM kelebihan WHERE id = $id");
$kelebihan = mysqli_fetch_assoc($result);

if(isset($_POST['submit'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $update = mysqli_query($conn, "UPDATE kelebihan SET judul='$judul', deskripsi='$deskripsi' WHERE id=$id");

    if($update){
        header("Location: strengths.php");
        exit;
    } else {
        echo "Gagal update kelebihan.";
    }
}
?>

<section class="max-w-2xl mx-auto px-6 py-16">
  <h2 class="text-3xl font-bold mb-6">Edit Kelebihan</h2>
  <form method="POST" class="space-y-4">
    <div>
      <label class="block mb-1">Judul</label>
      <input type="text" name="judul" value="<?= htmlspecialchars($kelebihan['judul']) ?>" class="w-full px-4 py-2 border rounded" required>
    </div>
    <div>
      <label class="block mb-1">Deskripsi</label>
      <textarea name="deskripsi" class="w-full px-4 py-2 border rounded" required><?= htmlspecialchars($kelebihan['deskripsi']) ?></textarea>
    </div>
    <button type="submit" name="submit" class="px-6 py-2 bg-blue-500 text-white rounded">Update</button>
  </form>
</section>

<?php include 'includes/footer.php'; ?>
