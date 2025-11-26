<?php 
session_start();
include 'includes/header.php'; 
include 'koneksi.php';

$result = mysqli_query($conn, "SELECT * FROM about WHERE id=1");
$data = mysqli_fetch_assoc($result);
if (!$data) {
  $data = [
    'title' => 'About Me',
    'description1' => 'Belum ada data.',
    'description2' => ''
  ];
}
?>

<body class="bg-white text-gray-900 min-h-screen flex flex-col">

  <!-- ini harus langsung jadi child dari body -->
<main class="flex-grow p-6 flex justify-center">
  <section class="max-w-3xl w-full bg-white/10 backdrop-blur p-6 rounded-lg shadow
                  hover:scale-[1.02] hover:shadow-2xl transition duration-300 animate-fade-in-up">
    <h2 class="text-3xl font-bold mb-4"><?php echo $data['title']; ?></h2>
    <p><?php echo $data['description1']; ?></p>
    <p class="mt-3"><?php echo $data['description2']; ?></p>

    <?php if(isset($_SESSION['admin'])): ?>
    <a href="editabout.php" class="inline-block px-6 py-3 bg-[#d4af37] text-white font-semibold rounded-lg transform transition hover:scale-105 hover:shadow-lg">
      Edit
    </a>
    <?php endif; ?>
  </section>
</main>

  <?php include 'includes/footer.php'; ?>

</body>
