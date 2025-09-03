<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id']; // casting biar pasti angka

    $query = "DELETE FROM siswa WHERE id = $id";

    if ($koneksi->query($query) === TRUE) {
        echo "Data berhasil dihapus.";
        echo "<br><a href='tampil_data.php'>Kembali ke Data Siswa</a>";
    } else {
        echo "Error: " . $query . "<br>" . $koneksi->error;
    }
} else {
    echo "ID tidak ditemukan!";
}
?>
