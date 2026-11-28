<?php

$noindex    = false;
$body_class = '';
$halaman_aktif = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$nav_aktif = $halaman_aktif === 'index.php' ? 'beranda' : (in_array($halaman_aktif, ['produk.php', 'produk-detail.php'], true) ? 'produk' : (in_array($halaman_aktif, ['tentang.php'], true) ? 'tentang' : (in_array($halaman_aktif, ['faq.php'], true) ? 'faq' : (in_array($halaman_aktif, ['kontak.php'], true) ? 'kontak' : ''))));
require __DIR__ . '/head.php';
?>
<header class="site-header">
    <nav class="navbar navbar-expand-lg container">
        <?php tampil_brand(url('')); ?>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li><a class="nav-link <?= $nav_aktif === 'beranda' ? 'active' : '' ?>" href="<?= e(url('')) ?>" <?= $nav_aktif === 'beranda' ? 'aria-current="page"' : '' ?>>Beranda</a></li>
                <li><a class="nav-link <?= $nav_aktif === 'produk' ? 'active' : '' ?>" href="<?= e(url('produk.php')) ?>" <?= $nav_aktif === 'produk' ? 'aria-current="page"' : '' ?>>Produk</a></li>
                <li><a class="nav-link <?= $nav_aktif === 'tentang' ? 'active' : '' ?>" href="<?= e(url('tentang.php')) ?>" <?= $nav_aktif === 'tentang' ? 'aria-current="page"' : '' ?>>Tentang Kami</a></li>
                <li><a class="nav-link <?= $nav_aktif === 'faq' ? 'active' : '' ?>" href="<?= e(url('faq.php')) ?>" <?= $nav_aktif === 'faq' ? 'aria-current="page"' : '' ?>>FAQ</a></li>
                <li><a class="nav-link <?= $nav_aktif === 'kontak' ? 'active' : '' ?>" href="<?= e(url('kontak.php')) ?>" <?= $nav_aktif === 'kontak' ? 'aria-current="page"' : '' ?>>Kontak</a></li>
                <li><a class="btn btn-green nav-cta" href="<?= e(url_whatsapp()) ?>">Hubungi Kami ↗</a></li>
            </ul>
        </div>
    </nav>
</header>
<main>
