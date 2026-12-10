<?php
/* =========================================================
   layout/header.php  (VIEW - komponen antarmuka berulang)
   Berisi: <head>, branding lembaga GLAM, dan menu navigasi.
   Menu menyesuaikan status sesi (login / belum login).
   Variabel dari halaman pemanggil:
     $judul_halaman : isi tag <title>
     $halaman_aktif : beranda | katalog | pendaftaran | tambah | login
   ========================================================= */
require_once __DIR__ . "/../service/auth.php";

$judul_halaman = isset($judul_halaman) ? $judul_halaman : "Beranda";
$halaman_aktif = isset($halaman_aktif) ? $halaman_aktif : "";

// Samakan penamaan kunci halaman (home = beranda, koleksi = katalog)
$peta_aktif = ["home" => "beranda", "koleksi" => "katalog"];
if (isset($peta_aktif[$halaman_aktif])) {
    $halaman_aktif = $peta_aktif[$halaman_aktif];
}

if (!function_exists("kelas_aktif")) {
    function kelas_aktif($nama, $aktif)
    {
        return ($nama === $aktif) ? ' class="active"' : '';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul_halaman, ENT_QUOTES, "UTF-8") ?> - Perpustakaan Amin Batu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Perpustakaan Amin Batu</h1>
        <nav>
            <a href="index.php"<?= kelas_aktif("beranda", $halaman_aktif) ?>>Beranda</a>
            <a href="katalog.php"<?= kelas_aktif("katalog", $halaman_aktif) ?>>Koleksi</a>
            <a href="pendaftaran.php"<?= kelas_aktif("pendaftaran", $halaman_aktif) ?>>Pendaftaran</a>
<?php if (sudah_login()) : ?>
            <a href="tambah_koleksi.php"<?= kelas_aktif("tambah", $halaman_aktif) ?>>Tambah Koleksi</a>
            <a href="logout.php">Logout (<?= htmlspecialchars($_SESSION["nama_pengurus"], ENT_QUOTES, "UTF-8") ?>)</a>
<?php else : ?>
            <a href="login.php"<?= kelas_aktif("login", $halaman_aktif) ?>>Login Pengurus</a>
<?php endif; ?>
        </nav>
    </header>
