<?php

require __DIR__ . '/includes/functions.php';

$judul     = 'Callista Tani';
$kategori  = ambil_kategori();     
$unggulan  = produk_unggulan(3);   

require __DIR__ . '/includes/header.php';
?>
    <section class="hero hero-photo-banner">
        <div class="container hero-banner-content">
            <span class="eyebrow light">TOKO KEBUTUHAN PERTANIAN</span>
            <h1>Kebutuhan tani,<br><em>lebih mudah</em><br>dicari.</h1>
            <p class="lead-copy">Cari pupuk, obat pertanian, alat semprot, polybag, dan kebutuhan lainnya. Lihat informasi produk, lalu tanyakan ketersediaannya langsung kepada kami.</p>
            <div class="hero-actions">
                <a class="btn btn-green btn-lg me-2" href="<?= e(url('produk.php')) ?>">Lihat Produk ↗</a>
                <a class="btn btn-outline-light btn-lg" href="<?= e(url('tentang.php')) ?>">Tentang Kami</a>
            </div>
            <p class="hero-note">✳ Tanya ketersediaan produk langsung melalui WhatsApp.</p>
        </div>
    </section>

    <section class="quick-info">
        <div class="container">
            <div class="row text-center">
                <div class="col-4"><b>Produk pilihan</b><small>Dari berbagai merek</small></div>
                <div class="col-4"><b>Pesan praktis</b><small>Melalui WhatsApp</small></div>
                <div class="col-4"><b>Info produk</b><small>Harga dan keterangan</small></div>
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">JELAJAHI TOKO</span>
                    <h2>Belanja berdasarkan kategori</h2>
                    <p>Pilih kategori untuk melihat produk yang tersedia.</p>
                </div>
                <a class="simple-link" href="<?= e(url('produk.php')) ?>">Semua produk ↗</a>
            </div>
            <div class="row g-3">
                <?php foreach ($kategori as $i => $k): ?>
                    <div class="col-6 col-lg-3">
                        <?php  ?>
                        <a class="category-tile <?= $i % 2 === 1 ? 'brown-tile' : '' ?>" href="<?= e(url('produk.php?kategori=' . rawurlencode($k['slug']))) ?>">
                            <span><?= e($k['icon']) ?></span>
                            <b><?= e($k['name']) ?></b>
                            <small><?= e($k['tagline']) ?></small>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section-pad sage-bg">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">PILIHAN UNTUKMU</span>
                    <h2>Pilihan produk</h2>
                    <p>Berikut beberapa produk yang bisa kamu temukan di toko kami.</p>
                </div>
                <a class="simple-link" href="<?= e(url('produk.php')) ?>">Buka katalog ↗</a>
            </div>
            <div class="row g-4">
                <?php foreach ($unggulan as $produk): ?>
                    <?php tampil_product_card($produk); ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="contact-banner">
                <div>
                    <span class="eyebrow light">BUTUH INFORMASI?</span>
                    <h2>Ada yang ingin<br>ditanyakan?</h2>
                    <p>Tanyakan harga, stok, atau informasi produk melalui WhatsApp.</p>
                </div>
                <a class="btn btn-brown btn-lg" href="<?= e(url_whatsapp()) ?>">Tanya melalui WhatsApp ↗</a>
            </div>
        </div>
    </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
