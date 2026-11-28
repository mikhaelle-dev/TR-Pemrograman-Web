<?php





const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'callista_tani';
const DB_USER = 'root';
const DB_PASS = '';


const WHATSAPP_NUMBER = '6283176154324';



const GEMINI_MODEL = 'gemini-3.5-flash-lite';



const APP_DEBUG = true;



const APP_NAME = 'Callista Tani';
const WA_PESAN_DEFAULT = 'Halo Callista Tani, saya ingin bertanya tentang produk.';
const STORE_ADDRESS = 'Desa Harapan Jaya, Kecamatan Tempuling, Kabupaten Indragiri Hilir, Riau 29261';
const STORE_HOURS = 'Setiap hari, pukul 07.00–22.00 WIB';
const STORE_LAT = '-0.457637';
const STORE_LNG = '102.766349';
const STORE_MAP_URL = 'https://maps.app.goo.gl/kr6y1ei4Ycm2XBky5';

const PRODUCT_IMAGE_DIR = __DIR__ . '/../assets/images/products/'; 
const UPLOAD_MAX_BYTES = 8 * 1024 * 1024;     

date_default_timezone_set('Asia/Jakarta');






$alamat_skrip = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php'); 
$folder_url   = dirname($alamat_skrip);                                           


$folder_skrip = realpath(dirname($_SERVER['SCRIPT_FILENAME'] ?? __FILE__));
if ($folder_skrip !== false && $folder_skrip === realpath(__DIR__ . '/../admin')) {
    $folder_url = dirname($folder_url);
}

define('BASE_URL', in_array($folder_url, ['/', '\\', '.'], true) ? '' : rtrim($folder_url, '/'));
unset($alamat_skrip, $folder_url, $folder_skrip);




$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_name('callista_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => BASE_URL === '' ? '/' : BASE_URL . '/',
    'secure'   => $https,
    'httponly' => true,
    'samesite' => 'Lax',
]);
ini_set('session.gc_maxlifetime', '7200'); 
session_start();
unset($https);



function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
                    PDO::ATTR_EMULATE_PREPARES   => false,                  
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            echo '<p>Koneksi database gagal. Pastikan MySQL di Laragon sudah jalan, '
               . 'database sudah di-import, dan pengaturan di <code>includes/config.php</code> sudah benar.</p>';
            if (APP_DEBUG) {
                echo '<p><small>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</small></p>';
            }
            exit;
        }
    }

    return $pdo;
}
