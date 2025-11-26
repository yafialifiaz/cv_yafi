<?php 
session_start();
include 'includes/header.php'; ?>
<?php 
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM karya ORDER BY id DESC");
?>

<section class="max-w-6xl mx-auto px-6 pt-8 pb-16 text-center">
  <h2 class="text-3xl md:text-4xl font-bold animate-pulse mb-4">Portfolio</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">    <?php while($row = mysqli_fetch_assoc($result)): ?>
      <div class="bg-white/10 rounded-lg overflow-hidden shadow-lg hover:scale-105 transition transform">
        <img src="<?php echo $row['gambar']; ?>" alt="<?php echo $row['judul']; ?>" class="w-full h-48 object-cover">
        <div class="p-4">
          <h3 class="text-xl font-semibold"><?php echo $row['judul']; ?></h3>
          <p class="text-sm"><?php echo $row['deskripsi']; ?></p>
<a href="<?php echo $row['link']; ?>" target="_blank" class="btn bg-[#d4af37] text-white px-4 py-2 rounded hover:scale-105 transform transition mt-3 inline-block">
  Lihat Projek
</a>

          <?php if(isset($_SESSION['admin'])): ?>
            <div class="flex justify-center space-x-2 mt-3">
              <a href="editkarya.php?id=<?php echo $row['id']; ?>" class="px-3 py-1 bg-blue-500 text-white rounded">Edit</a>
              <a href="hapuskarya.php?id=<?php echo $row['id']; ?>" class="px-3 py-1 bg-red-500 text-white rounded" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <?php if(isset($_SESSION['admin'])): ?>
    <a href="tambahkarya.php" class="mt-6 inline-block px-6 py-3 bg-[#d4af37] text-white font-semibold rounded-lg hover:scale-105 transform transition">
      Tambah Karya
    </a>
  <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
