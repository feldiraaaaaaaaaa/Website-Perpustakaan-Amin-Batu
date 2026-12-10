<?php
/* =========================================================
   service/database.php
   MODUL KONEKSI BASIS DATA TERPUSAT (Database Tier)
   Semua halaman memanggil file ini dengan:
       include "service/database.php";
   sehingga kredensial cukup diubah di satu tempat.
   ========================================================= */

// Kredensial server MySQL (bawaan XAMPP: user root, tanpa password)
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "db_glam_perpusaminbatu";

// Pada PHP 8.1+ kegagalan mysqli secara bawaan melempar exception.
// Dimatikan agar penanganan error memakai pola mysqli_connect_error().
mysqli_report(MYSQLI_REPORT_OFF);

// Membuka koneksi ke MySQL (@ menyembunyikan peringatan mentah PHP;
// pesan kesalahan ditangani manual di bawah)
$koneksi = @mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Penanganan kesalahan koneksi
if (!$koneksi) {
    die("Koneksi basis data gagal: " . mysqli_connect_error());
}

// Set karakter agar judul berisi tanda baca khusus tersimpan benar
mysqli_set_charset($koneksi, "utf8mb4");
