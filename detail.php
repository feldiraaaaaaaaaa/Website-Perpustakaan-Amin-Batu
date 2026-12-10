<?php
/* =========================================================
   detail.php  (VIEW - Detail Koleksi)
   Tampilan sama seperti detail.html, namun metadata diambil
   dari MySQL berdasarkan ?id=. Status ketersediaan dihitung
   dari tabel detail_peminjaman (tanggal_kembali masih NULL
   berarti buku sedang dipinjam).
   ========================================================= */
require_once "service/auth.php";        // session_start()
include "service/database.php";
require_once "service/helper.php";

$judul_halaman = "Detail Koleksi";
$halaman_aktif = "koleksi";

/* Validasi parameter id: harus bilangan bulat positif */
$id_koleksi = 0;
if (isset($_GET["id"]) && is_string($_GET["id"]) && ctype_digit($_GET["id"])) {
    $id_koleksi = (int) $_GET["id"];
}

$koleksi = null;
if ($id_koleksi > 0) {
    $stmt = mysqli_prepare($koneksi,
        "SELECT koleksi.nomor_inventaris,
                koleksi.judul_koleksi,
                koleksi.tahun_perolehan,
                koleksi.tanggal_masuk,
                kategori.nama_kategori,
                kategori.kontainer,
                kategori.tarif_denda,
                (SELECT COUNT(detail_peminjaman.id_koleksi_fk)
                 FROM detail_peminjaman
                 WHERE detail_peminjaman.id_koleksi_fk = koleksi.id_koleksi
                   AND detail_peminjaman.tanggal_kembali IS NULL) AS sedang_dipinjam
         FROM koleksi
         JOIN kategori ON koleksi.id_kategori_fk = kategori.id_kategori
         WHERE koleksi.id_koleksi = ?
         LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $id_koleksi);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $koleksi = $hasil ? mysqli_fetch_assoc($hasil) : null;
    mysqli_stmt_close($stmt);
}

if ($koleksi === null || $koleksi === false) {
    http_response_code(404);
}

include "layout/header.php";
?>

    <div class="page-container">
        <main class="content content-full">

            <h3>Detail Koleksi</h3>

<?php if ($koleksi === null || $koleksi === false) : ?>

            <div class="alert alert-error">
                Koleksi yang Anda cari tidak ditemukan.
            </div>

<?php else :
    $tersedia   = ($koleksi["sedang_dipinjam"] == 0);
    $tgl_masuk  = date("d-m-Y", strtotime($koleksi["tanggal_masuk"]));
    $tarif      = number_format((int) $koleksi["tarif_denda"], 0, ",", ".");
?>

            <div class="detail-media">
                <img src="aset%20gambar/buku_unggulan_perpus_amin.jpg" alt="Koleksi unggulan Perpustakaan Amin Batu">
            </div>

            <table class="detail-table">
                <tr>
                    <th>Judul Koleksi</th>
                    <td><?= esc($koleksi["judul_koleksi"]) ?></td>
                </tr>
                <tr>
                    <th>Nomor Inventaris</th>
                    <td><?= esc($koleksi["nomor_inventaris"]) ?></td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td><?= esc($koleksi["nama_kategori"]) ?></td>
                </tr>
                <tr>
                    <th>Lokasi Kontainer</th>
                    <td>Kontainer <?= esc($koleksi["kontainer"]) ?></td>
                </tr>
                <tr>
                    <th>Tahun Perolehan</th>
                    <td><?= ($koleksi["tahun_perolehan"] !== null) ? esc($koleksi["tahun_perolehan"]) : "-" ?></td>
                </tr>
                <tr>
                    <th>Tanggal Masuk Sistem</th>
                    <td><?= esc($tgl_masuk) ?></td>
                </tr>
                <tr>
                    <th>Status Ketersediaan</th>
                    <td>
                        <?php if ($tersedia) : ?>
                            <span class="badge badge-tersedia">Tersedia</span>
                        <?php else : ?>
                            <span class="badge badge-dipinjam">Sedang dipinjam</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th>Tarif Denda Keterlambatan</th>
                    <td>Rp <?= esc($tarif) ?> per hari</td>
                </tr>
            </table>

<?php endif; ?>

            <p>
                <a href="katalog.php" class="btn-back">&larr; Kembali ke Koleksi</a>
                <a href="index.php" class="btn-back">&larr; Kembali ke Beranda</a>
            </p>

<?php if ($koleksi && sudah_login()) : ?>
            <p class="panel-admin">
                <strong>Pengelolaan (pengurus):</strong>
                <a href="edit_koleksi.php?id=<?= $id_koleksi ?>" class="btn-aksi btn-ubah">Ubah Koleksi</a>
                <a href="hapus_koleksi.php?id=<?= $id_koleksi ?>" class="btn-aksi btn-hapus">Hapus Koleksi</a>
            </p>
<?php endif; ?>

        </main>
    </div>

<?php
include "layout/footer.php";
mysqli_close($koneksi);
?>
