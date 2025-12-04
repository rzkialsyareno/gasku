<?php
namespace App\Services;

class Session {
  public static function get(string $key, $default = null) { return $_SESSION[$key] ?? $default; }
  public static function put(string $key, $value): void { $_SESSION[$key] = $value; }
  public static function forget(string $key): void { unset($_SESSION[$key]); }
  public static function flush(): void { session_unset(); session_destroy(); }
}
