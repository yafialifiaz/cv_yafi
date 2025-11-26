<?php 
session_start();
include 'includes/header.php'; 
include 'koneksi.php';

// ambil data dari tabel homepage (id=1)
$result = mysqli_query($conn, "SELECT * FROM homepage WHERE id=1");
$data = mysqli_fetch_assoc($result);
?>

<style>
  @keyframes shine {
    0% {
      background-position: -200% center;
    }
    100% {
      background-position: 200% center;
    }
  }
  .gold-text {
    background: linear-gradient(90deg, #b8860b, #ffd700, #b8860b);
    background-size: 200% auto;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: shine 4s linear infinite;
  }
</style>

<section class="grid grid-cols-1 md:grid-cols-2 items-center 
                w-full max-w-7xl mx-auto px-10 pt-10 pb-20 gap-12">
                
                <!-- text -->
  <div class="space-y-6 text-center md:text-left">
    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900">
      <?php echo $data['title']; ?> 
      <span class="gold-text"><?php echo $data['highlight']; ?></span>
    </h2>
    <p class="text-lg leading-relaxed text-gray-600">
      <?php echo $data['description']; ?>
    </p>
    <div class="space-x-4">
            <a href="mailto:yafiiallifia@gmail.com" class="px-6 py-3 bg-[#d4af37] text-white font-semibold rounded-lg hover:scale-105 transform transition">
            Chat Me
            </a>
      <?php if(isset($_SESSION['admin'])): ?>
        <a href="edithome.php" class="px-6 py-3 bg-[#d4af37] text-white font-semibold rounded-lg hover:scale-105 transform transition">
          Edit
        </a>
      <?php endif; ?>
    </div>
  </div>

  <!-- image -->
  <div class="flex justify-center md:justify-end">
    <img src="<?php echo $data['image']; ?>" alt="Profile"
      class="w-80 h-80 md:w-96 md:h-96 rounded-full object-cover shadow-lg hover:scale-105 transform transition">
  </div>
</section>

<?php include 'includes/footer.php'; ?>
