<?php
session_start();
include 'includes/header.php';
include 'koneksi.php';

$result = mysqli_query($conn, "SELECT * FROM kelebihan ORDER BY id DESC");
?>

<section class="max-w-4xl mx-auto px-6 pt-6 pb-16 text-center">
  <h2 class="text-3xl md:text-4xl font-bold animate-pulse mb-10">Strengths</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    <?php while($row = mysqli_fetch_assoc($result)): ?>
      <div class="bg-white/10 p-6 rounded-lg shadow-lg hover:scale-105 transition transform">
        <h3 class="text-xl font-semibold"><?php echo $row['judul']; ?></h3>
        <p><?php echo $row['deskripsi']; ?></p>

        <?php if(isset($_SESSION['admin'])): ?>
          <div class="flex justify-center space-x-2 mt-3">
            <a href="editkelebihan.php?id=<?php echo $row['id']; ?>" class="px-3 py-1 bg-blue-500 text-white rounded">Edit</a>
            <a href="hapuskelebihan.php?id=<?php echo $row['id']; ?>" class="px-3 py-1 bg-red-500 text-white rounded" onclick="return confirm('Yakin hapus?')">Hapus</a>
          </div>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  </div>

  <?php if(isset($_SESSION['admin'])): ?>
    <a href="tambahkelebihan.php" class="mt-6 inline-block px-6 py-3 bg-[#d4af37] text-white font-semibold rounded-lg hover:scale-105 transform transition">
      Tambah Kelebihan
    </a>
  <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
