<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: strengths.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$hapus = mysqli_query($conn, "DELETE FROM kelebihan WHERE id = $id");

header("Location: strengths.php");
exit;
?>
