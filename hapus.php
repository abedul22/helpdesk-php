<?php
require_once "./koneksi.php";

$id = $_GET['id'];

$query = "DELETE FROM pengaduan WHERE id = '$id'";
$run = mysqli_query($koneksi, $query);

if ($run) {
    header("Location: index.php");
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>