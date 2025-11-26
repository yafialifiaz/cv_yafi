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
  $desc1 = mysqli_real_escape_string($conn, $_POST['description1']);
  $desc2 = mysqli_real_escape_string($conn, $_POST['description2']);

  $sql = "UPDATE about SET title='$title', description1='$desc1', description2='$desc2' WHERE id=1";
  mysqli_query($conn, $sql);

  header("Location: about.php");
  exit;
}

$result = mysqli_query($conn, "SELECT * FROM about WHERE id=1");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit About</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
  <h2 class="text-2xl font-bold mb-4">Edit About</h2>
  <form method="post" class="space-y-4">
    <div>
      <label class="block">Judul</label>
      <input type="text" name="title" value="<?php echo $data['title']; ?>" class="w-full border px-3 py-2 rounded">
    </div>
    <div>
      <label class="block">Paragraf 1</label>
      <textarea name="description1" class="w-full border px-3 py-2 rounded"><?php echo $data['description1']; ?></textarea>
    </div>
    <div>
      <label class="block">Paragraf 2</label>
      <textarea name="description2" class="w-full border px-3 py-2 rounded"><?php echo $data['description2']; ?></textarea>
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
  </form>
</div>

</body>
</html>
