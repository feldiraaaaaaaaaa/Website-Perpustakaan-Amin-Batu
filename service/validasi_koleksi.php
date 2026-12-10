<?php
/* =========================================================
   service/validasi_koleksi.php
   Validasi & pembersihan masukan formulir koleksi.
   Dipakai bersama oleh tambah_koleksi.php dan edit_koleksi.php
   agar aturannya selalu sama.
   ========================================================= */

// Ambil nilai teks dari array masukan dengan aman (abaikan jika bukan string)
function ambil_teks($data, $kunci)
{
    return (isset($data[$kunci]) && is_string($data[$kunci])) ? trim($data[$kunci]) : "";
}

// Mengembalikan data bersih + daftar pesan error
function validasi_koleksi($masukan, $daftar_kategori, $tahun_sekarang)
{
    $error = [];

    $nomor_inventaris = strtoupper(ambil_teks($masukan, "nomor_inventaris"));
    $judul_koleksi    = ambil_teks($masukan, "judul_koleksi");
    $tahun_input      = ambil_teks($masukan, "tahun_perolehan");
    $id_kategori      = ambil_teks($masukan, "id_kategori_fk");

    if ($nomor_inventaris === "") {
        $error[] = "Nomor inventaris wajib diisi.";
    } elseif (!preg_match('/^[A-Z0-9-]{3,30}$/', $nomor_inventaris)) {
        $error[] = "Nomor inventaris 3-30 karakter (huruf, angka, dan tanda -).";
    }

    if ($judul_koleksi === "") {
        $error[] = "Judul koleksi wajib diisi.";
    } elseif (strlen($judul_koleksi) > 150) {
        $error[] = "Judul koleksi maksimal 150 karakter.";
    }

    $tahun_perolehan = null;            // kolom boleh NULL
    if ($tahun_input !== "") {
        if (!ctype_digit($tahun_input) || (int) $tahun_input < 1900 || (int) $tahun_input > $tahun_sekarang) {
            $error[] = "Tahun perolehan harus berupa angka antara 1900 dan {$tahun_sekarang}.";
        } else {
            $tahun_perolehan = (int) $tahun_input;
        }
    }

    $kategori_sah = false;
    foreach ($daftar_kategori as $k) {
        if ((string) $k["id_kategori"] === $id_kategori) {
            $kategori_sah = true;
        }
    }
    if (!$kategori_sah) {
        $error[] = "Kategori koleksi wajib dipilih.";
    }

    return [
        "error"            => $error,
        "nomor_inventaris" => $nomor_inventaris,
        "judul_koleksi"    => $judul_koleksi,
        "tahun_input"      => $tahun_input,
        "tahun_perolehan"  => $tahun_perolehan,
        "id_kategori"      => $id_kategori,
    ];
}
