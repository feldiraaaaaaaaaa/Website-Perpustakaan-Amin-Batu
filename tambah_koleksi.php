<?php
/* =========================================================
   tambah_koleksi.php  (CONTROLLER + form VIEW)
   Menangkap masukan formulir (POST), memvalidasi dan
   membersihkan data, lalu INSERT INTO tabel koleksi.
   Halaman TERPROTEKSI: hanya untuk pengurus yang login.
   ========================================================= */
require_once "service/auth.php";        // session_start()
wajib_login();                          // tanpa sesi -> ke login.php

include "service/database.php";         // koneksi terpusat
require_once "service/helper.php";      // fungsi esc()
require_once "service/validasi_koleksi.php";

$judul_halaman = "Tambah Koleksi";
$halaman_aktif = "tambah";

/* ---------------------------------------------------------
   MODEL: ambil daftar kategori untuk pilihan drop-down
   (sekaligus daftar id yang sah untuk validasi)
   --------------------------------------------------------- */
$daftar_kategori = [];
$hasil_kategori = mysqli_query($koneksi,
    "SELECT id_kategori, nama_kategori, kontainer
     FROM kategori
     ORDER BY id_kategori ASC");
if ($hasil_kategori) {
    while ($k = mysqli_fetch_assoc($hasil_kategori)) {
        $daftar_kategori[] = $k;
    }
}

/* ---------------------------------------------------------
   Inisialisasi variabel formulir
   --------------------------------------------------------- */
$daftar_error     = [];
$nomor_inventaris = "";
$judul_koleksi    = "";
$tahun_input      = "";
$id_kategori      = "";
$tahun_sekarang   = (int) date("Y");

/* ---------------------------------------------------------
   CONTROLLER: tangani pengiriman formulir (method POST)
   --------------------------------------------------------- */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!csrf_valid(isset($_POST["csrf_token"]) ? $_POST["csrf_token"] : "")) {
        $daftar_error[] = "Sesi formulir tidak valid atau kedaluwarsa. Muat ulang halaman lalu coba lagi.";
    } else {
        // 1) Tangkap masukan, bersihkan (trim), dan validasi
        $v = validasi_koleksi($_POST, $daftar_kategori, $tahun_sekarang);

        $daftar_error     = $v["error"];
        $nomor_inventaris = $v["nomor_inventaris"];
        $judul_koleksi    = $v["judul_koleksi"];
        $tahun_input      = $v["tahun_input"];
        $id_kategori      = $v["id_kategori"];
        $tahun_perolehan  = $v["tahun_perolehan"];

        // 2) Jika semua valid -> MODEL: INSERT INTO (prepared statement)
        if (count($daftar_error) == 0) {
            $id_kategori_int = (int) $id_kategori;

            $stmt = mysqli_prepare($koneksi,
                "INSERT INTO koleksi (nomor_inventaris, judul_koleksi, tahun_perolehan, id_kategori_fk)
                 VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssii",
                $nomor_inventaris, $judul_koleksi, $tahun_perolehan, $id_kategori_int);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($koneksi);
                // Post/Redirect/Get: cegah data terkirim ganda saat halaman di-refresh
                header("Location: katalog.php?pesan=tersimpan");
                exit;
            }

            // Gagal simpan: 1062 = nomor inventaris sudah dipakai (UNIQUE)
            if (mysqli_stmt_errno($stmt) == 1062) {
                $daftar_error[] = "Nomor inventaris {$nomor_inventaris} sudah terdaftar. Gunakan nomor lain.";
            } else {
                $daftar_error[] = "Data gagal disimpan ke basis data. Silakan coba lagi.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}

include "layout/header.php";
?>

    <div class="page-container">
        <main class="content content-full">

            <h3>Tambah Koleksi Baru</h3>
            <p class="form-intro">
                Kolom bertanda <span style="color:#c0392b;">*</span> wajib diisi.
                Data yang disimpan langsung tampil di halaman koleksi.
            </p>

<?php if (count($daftar_error) > 0) : ?>
            <div class="alert alert-error">
                <strong>Data belum dapat disimpan:</strong>
                <ul>
<?php foreach ($daftar_error as $pesan_error) : ?>
                    <li><?= esc($pesan_error) ?></li>
<?php endforeach; ?>
                </ul>
            </div>
<?php endif; ?>

<?php
$form_action = "tambah_koleksi.php";
$teks_tombol = "Simpan Koleksi";
include "layout/form_koleksi.php";
?>

        </main>
    </div>

<?php
include "layout/footer.php";
mysqli_close($koneksi);
?>
