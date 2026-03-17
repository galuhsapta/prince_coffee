<?php  
date_default_timezone_set('Asia/Jakarta');

// koneksi ke database XAMPP
$kon = mysqli_connect("localhost", "root", "", "princecoffee");

// cek koneksi
if (!$kon) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
