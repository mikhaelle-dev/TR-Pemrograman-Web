<?php

require __DIR__ . '/../includes/functions.php';
wajib_login();   

$judul      = 'Dashboard Admin | Callista Tani';
$menu_aktif = 'dashboard';

$per_halaman = 10;
$filter      = baca_filter();
$halaman     = nomor_halaman();

$hasil    = cari_produk($filter, $halaman, $per_halaman);
$produk   = $hasil['items'];
$total    = $hasil['total'];
$kategori = ambil_kategori();

$total_produk     = hitung_produk();
$produk_tersedia  = hitung_produk_tersedia();
$status           = flash_get('status');   
flash_get('saved'); // Bersihkan status lama dari alur simpan sebelum pop-up dipindahkan ke form.

require __DIR__ . '/../includes/admin-header.php';
?>
    <main class="admin-content admin-content-top">
        <header class="admin-header">
            <div>
                <span class="eyebrow">AREA PENGELOLA</span>
                <h1>Dashboard</h1>
                <p class="admin-intro">Pantau katalog dan ketersediaan produk Callista Tani.</p>
            </div>
            <span class="admin-chip">Admin</span>
        </header>

        <?php if ($status): ?>
            <div class="alert alert-success" role="status"><?= e($status) ?></div>
        <?php endif; ?>

        <section class="welcome-admin">
            <span class="eyebrow light">CALLISTA TANI</span>
            <h2>Selamat datang!</h2>
            <p>Kelola katalog dengan mudah dari satu tempat.</p>
        </section>

        <div class="row g-3 stat-row">
            <div class="col-md-6">
                <div class="stat-box"><span>Total produk</span><strong><?= e($total_produk) ?></strong><small>Produk di katalog</small></div>
            </div>
            <div class="col-md-6">
                <div class="stat-box"><span>Produk tersedia</span><strong><?= e($produk_tersedia) ?></strong><small>Stok lebih dari nol</small></div>
            </div>
        </div>

        <section id="products" class="manage-area">
            <div class="manage-heading">
                <div>
                    <span class="eyebrow">KATALOG TOKO</span>
                    <h2>Daftar produk</h2>
                    <p class="body-copy">Cari produk atau saring katalog berdasarkan kategori dan stok.</p>
                </div>
            </div>

            <form class="catalog-filter-bar" method="GET" action="<?= e(url('admin/')) ?>#products" data-auto-submit>
                <div class="catalog-search-wrap">
                    <label for="catalog-search">Cari produk</label>
                    <input id="catalog-search" name="q" class="form-control" type="search" placeholder="Ketik nama atau merek produk..." value="<?= e($filter['q']) ?>">
                </div>
                <div>
                    <label for="category-filter">Kategori</label>
                    <select id="category-filter" name="kategori" class="form-select">
                        <option value="">Semua kategori</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= e($k['slug']) ?>" <?= $filter['kategori'] === $k['slug'] ? 'selected' : '' ?>><?= e($k['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="stock-filter">Ketersediaan</label>
                    <select id="stock-filter" name="stok" class="form-select">
                        <option value="">Semua produk</option>
                        <option value="available" <?= $filter['stok'] === 'available' ? 'selected' : '' ?>>Stok tersedia</option>
                        <option value="empty" <?= $filter['stok'] === 'empty' ? 'selected' : '' ?>>Stok habis</option>
                    </select>
                </div>
                <a class="btn btn-outline-brown d-inline-flex align-items-center justify-content-center" href="<?= e(url('admin/')) ?>#products">Reset filter</a>
            </form>

            <div class="table-wrap">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Ketersediaan</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($produk as $p): ?>
                                <?php $tersedia = $p['stock'] > 0; ?>
                                <tr>
                                    <td>
                                        <div class="table-product">
                                            <img src="<?= e(url_gambar($p['image'])) ?>" alt="" loading="lazy">
                                            <span><b><?= e($p['name']) ?></b><small><?= e($p['brand'] ?: 'Tanpa merek') ?></small></span>
                                        </div>
                                    </td>
                                    <td><?= e($p['category_name']) ?></td>
                                    <td><?= (int)$p['price'] > 0 ? e(format_rupiah($p['price'])) : 'Belum diatur' ?></td>
                                    <td><span class="status <?= $tersedia ? 'ok' : 'empty' ?>"><?= $tersedia ? 'Tersedia' : 'Habis' ?></span></td>
                                    <td class="text-nowrap">
                                        <a class="table-action edit" href="<?= e(url('admin/produk-form.php?id=' . $p['id'])) ?>">Edit</a>
                                        <form class="d-inline" method="POST" action="<?= e(url('admin/produk-hapus.php')) ?>" data-confirm="Hapus <?= e($p['name']) ?>?">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                                            <button class="table-action delete" type="submit">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($total_produk === 0): ?>
                    <div class="no-products">Belum ada produk.</div>
                <?php elseif (!$produk): ?>
                    <div class="no-products">Produk tidak ditemukan. Coba ubah kata kunci atau filter.</div>
                <?php endif; ?>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                <?php tampil_paginasi($total, $per_halaman, $halaman, url('admin/'), $filter, '#products'); ?>
            </div>
        </section>
    </main>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
