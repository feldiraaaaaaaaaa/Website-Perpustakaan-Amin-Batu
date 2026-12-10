<?php
/* =========================================================
   layout/kartu_koleksi.php  (VIEW)
   Satu kartu koleksi (collection card). Dipakai berulang di
   dalam perulangan while pada katalog.php.
   Tombol Ubah & Hapus hanya tampil bagi pengurus yang login.
   Syarat: $baris (hasil mysqli_fetch_assoc) dan fungsi esc().
   ========================================================= */
$warna     = strtolower($baris["kontainer"]);
$kelas_tag = "tag-" . $warna;
$id_kartu  = (int) $baris["id_koleksi"];
?>
                <article class="catalog-item item-<?= esc($warna) ?>">
                    <div class="item-info">
                        <span class="tag <?= esc($kelas_tag) ?>">Kontainer <?= esc($baris["kontainer"]) ?></span>
                        <h4><?= esc($baris["judul_koleksi"]) ?></h4>
                        <p class="meta">
                            <span>No. Inventaris: <?= esc($baris["nomor_inventaris"]) ?></span>
                            <span><?= esc($baris["nama_kategori"]) ?></span>
<?php if ($baris["tahun_perolehan"] !== null) : ?>
                            <span>Diperoleh <?= esc($baris["tahun_perolehan"]) ?></span>
<?php endif; ?>
                        </p>
                    </div>
                    <div class="aksi-kartu">
                        <a class="btn" href="detail.php?id=<?= $id_kartu ?>">Lihat Detail</a>
<?php if (sudah_login()) : ?>
                        <div class="aksi-admin">
                            <a class="btn-aksi btn-ubah" href="edit_koleksi.php?id=<?= $id_kartu ?>">Ubah</a>
                            <a class="btn-aksi btn-hapus" href="hapus_koleksi.php?id=<?= $id_kartu ?>">Hapus</a>
                        </div>
<?php endif; ?>
                    </div>
                </article>
