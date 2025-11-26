<?php
session_start();
include 'koneksi.php';

// cek login
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = mysqli_real_escape_string($conn, $_POST['title']);
   $highlight = mysqli_real_escape_string($conn, $_POST['highlight']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);
  
  // cek upload gambar
  if (!empty($_FILES['image']['name'])) {
    $target = "assets/images/" . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
    $image = $target;
    $sql = "UPDATE homepage SET title='$title', highlight='$highlight', description='$description', image='$image' WHERE id=1";
  } else {
    $sql = "UPDATE homepage SET title='$title', highlight='$highlight', description='$description' WHERE id=1";
  }

  mysqli_query($conn, $sql);
  header("Location: index.php");
  exit;
}

$result = mysqli_query($conn, "SELECT * FROM homepage WHERE id=1");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Home</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
  <h2 class="text-2xl font-bold mb-4">Edit Halaman Home</h2>
  <form method="post" enctype="multipart/form-data" class="space-y-4">
    <div>
      <label class="block">Judul</label>
      <input type="text" name="title" value="<?php echo $data['title']; ?>"
        class="w-full border px-3 py-2 rounded">
    </div>
    <div>
      <label class="block">Highlight (teks emas)</label>
      <input type="text" name="highlight" value="<?php echo $data['highlight']; ?>"
        class="w-full border px-3 py-2 rounded">
    </div>
    <div>
      <label class="block">Deskripsi</label>
      <textarea name="description" class="w-full border px-3 py-2 rounded"><?php echo $data['description']; ?></textarea>
    </div>
    <div>
      <label class="block">Ganti Gambar</label>
      <input type="file" name="image" class="w-full">
      <img src="<?php echo $data['image']; ?>" alt="Preview" class="w-32 mt-2 rounded shadow">
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
  </form>
</div>

</body>
</html>
