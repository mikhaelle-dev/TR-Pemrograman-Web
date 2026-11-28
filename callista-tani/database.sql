















CREATE DATABASE IF NOT EXISTS `callista_tani` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `callista_tani`;

SET NAMES utf8mb4;






CREATE TABLE IF NOT EXISTS `users` (
  `id`         bigint unsigned NOT NULL AUTO_INCREMENT,
  `name`       varchar(255) NOT NULL,
  `username`   varchar(50)  NOT NULL,
  `password`   varchar(255) NOT NULL,                       
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT IGNORE INTO `users` (`id`, `name`, `username`, `password`) VALUES
(1, 'Admin Callista Tani', 'admin', '$2y$12$RtaJsnyIu/y0KQCcs8L3MOchoQNbGvNjPBK9b2PH4BAEWrtsc4UY.');




CREATE TABLE IF NOT EXISTS `categories` (
  `id`         bigint unsigned NOT NULL AUTO_INCREMENT,
  `name`       varchar(100) NOT NULL,
  `slug`       varchar(100) NOT NULL,                       
  `icon`       varchar(8)   DEFAULT NULL,
  `tagline`    varchar(120) DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT 0,        
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `tagline`, `sort_order`) VALUES
(1, 'Pupuk', 'pupuk', '✳', 'Pilihan pupuk untuk kebutuhan tanaman', 1),
(2, 'Obat dan Perawatan Tanaman', 'obat-perawatan-tanaman', '❀', 'Produk perawatan dan pengendalian hama', 2),
(3, 'Alat Semprot', 'alat-semprot', '⌁', 'Peralatan untuk penyemprotan', 3),
(4, 'Polybag dan Perlengkapan Tanam', 'polybag-perlengkapan-tanam', '▤', 'Perlengkapan pembibitan dan penanaman', 4),
(5, 'Mesin dan Peralatan Pertanian', 'mesin-peralatan-pertanian', '⚙', 'Mesin dan alat pendukung pertanian', 5),
(6, 'Produk Lainnya', 'produk-lainnya', '◌', 'Produk lain yang tersedia di toko', 6),
(7, 'Madu', 'madu', '◌', 'Pilihan produk madu Callista', 7)
ON DUPLICATE KEY UPDATE name=VALUES(name), slug=VALUES(slug), icon=VALUES(icon), tagline=VALUES(tagline), sort_order=VALUES(sort_order);








CREATE TABLE IF NOT EXISTS `products` (
  `id`          bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `name`        varchar(150) NOT NULL,
  `slug`        varchar(160) NOT NULL,                      
  `brand`       varchar(100) DEFAULT NULL,
  `price`       int unsigned NOT NULL DEFAULT 0,            
  `stock`       int unsigned NOT NULL DEFAULT 0,            
  `unit`        varchar(30) NOT NULL DEFAULT 'pcs',
  `image`       varchar(255) NOT NULL,
  `description` text,
  `created_at`  timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_stock_index` (`stock`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;







CREATE TABLE IF NOT EXISTS `product_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `image` varchar(255) NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_index` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;





-- UPSERT produk: tidak menghapus data produk/foto yang sudah tersimpan.

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `brand`, `price`, `stock`, `unit`, `image`, `description`, `created_at`, `updated_at`) VALUES
(1,1,'Pupuk Urea','pupuk-urea',NULL,650000,1,'pcs','75ff9b3b62eb3d4d5a1516b2ed4124ca.jpg','Pupuk Urea untuk kebutuhan pemupukan tanaman.','2026-11-28 07:28:44','2026-11-28 07:28:44'),
(2,1,'Pupuk Dolomit ADS Mesh 100','pupuk-dolomit-ads-mesh-100','ADS',95000,1,'pcs','505b5a19ea6fa5d98b22b0e6f41b986e.jpg','Pupuk dolomit ADS Mesh 100.','2026-11-28 07:28:44','2026-11-28 07:28:44'),
(3,1,'Pupuk Kandang','pupuk-kandang',NULL,35000,1,'pcs','067a5f051a4363d941174f05a3f002be.jpg','Pupuk kandang untuk kebutuhan tanaman.','2026-11-28 07:28:44','2026-11-28 07:37:46'),
(4,1,'Pupuk NPK Mutiara','pupuk-npk-mutiara','Mutiara',1050000,1,'pcs','6ff628f1a8b0c9f0b6b8a57dca549ed6.jpg','Pupuk NPK Mutiara.','2026-11-28 07:28:44','2026-11-28 07:37:30'),
(5,7,'Madu Callista','madu-callista','Callista',35000,1,'pcs','88b517b869ff510f002aa9c96d352f93.jpg','Madu Callista dalam kemasan botol.','2026-11-28 07:28:44','2026-11-28 07:28:44'),
(6,7,'Madu Sarang (Honeycomb)','madu-sarang-honeycomb',NULL,75000,1,'pcs','d00995a066b1da0a6e94fe946b941c3f.jpg','Madu sarang atau honeycomb.','2026-11-28 07:28:44','2026-11-28 07:28:44'),
(7,4,'Polybag 15 x 15 cm','polybag-15x30-cm',NULL,150,1,'pcs','2050b65f696078325da4a54a22aed68c.jpg','Polybag ukuran 15 x 30 cm.','2026-11-28 07:28:44','2026-11-28 07:36:38'),
(8,4,'Polybag 20 x 20 cm','polybag-20x40-cm',NULL,250,1,'pcs','3d2b39d4337efd2d27bf641759618a85.jpg','Polybag ukuran 20 x 40 cm.','2026-11-28 07:28:44','2026-11-28 07:36:20'),
(9,4,'Polybag 25 x 25 cm','polybag-25x50-cm',NULL,350,1,'pcs','8598b7fbbff1084a875b9c92b288b04d.jpg','Polybag ukuran 25 x 50 cm.','2026-11-28 07:28:44','2026-11-28 07:35:59'),
(10,4,'Polybag 30 x 30 cm','polybag-30x50-cm',NULL,450,1,'pcs','1af49eca5da8e34928e43af46f701592.jpg','Polybag ukuran 30 x 50 cm.','2026-11-28 07:28:44','2026-11-28 07:35:35'),
(11,4,'Media Kecambah Kelapa Sawit','media-kecambah-kelapa-sawit','Socfindo',10000,1,'pcs','4d1388913dc7a1e3090d96d0b844f9be.jpg','Media kecambah kelapa sawit.','2026-11-28 07:28:44','2026-11-28 07:35:00'),
(12,5,'Mesin Pompa Air','mesin-pompa-air',NULL,1850000,1,'pcs','51647c73b03e6a857a39e56de79a0fdc.jpg','Alat pemotong rumput.','2026-11-28 07:28:44','2026-11-28 07:34:35'),
(13,5,'Mesin Tebas','mesin-tebas',NULL,1800000,1,'pcs','f783847b35f929aee4bb328e9eaa2111.jpg','Mesin tebas untuk kebutuhan pertanian.','2026-11-28 07:28:44','2026-11-28 07:34:04'),
(14,5,'Mata Pisau Mesin Tebas','mata-pisau-mesin-tebas',NULL,55000,1,'pcs','eae109d1d1255e09962d0ed0f4d21cc3.jpg','Mata pisau untuk mesin tebas.','2026-11-28 07:28:44','2026-11-28 07:33:49'),
(15,3,'Alat Semprot','alat-semprot',NULL,50000,1,'pcs','9599ff6350854a8181107c5dac72bdf8.jpg','Alat semprot untuk kebutuhan perawatan tanaman.','2026-11-28 07:28:44','2026-11-28 07:28:44'),
(16,3,'Tangki Semprot Elektrik','tangki-semprot-elektrik',NULL,450000,1,'pcs','ce57f6fa0e4b3128f185944aedf8f98a.jpg','Tangki semprot elektrik.','2026-11-28 07:28:44','2026-11-28 07:28:44'),
(17,3,'Tangki Semprot Manual','tangki-semprot-manual',NULL,250000,1,'pcs','f3c4f1ca32b18f2f9cdd11dcc75fd70b.jpg','Tangki semprot manual.','2026-11-28 07:28:44','2026-11-28 07:28:44'),
(18,3,'Selang','selang',NULL,10000,1,'pcs','0f6ef1aca41f3e33efa488ad3c0763d1.jpg','Selang untuk perlengkapan penyemprotan.','2026-11-28 07:28:44','2026-11-28 07:33:32'),
(19,3,'Nozzle','nozzle',NULL,15000,1,'pcs','ae4c52f76e2455f89704d1ab2d256ab9.png','Nozzle untuk perlengkapan penyemprotan.','2026-11-28 07:28:44','2026-11-28 07:33:09'),
(20,2,'Obat Hama Curacron','obat-hama',NULL,50000,1,'pcs','126c8816376d23e25d809e4b88433a40.png','Produk obat hama tanaman. Hubungi toko untuk informasi jenis dan ketersediaan.','2026-11-28 07:28:44','2026-11-28 07:32:19'),
(21,2,'Herbisida Gempur','herbisida',NULL,80000,1,'pcs','73bf626f95f171d2732e9ef1aa023622.png','Produk herbisida untuk pengendalian gulma.','2026-11-28 07:28:44','2026-11-28 07:31:55'),
(22,2,'Insektisida Spontan','insektisida',NULL,73000,1,'pcs','48d23bef54c4aa936f0ed555f299e846.png','Produk insektisida untuk pengendalian serangga hama.','2026-11-28 07:28:44','2026-11-28 07:31:34'),
(23,2,'Fungisida Score 250 EC','fungisida',NULL,70000,1,'pcs','d1181e045fa48fdf9f280c18b4fffa9f.png','Produk fungisida untuk pengendalian penyakit tanaman akibat jamur.','2026-11-28 07:28:44','2026-11-28 07:30:34'),
(24,2,'Insektisida Baycarb','baycarb','Baycarb',50000,1,'pcs','ce52fcfc62d3bfd0dd1375341bcb43ea.png','Produk Baycarb. Hubungi toko untuk memastikan varian dan petunjuk penggunaan pada label.','2026-11-28 07:28:44','2026-11-28 07:30:16'),
(25,2,'ZPT HANTU','hantu','HANTU',65000,1,'pcs','ae1bd498fd24f5d2309d2aaf19d3f466.png','Produk HANTU. Hubungi toko untuk memastikan varian dan informasi pada label.','2026-11-28 07:28:44','2026-11-28 07:31:06')
ON DUPLICATE KEY UPDATE
  category_id=VALUES(category_id),
  name=VALUES(name),
  brand=VALUES(brand),
  price=VALUES(price),
  unit=VALUES(unit),
  image=VALUES(image),
  description=VALUES(description);

-- Seed foto dari snapshot katalog aktif; foto yang sudah ada tidak dihapus.
INSERT INTO `product_images` (`product_id`, `image`, `sort_order`)
SELECT seed.product_id, seed.image, seed.sort_order
FROM (
SELECT 1 AS product_id, '75ff9b3b62eb3d4d5a1516b2ed4124ca.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 2 AS product_id, '505b5a19ea6fa5d98b22b0e6f41b986e.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 5 AS product_id, '88b517b869ff510f002aa9c96d352f93.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 6 AS product_id, 'd00995a066b1da0a6e94fe946b941c3f.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 15 AS product_id, '9599ff6350854a8181107c5dac72bdf8.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 16 AS product_id, 'ce57f6fa0e4b3128f185944aedf8f98a.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 17 AS product_id, 'f3c4f1ca32b18f2f9cdd11dcc75fd70b.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 24 AS product_id, 'ce52fcfc62d3bfd0dd1375341bcb43ea.png' AS image, 0 AS sort_order
UNION ALL
SELECT 23 AS product_id, 'd1181e045fa48fdf9f280c18b4fffa9f.png' AS image, 0 AS sort_order
UNION ALL
SELECT 25 AS product_id, 'ae1bd498fd24f5d2309d2aaf19d3f466.png' AS image, 0 AS sort_order
UNION ALL
SELECT 22 AS product_id, '48d23bef54c4aa936f0ed555f299e846.png' AS image, 0 AS sort_order
UNION ALL
SELECT 21 AS product_id, '73bf626f95f171d2732e9ef1aa023622.png' AS image, 0 AS sort_order
UNION ALL
SELECT 20 AS product_id, '126c8816376d23e25d809e4b88433a40.png' AS image, 0 AS sort_order
UNION ALL
SELECT 19 AS product_id, 'ae4c52f76e2455f89704d1ab2d256ab9.png' AS image, 0 AS sort_order
UNION ALL
SELECT 18 AS product_id, '0f6ef1aca41f3e33efa488ad3c0763d1.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 18 AS product_id, '15a3321bdfcde7906c6aec8068df212d.jpg' AS image, 1 AS sort_order
UNION ALL
SELECT 14 AS product_id, 'eae109d1d1255e09962d0ed0f4d21cc3.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 13 AS product_id, 'f783847b35f929aee4bb328e9eaa2111.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 12 AS product_id, '51647c73b03e6a857a39e56de79a0fdc.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 11 AS product_id, '4d1388913dc7a1e3090d96d0b844f9be.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 10 AS product_id, '1af49eca5da8e34928e43af46f701592.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 9 AS product_id, '8598b7fbbff1084a875b9c92b288b04d.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 8 AS product_id, '3d2b39d4337efd2d27bf641759618a85.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 7 AS product_id, '2050b65f696078325da4a54a22aed68c.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 4 AS product_id, '6ff628f1a8b0c9f0b6b8a57dca549ed6.jpg' AS image, 0 AS sort_order
UNION ALL
SELECT 3 AS product_id, '067a5f051a4363d941174f05a3f002be.jpg' AS image, 0 AS sort_order) AS seed
WHERE NOT EXISTS (
 SELECT 1 FROM `product_images` pi
 WHERE pi.product_id=seed.product_id AND pi.image=seed.image
);
