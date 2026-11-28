<?php



function tampil_brand(string $href, string $tagline = 'KEBUTUHAN PERTANIAN', string $kelas = '', string $kelas_logo = ''): void
{
    ?>
<a class="brand<?= $kelas !== '' ? ' ' . e($kelas) : '' ?>" href="<?= e($href) ?>">
    <img class="brand-logo<?= $kelas_logo !== '' ? ' ' . e($kelas_logo) : '' ?>" src="<?= e(url('assets/images/callista-tani-logo.png')) ?>" alt="" aria-hidden="true">
    <span class="brand-wordmark">CALLISTA <b>TANI</b><small><?= e($tagline) ?></small></span>
</a>
    <?php
}


function tampil_page_banner(string $kelas, string $eyebrow, string $subtitle, string $judul_html): void
{
    ?>
<section class="page-banner <?= e($kelas) ?>">
    <div class="container">
        <span class="eyebrow"><?= e($eyebrow) ?></span>
        <h1><?= $judul_html ?></h1>
        <p><?= e($subtitle) ?></p>
    </div>
</section>
    <?php
}


function tampil_product_card(array $p): void
{
    $link = url('produk-detail.php?slug=' . rawurlencode($p['slug']));
    ?>
<div class="col-6 col-lg-4">
    <article class="product-card">
        <a class="product-img" href="<?= e($link) ?>">
            <img src="<?= e(url_gambar($p['image'])) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
            <span><?= e($p['category_name']) ?></span>
        </a>
        <div class="product-content">
            <h3><a href="<?= e($link) ?>"><?= e($p['name']) ?></a></h3>
            <div class="product-foot">
                <b><?= (int)$p['price'] > 0 ? e(format_rupiah($p['price'])) : 'Hubungi toko' ?><?= (int)$p['price'] > 0 ? ' / ' . e($p['unit'] ?? 'pcs') : '' ?></b><small class="product-stock <?= (int)$p['stock'] > 0 ? 'available' : 'unavailable' ?>"><?= (int)$p['stock'] > 0 ? 'Tersedia' : 'Habis' ?></small>
                <a href="<?= e($link) ?>" aria-label="Lihat <?= e($p['name']) ?>">↗</a>
            </div>
        </div>
    </article>
</div>
    <?php
}


function tampil_paginasi(int $total, int $per_halaman, int $halaman, string $path, array $filter = [], string $fragment = ''): void
{
    $terakhir = max((int) ceil($total / $per_halaman), 1);

    
    if ($halaman === 1 && $halaman >= $terakhir) {
        return;
    }

    $filter = array_filter($filter, fn ($nilai) => $nilai !== '');
    $link = fn (int $n) => $path . '?' . http_build_query($filter + ['page' => $n], '', '&', PHP_QUERY_RFC3986) . $fragment;

    
    if ($terakhir < 14) {
        $daftar = range(1, $terakhir);
    } else {
        if ($halaman <= 7) {                       
            $daftar = array_merge(range(1, 10), ['...'], [$terakhir - 1, $terakhir]);
        } elseif ($halaman > $terakhir - 7) {      
            $daftar = array_merge([1, 2], ['...'], range($terakhir - 9, $terakhir));
        } else {                                   
            $daftar = array_merge([1, 2], ['...'], range($halaman - 3, $halaman + 3), ['...'], [$terakhir - 1, $terakhir]);
        }
    }

    $pertama = $total > 0 && $halaman <= $terakhir ? ($halaman - 1) * $per_halaman + 1 : null;
    $akhir   = $pertama !== null ? min($halaman * $per_halaman, $total) : null;
    ?>
<nav class="d-flex justify-items-center justify-content-between">
    <div class="d-flex justify-content-between flex-fill d-sm-none">
        <ul class="pagination">
            <?php if ($halaman <= 1): ?>
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">&laquo; Previous</span></li>
            <?php else: ?>
                <li class="page-item"><a class="page-link" href="<?= e($link($halaman - 1)) ?>" rel="prev">&laquo; Previous</a></li>
            <?php endif; ?>

            <?php if ($halaman < $terakhir): ?>
                <li class="page-item"><a class="page-link" href="<?= e($link($halaman + 1)) ?>" rel="next">Next &raquo;</a></li>
            <?php else: ?>
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">Next &raquo;</span></li>
            <?php endif; ?>
        </ul>
    </div>

    <div class="d-none flex-sm-fill d-sm-flex align-items-sm-center justify-content-sm-between">
        <div>
            <p class="small text-muted">
                Showing
                <span class="fw-semibold"><?= e($pertama) ?></span>
                to
                <span class="fw-semibold"><?= e($akhir) ?></span>
                of
                <span class="fw-semibold"><?= e($total) ?></span>
                results
            </p>
        </div>

        <div>
            <ul class="pagination">
                <?php if ($halaman <= 1): ?>
                    <li class="page-item disabled" aria-disabled="true" aria-label="&laquo; Previous"><span class="page-link" aria-hidden="true">&lsaquo;</span></li>
                <?php else: ?>
                    <li class="page-item"><a class="page-link" href="<?= e($link($halaman - 1)) ?>" rel="prev" aria-label="&laquo; Previous">&lsaquo;</a></li>
                <?php endif; ?>

                <?php foreach ($daftar as $n): ?>
                    <?php if ($n === '...'): ?>
                        <li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
                    <?php elseif ($n === $halaman): ?>
                        <li class="page-item active" aria-current="page"><span class="page-link"><?= $n ?></span></li>
                    <?php else: ?>
                        <li class="page-item"><a class="page-link" href="<?= e($link($n)) ?>"><?= $n ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>

                <?php if ($halaman < $terakhir): ?>
                    <li class="page-item"><a class="page-link" href="<?= e($link($halaman + 1)) ?>" rel="next" aria-label="Next &raquo;">&rsaquo;</a></li>
                <?php else: ?>
                    <li class="page-item disabled" aria-disabled="true" aria-label="Next &raquo;"><span class="page-link" aria-hidden="true">&rsaquo;</span></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
    <?php
}
