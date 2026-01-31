<?php
// Data Koneksi Database InfinityFree (Berdasarkan Gambar Dashboard Kamu)
$host     = "sql208.infinityfree.com";      // MySQL Hostname dari Gambar 3
$user     = "if0_40977890";                 // Username dari Gambar 2
$database = "if0_40977890_penjadwalan";      // Nama Database dari Gambar 3

/* PENTING: 
   Ganti 'MASUKKAN_PASSWORD_DISINI' dengan hasil klik ikon MATA 
   pada kolom PASSWORD di Gambar 2 kamu.
*/
$password = "MASUKKAN_PASSWORD_DISINI"; 

$koneksi = mysqli_connect($host, $user, $password, $database);

// Cek Koneksi
if (mysqli_connect_errno()) {
    echo "Koneksi database ke Hosting Gagal : " . mysqli_connect_error();
}
?>