<?php
session_start();
include 'includes/header.php';
include 'koneksi.php';

$result = mysqli_query($conn, "SELECT * FROM kontak ORDER BY id ASC");
?>

<section class="max-w-3xl mx-auto px-6 py-16 text-center space-y-8">
  <h2 class="text-3xl md:text-4xl font-bold animate-pulse">My Contact</h2>
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
    <?php while($row = mysqli_fetch_assoc($result)): ?>
      <div class="bg-white/10 p-6 rounded-lg shadow-lg hover:scale-105 transition transform">
        <h3 class="text-xl font-semibold mb-2"><?php echo $row['jenis']; ?></h3>
<p class="text-black">
  <?php echo htmlspecialchars($row['isi']); ?>
</p>

        <?php if(isset($_SESSION['admin'])): ?>
          <div class="flex justify-center space-x-2 mt-3">
            <a href="editkontak.php?id=<?php echo $row['id']; ?>" class="px-3 py-1 bg-blue-500 text-white rounded">Edit</a>
            <a href="hapuskontak.php?id=<?php echo $row['id']; ?>" class="px-3 py-1 bg-red-500 text-white rounded" onclick="return confirm('Yakin hapus?')">Hapus</a>
          </div>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  </div>

  <?php if(isset($_SESSION['admin'])): ?>
    <a href="tambahkontak.php" class="mt-6 inline-block px-6 py-3 bg-[#d4af37] text-white font-semibold rounded-lg hover:scale-105 transform transition">
      Tambah Kontak
    </a>
  <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
