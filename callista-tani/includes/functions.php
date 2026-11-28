<?php


require_once __DIR__ . '/config.php';
require_once __DIR__ . '/components.php';






function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}


function redirect(string $alamat): void
{
    header('Location: ' . $alamat);
    exit;
}


function tampil_404(): void
{
    http_response_code(404);
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><title>404 | Tidak ditemukan</title></head>'
       . '<body style="font-family:sans-serif;text-align:center;padding-top:15vh">'
       . '<h1>404</h1><p>Halaman tidak ditemukan.</p><p><a href="' . e(url('')) . '">Kembali ke beranda</a></p></body></html>';
    exit;
}






function flash_set(string $kunci, string $nilai): void
{
    $_SESSION['_flash'][$kunci] = $nilai;
}


function flash_get(string $kunci): ?string
{
    $nilai = $_SESSION['_flash'][$kunci] ?? null;
    unset($_SESSION['_flash'][$kunci]);
    return $nilai;
}


function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}


function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}


function csrf_check(): void
{
    $dikirim = $_POST['_token'] ?? '';

    if (!is_string($dikirim) || !hash_equals(csrf_token(), $dikirim)) {
        http_response_code(419);
        echo '<p style="font-family:sans-serif">Halaman kedaluwarsa (419). '
           . 'Silakan <a href="javascript:history.back()">kembali</a>, muat ulang halaman, lalu coba lagi.</p>';
        exit;
    }
}





function sudah_login(): bool
{
    return !empty($_SESSION['admin_id']);
}


function wajib_login(): void
{
    if (!sudah_login()) {
        
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $_SESSION['intended'] = $_SERVER['REQUEST_URI'];
        }
        redirect(url('admin/login.php'));
    }
}


function logout_admin(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }

    session_destroy();
}


function login_dibatasi(): int
{
    $sekarang = time();

    
    $percobaan = array_filter(
        $_SESSION['login_percobaan'] ?? [],
        fn ($waktu) => $waktu > $sekarang - 60
    );

    if (count($percobaan) >= 5) {
        $_SESSION['login_percobaan'] = $percobaan;
        return max(1, min($percobaan) + 60 - $sekarang);
    }

    $percobaan[] = $sekarang;
    $_SESSION['login_percobaan'] = $percobaan;
    return 0;
}


function cek_login(string $username, string $password): ?int
{
    $admin = db_query('SELECT id, password FROM users WHERE username = ?', [$username])->fetch();

    
    
    $hash = $admin['password'] ?? '$2y$12$GqVdgz9QJnuD2rEILjSA.O0ubZDLfNAB3FhuGWhhA8Z81hwZz4fjS';

    if (password_verify($password, $hash) && $admin) {
        return (int) $admin['id'];
    }
    return null;
}






function teks_get(string $kunci): string
{
    return isset($_GET[$kunci]) && is_string($_GET[$kunci]) ? trim($_GET[$kunci]) : '';
}

function teks_post(string $kunci): string
{
    return isset($_POST[$kunci]) && is_string($_POST[$kunci]) ? trim($_POST[$kunci]) : '';
}


function nomor_halaman(): int
{
    $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
    return ($page !== false && $page >= 1) ? min($page, 1000000) : 1;
}


function baca_filter(): array
{
    $q        = teks_get('q');
    $kategori = teks_get('kategori');
    $stok     = teks_get('stok');

    return [
        'q'        => mb_strlen($q) <= 100 ? $q : '',
        'kategori' => mb_strlen($kategori) <= 100 ? $kategori : '',
        'stok'     => in_array($stok, ['available', 'empty'], true) ? $stok : '',
    ];
}


function validasi_kontak(array $in): array
{
    $error = [];

    if ($in['name'] === '') {
        $error['name'] = 'Nama wajib diisi.';
    } elseif (mb_strlen($in['name']) > 100) {
        $error['name'] = 'Nama maksimal 100 karakter.';
    }

    if ($in['message'] === '') {
        $error['message'] = 'Pesan wajib diisi.';
    } elseif (mb_strlen($in['message']) > 1000) {
        $error['message'] = 'Pesan maksimal 1000 karakter.';
    }

    return $error;
}


function baca_input_produk(): array
{
    return [
        'name'         => teks_post('name'),
        'brand'        => teks_post('brand'),
        'category_id'  => teks_post('category_id'),
        'price'        => teks_post('price'),
        'stock'        => teks_post('stock'),
        'description'  => teks_post('description'),
        'remove_image' => teks_post('remove_image'),
        'unit'         => teks_post('unit') ?: 'pcs',
    ];
}


function validasi_produk(array $in, ?array $file, bool $edit, array $id_valid): array
{
    $error = [];

    
    if ($in['name'] === '') {
        $error['name'] = 'Nama produk wajib diisi.';
    } elseif (mb_strlen($in['name']) > 150) {
        $error['name'] = 'Nama produk terlalu besar atau terlalu panjang.';
    }

    
    if (mb_strlen($in['brand']) > 100) {
        $error['brand'] = 'Merek produk terlalu besar atau terlalu panjang.';
    }

    
    if ($in['category_id'] === '') {
        $error['category_id'] = 'Kategori wajib diisi.';
    } elseif (filter_var($in['category_id'], FILTER_VALIDATE_INT) === false) {
        $error['category_id'] = 'Kategori harus berupa angka bulat.';
    } elseif (!in_array((int) $in['category_id'], $id_valid, true)) {
        $error['category_id'] = 'Kategori tidak valid.';
    }

    
    $error += validasi_angka($in['price'], 'price', 'Harga', 0, 2000000000);

    
    $error += validasi_angka($in['stock'], 'stock', 'Jumlah stok', 0, 1000000);

    
    if (mb_strlen($in['description']) > 2000) {
        $error['description'] = 'Deskripsi produk terlalu besar atau terlalu panjang.';
    }

    
    $files = $file;
    $jumlah_baru = 0;
    if ($files && isset($files['name']) && is_array($files['name'])) {
        foreach ($files['error'] as $i => $kode) {
            if ($kode === UPLOAD_ERR_NO_FILE) continue;
            $jumlah_baru++;
            if ($kode !== UPLOAD_ERR_OK || !is_uploaded_file($files['tmp_name'][$i])) {
                $error['image'] = 'Salah satu foto gagal diunggah.'; break;
            }
            $info = @getimagesize($files['tmp_name'][$i]);
            if ($info === false || !isset(JENIS_FOTO[$info['mime']])) {
                $error['image'] = 'Format foto harus JPG, PNG, atau WEBP.'; break;
            }
            if ($files['size'][$i] > UPLOAD_MAX_BYTES) {
                $error['image'] = 'Ukuran setiap foto maksimal 8 MB.'; break;
            }
        }
    }
    if (!$edit && $jumlah_baru === 0) $error['image'] = 'Silakan pilih minimal satu foto produk.';
    if ($jumlah_baru > 8) $error['image'] = 'Maksimal 8 foto untuk satu produk.';
    $unit_valid = ['kg','gram','ton','liter','ml','pack','pcs','sak','botol','karung','unit','meter','set','lainnya'];
    if (!in_array($in['unit'] ?? 'pcs', $unit_valid, true)) $error['unit'] = 'Satuan produk tidak valid.';

    return $error;
}


function validasi_angka(string $nilai, string $kolom, string $label, int $min, int $max): array
{
    if ($nilai === '') {
        return [$kolom => "$label wajib diisi."];
    }

    $angka = filter_var($nilai, FILTER_VALIDATE_INT);

    if ($angka === false) {
        return [$kolom => "$label harus berupa angka bulat."];
    }
    if ($angka < $min) {
        return [$kolom => "$label tidak boleh kurang dari $min."];
    }
    if ($angka > $max) {
        return [$kolom => "$label terlalu besar atau terlalu panjang."];
    }
    return [];
}






function db_query(string $sql, array $parameter = []): PDOStatement
{
    $stmt = db()->prepare($sql);

    foreach (array_values($parameter) as $i => $nilai) {
        $stmt->bindValue($i + 1, $nilai, is_int($nilai) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }

    $stmt->execute();
    return $stmt;
}


const SQL_PRODUK = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug
                    FROM products p
                    JOIN categories c ON c.id = p.category_id';


function ambil_kategori(): array
{
    return db_query('SELECT * FROM categories ORDER BY sort_order')->fetchAll();
}


function produk_by_slug(string $slug): ?array
{
    $produk = db_query(SQL_PRODUK . ' WHERE p.slug = ?', [$slug])->fetch();
    return $produk ?: null;
}


function produk_by_id(int $id): ?array
{
    $produk = db_query(SQL_PRODUK . ' WHERE p.id = ?', [$id])->fetch();
    return $produk ?: null;
}

function hitung_produk(): int
{
    return (int) db_query('SELECT COUNT(*) FROM products')->fetchColumn();
}


function hitung_produk_tersedia(): int
{
    return (int) db_query('SELECT COUNT(*) FROM products WHERE stock > 0')->fetchColumn();
}


function produk_unggulan(int $jumlah): array
{
    return db_query(SQL_PRODUK . ' WHERE p.stock > 0 ORDER BY p.id DESC LIMIT ?', [$jumlah])->fetchAll();
}


function cari_produk(array $filter, int $halaman, int $per_halaman): array
{
    $syarat    = [];
    $parameter = [];

    if (($filter['q'] ?? '') !== '') {
        
        $like = '%' . addcslashes($filter['q'], '%_\\') . '%';
        $syarat[]    = '(p.name LIKE ? OR p.brand LIKE ? OR c.name LIKE ?)';
        $parameter[] = $like;
        $parameter[] = $like;
        $parameter[] = $like;
    }

    if (($filter['kategori'] ?? '') !== '') {
        $syarat[]    = 'c.slug = ?';
        $parameter[] = $filter['kategori'];
    }

    if (($filter['stok'] ?? '') === 'available') {
        $syarat[] = 'p.stock > 0';
    } elseif (($filter['stok'] ?? '') === 'empty') {
        $syarat[] = 'p.stock <= 0';
    }

    $where = $syarat ? ' WHERE ' . implode(' AND ', $syarat) : '';

    $total = (int) db_query(
        'SELECT COUNT(*) FROM products p JOIN categories c ON c.id = p.category_id' . $where,
        $parameter
    )->fetchColumn();

    $parameter[] = $per_halaman;
    $parameter[] = ($halaman - 1) * $per_halaman;

    $items = db_query(SQL_PRODUK . $where . ' ORDER BY p.id DESC LIMIT ? OFFSET ?', $parameter)->fetchAll();

    return ['items' => $items, 'total' => $total];
}






const JENIS_FOTO = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];


function simpan_foto(array $file): string
{
    $jenis = getimagesize($file['tmp_name'])['mime'];
    $nama  = bin2hex(random_bytes(16)) . '.' . JENIS_FOTO[$jenis];

    if (!is_dir(PRODUCT_IMAGE_DIR) && !mkdir(PRODUCT_IMAGE_DIR, 0775, true) && !is_dir(PRODUCT_IMAGE_DIR)) {
        throw new RuntimeException('Folder assets/images/products/ tidak bisa dibuat.');
    }

    if (!is_writable(PRODUCT_IMAGE_DIR) || !move_uploaded_file($file['tmp_name'], PRODUCT_IMAGE_DIR . $nama)) {
        throw new RuntimeException('Foto tidak bisa disimpan. Pastikan folder assets/images/products/ bisa ditulis.');
    }

    return $nama;
}


function hapus_foto(?string $gambar): void
{
    if (!$gambar || preg_match('#^https?://#i', $gambar)) {
        return;
    }

    $nama = basename($gambar);
    $path = PRODUCT_IMAGE_DIR . $nama;

    if (is_file($path) && !unlink($path)) {
        throw new RuntimeException('Foto produk tidak bisa dihapus dari folder assets/images/products/.');
    }
}


function simpan_banyak_foto(?array $files): array
{
    $hasil = [];
    if (!$files || !isset($files['name']) || !is_array($files['name'])) return $hasil;
    foreach ($files['name'] as $i => $nama_asli) {
        if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) continue;
        $satu = ['name'=>$files['name'][$i], 'type'=>$files['type'][$i], 'tmp_name'=>$files['tmp_name'][$i], 'error'=>$files['error'][$i], 'size'=>$files['size'][$i]];
        $hasil[] = simpan_foto($satu);
    }
    return $hasil;
}


function foto_produk(int $produk_id, ?string $foto_utama = null): array
{
    try {
        $rows = db_query('SELECT image FROM product_images WHERE product_id = ? ORDER BY sort_order, id', [$produk_id])->fetchAll(PDO::FETCH_COLUMN);
        if ($rows) return $rows;
    } catch (Throwable $e) {  }
    return $foto_utama ? [$foto_utama] : [];
}


function url_gambar(?string $gambar): string
{
    if (!$gambar) {
        return url('assets/images/product-placeholder.svg');
    }

    if (preg_match('#^https?://#i', $gambar)) {
        return url('assets/images/product-placeholder.svg');
    }

    if (str_starts_with($gambar, 'assets/images/')) {
        return url($gambar);
    }

    return url('assets/images/products/' . rawurlencode(basename($gambar)));
}






function format_rupiah($angka): string
{
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}


function url_whatsapp(string $pesan = WA_PESAN_DEFAULT): string
{
    return 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode($pesan);
}


function buat_slug(string $teks): string
{
    
    if (function_exists('transliterator_transliterate')) {
        $teks = transliterator_transliterate('Any-Latin; Latin-ASCII', $teks) ?: $teks;
    }

    $teks = str_replace('@', ' at ', mb_strtolower($teks));
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', $teks), '-');

    return $slug !== '' ? $slug : 'produk';
}


function slug_unik(string $nama): string
{
    $dasar   = buat_slug($nama);
    $slug    = $dasar;
    $hitungan = 2;

    while (db_query('SELECT 1 FROM products WHERE slug = ?', [$slug])->fetchColumn()) {
        $slug = $dasar . '-' . $hitungan++;
    }

    return $slug;
}
