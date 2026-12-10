<?php
/* =========================================================
   katalog.php  (VIEW - halaman Koleksi, Presentation Tier)
   Merender data koleksi secara dinamis dari tabel MySQL.
   Mendukung: pencarian (?q=), filter kontainer (?kontainer=),
   dan dua mode tampilan: kartu (bawaan) atau tabel (?tampil=tabel).
   Halaman terbuka untuk pengunjung; menu pengelolaan hanya
   muncul bagi pengurus yang sudah login.
   ========================================================= */
require_once "service/auth.php";        // session_start()
include "service/database.php";         // koneksi terpusat
require_once "service/helper.php";      // fungsi esc()

$judul_halaman = "Koleksi";
$halaman_aktif = "koleksi";

/* ---------------------------------------------------------
   Tangkap & validasi parameter URL (GET)
   --------------------------------------------------------- */
$daftar_kontainer = ["Biru", "Kuning", "Merah"];

$kontainer_aktif = "";
if (isset($_GET["kontainer"]) && is_string($_GET["kontainer"])
    && in_array($_GET["kontainer"], $daftar_kontainer, true)) {
    $kontainer_aktif = $_GET["kontainer"];
}

$kata_kunci = (isset($_GET["q"]) && is_string($_GET["q"])) ? trim($_GET["q"]) : "";
if (strlen($kata_kunci) > 100) {
    $kata_kunci = substr($kata_kunci, 0, 100);
}

$mode  = (isset($_GET["tampil"]) && $_GET["tampil"] === "tabel") ? "tabel" : "kartu";
$pesan = (isset($_GET["pesan"]) && is_string($_GET["pesan"])) ? $_GET["pesan"] : "";

/* ---------------------------------------------------------
   MODEL: kueri SELECT (kolom eksplisit, JOIN via FK, tanpa
   SELECT *). Kondisi WHERE disusun hanya jika ada filter,
   dan nilainya dikirim lewat prepared statement.
   --------------------------------------------------------- */
$sql = "SELECT koleksi.id_koleksi,
               koleksi.nomor_inventaris,
               koleksi.judul_koleksi,
               kategori.nama_kategori,
               kategori.kontainer,
               koleksi.tahun_perolehan
        FROM koleksi
        JOIN kategori ON koleksi.id_kategori_fk = kategori.id_kategori";

$kondisi = [];
$tipe    = "";
$param   = [];

if ($kontainer_aktif !== "") {
    $kondisi[] = "kategori.kontainer = ?";
    $tipe     .= "s";
    $param[]   = $kontainer_aktif;
}
if ($kata_kunci !== "") {
    $kondisi[] = "(koleksi.judul_koleksi LIKE ? OR koleksi.nomor_inventaris LIKE ? OR kategori.nama_kategori LIKE ?)";
    $pola      = "%" . addcslashes($kata_kunci, "%_\\") . "%";
    $tipe     .= "sss";
    array_push($param, $pola, $pola, $pola);
}
if (count($kondisi) > 0) {
    $sql .= " WHERE " . implode(" AND ", $kondisi);
}
$sql .= " ORDER BY koleksi.id_koleksi DESC";

$hasil = false;
$stmt  = mysqli_prepare($koneksi, $sql);
if ($stmt) {
    if ($tipe !== "") {
        mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    }
    if (mysqli_stmt_execute($stmt)) {
        $hasil = mysqli_stmt_get_result($stmt);
    }
}
$jumlah_koleksi = $hasil ? mysqli_num_rows($hasil) : 0;

/* Tautan pergantian mode tampilan (mempertahankan filter) */
$param_dasar = [];
if ($kontainer_aktif !== "") { $param_dasar["kontainer"] = $kontainer_aktif; }
if ($kata_kunci !== "")      { $param_dasar["q"] = $kata_kunci; }

$link_kartu = "katalog.php" . (count($param_dasar) > 0 ? "?" . http_build_query($param_dasar) : "");
$param_tabel = $param_dasar;
$param_tabel["tampil"] = "tabel";
$link_tabel = "katalog.php?" . http_build_query($param_tabel);

include "layout/header.php";
?>

    <!-- SEARCH BAR -->
    <form class="search-bar" action="katalog.php" method="GET">
        <input type="text" name="q" value="<?= esc($kata_kunci) ?>"
               placeholder="Cari judul koleksi, nomor inventaris, atau kategori..." maxlength="100">
<?php if ($kontainer_aktif !== "") : ?>
        <input type="hidden" name="kontainer" value="<?= esc($kontainer_aktif) ?>">
<?php endif; ?>
<?php if ($mode === "tabel") : ?>
        <input type="hidden" name="tampil" value="tabel">
<?php endif; ?>
        <button type="submit">Cari</button>
    </form>

    <div class="page-container">

<?php include "layout/sidebar.php"; ?>

        <!-- MAIN CONTENT: Daftar Koleksi -->
        <main class="content">
            <h3>Daftar Koleksi<?= ($kontainer_aktif !== "") ? " - Kontainer " . esc($kontainer_aktif) : "" ?></h3>

<?php
    /* Notifikasi hasil aksi pengurus (hanya nilai yang dikenal) */
    $daftar_pesan = [
        "tersimpan"  => "Koleksi baru telah tersimpan dan tampil di katalog.",
        "diperbarui" => "Perubahan data koleksi berhasil disimpan.",
        "terhapus"   => "Koleksi telah dihapus dari katalog.",
    ];
    if (isset($daftar_pesan[$pesan])) :
?>
            <div class="alert alert-success">
                <strong>Berhasil!</strong> <?= esc($daftar_pesan[$pesan]) ?>
            </div>
<?php endif; ?>

<?php if (!$hasil) : ?>
            <div class="alert alert-error">
                Data koleksi gagal diambil dari basis data. Periksa tabel koleksi dan kategori.
            </div>
<?php else : ?>

            <p class="form-intro">
                Menampilkan <strong><?= $jumlah_koleksi ?></strong> koleksi<?php if ($kata_kunci !== "") : ?>
                untuk pencarian <strong><?= esc($kata_kunci) ?></strong><?php endif; ?>.
<?php if ($kata_kunci !== "" || $kontainer_aktif !== "") : ?>
                <a href="katalog.php<?= ($mode === "tabel") ? "?tampil=tabel" : "" ?>">Hapus filter</a>
<?php endif; ?>
            </p>

            <p class="view-toggle">
                Tampilan:
                <a href="<?= esc($link_kartu) ?>"<?= ($mode === "kartu") ? ' class="aktif"' : '' ?>>Kartu</a>
                <a href="<?= esc($link_tabel) ?>"<?= ($mode === "tabel") ? ' class="aktif"' : '' ?>>Tabel</a>
            </p>

<?php if ($jumlah_koleksi == 0) : ?>
            <div class="alert alert-info">Tidak ada koleksi yang cocok dengan kriteria tersebut.</div>

<?php elseif ($mode === "kartu") : ?>
            <div class="catalog-grid">
<?php
    /* VIEW (kartu): perulangan hasil kueri baris demi baris */
    while ($baris = mysqli_fetch_assoc($hasil)) :
        include "layout/kartu_koleksi.php";
    endwhile;
?>
            </div>

<?php else : ?>
            <div class="tabel-wrap">
                <table class="tabel-katalog">
                    <thead>
                        <tr>
                            <th>No. Inventaris</th>
                            <th>Judul Koleksi</th>
                            <th>Kategori</th>
                            <th>Tahun</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
<?php
    /* VIEW (tabel): perulangan hasil kueri baris demi baris */
    while ($baris = mysqli_fetch_assoc($hasil)) :
        $warna = strtolower($baris["kontainer"]);
?>
                        <tr>
                            <td class="kol-inv"><?= esc($baris["nomor_inventaris"]) ?></td>
                            <td class="judul"><?= esc($baris["judul_koleksi"]) ?></td>
                            <td class="kol-kat"><span class="dot dot-<?= esc($warna) ?>" title="Kontainer <?= esc($baris["kontainer"]) ?>"></span><?= esc($baris["nama_kategori"]) ?></td>
                            <td class="kol-tahun"><?= ($baris["tahun_perolehan"] !== null) ? esc($baris["tahun_perolehan"]) : "-" ?></td>
                            <td class="aksi-tabel">
                                <a class="btn-aksi btn-lihat btn-kecil" href="detail.php?id=<?= (int) $baris["id_koleksi"] ?>">Lihat</a>
<?php if (sudah_login()) : ?>
                                <a class="btn-aksi btn-ubah btn-kecil" href="edit_koleksi.php?id=<?= (int) $baris["id_koleksi"] ?>">Ubah</a>
                                <a class="btn-aksi btn-hapus btn-kecil" href="hapus_koleksi.php?id=<?= (int) $baris["id_koleksi"] ?>">Hapus</a>
<?php endif; ?>
                            </td>
                        </tr>
<?php endwhile; ?>
                    </tbody>
                </table>
            </div>
<?php endif; ?>
<?php endif; ?>

            <p style="margin-top:24px;">
                <a href="index.php" class="btn-back">&larr; Kembali ke Beranda</a>
<?php if (sudah_login()) : ?>
                <a href="tambah_koleksi.php" class="btn">+ Tambah Koleksi Baru</a>
<?php endif; ?>
            </p>
        </main>
    </div>

<?php
include "layout/footer.php";
if ($stmt) { mysqli_stmt_close($stmt); }
mysqli_close($koneksi);
?>
