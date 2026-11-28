<?php

$noindex    = true; 
$body_class = !empty($halaman_login) ? 'login-page' : 'admin-page';
require __DIR__ . '/head.php';

if (empty($halaman_login)):
?>
<header class="admin-topbar">
    <div class="admin-nav-inner">
        <?php tampil_brand(url('admin/'), 'AREA PENGELOLA', 'brand-admin'); ?>
        <nav class="admin-nav-links" aria-label="Navigasi admin">
            <a class="admin-nav-link <?= ($menu_aktif ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= e(url('admin/')) ?>">Dashboard</a>
            <a class="admin-nav-link <?= ($menu_aktif ?? '') === 'produk' ? 'active' : '' ?>" href="<?= e(url('admin/produk-form.php')) ?>">Tambah Produk</a>
        </nav>
        <form method="POST" action="<?= e(url('admin/logout.php')) ?>">
            <?= csrf_field() ?>
            <button class="admin-logout" type="submit">Keluar</button>
        </form>
    </div>
</header>
<?php endif; ?>
