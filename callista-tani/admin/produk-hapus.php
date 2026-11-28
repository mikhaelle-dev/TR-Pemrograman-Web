<?php

require __DIR__ . '/../includes/functions.php';
wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(url('admin/'));
}

csrf_check();

$id     = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$produk = $id !== false ? produk_by_id($id) : null;

if ($produk === null) {
    tampil_404();
}

$semua_foto = foto_produk((int)$produk['id'], $produk['image']);
db_query('DELETE FROM products WHERE id = ?', [$produk['id']]);
foreach (array_unique($semua_foto) as $foto) hapus_foto($foto);   

flash_set('status', "Produk \"{$produk['name']}\" sudah dihapus.");
redirect(url('admin/'));
