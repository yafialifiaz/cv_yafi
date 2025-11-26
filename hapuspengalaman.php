<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: experience.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ambil gambar dulu untuk dihapus dari folder
$result = mysqli_query($conn, "SELECT gambar FROM pengalaman WHERE id=$id");
$row = mysqli_fetch_assoc($result);
if($row && file_exists($row['gambar'])){
    unlink($row['gambar']);
}

// hapus dari database
mysqli_query($conn, "DELETE FROM pengalaman WHERE id=$id");

header("Location: experience.php");
exit;
?>
