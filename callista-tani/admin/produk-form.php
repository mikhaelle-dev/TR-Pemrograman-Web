<?php

require __DIR__ . '/../includes/functions.php';
wajib_login();

$judul      = 'Form Produk | Callista Tani';
$menu_aktif = 'produk';


$produk = null;
if (isset($_GET['id'])) {
    $id     = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    $produk = $id !== false ? produk_by_id($id) : null;
    if ($produk === null) {
        tampil_404();   
    }
}
$edit     = $produk !== null;
$kategori = ambil_kategori();


$input = [
    'name'         => $produk['name'] ?? '',
    'brand'        => $produk['brand'] ?? '',
    'category_id'  => (string) ($produk['category_id'] ?? ''),
    'price'        => (string) ($produk['price'] ?? ''),
    'stock'        => (string) ($produk['stock'] ?? ''),
    'description'  => $produk['description'] ?? '',
    'remove_image' => '0',
    'unit'         => $produk['unit'] ?? 'pcs',
];
$error = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $input = baca_input_produk();
    $foto_saat_ini = $edit ? foto_produk((int)$produk['id'], $produk['image']) : [];
    $hapus_ids = array_values(array_unique(array_filter(array_map('intval', $_POST['remove_images'] ?? []))));
    $rows_foto = $edit ? db_query('SELECT id, image FROM product_images WHERE product_id = ? ORDER BY sort_order, id', [$produk['id']])->fetchAll() : [];
    $tersisa_lama = array_values(array_filter($rows_foto, fn($r) => !in_array((int)$r['id'], $hapus_ids, true)));
    $jumlah_baru = 0;
    if (isset($_FILES['images']['name']) && is_array($_FILES['images']['name'])) {
        foreach ($_FILES['images']['name'] as $i => $n) if (($_FILES['images']['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) $jumlah_baru++;
    }
    $jumlah_lama = $edit ? count($tersisa_lama) : 0;
    
    $legacy_main = $edit && !$rows_foto && !empty($produk['image']) ? $produk['image'] : null;
    $error = validasi_produk($input, $_FILES['images'] ?? null, $edit, array_map('intval', array_column($kategori, 'id')));
    if ($edit && ($jumlah_lama + $jumlah_baru + ($legacy_main ? 1 : 0)) < 1) $error['image'] = 'Produk harus memiliki minimal satu foto.';
    if ($jumlah_lama + $jumlah_baru + ($legacy_main ? 1 : 0) > 8) $error['image'] = 'Maksimal 8 foto untuk satu produk.';

    if (!$error) {
        $foto_baru = simpan_banyak_foto($_FILES['images'] ?? null);
        $data = [
            (int) $input['category_id'], $input['name'],
            $input['brand'] !== '' ? $input['brand'] : null,
            (int) $input['price'], (int) $input['stock'], $input['unit'],
            $input['description'] !== '' ? $input['description'] : null,
        ];

        if (!$edit) {
            $foto_utama = $foto_baru[0] ?? 'assets/images/product-placeholder.svg';
            db_query('INSERT INTO products (category_id, name, brand, price, stock, unit, description, slug, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                array_merge($data, [slug_unik($input['name']), $foto_utama]));
            $new_id = (int) db()->lastInsertId();
            foreach ($foto_baru as $urutan => $nama_foto) db_query('INSERT INTO product_images (product_id, image, sort_order) VALUES (?, ?, ?)', [$new_id, $nama_foto, $urutan]);
            flash_set('saved', 'created');
            redirect(url('admin/produk-form.php'));
        }

        db_query('UPDATE products SET category_id = ?, name = ?, brand = ?, price = ?, stock = ?, unit = ?, description = ? WHERE id = ?', array_merge($data, [$produk['id']]));
        $file_dihapus = [];
        foreach ($rows_foto as $row) {
            if (in_array((int)$row['id'], $hapus_ids, true)) {
                db_query('DELETE FROM product_images WHERE id = ? AND product_id = ?', [$row['id'], $produk['id']]);
                $file_dihapus[] = $row['image'];
            }
        }
        $urut = 0;
        $galeri_akhir = [];
        foreach ($tersisa_lama as $row) {
            db_query('UPDATE product_images SET sort_order = ? WHERE id = ?', [$urut++, $row['id']]);
            $galeri_akhir[] = $row['image'];
        }
        if ($legacy_main && !$rows_foto) {
            db_query('INSERT INTO product_images (product_id, image, sort_order) VALUES (?, ?, ?)', [$produk['id'], $legacy_main, $urut++]);
            $galeri_akhir[] = $legacy_main;
        }
        foreach ($foto_baru as $nama_foto) {
            db_query('INSERT INTO product_images (product_id, image, sort_order) VALUES (?, ?, ?)', [$produk['id'], $nama_foto, $urut++]);
            $galeri_akhir[] = $nama_foto;
        }
        $foto_utama = $galeri_akhir[0] ?? 'assets/images/product-placeholder.svg';
        db_query('UPDATE products SET image = ? WHERE id = ?', [$foto_utama, $produk['id']]);
        foreach ($file_dihapus as $file) hapus_foto($file);

        flash_set('saved', 'updated');
        redirect(url('admin/produk-form.php?id=' . $produk['id']));
    }
}


$simpan_ke  = url('admin/produk-form.php' . ($edit ? '?id=' . $produk['id'] : ''));
$foto_rows_for_view = $edit ? db_query('SELECT id, image FROM product_images WHERE product_id = ? ORDER BY sort_order, id', [$produk['id']])->fetchAll() : [];
$foto_produk_saat_ini = $edit ? foto_produk((int)$produk['id'], $produk['image']) : [];
$tampil_foto = !empty($foto_produk_saat_ini);
$saved      = flash_get('saved');   

require __DIR__ . '/../includes/admin-header.php';
?>
    <main class="admin-content admin-content-top product-editor">
        <header class="admin-header">
            <div>
                <span class="eyebrow">KATALOG TOKO</span>
                <h1><?= $edit ? 'Edit produk' : 'Tambah produk' ?></h1>
                <p class="admin-intro">Lengkapi informasi produk yang ingin ditampilkan di toko.</p>
            </div>
            <span class="admin-chip">Form produk</span>
        </header>

        <form class="editor-grid" method="POST" enctype="multipart/form-data" data-product-form action="<?= e($simpan_ke) ?>">
            <?= csrf_field() ?>

            <section class="editor-card">
                <div class="editor-card-head">
                    <div>
                        <h2>Informasi produk</h2>
                        <p>Masukkan detail produk dengan jelas.</p>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="pname">Nama produk <span>*</span></label>
                    <input id="pname" name="name" class="form-control <?= isset($error['name']) ? 'is-invalid' : '' ?>" required maxlength="150"
                           value="<?= e($input['name']) ?>" placeholder="Contoh: Pupuk Organik 1 kg">
                    <?php if (isset($error['name'])): ?><div class="invalid-feedback"><?= e($error['name']) ?></div><?php endif; ?>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="pbrand">Merek produk</label>
                        <input id="pbrand" name="brand" class="form-control <?= isset($error['brand']) ? 'is-invalid' : '' ?>" maxlength="100"
                               value="<?= e($input['brand']) ?>" placeholder="Contoh: Nama merek">
                        <?php if (isset($error['brand'])): ?><div class="invalid-feedback"><?= e($error['brand']) ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="pcat">Kategori <span>*</span></label>
                        <select id="pcat" name="category_id" class="form-select <?= isset($error['category_id']) ? 'is-invalid' : '' ?>" required>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= e($k['id']) ?>" <?= (int) $input['category_id'] === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($error['category_id'])): ?><div class="invalid-feedback"><?= e($error['category_id']) ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="pprice">Harga (Rp) <span>*</span></label>
                        <input id="pprice" name="price" type="number" min="0" class="form-control <?= isset($error['price']) ? 'is-invalid' : '' ?>" required
                               value="<?= e($input['price']) ?>" placeholder="Contoh: 25000">
                        <?php if (isset($error['price'])): ?><div class="invalid-feedback"><?= e($error['price']) ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="pstock">Ketersediaan produk <span>*</span></label>
                        <select id="pstock" name="stock" class="form-select <?= isset($error['stock']) ? 'is-invalid' : '' ?>" required>
                            <option value="1" <?= (int)$input['stock'] > 0 ? 'selected' : '' ?>>Tersedia</option>
                            <option value="0" <?= (int)$input['stock'] <= 0 ? 'selected' : '' ?>>Habis</option>
                        </select>
                        <small class="form-text">Pilih status ketersediaan produk; tidak perlu memasukkan jumlah stok.</small>
                        <?php if (isset($error['stock'])): ?><div class="invalid-feedback"><?= e($error['stock']) ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="punit">Satuan produk</label>
                    <select id="punit" name="unit" class="form-select">
                        <?php foreach (['kg'=>'Kilogram (kg)','gram'=>'Gram (g)','ton'=>'Ton','liter'=>'Liter (L)','ml'=>'Mililiter (ml)','pack'=>'Pack','pcs'=>'Pcs','sak'=>'Sak','botol'=>'Botol','karung'=>'Karung','unit'=>'Unit','meter'=>'Meter','set'=>'Set','lainnya'=>'Lainnya'] as $nilai=>$label): ?>
                            <option value="<?= e($nilai) ?>" <?= ($input['unit'] ?? 'pcs') === $nilai ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-1">
                    <label class="form-label" for="pdesc">Deskripsi produk</label>
                    <textarea id="pdesc" name="description" class="form-control <?= isset($error['description']) ? 'is-invalid' : '' ?>" rows="4" maxlength="2000"
                              placeholder="Tuliskan kegunaan atau informasi singkat produk..."><?= e($input['description']) ?></textarea>
                    <?php if (isset($error['description'])): ?><div class="invalid-feedback"><?= e($error['description']) ?></div><?php endif; ?>
                </div>
            </section>

            <section class="editor-card photo-card">
                <div class="editor-card-head">
                    <div>
                        <h2>Foto produk</h2>
                        <p>Tambahkan foto agar pelanggan lebih mudah mengenali produk.</p>
                    </div>
                </div>

                <input id="pimage-file" name="images[]" type="file" accept="image/png,image/jpeg,image/webp" multiple hidden>
                <div class="upload-zone" id="upload-zone" role="button" tabindex="0">
                    <span class="upload-icon">＋</span><strong>Pilih foto produk</strong>
                    <span>Klik di sini atau tarik beberapa file ke area ini</span><small>JPG, PNG, atau WEBP · Maks. 8 MB per foto · Maks. 8 foto</small>
                </div>
                <div class="photo-carousel mt-3" id="photo-carousel" hidden>
                    <div class="photo-carousel-stage" id="photo-carousel-stage" aria-label="Pratinjau foto produk">
                        <button type="button" class="photo-carousel-arrow prev" id="photo-prev" aria-label="Foto sebelumnya">‹</button>
                        <img id="photo-carousel-main" src="" alt="Pratinjau foto produk">
                        <button type="button" class="photo-carousel-arrow next" id="photo-next" aria-label="Foto berikutnya">›</button>
                    </div>
                    <div class="photo-carousel-meta">
                        <span id="photo-carousel-count">Foto 1 dari 1</span>
                        <button type="button" class="photo-remove-current" id="photo-remove-current">Hapus foto ini</button>
                    </div>
                    <div class="photo-carousel-thumbs" id="photo-carousel-thumbs" aria-label="Pilih foto"></div>
                </div>
                <div id="existing-photo-data" hidden>
                    <?php foreach ($foto_produk_saat_ini as $i=>$foto): ?>
                        <span data-photo-id="<?= (int)($foto_rows_for_view[$i]['id'] ?? 0) ?>" data-photo-src="<?= e(url_gambar($foto)) ?>" data-photo-path="<?= e($foto) ?>"></span>
                    <?php endforeach; ?>
                </div>
                <div id="removed-photo-inputs"></div>
                <p class="upload-note">Pilih beberapa foto sekaligus. Kamu juga bisa menambahkan foto lagi sebelum menekan Simpan Produk. Maksimal 8 foto untuk satu produk.</p>
                <p id="upload-error" class="error-msg" role="alert"><?= e($error['image'] ?? '') ?></p>
            </section>

            <div class="editor-actions">
                <a href="<?= e(url('admin/')) ?>" class="btn btn-outline-brown">Batal</a>
                <button class="btn btn-green" type="submit">Simpan produk</button>
            </div>
        </form>

        <div class="save-modal <?= $saved ? 'show' : '' ?>" id="save-modal" data-modal aria-hidden="<?= $saved ? 'false' : 'true' ?>" role="dialog" aria-modal="true" aria-labelledby="save-modal-title">
            <div class="save-modal-backdrop" data-close-modal></div>
            <div class="save-modal-card" role="document">
                <div class="save-modal-icon" aria-hidden="true">✓</div>
                <h2 id="save-modal-title"><?= $saved === 'updated' ? 'Produk berhasil diperbarui!' : 'Produk berhasil ditambahkan!' ?></h2>
                <p>
                    <?= $saved === 'updated'
                        ? 'Perubahan produk sudah tersimpan di katalog Callista Tani.'
                        : 'Produk sudah tersimpan di katalog Callista Tani. Tekan lanjutkan untuk kembali ke dashboard admin.' ?>
                </p>
                <div class="save-modal-actions">
                    <?php if ($saved === 'created'): ?>
                        <a class="btn btn-outline-brown" href="<?= e(url('admin/produk-form.php')) ?>">Tambah produk lagi</a>
                    <?php endif; ?>
                    <a class="btn btn-green" href="<?= e(url('admin/')) ?>">Lanjutkan ke dashboard</a>
                </div>
            </div>
        </div>
    </main>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
