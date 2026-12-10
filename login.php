<?php
/* =========================================================
   login.php  (CONTROLLER + VIEW)
   Otentikasi pengurus -> membuat sesi login.
   Password diverifikasi dengan password_verify() terhadap
   hash yang tersimpan di tabel pengurus.
   ========================================================= */
require_once "service/auth.php";        // session_start()
include "service/database.php";
require_once "service/helper.php";

// Sudah login? langsung ke halaman pengelolaan
if (sudah_login()) {
    header("Location: tambah_koleksi.php");
    exit;
}

$judul_halaman = "Login Pengurus";
$halaman_aktif = "login";
$pesan_error   = "";
$username      = "";
$pesan_info    = "";

if (isset($_GET["pesan"])) {
    if ($_GET["pesan"] === "harus_login") {
        $pesan_info = "Halaman tersebut khusus pengurus. Silakan login terlebih dahulu.";
    } elseif ($_GET["pesan"] === "logout") {
        $pesan_info = "Anda telah logout.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";

    if ($username === "" || $password === "") {
        $pesan_error = "Username dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare($koneksi,
            "SELECT id_pengurus, nama_pengurus, password_hash
             FROM pengurus
             WHERE username = ?
             LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $pengurus = $hasil ? mysqli_fetch_assoc($hasil) : null;
        mysqli_stmt_close($stmt);

        if ($pengurus && password_verify($password, $pengurus["password_hash"])) {
            session_regenerate_id(true);    // cegah session fixation
            $_SESSION["id_pengurus"]   = $pengurus["id_pengurus"];
            $_SESSION["nama_pengurus"] = $pengurus["nama_pengurus"];
            mysqli_close($koneksi);
            header("Location: tambah_koleksi.php");
            exit;
        }
        // Pesan sengaja umum agar tidak membocorkan username mana yang ada
        $pesan_error = "Username atau password salah.";
    }
}

include "layout/header.php";
?>

    <div class="page-container">
        <main class="content content-full">

            <h3>Login Pengurus</h3>

<?php if ($pesan_info !== "") : ?>
            <div class="alert alert-info"><?= esc($pesan_info) ?></div>
<?php endif; ?>
<?php if ($pesan_error !== "") : ?>
            <div class="alert alert-error"><?= esc($pesan_error) ?></div>
<?php endif; ?>

            <div class="form-card" style="max-width:420px;">
                <form action="login.php" method="POST">
                    <div class="form-group">
                        <label for="username">Username <span class="req">*</span></label>
                        <input type="text" id="username" name="username"
                               value="<?= esc($username) ?>" required autofocus>
                    </div>
                    <div class="form-group">
                        <label for="password">Password <span class="req">*</span></label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-submit">Masuk</button>
                    </div>
                </form>
            </div>

        </main>
    </div>

<?php
include "layout/footer.php";
mysqli_close($koneksi);
?>
