<?php
/* =========================================================
   layout/form_koleksi.php  (VIEW)
   Formulir koleksi yang dipakai bersama oleh halaman Tambah
   dan Ubah. Variabel yang dibutuhkan:
     $form_action, $teks_tombol, $nomor_inventaris, $judul_koleksi,
     $tahun_input, $id_kategori, $daftar_kategori, $tahun_sekarang
   ========================================================= */
?>
            <div class="form-card">
                <!-- novalidate: validasi utama dilakukan PHP di sisi server -->
                <form action="<?= esc($form_action) ?>" method="POST" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">

                    <div class="form-group">
                        <label for="nomor_inventaris">Nomor Inventaris <span class="req">*</span></label>
                        <input type="text" id="nomor_inventaris" name="nomor_inventaris"
                               placeholder="Contoh: AMB-BIR-006"
                               value="<?= esc($nomor_inventaris) ?>" required>
                        <span class="hint">Kode unik 3-30 karakter: huruf, angka, dan tanda -.</span>
                    </div>

                    <div class="form-group">
                        <label for="judul_koleksi">Judul Koleksi <span class="req">*</span></label>
                        <input type="text" id="judul_koleksi" name="judul_koleksi"
                               placeholder="Contoh: Pergi"
                               value="<?= esc($judul_koleksi) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="tahun_perolehan">Tahun Perolehan</label>
                        <input type="number" id="tahun_perolehan" name="tahun_perolehan"
                               min="1900" max="<?= (int) $tahun_sekarang ?>"
                               placeholder="Contoh: <?= (int) $tahun_sekarang ?>"
                               value="<?= esc($tahun_input) ?>">
                        <span class="hint">Boleh dikosongkan jika tahun tidak tercatat.</span>
                    </div>

                    <div class="form-group">
                        <label for="id_kategori_fk">Kategori / Kontainer <span class="req">*</span></label>
                        <select id="id_kategori_fk" name="id_kategori_fk" required>
                            <option value="">-- Pilih kategori --</option>
<?php foreach ($daftar_kategori as $k) : ?>
                            <option value="<?= esc($k["id_kategori"]) ?>"<?= ((string) $k["id_kategori"] === (string) $id_kategori) ? " selected" : "" ?>>
                                <?= esc($k["nama_kategori"]) ?> (Kontainer <?= esc($k["kontainer"]) ?>)
                            </option>
<?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit"><?= esc($teks_tombol) ?></button>
                        <a href="katalog.php" class="btn-back" style="margin:0;">Batal</a>
                    </div>

                </form>
            </div>
