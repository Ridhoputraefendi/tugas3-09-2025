<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "sekolah"; // <-- pastikan ini database yang benar

$koneksi = new mysqli($host, $user, $pass, $dbname);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>
