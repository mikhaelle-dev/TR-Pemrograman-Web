<?php

require __DIR__ . '/../includes/functions.php';


if (sudah_login()) {
    redirect(url('admin/'));
}

$judul         = 'Login Admin | Callista Tani';
$halaman_login = true;      
$username      = '';
$pesan_error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $username = teks_post('username');
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    $tunggu = login_dibatasi();   

    if ($tunggu > 0) {
        $pesan_error = "Terlalu banyak percobaan masuk. Coba lagi dalam $tunggu detik.";
    } elseif ($username === '') {
        $pesan_error = 'Username wajib diisi.';
    } elseif ($password === '') {
        $pesan_error = 'Password wajib diisi.';
    } else {
        $id_admin = cek_login($username, $password);

        if ($id_admin === null) {
            $pesan_error = 'Username atau password belum tepat.';
        } else {
            
            session_regenerate_id(true);          
            $_SESSION['admin_id'] = $id_admin;
            unset($_SESSION['login_percobaan']);

            
            $tujuan = $_SESSION['intended'] ?? '';
            unset($_SESSION['intended']);
            $awalan = url('admin/');
            redirect(is_string($tujuan) && strncmp($tujuan, $awalan, strlen($awalan)) === 0 && strpos($tujuan, '//') !== 0
                ? $tujuan
                : url('admin/'));
        }
    }
}

require __DIR__ . '/../includes/admin-header.php';
?>
    <main class="login-box">
        <?php tampil_brand(url(''), 'AREA PENGELOLA', 'mb-4'); ?>
        <div class="login-card">
            <span class="eyebrow">KHUSUS PEMILIK TOKO</span>
            <h1>Masuk ke dashboard</h1>
            <p class="body-copy">Kelola informasi produk Callista Tani.</p>
            <form method="POST" action="<?= e(url('admin/login.php')) ?>">
                <?= csrf_field() ?>
                <label class="form-label" for="username">Username</label>
                <input id="username" name="username" class="form-control mb-3" value="<?= e($username) ?>" required autofocus autocomplete="username" placeholder="Masukkan username">
                <label class="form-label" for="password">Password</label>
                <input id="password" name="password" class="form-control mb-3" type="password" required autocomplete="current-password" placeholder="Masukkan password">
                <p class="error-msg" role="alert"><?= e($pesan_error) ?></p>
                <button class="btn btn-green w-100" type="submit">Masuk</button>
            </form>
            <a class="back-link" href="<?= e(url('')) ?>">← Kembali ke website</a>
        </div>
    </main>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
