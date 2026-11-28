<?php

require __DIR__ . '/includes/functions.php';

$judul = 'Katalog Produk | Callista Tani';

$per_halaman = 12;
$filter      = baca_filter();
$filter['stok'] = '';              
$halaman     = nomor_halaman();

$hasil        = cari_produk($filter, $halaman, $per_halaman);
$produk       = $hasil['items'];   
$total        = $hasil['total'];   
$kategori     = ambil_kategori();
$total_produk = hitung_produk();   

require __DIR__ . '/includes/header.php';
?>
    <?php tampil_page_banner(
        'page-banner-products',
        'KATALOG CALLISTA TANI',
        'Jelajahi pilihan produk dan hubungi kami untuk memastikan ketersediaannya.',
        'Produk untuk<br><em>kebutuhan pertanian.</em>'
    ); ?>

    <section class="section-pad">
        <div class="container">
            <div class="catalog-top">
                <div>
                    <h2>Semua Produk</h2>
                    <p>Menampilkan <?= e($total) ?> dari <?= e($total_produk) ?> produk</p>
                </div>
                <form class="catalog-tools" method="GET" action="<?= e(url('produk.php')) ?>" data-auto-submit>
                    <input id="search" name="q" type="search" class="form-control" placeholder="Cari nama produk..." value="<?= e($filter['q']) ?>" aria-label="Cari produk">
                    <select name="kategori" class="form-select" aria-label="Kategori">
                        <option value="">Semua</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= e($k['slug']) ?>" <?= $filter['kategori'] === $k['slug'] ? 'selected' : '' ?>><?= e($k['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>

            <div class="row g-4 mt-2">
                <?php foreach ($produk as $p): ?>
                    <?php tampil_product_card($p); ?>
                <?php endforeach; ?>
            </div>

            <?php if (!$produk): ?>
                <div class="empty">Produk tidak ditemukan.</div>
            <?php endif; ?>

            <div class="mt-5 d-flex justify-content-center">
                <?php tampil_paginasi($total, $per_halaman, $halaman, url('produk.php'), $filter); ?>
            </div>
        </div>
    </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
