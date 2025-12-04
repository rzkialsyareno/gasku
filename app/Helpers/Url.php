<?php
namespace App\Helpers;

class Url {
  public static function base(string $path = ''): string {
    $base = getenv('APP_URL') ?: '';
    if ($base === '') {
      $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
      $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
      $base = $scheme . '://' . $host;
    }
    return rtrim($base, '/') . '/' . ltrim($path, '/');
  }
}
