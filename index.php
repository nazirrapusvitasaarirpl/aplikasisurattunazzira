<?php // index.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Autoload Composer jika tersedia
$autoload = __DIR__ . '/vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
}

// Ambil koneksi mysqli dari koneksi.php
$db = require_once __DIR__ . '/koneksi.php';

if (!($db instanceof mysqli)) {
    die("Koneksi database tidak valid. Pastikan koneksi.php mengembalikan objek mysqli.");
}

// Mapping route halaman ke nama Controller
$routes = [
    'landing'   => 'LandingController',
    'login'     => 'AuthController',
    'register'  => 'AuthController',
    'logout'    => 'AuthController',
    'dashboard' => 'DashboardController',
    'user'      => 'UserController',
    'pegawai'   => 'PegawaiTUController',
    'surat'     => 'SuratController',
    'tujuan'    => 'TujuanSuratController',
    'disposisi' => 'DisposisiController',
    'arsip'     => 'ArsipSuratController',
    'pengajuan' => 'PengajuanSuratController',
    'laporan'   => 'LaporanController',
];

$page   = $_GET['page'] ?? 'landing';
$action = $_GET['action'] ?? 'index';
$id     = $_GET['id'] ?? null;

$ctrlName = $routes[$page] ?? 'LandingController';

// Muat file Controller dan Model (jika belum ter-load oleh Composer)
$ctrlFile = __DIR__ . "/src/Controllers/{$ctrlName}.php";
if (!class_exists($ctrlName) && file_exists($ctrlFile)) {
    require_once $ctrlFile;
}

// Jika controller menggunakan namespace (misal App\Controllers\...), sesuaikan di sini
$namespacedCtrl = "App\\Controllers\\{$ctrlName}";
if (!class_exists($ctrlName) && class_exists($namespacedCtrl)) {
    $ctrlName = $namespacedCtrl;
}

if (!class_exists($ctrlName)) {
    http_response_code(404);
    die("Controller {$ctrlName} tidak ditemukan.");
}

// Inisialisasi controller dengan koneksi mysqli ($db)
$ctrl = new $ctrlName($db);

// Khusus route auth, arahkan otomatis jika method spesifik ada (misal login(), register(), logout())
if ($ctrlName === 'AuthController' && in_array($page, ['login', 'register', 'logout'], true) && $action === 'index') {
    if (method_exists($ctrl, $page)) {
        $action = $page;
    }
}

if ($id !== null && method_exists($ctrl, $action)) {
    $ctrl->$action($id);
} elseif (method_exists($ctrl, $action)) {
    $ctrl->$action();
} else {
    $ctrl->index();
}