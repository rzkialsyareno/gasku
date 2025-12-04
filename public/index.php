<?php
// public/index.php

// ===============================
// Bootstrap dasar
// ===============================
declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

define('BASE_PATH', dirname(__DIR__));

// ===============================
// Composer Autoloader
// ===============================
require_once BASE_PATH . '/vendor/autoload.php';

// ===============================
// Autoloader PSR-4 sederhana
// ===============================
spl_autoload_register(function ($class) {
  $prefix = 'App\\';
  $baseDir = BASE_PATH . '/app/';

  $len = strlen($prefix);
  if (strncmp($prefix, $class, $len) !== 0) {
    return;
  }

  $relativeClass = substr($class, $len);
  $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

  if (file_exists($file)) {
    require_once $file;
  }
});

// ===============================
// Helpers routing
// ===============================
function method_is(string $verb): bool
{
  return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === strtoupper($verb);
}

function path_only(string $uri): string
{
  $pos = strpos($uri, '?');
  return $pos === false ? $uri : substr($uri, 0, $pos);
}

function send_output($out): void
{
  if (is_string($out) && $out !== '') {
    echo $out;
  }
}

// ===============================
// SERVE STATIC FILES DARI STORAGE
// ===============================
$rawUri = $_SERVER['REQUEST_URI'] ?? '/';
$cleanUri = path_only($rawUri);

// Cek apakah request ke /storage/
if (strpos($cleanUri, '/storage/') === 0) {
  $filePath = BASE_PATH . $cleanUri;

  if (file_exists($filePath) && is_file($filePath)) {
    $mime = mime_content_type($filePath);
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($filePath));
    readfile($filePath);
    exit;
  } else {
    http_response_code(404);
    include BASE_PATH . '/app/Views/shared/404.php';
    exit;
  }
}

// ===============================
// Controller instances
// ===============================
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\DashboardController;
use App\Controllers\AnggotaController;
use App\Controllers\RiwayatController;
use App\Controllers\ProfileController;

$auth       = new AuthController();
$admin      = new AdminController();
$dashboard  = new DashboardController();
$anggota    = new AnggotaController();
$riwayat    = new RiwayatController();
$profile = new ProfileController();

// ===============================
// Routing
// ===============================
$uri = rtrim($cleanUri, '/') ?: '/';

switch (true) {

  case $uri === '/':
    send_output($auth->redirectToLogin());
    break;

  // ===== AUTH =====
  case $uri === '/login' && method_is('GET'):
    send_output($auth->showLogin());
    break;

  case $uri === '/login' && method_is('POST'):
    send_output($auth->login());
    break;

  case $uri === '/register' && method_is('GET'):
    send_output($auth->showRegister());
    break;

  case $uri === '/register' && method_is('POST'):
    send_output($auth->register());
    break;

  case $uri === '/forgot' && method_is('GET'):
    send_output($auth->showForgot());
    break;

  case $uri === '/forgot' && method_is('POST'):
    send_output($auth->sendResetLink());
    break;

  case $uri === '/reset' && method_is('GET'):
    send_output($auth->showReset());
    break;

  case $uri === '/reset' && method_is('POST'):
    send_output($auth->resetPassword());
    break;

  case $uri === '/logout':
    send_output($auth->logout());
    break;

  // ===== ADMIN =====
  case $uri === '/admin' && method_is('GET'):
    send_output($admin->index());
    break;

  case $uri === '/admin/approve' && method_is('POST'):
    send_output($admin->approve());
    break;

  case $uri === '/admin/reject' && method_is('POST'):
    send_output($admin->reject());
    break;

  case $uri === '/admin/pangkalan' && method_is('GET'):
    send_output($admin->pangkalan());
    break;

  case $uri === '/admin/pangkalan/activate' && method_is('POST'):
    send_output($admin->activatePangkalan());
    break;

  case $uri === '/admin/pangkalan/deactivate' && method_is('POST'):
    send_output($admin->deactivatePangkalan());
    break;

  // ===== USER DASHBOARD =====
  case $uri === '/dashboard' && method_is('GET'):
    send_output($dashboard->index());
    break;

  case $uri === '/dashboard/pembelian/store' && method_is('POST'):
    send_output($dashboard->storePembelian());
    break;

  // ===== KELOLA ANGGOTA =====
  case $uri === '/anggota' && method_is('GET'):
    send_output($anggota->index());
    break;

  case $uri === '/anggota/store' && method_is('POST'):
    send_output($anggota->store());
    break;

  case $uri === '/anggota/show' && method_is('GET'):
    send_output($anggota->show());
    break;

  case $uri === '/anggota/update' && method_is('POST'):
    send_output($anggota->update());
    break;

  case $uri === '/anggota/destroy' && method_is('POST'):
    send_output($anggota->destroy());
    break;

  // ===== RIWAYAT PEMBELIAN =====
  case $uri === '/riwayat' && method_is('GET'):
    send_output($riwayat->index());
    break;

  case $uri === '/riwayat/store' && method_is('POST'):
    send_output($riwayat->store());
    break;

  case $uri === '/riwayat/show' && method_is('GET'):
    send_output($riwayat->show());
    break;

  case $uri === '/riwayat/update' && method_is('POST'):
    send_output($riwayat->update());
    break;

  case $uri === '/riwayat/destroy' && method_is('POST'):
    send_output($riwayat->destroy());
    break;

  // ===== PROFILE (Admin & User) =====
  case $uri === '/profile' && method_is('GET'):
    send_output($profile->index());
    break;

  case $uri === '/profile/update' && method_is('POST'):
    send_output($profile->updatePassword());
    break;

  // ===== 404 =====
  default:
    http_response_code(404);
    include BASE_PATH . '/app/Views/shared/404.php';
    break;
}
