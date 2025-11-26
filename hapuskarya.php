<?php
session_start();
include 'koneksi.php';

// cek admin
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit;
}

// ambil id dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ambil data karya dulu (untuk hapus gambar fisik)
$result = mysqli_query($conn, "SELECT * FROM karya WHERE id = $id");
$karya = mysqli_fetch_assoc($result);

if($karya){
    // hapus file gambar
    if(file_exists($karya['gambar'])){
        unlink($karya['gambar']);
    }

    // hapus data dari database
    $hapus = mysqli_query($conn, "DELETE FROM karya WHERE id = $id");

    if($hapus){
        header("Location: works.php");
        exit;
    } else {
        echo "Gagal hapus karya.";
    }
} else {
    echo "Data karya tidak ditemukan.";
}
?>
