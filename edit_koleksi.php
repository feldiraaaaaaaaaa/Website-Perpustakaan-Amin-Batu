<?php
/* =========================================================
   edit_koleksi.php  (CONTROLLER + form VIEW)  -- UPDATE
   Mengubah data satu koleksi berdasarkan ?id=.
   Halaman TERPROTEKSI: hanya untuk pengurus yang login.
   ========================================================= */
require_once "service/auth.php";        // session_start()
wajib_login();

include "service/database.php";
require_once "service/helper.php";
require_once "service/validasi_koleksi.php";

$judul_halaman = "Ubah Koleksi";
$halaman_aktif = "koleksi";

/* Validasi parameter id: harus bilangan bulat positif */
$id_koleksi = 0;
if (isset($_GET["id"]) && is_string($_GET["id"]) && ctype_digit($_GET["id"])) {
    $id_koleksi = (int) $_GET["id"];
}

/* MODEL: ambil data koleksi yang akan diubah */
$koleksi = null;
if ($id_koleksi > 0) {
    $stmt = mysqli_prepare($koneksi,
        "SELECT nomor_inventaris, judul_koleksi, tahun_perolehan, id_kategori_fk
         FROM koleksi
         WHERE id_koleksi = ?
         LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $id_koleksi);
    mysqli_stmt_execute($stmt);
    $hasil  = mysqli_stmt_get_result($stmt);
    $koleksi = $hasil ? mysqli_fetch_assoc($hasil) : null;
    mysqli_stmt_close($stmt);
}

if (!$koleksi) {
    http_response_code(404);
}

/* MODEL: daftar kategori untuk drop-down */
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

$daftar_error   = [];
$tahun_sekarang = (int) date("Y");

/* Nilai awal formulir = data yang tersimpan di database */
$nomor_inventaris = $koleksi ? $koleksi["nomor_inventaris"] : "";
$judul_koleksi    = $koleksi ? $koleksi["judul_koleksi"] : "";
$tahun_input      = ($koleksi && $koleksi["tahun_perolehan"] !== null) ? (string) $koleksi["tahun_perolehan"] : "";
$id_kategori      = $koleksi ? (string) $koleksi["id_kategori_fk"] : "";

/* ---------------------------------------------------------
   CONTROLLER: simpan perubahan (method POST)
   --------------------------------------------------------- */
if ($koleksi && $_SERVER["REQUEST_METHOD"] === "POST") {

    if (!csrf_valid(isset($_POST["csrf_token"]) ? $_POST["csrf_token"] : "")) {
        $daftar_error[] = "Sesi formulir tidak valid atau kedaluwarsa. Muat ulang halaman lalu coba lagi.";
    } else {
        $v = validasi_koleksi($_POST, $daftar_kategori, $tahun_sekarang);

        $daftar_error     = $v["error"];
        $nomor_inventaris = $v["nomor_inventaris"];
        $judul_koleksi    = $v["judul_koleksi"];
        $tahun_input      = $v["tahun_input"];
        $id_kategori      = $v["id_kategori"];
        $tahun_perolehan  = $v["tahun_perolehan"];

        if (count($daftar_error) == 0) {
            $id_kategori_int = (int) $id_kategori;

            // MODEL: UPDATE (prepared statement)
            $stmt = mysqli_prepare($koneksi,
                "UPDATE koleksi
                 SET nomor_inventaris = ?, judul_koleksi = ?, tahun_perolehan = ?, id_kategori_fk = ?
                 WHERE id_koleksi = ?");
            mysqli_stmt_bind_param($stmt, "ssiii",
                $nomor_inventaris, $judul_koleksi, $tahun_perolehan, $id_kategori_int, $id_koleksi);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($koneksi);
                header("Location: katalog.php?pesan=diperbarui");   // Post/Redirect/Get
                exit;
            }

            if (mysqli_stmt_errno($stmt) == 1062) {
                $daftar_error[] = "Nomor inventaris {$nomor_inventaris} sudah dipakai koleksi lain. Gunakan nomor lain.";
            } else {
                $daftar_error[] = "Perubahan gagal disimpan ke basis data. Silakan coba lagi.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}

include "layout/header.php";
?>

    <div class="page-container">
        <main class="content content-full">

            <h3>Ubah Koleksi</h3>

<?php if (!$koleksi) : ?>

            <div class="alert alert-error">Koleksi yang akan diubah tidak ditemukan.</div>
            <p><a href="katalog.php" class="btn-back">&larr; Kembali ke Koleksi</a></p>

<?php else : ?>

            <p class="form-intro">
                Perbarui data koleksi di bawah ini, lalu klik <strong>Simpan Perubahan</strong>.
                Kolom bertanda <span style="color:#c0392b;">*</span> wajib diisi.
            </p>

<?php if (count($daftar_error) > 0) : ?>
            <div class="alert alert-error">
                <strong>Perubahan belum dapat disimpan:</strong>
                <ul>
<?php foreach ($daftar_error as $pesan_error) : ?>
                    <li><?= esc($pesan_error) ?></li>
<?php endforeach; ?>
                </ul>
            </div>
<?php endif; ?>

<?php
$form_action = "edit_koleksi.php?id=" . $id_koleksi;
$teks_tombol = "Simpan Perubahan";
include "layout/form_koleksi.php";
?>

<?php endif; ?>

        </main>
    </div>

<?php
include "layout/footer.php";
mysqli_close($koneksi);
?>
