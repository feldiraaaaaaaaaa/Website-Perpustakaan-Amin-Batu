<?php
/* =========================================================
   layout/sidebar.php  (VIEW - komponen antarmuka berulang)
   Sidebar "Koleksi Unggulan Kontainer". Setiap tautan
   menyaring katalog berdasarkan kontainer (katalog.php?kontainer=...).
   Variabel opsional dari halaman pemanggil:
     $kontainer_aktif : Biru | Kuning | Merah | "" (semua)
   ========================================================= */
$kontainer_aktif = isset($kontainer_aktif) ? $kontainer_aktif : "";

$daftar_sidebar = [
    "Biru"   => ["kelas" => "kontainer-biru",   "ket" => "Fiksi / Novel Hiburan"],
    "Kuning" => ["kelas" => "kontainer-kuning", "ket" => "Bacaan Wanita"],
    "Merah"  => ["kelas" => "kontainer-merah",  "ket" => "Sains / Keilmuan"],
];
?>
        <!-- SIDEBAR: Koleksi Unggulan Kontainer -->
        <aside class="sidebar">
            <h4>Koleksi Unggulan Kontainer</h4>
            <ul>
<?php foreach ($daftar_sidebar as $nama => $info) : ?>
                <li><a class="<?= $info["kelas"] ?><?= ($kontainer_aktif === $nama) ? " active" : "" ?>" href="katalog.php?kontainer=<?= $nama ?>">Kontainer <?= $nama ?><br><small><?= $info["ket"] ?></small></a></li>
<?php endforeach; ?>
            </ul>
        </aside>
