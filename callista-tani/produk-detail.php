<?php

require __DIR__ . '/includes/functions.php';

$produk = produk_by_slug(teks_get('slug'));

if ($produk === null) {
    tampil_404();   
}

$judul = $produk['name'] . ' | Callista Tani';
$stok_ada = $produk['stock'] > 0;
$galeri_foto = foto_produk((int)$produk['id'], $produk['image']);


$pesan = "Halo Callista Tani, saya ingin bertanya/memesan:\n"
    . "Produk: {$produk['name']}\n"
    . 'Merek: ' . ($produk['brand'] ?: '-') . "\n"
    . 'Harga: ' . ((int)$produk['price'] > 0 ? format_rupiah($produk['price']) : 'Hubungi toko') . "\n"
    . 'Apakah produk masih tersedia?';
$url_pesan = url_whatsapp($pesan);

require __DIR__ . '/includes/header.php';
?>
    <div class="section-pad">
        <div class="container">
            <a class="back-link" href="<?= e(url('produk.php')) ?>">← Kembali ke katalog</a>
            <div class="row g-5 align-items-center mt-2">
                <div class="col-lg-6">
                    <div class="detail-gallery" data-detail-gallery>
                        <div class="detail-gallery-stage">
                            <?php foreach ($galeri_foto as $i=>$foto): ?>
                                <img class="detail-photo<?= $i === 0 ? ' is-active' : '' ?>" src="<?= e(url_gambar($foto)) ?>" alt="<?= e($produk['name']) ?> - foto <?= $i+1 ?>" draggable="false" <?= $i === 0 ? '' : 'hidden' ?> <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
                            <?php endforeach; ?>
                            <?php if (count($galeri_foto) > 1): ?>
                                <button class="detail-gallery-arrow prev" type="button" data-gallery-prev aria-label="Foto sebelumnya">‹</button>
                                <button class="detail-gallery-arrow next" type="button" data-gallery-next aria-label="Foto berikutnya">›</button>
                                <span class="detail-gallery-count" data-gallery-count>1 / <?= count($galeri_foto) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="eyebrow"><?= e($produk['category_name']) ?></span>
                    <small class="d-block mt-3 muted"><?= e($produk['brand'] ?: 'Callista Tani') ?></small>
                    <h1 class="detail-title"><?= e($produk['name']) ?></h1>
                    <div class="detail-price"><?= (int)$produk['price'] > 0 ? e(format_rupiah($produk['price'])) . ' / ' . e($produk['unit'] ?? 'pcs') : 'Hubungi toko' ?></div>
                    <span class="stock-label <?= $stok_ada ? '' : 'sold' ?>">
                        <?= $stok_ada ? 'Tersedia' : 'Habis' ?>
                    </span>
                    <p class="body-copy mt-4"><?= e($produk['description']) ?></p>
                    <?php if ($stok_ada): ?>
                        <a class="btn btn-green btn-lg w-100 mt-4" href="<?= e($url_pesan) ?>" target="_blank" rel="noopener">Tanya / Pesan via WhatsApp ↗</a>
                    <?php else: ?>
                        <a class="btn btn-green btn-lg w-100 mt-4 disabled" aria-disabled="true">Tanya / Pesan via WhatsApp ↗</a>
                    <?php endif; ?>
                    <p class="small muted mt-3">Harga dan ketersediaan dapat dikonfirmasi langsung kepada penjual.</p>
                </div>
            </div>
        </div>
    </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
