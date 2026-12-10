<?php
/* =========================================================
   index.php  (VIEW - Beranda)
   Tampilan beranda dari template Perpus_Amin, dengan sesi
   (auth.php) dan koneksi basis data (database.php) dari
   Perpus_Amin_Batu. Jumlah koleksi diambil dari database.
   ========================================================= */
require_once "service/auth.php";        // session_start()
include "service/database.php";         // koneksi terpusat
require_once "service/helper.php";      // fungsi esc()

$judul_halaman = "Beranda";
$halaman_aktif = "beranda";

// Jumlah seluruh koleksi (tanpa masukan pengguna, jadi aman tanpa prepared statement)
$total_koleksi = 0;
$hasil_hitung = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM koleksi");
if ($hasil_hitung) {
    $baris_hitung  = mysqli_fetch_assoc($hasil_hitung);
    $total_koleksi = (int) $baris_hitung["total"];
}

include "layout/header.php";
?>

    <div class="page-container">

<?php include "layout/sidebar.php"; ?>

        <main class="content">

            <h3>Selamat Datang di Perpustakaan Amin Batu</h3>

            <p>
                Perpustakaan Amin Batu berdiri sebagai pusat literasi dan pelestarian
                pengetahuan bagi masyarakat sejak 30 November 2008, berlokasi di
                Kota Batu, Malang Raya. Perpustakaan Amin Batu merupakan perpustakaan
                komunitas inovatif (Library) yang dibangun menggunakan tujuh kontainer
                kargo pengiriman bekas. Mengusung konsep upcycling yang ramah lingkungan
                dengan gaya arsitektur yang menyerupai permainan tradisional egrang,
                lembaga ini didirikan untuk menjadi pusat literasi gratis dan ruang publik
                interaktif bagi masyarakat dan petani di sekitarnya.
            </p>

            <figure class="collection-card">
                <img src="aset%20gambar/buku_unggulan_perpus_amin.jpg" alt="Koleksi unggulan Perpustakaan Amin Batu" width="180">
                <figcaption>Koleksi buku unggulan Perpustakaan Amin Batu</figcaption>
            </figure>

            <p style="text-align:center; margin-top:24px;">
                Saat ini tercatat <strong><?= esc($total_koleksi) ?></strong> koleksi di katalog kami.
            </p>

            <p style="text-align:center;">
                <a href="katalog.php" class="btn">Jelajahi Katalog Koleksi &rarr;</a>
            </p>

        </main>
    </div>

<?php
include "layout/footer.php";
mysqli_close($koneksi);
?>
