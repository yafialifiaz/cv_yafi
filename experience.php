<?php
session_start();
include 'includes/header.php';
include 'koneksi.php';

$result = mysqli_query($conn, "SELECT * FROM pengalaman ORDER BY id DESC");
?>

<section class="max-w-4xl mx-auto px-6 pt-8 pb-16 text-center space-y-6">
  <h2 class="text-3xl md:text-4xl font-bold animate-pulse">Experience</h2>
  <ul class="space-y-6 mt-8 text-left">
    <?php while($row = mysqli_fetch_assoc($result)): ?>
      <li class="bg-white/10 p-6 rounded-lg shadow-lg hover:scale-105 transition transform flex items-center space-x-6">
        <img src="<?php echo $row['gambar']; ?>" alt="<?php echo $row['judul']; ?>" class="w-40 h-40 object-cover">
        <div>
          <h3 class="text-xl font-semibold"><?php echo $row['judul']; ?></h3>
          <p class="text-sm"><?php echo $row['deskripsi']; ?></p>

          <?php if(isset($_SESSION['admin'])): ?>
            <div class="flex space-x-2 mt-2">
              <a href="editpengalaman.php?id=<?php echo $row['id']; ?>" class="px-3 py-1 bg-blue-500 text-white rounded hover:scale-105 transform transition">Edit</a>
              <a href="hapuspengalaman.php?id=<?php echo $row['id']; ?>" class="px-3 py-1 bg-red-500 text-white rounded hover:scale-105 transform transition" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </div>
          <?php endif; ?>
        </div>
      </li>
    <?php endwhile; ?>
  </ul>

  <?php if(isset($_SESSION['admin'])): ?>
    <a href="tambahpengalaman.php" class="mt-6 inline-block px-6 py-3 bg-[#d4af37] text-white font-semibold rounded-lg hover:scale-105 transform transition">
      Tambah Pengalaman
    </a>
  <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
