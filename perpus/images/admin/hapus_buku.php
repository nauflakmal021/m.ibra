<?php
include '../koneksi.php';

$id = $_GET['id'];
$hapus = mysqli_query($conn, "DELETE FROM buku WHERE Id_Buku = '$id'");

if ($hapus) {
    echo "<script>
          alert('Data Berhasil dihapus');
          window.location.href = 'index.php?page=data_buku';
          </script>";         
} else {
    echo "<script>
        alert('Gagal menghapus data: " . mysqli_error($conn) . "');
        window.location.href = 'index.php?page=data_buku';
        </script>";
}
