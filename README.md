# Callista Tani — PHP Native (Laragon)

Hasil konversi dari Laravel ke PHP biasa: tanpa framework, tanpa Composer, tanpa Node/npm.
Tampilan dan fitur sama dengan versi Laravel.

## Cara menjalankan di Laragon (V10)

1. Ekstrak ZIP.
2. Salin folder `callista-tani` ke `C:\laragon\www\callista-tani`.
3. Jalankan **Start All** di Laragon (Apache + MySQL).
4. Buka phpMyAdmin atau HeidiSQL, lalu jalankan **hanya satu file SQL: `database.sql`**. File ini membuat database `callista_tani`, tabel, kategori, akun admin, serta menyalin 12 produk dan foto galerinya.
5. Pengaturan bawaan Laragon di `includes/config.php` biasanya sudah sesuai (`root`, password kosong).
6. Buka website: `http://localhost/callista-tani/`.
7. Admin: `http://localhost/callista-tani/admin/login.php` — username `admin`, password `callista123`.

**Penting:** jalankan `database.sql` untuk instalasi baru. File ini mengisi katalog dengan snapshot 12 produk yang disertakan; mengimpornya ulang akan mengganti isi tabel produk dengan snapshot tersebut. Jangan impor ulang ke database yang berisi perubahan produk yang ingin dipertahankan.

### Ganti password admin (wajib sebelum online)
1. Di terminal Laragon: `php -r "echo password_hash('PasswordBaruKamu', PASSWORD_DEFAULT);"`
2. Di HeidiSQL, jalankan (tempel hash hasil langkah 1):
   `UPDATE users SET password = 'HASIL_HASH' WHERE username = 'admin';`

## Struktur folder

```
callista-tani/
├── index.php             beranda
├── produk.php            katalog + cari + filter kategori
├── produk-detail.php     detail produk (?slug=...)
├── tentang.php
├── kontak.php            form → diteruskan ke WhatsApp
├── admin/
│   ├── login.php  logout.php  index.php (dashboard)
│   ├── produk-form.php   tambah & edit produk
│   └── produk-hapus.php
├── includes/
│   ├── config.php        pengaturan: database, nomor WhatsApp, session
│   ├── functions.php     helper: e(), login, CSRF, validasi, query, upload
│   ├── components.php    brand, banner halaman, kartu produk, pagination
│   ├── head.php          <head> bersama
│   ├── header.php / footer.php               layout website
│   └── admin-header.php / admin-footer.php   layout admin
├── assets/
│   ├── css/style.css     CSS asli (dari resources/css/app.css)
│   ├── js/main.js        gabungan 4 modul JS asli
│   ├── images/           placeholder produk + foto yang diunggah lewat admin
│   └── vendor/bootstrap/ Bootstrap 5.3.9 (lokal, tanpa CDN/npm)
└── database.sql          tabel + data awal + akun admin
```

## Pemetaan file Laravel → PHP

| Laravel | PHP native |
|---|---|
| `routes/web.php` | tiap halaman = 1 file `.php` (lihat tabel di bawah) |
| `Site/HomeController` + `site/home.blade.php` | `index.php` |
| `Site/ProductController@index` + `site/products/index` | `produk.php` |
| `Site/ProductController@show` + `site/products/show` | `produk-detail.php` |
| `site/about.blade.php` | `tentang.php` |
| `Site/ContactController` + `ContactRequest` + `site/contact` | `kontak.php` + `validasi_kontak()` |
| `Admin/AuthController` + `LoginRequest` + `admin/login` | `admin/login.php`, `admin/logout.php` |
| `Admin/DashboardController` + `admin/dashboard` | `admin/index.php` |
| `Admin/ProductController` (create/store/edit/update) + `ProductRequest` + `admin/products/form` | `admin/produk-form.php` + `validasi_produk()` |
| `Admin/ProductController@destroy` | `admin/produk-hapus.php` |
| `Models/Product`, `Category`, `User` | fungsi di `includes/functions.php` (bagian 5) |
| `Support/WhatsApp.php`, `config/store.php` | `url_whatsapp()` + konstanta di `includes/config.php` |
| `layouts/*`, `partials/*` | `includes/head.php`, `header.php`, `footer.php`, `admin-header.php`, `admin-footer.php` |
| `components/brand, page-banner, product-card` + pagination Laravel | `includes/components.php` |
| `resources/css/app.css` (+ Bootstrap dari npm) | `assets/css/style.css` + `assets/vendor/bootstrap/` |
| `resources/js/app.js` + `modules/*` | `assets/js/main.js` |
| `public/images`, `resources/images` | `assets/images/` |
| `storage/app/public/products` | `assets/images/products/` |
| migrations + seeders + `database.sql` | `database.sql` (satu file) |
| middleware `auth` / `guest` / `throttle:5,1` / CSRF | `wajib_login()`, `sudah_login()`, `login_dibatasi()`, `csrf_check()` |

## Fitur Laravel yang diganti manual

| Fitur Laravel | Pengganti |
|---|---|
| Blade (`{{ }}`, `@foreach`, `@if`, `@extends`) | PHP biasa + `e()` + `require` header/footer |
| `route()` | `url('produk.php')`, dst. |
| Eloquent (scope, relasi, accessor) | `db_query()` + fungsi `cari_produk()`, `produk_by_slug()`, `format_rupiah()`, dst. |
| Form Request | `validasi_kontak()`, `validasi_produk()`, `baca_filter()` (pesan error sama persis) |
| Auth + bcrypt | `password_verify()` + session (`session_regenerate_id` saat login) |
| `throttle:5,1` | `login_dibatasi()` — 5 percobaan/menit, disimpan di session |
| CSRF middleware | `csrf_field()` + `csrf_check()` |
| `session()->flash` | `flash_set()` / `flash_get()` |
| `Storage::disk('public')->store` | `simpan_foto()` (cek MIME dari isi file, nama acak, maks. 8 MB) |
| `Product::uniqueSlug` | `slug_unik()` |
| `paginate()` + `links()` | `tampil_paginasi()` (tampilan & logika jendela halaman sama) |
| Vite | `<link>` / `<script>` biasa |

## Hal yang perlu diperhatikan

- **Perbedaan kecil dari versi Laravel**
  - URL memakai `.php` (mis. `produk-detail.php?slug=pupuk-organik`), bukan `/produk/pupuk-organik`.
  - Kalau validasi form gagal, halaman langsung ditampilkan ulang dengan pesan error (Laravel: redirect balik). Isi form tetap terjaga.
  - Terlalu banyak percobaan login → muncul pesan di bawah form (Laravel: halaman 429).
  - Filter di URL yang tidak valid (mis. `stok=ngawur`) diabaikan.
  - Halaman 404 dibuat sederhana.
  - Teks pagination tetap berbahasa Inggris ("Showing … results", "Previous/Next") seperti versi Laravel; ubah di `includes/components.php` kalau mau.
  - `GET admin/logout.php` hanya mengarahkan ke dashboard; keluar harus lewat tombol **Keluar** (POST + CSRF).
- **Batas percobaan login berbasis session**: cukup untuk toko kecil, tapi bisa dilewati dengan menghapus cookie. Kalau website dipakai online dan penting, tambahkan pembatasan berbasis IP/tabel.
- **Foto produk**: foto yang diunggah dari admin disimpan di `assets/images/products/` dengan nama acak dan ikut dihapus saat produk dihapus. Folder dibuat otomatis dan harus bisa ditulis. Foto bawaan memakai placeholder lokal.
- **Upload besar**: batas 8 MB dicek oleh kode, tapi PHP punya batas sendiri (`upload_max_filesize`, `post_max_size`; di Laragon bawaannya 40M). Di hosting lain, pastikan ≥ 8M. Foto dikompres otomatis oleh browser ke maks. 1200 px, jadi praktisnya kecil.
- **Aset tampilan** (CSS, Bootstrap, dan placeholder produk) tersimpan lokal. Internet hanya dibutuhkan untuk tautan WhatsApp.
- **V10 tidak memakai `DROP TABLE`**. Untuk database lama, tetap backup dan cek struktur sebelum menjalankan skrip instalasi.
- **Saat online**: ganti password admin, set `APP_DEBUG` ke `false` di `config.php`, dan pakai HTTPS (cookie session otomatis jadi `secure`).
- File `.htaccess` di `includes/` (blokir akses langsung) dan `assets/images/products/` (blokir eksekusi PHP) dipakai Apache. Bawaan Laragon sudah mendukung.


## Pembaruan V8

- Upload beberapa foto sekaligus per produk (maksimal 8 foto, 8 MB per foto).
- File foto disimpan di `assets/images/products/`; saat produk dihapus, semua foto lokal milik produk ikut dihapus.
- Foto pertama menjadi foto utama; galeri foto tampil di halaman detail.
- Foto menggunakan `object-fit: contain` agar tidak terpotong.
- Satuan produk tersedia melalui pilihan: kg, gram, ton, liter, ml, pack, pcs, sak, botol, karung, unit, meter, set, lainnya.
- WhatsApp toko: `+62 831-7615-4324`.

### Database

- Instalasi baru: jalankan `database.sql` satu kali.
- V10 tidak menyertakan file migration terpisah agar proses instalasi tidak membingungkan.
- Jika sudah memiliki database dari versi sebelumnya, backup dahulu dan periksa struktur tabel sebelum upgrade.


## Pembaruan V9 — penyatuan kebutuhan toko

- Halaman Kontak menampilkan alamat lengkap, jam operasional, nomor WhatsApp toko, tautan Google Maps, dan peta sematan berdasarkan koordinat `-0.457637, 102.766349`.
- Halaman Tentang Kami dan footer menampilkan informasi lokasi dan jam operasional yang sama.
- Beranda menggunakan banner foto lebar dengan overlay hijau agar judul tetap terbaca.
- Logo footer memakai berkas PNG transparan versi putih; logo navbar tetap memakai logo hijau asli.
- Status ketersediaan di form admin menggunakan pilihan `Tersedia` / `Habis`. Untuk kompatibilitas database lama, nilai tersebut disimpan pada kolom `products.stock` sebagai `1` atau `0`; jumlah stok tidak ditampilkan kepada pelanggan.
- Tidak ada perubahan struktur tabel pada V9, sehingga database V8 yang sudah dimigrasikan tetap dapat digunakan tanpa import ulang SQL.

Nomor WhatsApp, alamat, jam operasional, dan koordinat peta diatur di bagian konstanta pada `includes/config.php`.

Catatan variasi: struktur saat ini menyimpan satu merek, harga, dan satuan pada satu entri produk. Jika satu barang memiliki beberapa ukuran/merek dengan harga berbeda, masukkan masing-masing pilihan sebagai entri produk terpisah untuk sementara. Pengelolaan pilihan varian dalam satu halaman produk memerlukan pengembangan tabel dan antarmuka varian tersendiri.


## V10 — paket instalasi dirapikan

- Paket hanya memiliki satu file SQL, yaitu `database.sql`.
- SQL mencakup tabel `users`, `categories`, `products` (termasuk `unit`), dan `product_images`.
- Tidak ada `migration-v8.sql` di paket V10.
- Skrip menggunakan `CREATE TABLE IF NOT EXISTS` dan `INSERT IGNORE`; tidak ada `DROP TABLE`.
- Instruksi README diselaraskan agar import hanya menggunakan `database.sql`.
- Fitur V9 tetap dipertahankan: banner foto, identitas logo, kontak, WhatsApp, peta Google Maps, dan area admin.
- Fitur V8 tetap dipertahankan: multi-foto produk, galeri, satuan, foto tidak terpotong, dan penghapusan file foto saat produk dihapus.

**Login demo:** username `admin`, password `callista123`. Ganti password sebelum website dipasang online.

## V11 — katalog dan konsistensi tampilan

- Snapshot `database.sql` memuat tujuh kategori: Pupuk; Obat dan Perawatan Tanaman; Alat Semprot; Polybag dan Perlengkapan Tanam; Mesin dan Peralatan Pertanian; Produk Lainnya; dan Madu.
- Catatan rancangan V11 menyebut daftar rekomendasi 29 produk. Snapshot `database.sql` saat ini berisi 12 produk dari katalog yang digunakan, termasuk harga, stok, dan foto galerinya.
- Tipografi diseragamkan menggunakan satu stack sans-serif sistem (Arial/Helvetica) agar tampilan tetap konsisten tanpa bergantung pada font eksternal.
- Spacing container, form kontak, panel, kartu, tabel, dan dashboard dirapikan agar konten tidak terlalu dekat dengan tepi.
- Struktur grid halaman kontak diperbaiki supaya gutter Bootstrap bekerja dengan benar.
- Fitur sebelumnya tetap dipertahankan: upload multi-foto, galeri, satuan, WhatsApp, peta lokasi, dan pengelolaan admin.

**Penting:** periksa kembali harga dan ketersediaan produk berdasarkan kondisi toko sebelum website dipublikasikan.


## V12 — penyempurnaan kartu produk dan preview foto admin

- Menghapus label berulang "CALLISTA TANI" dari setiap kartu produk.
- Memperbesar nama produk agar menjadi fokus utama kartu.
- Form tambah/edit produk kini menampilkan foto baru satu per satu dalam preview besar.
- Preview mendukung tombol sebelumnya/berikutnya, swipe kiri/kanan pada perangkat sentuh, dan thumbnail yang dapat dipilih.
- Admin dapat menghapus foto baru yang salah pilih sebelum menyimpan.
- Foto lama pada produk yang sedang diedit tetap ditampilkan sebagai referensi.
- Batas unggah tetap maksimal 8 foto baru per produk; backend penyimpanan multi-foto tetap digunakan.


## V13 — Galeri foto produk satu kali simpan

- Form tambah/edit produk mengelola foto lama dan foto baru dalam satu galeri preview.
- Admin dapat memilih beberapa file sekaligus, menambahkan file lagi sebelum menyimpan, berpindah foto dengan panah/thumbnail, serta menandai foto lama untuk dihapus.
- Semua perubahan foto dan data produk disimpan dalam satu kali submit. Foto yang dihapus dari galeri dihapus dari tabel dan file lokal setelah perubahan tersimpan.
- Maksimal 8 foto aktif per produk.
- Di halaman detail pelanggan hanya satu foto ditampilkan pada satu waktu. Panah kiri/kanan dan indikator jumlah foto muncul jika foto lebih dari satu; layar sentuh mendukung swipe.
- Kartu katalog tetap menampilkan satu foto; carousel hanya tersedia di halaman detail produk.
- Tidak ada perubahan struktur database dari V12; tidak perlu import SQL ulang.


## V14 — FAQ, chatbot, dan profil usaha

- Menambahkan halaman FAQ (`faq.php`) dengan informasi umum mengenai lokasi, jam operasional, katalog, harga, stok, dan cara menghubungi toko.
- Menambahkan widget asisten chat pada halaman pelanggan. Pertanyaan rekomendasi dapat diklik, pelanggan juga dapat mengetik pertanyaan sendiri.
- Chatbot membaca ringkasan katalog terbaru dari database. Jika API key AI belum diisi, chatbot tetap menjawab pertanyaan umum dengan mode FAQ sederhana.
- Untuk mengaktifkan jawaban AI generatif, atur variabel lingkungan `GEMINI_API_KEY` pada Windows/Apache Laragon, lalu mulai ulang Laragon. Chatbot memakai Gemini API. Kunci dibaca di sisi server dan tidak disimpan di file proyek. Pastikan PHP memiliki ekstensi cURL dan koneksi internet. Penggunaan API mengikuti batas dan harga akun Google AI Studio.
- Chatbot menyediakan pilihan untuk meneruskan percakapan ke WhatsApp toko. Tombol WhatsApp langsung tetap tersedia di halaman produk dan kontak.
- Halaman Tentang Kami diperluas dengan informasi usaha yang diketahui: berdiri sejak 2015, jenis produk, area layanan sekitar Desa Harapan Jaya, alamat, dan jam operasional.
- Halaman profil menyiapkan area foto asli toko. Area tersebut masih berupa placeholder sampai foto asli diberikan.
- Foto produk tetap dikelola melalui Admin seperti V13, termasuk multi-foto. Foto asli dan foto tambahan dapat diunggah setelah bahan dari pemilik toko tersedia.
- Banner foto sementara diubah menjadi latar grafis agar tidak memberi kesan bahwa foto stok adalah foto asli Toko Callista.
- Logo gambar V13 sementara tidak ditampilkan karena keaslian logo belum dikonfirmasi. Navbar dan footer memakai nama toko dalam bentuk teks. Setelah logo asli diterima, simpan versi PNG transparan dengan nama `callista-tani-logo.png` dan `callista-tani-logo-white.png`, lalu aktifkan kembali pemanggilan logo di `includes/components.php`.

### Catatan penting V14

1. Import database V13 yang sudah ada tetap digunakan; V14 tidak mengubah struktur tabel database.
2. Jika memasang dari awal, ikuti langkah instalasi database.sql seperti petunjuk sebelumnya.
3. Chatbot AI generatif belum aktif sampai variabel lingkungan `GEMINI_API_KEY` tersedia. Tanpa API key, pertanyaan umum tetap dilayani dengan jawaban FAQ terbatas.
4. Data produk contoh dalam database perlu diperiksa dan diperbarui admin. Status stok contoh bukan jaminan stok aktual.
5. Informasi alamat, koordinat, nomor WhatsApp, dan jam operasional berasal dari pengaturan V13. Konfirmasikan kembali kepada pemilik toko sebelum website dipublikasikan.


PANDUAN DATABASE CALLISTA TANI

Satu file SQL saja: database.sql (sudah termasuk harga produk awal).

IMPORT:
1. Jalankan Apache dan MySQL dari Laragon.
2. Buka phpMyAdmin, pilih database callista_tani jika sudah ada.
3. Pilih Import, pilih database.sql, lalu Go/Import.

PENTING:
- Backup database sebelum import.
- Script tidak menjalankan DELETE pada tabel products atau product_images.
- Data produk menggunakan UPSERT berdasarkan slug, sehingga produk yang di-seed diperbarui; akun admin dan foto galeri tidak dihapus.
- Seluruh gambar dari ZIP sumber dipertahankan.
- Harga adalah perkiraan katalog, bukan harga resmi toko.
- Ukuran polybag mengikuti database sumber ZIP: 15x30, 20x40, 25x50, 30x50 cm. ZIP sumber tidak mencatat ukuran alternatif.
- Alat Pemotong Rumput diganti menjadi Mesin Pompa Air sesuai instruksi.
