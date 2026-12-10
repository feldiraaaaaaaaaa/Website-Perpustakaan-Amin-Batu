<?php
/* =========================================================
   hapus_koleksi.php  (CONTROLLER + VIEW)  -- DELETE
   Alur dua langkah: (1) GET menampilkan halaman konfirmasi,
   (2) POST + token CSRF baru benar-benar menghapus data.
   Koleksi yang tercatat di riwayat peminjaman TIDAK boleh
   dihapus (menjaga integritas data, FK ON DELETE RESTRICT).
   Halaman TERPROTEKSI: hanya untuk pengurus yang login.
   ========================================================= */
require_once "service/auth.php";        // session_start()
wajib_login();

include "service/database.php";
require_once "service/helper.php";

$judul_halaman = "Hapus Koleksi";
$halaman_aktif = "koleksi";

/* Validasi parameter id */
$id_koleksi = 0;
if (isset($_GET["id"]) && is_string($_GET["id"]) && ctype_digit($_GET["id"])) {
    $id_koleksi = (int) $_GET["id"];
}

/* MODEL: data koleksi + jumlah riwayat peminjamannya */
$koleksi = null;
if ($id_koleksi > 0) {
    $stmt = mysqli_prepare($koneksi,
        "SELECT koleksi.nomor_inventaris,
                koleksi.judul_koleksi,
                koleksi.tahun_perolehan,
                kategori.nama_kategori,
                kategori.kontainer,
                (SELECT COUNT(detail_peminjaman.id_koleksi_fk)
                 FROM detail_peminjaman
                 WHERE detail_peminjaman.id_koleksi_fk = koleksi.id_koleksi) AS jumlah_riwayat
         FROM koleksi
         JOIN kategori ON koleksi.id_kategori_fk = kategori.id_kategori
         WHERE koleksi.id_koleksi = ?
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

$pesan_error = "";
$bisa_dihapus = ($koleksi && (int) $koleksi["jumlah_riwayat"] === 0);

/* ---------------------------------------------------------
   CONTROLLER: eksekusi penghapusan (hanya via POST + token)
   --------------------------------------------------------- */
if ($koleksi && $_SERVER["REQUEST_METHOD"] === "POST") {

    if (!csrf_valid(isset($_POST["csrf_token"]) ? $_POST["csrf_token"] : "")) {
        $pesan_error = "Sesi formulir tidak valid atau kedaluwarsa. Muat ulang halaman lalu coba lagi.";
    } elseif (!$bisa_dihapus) {
        $pesan_error = "Koleksi ini tercatat dalam riwayat peminjaman sehingga tidak dapat dihapus.";
    } else {
        // MODEL: DELETE (prepared statement)
        $stmt = mysqli_prepare($koneksi, "DELETE FROM koleksi WHERE id_koleksi = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_koleksi);

        if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: katalog.php?pesan=terhapus");     // Post/Redirect/Get
            exit;
        }

        // 1451 = masih dirujuk tabel lain (Foreign Key)
        if (mysqli_stmt_errno($stmt) == 1451) {
            $pesan_error = "Koleksi ini masih dirujuk data lain sehingga tidak dapat dihapus.";
        } else {
            $pesan_error = "Koleksi gagal dihapus. Silakan coba lagi.";
        }
        mysqli_stmt_close($stmt);
    }
}

include "layout/header.php";
?>

    <div class="page-container">
        <main class="content content-full">

            <h3>Hapus Koleksi</h3>

<?php if (!$koleksi) : ?>

            <div class="alert alert-error">Koleksi yang akan dihapus tidak ditemukan.</div>
            <p><a href="katalog.php" class="btn-back">&larr; Kembali ke Koleksi</a></p>

<?php else : ?>

<?php if ($pesan_error !== "") : ?>
            <div class="alert alert-error"><?= esc($pesan_error) ?></div>
<?php endif; ?>

            <table class="detail-table">
                <tr><th>Judul Koleksi</th><td><?= esc($koleksi["judul_koleksi"]) ?></td></tr>
                <tr><th>Nomor Inventaris</th><td><?= esc($koleksi["nomor_inventaris"]) ?></td></tr>
                <tr><th>Kategori</th><td><?= esc($koleksi["nama_kategori"]) ?> (Kontainer <?= esc($koleksi["kontainer"]) ?>)</td></tr>
                <tr><th>Tahun Perolehan</th><td><?= ($koleksi["tahun_perolehan"] !== null) ? esc($koleksi["tahun_perolehan"]) : "-" ?></td></tr>
            </table>

<?php if ($bisa_dihapus) : ?>

            <div class="alert alert-error" style="margin-top:20px;">
                <strong>Yakin ingin menghapus koleksi ini?</strong>
                Data yang sudah dihapus tidak dapat dikembalikan.
            </div>

            <form action="hapus_koleksi.php?id=<?= $id_koleksi ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">
                <div class="form-actions">
                    <button type="submit" class="btn-bahaya">Ya, Hapus Koleksi</button>
                    <a href="katalog.php" class="btn-back" style="margin:0;">Batal</a>
                </div>
            </form>

<?php else : ?>

            <div class="alert alert-info" style="margin-top:20px;">
                Koleksi ini <strong>tidak dapat dihapus</strong> karena tercatat dalam
                <strong><?= (int) $koleksi["jumlah_riwayat"] ?></strong> riwayat peminjaman.
                Penghapusan akan merusak catatan peminjaman anggota.
            </div>
            <p><a href="katalog.php" class="btn-back">&larr; Kembali ke Koleksi</a></p>

<?php endif; ?>
<?php endif; ?>

        </main>
    </div>

<?php
include "layout/footer.php";
mysqli_close($koneksi);
?>
