<?php
/* =========================================================
   service/auth.php
   PENGELOLAAN SESI (session_start), penjaga halaman, dan
   token CSRF untuk formulir pengelolaan koleksi
   ========================================================= */

// Memulai sesi sekali saja per permintaan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Apakah pengurus sudah login?
function sudah_login()
{
    return isset($_SESSION["id_pengurus"]);
}

// Penjaga: panggil di halaman terproteksi.
// Pengunjung tanpa sesi login dialihkan ke halaman login.
function wajib_login()
{
    if (!sudah_login()) {
        header("Location: login.php?pesan=harus_login");
        exit;
    }
}

// Token CSRF: dibuat sekali per sesi dan disisipkan ke tiap formulir
// (tambah, ubah, hapus) agar permintaan dari situs lain ditolak.
function csrf_token()
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function csrf_valid($token)
{
    return isset($_SESSION["csrf_token"])
        && is_string($token)
        && hash_equals($_SESSION["csrf_token"], $token);
}
