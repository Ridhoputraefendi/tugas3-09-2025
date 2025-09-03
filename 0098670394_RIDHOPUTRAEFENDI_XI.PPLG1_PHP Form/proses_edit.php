<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int) $_POST['id']; // casting biar aman
    $nama = $koneksi->real_escape_string($_POST['nama']);
    $email = $koneksi->real_escape_string($_POST['email']);
    $alamat = $koneksi->real_escape_string($_POST['alamat']);

    $query = "UPDATE siswa SET 
                nama='$nama', 
                email='$email', 
                alamat='$alamat' 
              WHERE id=$id";

    if ($koneksi->query($query) === TRUE) {
        echo "Data berhasil diperbarui.";
        echo "<br><a href='tampil_data.php'>Kembali ke Data Siswa</a>";
    } else {
        echo "Error: " . $query . "<br>" . $koneksi->error;
    }
}
?>
