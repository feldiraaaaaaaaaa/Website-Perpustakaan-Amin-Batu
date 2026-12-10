<?php
// Memanggil modul header (head, branding, navigasi)
$judul_halaman = "Pendaftaran Anggota";
$halaman_aktif = "pendaftaran";
include "layout/header.php";

require_once "service/helper.php";   // fungsi esc()
include "service/database.php";      // koneksi MySQL terpusat ($koneksi)

/* ---------------------------------------------------------
   SEQUENCE: inisialisasi variabel
   --------------------------------------------------------- */
$pesan_error          = "";
$tanggal_hari_ini     = date("Y-m-d");
$form_dikirim         = ($_SERVER["REQUEST_METHOD"] === "POST");
$pendaftaran_berhasil = false;

$nama_lengkap     = "";
$email            = "";
$tanggal_lahir    = "";
$jenis_kelamin    = "";
$kategori_anggota = "";
$minat_dipilih    = [];
$daftar_minat     = "";
$id_anggota_baru = 0;

// Daftar nilai yang sah (harus sama dengan pilihan pada formulir)
$daftar_jenis_kelamin    = ["Laki-laki", "Perempuan"];
$daftar_kategori_anggota = ["Pelajar", "Mahasiswa", "Guru / Pengajar", "Petani",
                            "Pegiat Komunitas / Literasi", "Masyarakat Umum"];

if ($form_dikirim) {

    /* -----------------------------------------------------
       SEQUENCE: INPUT data dari formulir (method POST)
       ----------------------------------------------------- */
    $nama_lengkap     = isset($_POST["nama_lengkap"])     ? trim($_POST["nama_lengkap"]) : "";
    $email            = isset($_POST["email"])            ? trim($_POST["email"])        : "";
    $tanggal_lahir    = isset($_POST["tanggal_lahir"])    ? trim($_POST["tanggal_lahir"]) : "";
    $jenis_kelamin    = isset($_POST["jenis_kelamin"])    ? $_POST["jenis_kelamin"]      : "";
    $kategori_anggota = isset($_POST["kategori_anggota"]) ? $_POST["kategori_anggota"]   : "";
    $minat_dipilih    = (isset($_POST["minat_dipilih"]) && is_array($_POST["minat_dipilih"]))
                        ? $_POST["minat_dipilih"] : [];

    /* SELECTION: validasi nama_lengkap */
    if ($nama_lengkap == "") {
        $pesan_error = $pesan_error . "Nama wajib diisi. ";
    } else {
        if (strlen($nama_lengkap) < 3 || strlen($nama_lengkap) > 50) {
            $pesan_error = $pesan_error . "Nama harus 3-50 karakter. ";
        }
    }

    /* SELECTION: validasi email */
    if ($email == "") {
        $pesan_error = $pesan_error . "Email wajib diisi. ";
    } else {
        if (strpos($email, "@") === false) {
            $pesan_error = $pesan_error . "Format email tidak valid. ";
        } elseif (strlen($email) > 100) {
            $pesan_error = $pesan_error . "Email maksimal 100 karakter. ";
        }
    }

    /* SELECTION: validasi tanggal_lahir */
    if ($tanggal_lahir == "") {
        $pesan_error = $pesan_error . "Tanggal lahir wajib diisi. ";
    } else {
        $tgl_cek = DateTime::createFromFormat("Y-m-d", $tanggal_lahir);
        if (!$tgl_cek || $tgl_cek->format("Y-m-d") !== $tanggal_lahir) {
            $pesan_error = $pesan_error . "Format tanggal lahir tidak valid. ";
        } elseif ($tanggal_lahir > $tanggal_hari_ini) {
            $pesan_error = $pesan_error . "Tanggal lahir tidak boleh di masa depan. ";
        }
    }

    /* SELECTION: validasi jenis_kelamin */
    if ($jenis_kelamin == "") {
        $pesan_error = $pesan_error . "Jenis kelamin wajib dipilih. ";
    } elseif (!in_array($jenis_kelamin, $daftar_jenis_kelamin, true)) {
        $pesan_error = $pesan_error . "Jenis kelamin tidak valid. ";
    }

    /* SELECTION: validasi kategori_anggota */
    if ($kategori_anggota == "") {
        $pesan_error = $pesan_error . "Kategori anggota wajib dipilih. ";
    } elseif (!in_array($kategori_anggota, $daftar_kategori_anggota, true)) {
        $pesan_error = $pesan_error . "Kategori anggota tidak valid. ";
    }

    /* -----------------------------------------------------
       SELECTION: tentukan apakah pendaftaran bisa diproses
       ----------------------------------------------------- */
    if ($pesan_error == "") {

        // MODEL: simpan anggota baru ke tabel anggota (prepared statement)
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO anggota (nama_lengkap, email, tanggal_lahir, jenis_kelamin, kategori_anggota)
             VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss",
            $nama_lengkap, $email, $tanggal_lahir, $jenis_kelamin, $kategori_anggota);

        if (mysqli_stmt_execute($stmt)) {
            $id_anggota_baru      = mysqli_stmt_insert_id($stmt);
            $pendaftaran_berhasil = true;

            // Minat koleksi bersifat opsional
            if (count($minat_dipilih) == 0) {
                $daftar_minat = "Belum memilih minat";
            } else {
                $daftar_minat = implode(", ", $minat_dipilih);
            }
        } elseif (mysqli_stmt_errno($stmt) == 1062) {
            // 1062 = email sudah ada (kolom email bersifat UNIQUE)
            $pesan_error = $pesan_error . "Email " . $email . " sudah terdaftar. Gunakan email lain. ";
        } else {
            $pesan_error = $pesan_error . "Data gagal disimpan ke basis data. Silakan coba lagi. ";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

    <div class="page-container">
        <main class="content content-full">

            <h3>Formulir Pendaftaran Anggota Baru</h3>

<?php if ($pendaftaran_berhasil) : ?>

            <!-- OUTPUT: kondisi pendaftaran BERHASIL (IF True) -->
            <div class="alert alert-success">
                <strong>Pendaftaran Berhasil!</strong>
                Terima kasih, <?= esc($nama_lengkap) ?>. Data Anda telah tersimpan di basis data.
            </div>

            <table class="detail-table">
                <tr><th>Nomor Anggota</th><td><?= (int) $id_anggota_baru ?></td></tr>
                <tr><th>Nama Lengkap</th><td><?= esc($nama_lengkap) ?></td></tr>
                <tr><th>Email</th><td><?= esc($email) ?></td></tr>
                <tr><th>Tanggal Lahir</th><td><?= esc($tanggal_lahir) ?></td></tr>
                <tr><th>Jenis Kelamin</th><td><?= esc($jenis_kelamin) ?></td></tr>
                <tr><th>Kategori Anggota</th><td><?= esc($kategori_anggota) ?></td></tr>
                <tr><th>Minat Koleksi</th><td><?= esc($daftar_minat) ?></td></tr>
            </table>

            <p>
                <a href="pendaftaran.php" class="btn-back">&larr; Daftarkan Anggota Lain</a>
            </p>

<?php else : ?>

<?php if ($form_dikirim) : ?>
            <!-- OUTPUT: kondisi pendaftaran GAGAL (IF False / Else) -->
            <div class="alert alert-error">
                <strong>Pendaftaran gagal:</strong> <?= esc($pesan_error) ?><br>
                Silakan perbaiki data Anda.
            </div>
<?php endif; ?>

            <p class="form-intro">
                Bergabunglah menjadi anggota Perpustakaan Amin Batu secara gratis.
                Kolom bertanda <span style="color:#c0392b;">*</span> wajib diisi.
            </p>

            <div class="form-card">
                <!-- novalidate: validasi dilakukan oleh PHP di sisi server -->
                <form action="pendaftaran.php" method="POST" novalidate>

                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap <span class="req">*</span></label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap"
                               placeholder="Contoh: Farrel Dilan Ramadhan"
                               value="<?= esc($nama_lengkap) ?>" maxlength="50" required>
                        <span class="hint">3-50 karakter.</span>
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email <span class="req">*</span></label>
                        <input type="email" id="email" name="email"
                               placeholder="nama@contoh.com"
                               value="<?= esc($email) ?>" required>
                        <span class="hint">Format wajib memuat tanda @ dan domain.</span>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_lahir">Tanggal Lahir <span class="req">*</span></label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                               value="<?= esc($tanggal_lahir) ?>"
                               max="<?= esc($tanggal_hari_ini) ?>" required>
                    </div>

                    <div class="form-group">
                        <fieldset>
                            <legend>Jenis Kelamin <span class="req">*</span></legend>
                            <div class="option-row">
                                <label for="jk_l">
                                    <input type="radio" id="jk_l" name="jenis_kelamin" value="Laki-laki"
                                        <?= ($jenis_kelamin == "Laki-laki") ? "checked" : "" ?>>Laki-laki
                                </label>
                                <label for="jk_p">
                                    <input type="radio" id="jk_p" name="jenis_kelamin" value="Perempuan"
                                        <?= ($jenis_kelamin == "Perempuan") ? "checked" : "" ?>>Perempuan
                                </label>
                            </div>
                        </fieldset>
                    </div>

                    <div class="form-group">
                        <fieldset>
                            <legend>Minat Koleksi (boleh lebih dari satu)</legend>
                            <div class="option-row">
                                <label for="minat_biru">
                                    <input type="checkbox" id="minat_biru" name="minat_dipilih[]" value="Kontainer Biru"
                                        <?= in_array("Kontainer Biru", $minat_dipilih) ? "checked" : "" ?>>Kontainer Biru (Fiksi / Novel)
                                </label>
                                <label for="minat_kuning">
                                    <input type="checkbox" id="minat_kuning" name="minat_dipilih[]" value="Kontainer Kuning"
                                        <?= in_array("Kontainer Kuning", $minat_dipilih) ? "checked" : "" ?>>Kontainer Kuning (Bacaan Wanita)
                                </label>
                                <label for="minat_merah">
                                    <input type="checkbox" id="minat_merah" name="minat_dipilih[]" value="Kontainer Merah"
                                        <?= in_array("Kontainer Merah", $minat_dipilih) ? "checked" : "" ?>>Kontainer Merah (Sains / Keilmuan)
                                </label>
                            </div>
                        </fieldset>
                    </div>

                    <div class="form-group">
                        <label for="kategori_anggota">Kategori Anggota <span class="req">*</span></label>
                        <select id="kategori_anggota" name="kategori_anggota" required>
                            <option value="">-- Pilih kategori --</option>
                            <option value="Pelajar"<?= ($kategori_anggota == "Pelajar") ? " selected" : "" ?>>Pelajar</option>
                            <option value="Mahasiswa"<?= ($kategori_anggota == "Mahasiswa") ? " selected" : "" ?>>Mahasiswa</option>
                            <option value="Guru / Pengajar"<?= ($kategori_anggota == "Guru / Pengajar") ? " selected" : "" ?>>Guru / Pengajar</option>
                            <option value="Petani"<?= ($kategori_anggota == "Petani") ? " selected" : "" ?>>Petani</option>
                            <option value="Pegiat Komunitas / Literasi"<?= ($kategori_anggota == "Pegiat Komunitas / Literasi") ? " selected" : "" ?>>Pegiat Komunitas / Literasi</option>
                            <option value="Masyarakat Umum"<?= ($kategori_anggota == "Masyarakat Umum") ? " selected" : "" ?>>Masyarakat Umum</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">Daftar Sekarang</button>
                        <button type="reset" class="btn-reset">Kosongkan Formulir</button>
                    </div>

                </form>
            </div>

<?php endif; ?>

            <p>
                <a href="index.php" class="btn-back">&larr; Kembali ke Beranda</a>
                <a href="katalog.php" class="btn-back">Lihat Koleksi &rarr;</a>
            </p>

        </main>
    </div>

<?php
include "layout/footer.php";
mysqli_close($koneksi);
?>