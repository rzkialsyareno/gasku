<?php

namespace App\Controllers;

use App\Helpers\View;
use App\Services\Session;
use App\Services\Token;
use App\Services\Mailer;
use App\Services\DB;
use App\Middleware\Guard;
use App\Helpers\Url;
use PDO;

class AuthController
{
  /** 
   * =========================
   * Helpers (redirect)
   * ========================= 
   */
  private function redirectByRole(string $role): string
  {
    $dest = ($role === 'admin') ? '/admin' : '/dashboard';
    header('Location: ' . $dest);
    return '';
  }

  /** 
   * Redirect root ke /login (atau ke dashboard kalau sudah login) 
   */
  public function redirectToLogin()
  {
    $u = Session::get('user');
    if ($u) {
      return $this->redirectByRole($u['role'] ?? 'user');
    }
    header('Location: /login');
    return '';
  }

  /** 
   * ====== AUTH VIEWS (tanpa sidebar/navbar) ====== 
   */
  public function showLogin()
  {
    // Guest-only
    Guard::guestOnly();

    return View::render('auth/login.php', [
      'title' => 'Masuk Akun',
    ], 'layouts/auth.php');
  }

  public function showRegister()
  {
    // Guest-only
    Guard::guestOnly();

    return View::render('auth/register.php', [
      'title' => 'Daftar Akun',
    ], 'layouts/auth.php');
  }

  public function showForgot()
  {
    // Guest-only
    Guard::guestOnly();

    return View::render('auth/forgot.php', [
      'title' => 'Reset Password',
    ], 'layouts/auth.php');
  }

  public function showReset()
  {
    // Guest-only
    Guard::guestOnly();

    // Token & email dari link email
    $email = $_GET['email'] ?? '';
    $token = $_GET['token'] ?? '';

    if (!$email || !$token) {
      Session::put('error', 'Link reset tidak valid.');
      header('Location: /forgot');
      return '';
    }

    // Validasi token dari database
    $tokenHash = Token::hash($token);
    $pdo = DB::conn();
    $stmt = $pdo->prepare('
            SELECT email, expires_at 
            FROM password_resets 
            WHERE token_hash = ? AND email = ?
            LIMIT 1
        ');
    $stmt->execute([$tokenHash, $email]);
    $reset = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reset) {
      Session::put('error', 'Link reset tidak valid atau sudah digunakan.');
      header('Location: /forgot');
      return '';
    }

    // Cek apakah token sudah expired
    if (strtotime($reset['expires_at']) < time()) {
      Session::put('error', 'Link reset sudah kadaluarsa. Silakan minta link baru.');
      header('Location: /forgot');
      return '';
    }

    return View::render('auth/reset.php', [
      'title' => 'Setel Password Baru',
      'email' => $email,
      'token' => $token,
    ], 'layouts/auth.php');
  }

  /** 
   * ====== AUTH ACTIONS ====== 
   */

  /**
   * Login dengan fitur Remember Me
   */
  public function login()
  {
    $identifier = trim($_POST['user'] ?? '');  // email ATAU username
    $password   = $_POST['password'] ?? '';
    $remember   = isset($_POST['remember']) && $_POST['remember'] === '1';

    if ($identifier === '' || $password === '') {
      return View::render('auth/login.php', [
        'title' => 'Masuk Akun',
        'error' => 'Isi username/email dan password.',
      ], 'layouts/auth.php');
    }

    $pdo  = DB::conn();
    $stmt = $pdo->prepare("
            SELECT id, username, email, password, role, status, is_active
            FROM users
            WHERE username = ? OR email = ?
            LIMIT 1
        ");
    $stmt->execute([$identifier, $identifier]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
      return View::render('auth/login.php', [
        'title' => 'Masuk Akun',
        'error' => 'Akun belum terdaftar.',
      ], 'layouts/auth.php');
    }

    if (!password_verify($password, $user['password'])) {
      return View::render('auth/login.php', [
        'title' => 'Masuk Akun',
        'error' => 'Email/Username atau password salah.',
      ], 'layouts/auth.php');
    }

    if ($user['status'] === 'pending') {
      return View::render('auth/login.php', [
        'title' => 'Masuk Akun',
        'error' => 'Akun Anda masih menunggu approval admin.',
      ], 'layouts/auth.php');
    }

    if ($user['status'] === 'rejected') {
      return View::render('auth/login.php', [
        'title' => 'Masuk Akun',
        'error' => 'Pendaftaran Anda ditolak. Silakan hubungi admin.',
      ], 'layouts/auth.php');
    }

    // Cek apakah akun aktif (khusus untuk user, bukan admin)
    if ($user['role'] === 'user' && (int)($user['is_active'] ?? 1) === 0) {
      return View::render('auth/login.php', [
        'title' => 'Masuk Akun',
        'error' => 'Akun Anda sedang dinonaktifkan. Hubungi admin untuk informasi lebih lanjut.',
      ], 'layouts/auth.php');
    }

    session_regenerate_id(true);
    Session::put('user', [
      'id'        => (int)$user['id'],
      'username'  => $user['username'],
      'email'     => $user['email'],
      'role'      => $user['role'],
      'status'    => $user['status'],
      'is_active' => (int)($user['is_active'] ?? 1),
    ]);

    // Update last_login
    $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")
      ->execute([(int)$user['id']]);

    // Jika "Ingat Saya" dicentang, buat remember token
    if ($remember) {
      $this->createRememberToken($user['id']);
    }

    return $this->redirectByRole($user['role']);
  }

  /**
   * Buat remember token dan simpan ke cookie + database
   */
  private function createRememberToken(int $userId): void
  {
    // Generate token acak yang aman
    $token = bin2hex(random_bytes(32)); // 64 karakter
    $tokenHash = hash('sha256', $token);

    // Simpan hash token ke database
    $pdo = DB::conn();
    $stmt = $pdo->prepare('UPDATE users SET remember_token = ? WHERE id = ?');
    $stmt->execute([$tokenHash, $userId]);

    // Set cookie (berlaku 30 hari)
    $cookieValue = $userId . ':' . $token;
    setcookie(
      'remember_me',           // nama cookie
      $cookieValue,            // value: user_id:token
      time() + (30 * 24 * 60 * 60), // expire: 30 hari
      '/',                     // path
      '',                      // domain (kosong = current domain)
      isset($_SERVER['HTTPS']), // secure (true jika HTTPS)
      true                     // httponly (tidak bisa diakses JavaScript)
    );
  }

  /**
   * Verifikasi remember token dari cookie
   */
  public static function checkRememberToken(): ?array
  {
    // Cek apakah ada cookie remember_me
    if (empty($_COOKIE['remember_me'])) {
      return null;
    }

    // Parse cookie value: user_id:token
    $parts = explode(':', $_COOKIE['remember_me'], 2);
    if (count($parts) !== 2) {
      // Format cookie tidak valid, hapus cookie
      self::deleteRememberCookie();
      return null;
    }

    [$userId, $token] = $parts;
    $tokenHash = hash('sha256', $token);

    // Cari user dengan remember_token yang cocok
    $pdo = DB::conn();
    $stmt = $pdo->prepare('
            SELECT id, username, email, role, status, is_active, remember_token
            FROM users
            WHERE id = ? AND remember_token = ? AND status = "approved"
            LIMIT 1
        ');
    $stmt->execute([$userId, $tokenHash]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
      // Token tidak valid atau user tidak ditemukan
      self::deleteRememberCookie();
      return null;
    }

    // Cek apakah user aktif (khusus untuk user, bukan admin)
    if ($user['role'] === 'user' && (int)($user['is_active'] ?? 1) === 0) {
      self::deleteRememberCookie();
      return null;
    }

    // Token valid, return user data
    return [
      'id'        => (int)$user['id'],
      'username'  => $user['username'],
      'email'     => $user['email'],
      'role'      => $user['role'],
      'status'    => $user['status'],
      'is_active' => (int)($user['is_active'] ?? 1),
    ];
  }

  /**
   * Hapus remember cookie
   */
  private static function deleteRememberCookie(): void
  {
    setcookie('remember_me', '', time() - 3600, '/', '', isset($_SERVER['HTTPS']), true);
  }

  /**
   * Hapus remember token dari database dan cookie
   */
  private function clearRememberToken(int $userId): void
  {
    // Hapus dari database
    $pdo = DB::conn();
    $stmt = $pdo->prepare('UPDATE users SET remember_token = NULL WHERE id = ?');
    $stmt->execute([$userId]);

    // Hapus cookie
    self::deleteRememberCookie();
  }

  /** 
   * Register 
   */
  public function register()
  {
    $errors = [];
    $nip      = trim($_POST['nip'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    // Validasi NIP
    if (!preg_match('/^\d{16}$/', $nip)) {
      $errors[] = 'NIP harus 16 digit angka.';
    }

    // Validasi Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors[] = 'Email tidak valid.';
    }

    // Validasi Username
    if (strlen($username) < 6) {
      $errors[] = 'Username minimal 6 karakter.';
    }

    // Validasi Password
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $password)) {
      $errors[] = 'Password minimal 8 karakter dan harus mengandung huruf besar, huruf kecil, angka, dan karakter spesial.';
    }

    // Validasi Konfirmasi Password
    if ($password !== $confirm) {
      $errors[] = 'Konfirmasi password tidak sama.';
    }

    // Validasi File Upload (WAJIB)
    $filePath = null;

    // Cek apakah file sudah di-upload
    if (empty($_FILES['lampiran']['name'])) {
      $errors[] = 'Lampiran dokumen wajib diupload.';
    } else {
      $f = $_FILES['lampiran'];
      if ($f['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Upload lampiran gagal.';
      } else {
        // Cek ukuran file (max 5MB)
        if ($f['size'] > 5 * 1024 * 1024) {
          $errors[] = 'Ukuran lampiran maksimal 5MB.';
        }

        // Cek tipe file
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $f['tmp_name']);
        finfo_close($finfo);
        $allowed = ['application/pdf', 'image/jpeg', 'image/png'];
        if (!in_array($mime, $allowed, true)) {
          $errors[] = 'Tipe lampiran harus PDF/JPG/PNG.';
        }
      }
    }

    // Cek duplikasi di database
    if (!$errors) {
      $pdo = DB::conn();
      $stmt = $pdo->prepare('SELECT email, username, nip FROM users WHERE email = ? OR username = ? OR nip = ? LIMIT 1');
      $stmt->execute([$email, $username, $nip]);
      if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if (!empty($row['email']) && $row['email'] === $email)         $errors[] = 'Email sudah terdaftar.';
        if (!empty($row['username']) && $row['username'] === $username) $errors[] = 'Username sudah terdaftar.';
        if (!empty($row['nip']) && $row['nip'] === $nip)               $errors[] = 'NIP sudah terdaftar.';
      }
    }

    // Jika ada error, tampilkan kembali form dengan error
    if ($errors) {
      return View::render('auth/register.php', [
        'title'  => 'Daftar Akun',
        'errors' => $errors,
        'old'    => compact('nip', 'email', 'username')
      ], 'layouts/auth.php');
    }

    // Upload file (kalau ada)
    if (!empty($_FILES['lampiran']['name'])) {
      $ext = strtolower(pathinfo($_FILES['lampiran']['name'], PATHINFO_EXTENSION));
      $safeName = 'lampiran_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;

      $destDir = __DIR__ . '/../../public/storage/uploads';

      if (!is_dir($destDir)) {
        mkdir($destDir, 0777, true);
      }
      $dest = $destDir . '/' . $safeName;
      if (!move_uploaded_file($_FILES['lampiran']['tmp_name'], $dest)) {
        return View::render('auth/register.php', [
          'title'  => 'Daftar Akun',
          'errors' => ['Gagal menyimpan lampiran. Silakan coba lagi.'],
          'old'    => compact('nip', 'email', 'username')
        ], 'layouts/auth.php');
      }
      $filePath = 'storage/uploads/' . $safeName;
    }

    // Simpan ke database
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $pdo  = DB::conn();
    $stmt = $pdo->prepare('
            INSERT INTO users (nip, email, username, password, doc_path, role, status, is_active, created_at)
            VALUES (?, ?, ?, ?, ?, "user", "pending", 1, NOW())
        ');
    $stmt->execute([$nip, $email, $username, $hash, $filePath]);

    return View::render('auth/register.php', [
      'title'   => 'Daftar Akun',
      'success' => 'Pendaftaran berhasil. Akun Anda menunggu approval admin.',
    ], 'layouts/auth.php');
  }

  /** 
   * ====== RESET PASSWORD ====== 
   */

  public function sendResetLink()
  {
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      Session::put('error', 'Email tidak valid.');
      header('Location: /forgot');
      return '';
    }

    $pdo = DB::conn();

    $stmt = $pdo->prepare('SELECT id, username, email, status FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
      // Jangan beri info spesifik untuk keamanan
      Session::put('success', 'Jika email terdaftar dan sudah disetujui, link reset password telah dikirim ke email Anda.');
      header('Location: /forgot');
      return '';
    }

    if ($user['status'] !== 'approved') {
      Session::put('success', 'Jika email terdaftar dan sudah disetujui, link reset password telah dikirim ke email Anda.');
      header('Location: /forgot');
      return '';
    }

    $token = Token::generate();
    $tokenHash = Token::hash($token);
    $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

    // Hapus token lama
    $stmt = $pdo->prepare('DELETE FROM password_resets WHERE email = ?');
    $stmt->execute([$email]);

    // Insert token baru
    $stmt = $pdo->prepare('
            INSERT INTO password_resets (email, token_hash, expires_at)
            VALUES (?, ?, ?)
        ');
    $stmt->execute([$email, $tokenHash, $expiresAt]);

    // Buat reset link
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $resetLink = $protocol . '://' . $host . '/reset?token=' . urlencode($token) . '&email=' . urlencode($email);

    $emailBody = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    </head>
    <body style='margin: 0; padding: 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); font-family: -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, \"Helvetica Neue\", Arial, sans-serif;'>
        <table width='100%' cellpadding='0' cellspacing='0' style='min-height: 100vh; padding: 40px 20px;'>
            <tr>
                <td align='center'>
                    <table width='100%' style='max-width: 600px; background: #0f172a; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.4);'>
                        <!-- Header -->
                        <tr>
                            <td style='background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); padding: 40px 30px; text-align: center;'>
                                <div style='width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);'>
                                    <svg width='48' height='48' viewBox='0 0 24 24' fill='none' stroke='#ffffff' stroke-width='2.5'>
                                        <rect x='3' y='11' width='18' height='11' rx='2' ry='2'/>
                                        <path d='M7 11V7a5 5 0 0 1 10 0v4'/>
                                    </svg>
                                </div>
                                <h1 style='color: #ffffff; margin: 0; font-size: 28px; font-weight: 600; letter-spacing: -0.5px;'>Reset Password</h1>
                            </td>
                        </tr>
                        <!-- Content -->
                        <tr>
                            <td style='padding: 40px 30px;'>
                                <p style='color: #e2e8f0; font-size: 16px; line-height: 1.6; margin: 0 0 12px 0;'>Halo <strong style='color: #ffffff;'>{$user['username']}</strong>,</p>
                                <p style='color: #94a3b8; font-size: 15px; line-height: 1.7; margin: 0 0 24px 0;'>Kami menerima permintaan untuk mereset password akun Anda di sistem Gasku.</p>

                                <div style='background: rgba(99, 102, 241, 0.1); border-left: 4px solid #6366f1; padding: 16px 20px; border-radius: 8px; margin: 24px 0;'>
                                    <p style='color: #6366f1; margin: 0; font-size: 14px; font-weight: 500;'>🔐 Keamanan Akun</p>
                                    <p style='color: #94a3b8; margin: 8px 0 0 0; font-size: 13px;'>Link ini akan kadaluarsa dalam 1 jam untuk keamanan akun Anda.</p>
                                </div>

                                <table width='100%' cellpadding='0' cellspacing='0' style='margin: 32px 0;'>
                                    <tr>
                                        <td align='center'>
                                            <a href='{$resetLink}' style='display: inline-block; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: #ffffff; padding: 14px 32px; text-decoration: none; border-radius: 10px; font-weight: 600; font-size: 15px; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4); transition: all 0.3s;'>
                                                Reset Password →
                                            </a>
                                        </td>
                                    </tr>
                                </table>

                                <div style='background: rgba(100, 116, 139, 0.1); border-radius: 8px; padding: 16px 20px; margin: 24px 0;'>
                                    <p style='color: #94a3b8; margin: 0 0 8px 0; font-size: 13px; font-weight: 500;'>Atau copy link berikut ke browser Anda:</p>
                                    <p style='color: #6366f1; margin: 0; font-size: 12px; word-break: break-all; font-family: monospace;'>{$resetLink}</p>
                                </div>

                                <p style='color: #64748b; font-size: 13px; line-height: 1.6; margin: 24px 0 0 0; padding: 16px; background: rgba(239, 68, 68, 0.05); border-radius: 8px;'>
                                    <strong style='color: #ef4444;'>Perhatian:</strong> Jika Anda tidak meminta reset password, abaikan email ini dan akun Anda tetap aman.
                                </p>
                            </td>
                        </tr>
                        <!-- Footer -->
                        <tr>
                            <td style='padding: 30px; background: rgba(15, 23, 42, 0.5); border-top: 1px solid rgba(255,255,255,0.05);'>
                                <p style='color: #64748b; font-size: 13px; line-height: 1.6; margin: 0; text-align: center;'>
                                    Email ini dikirim otomatis oleh sistem Gasku.<br>
                                    Mohon tidak membalas email ini.
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
    </html>
    ";

    try {
      $mailer = new Mailer();
      $mailer->send($email, 'Reset Password - GASKU', $emailBody);

      Session::put('success', 'Link reset password telah dikirim ke email Anda. Silakan cek inbox atau folder spam.');
      header('Location: /forgot');
      return '';
    } catch (\Exception $e) {
      error_log('Failed to send reset email: ' . $e->getMessage());

      Session::put('error', 'Gagal mengirim email. Silakan coba lagi nanti.');
      header('Location: /forgot');
      return '';
    }
  }

  public function resetPassword()
  {
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';
    $email    = $_POST['email'] ?? '';
    $token    = $_POST['token'] ?? '';

    if (strlen($password) < 8) {
      return View::render('auth/reset.php', [
        'title' => 'Setel Password Baru',
        'error' => 'Password minimal 8 karakter.',
        'email' => $email,
        'token' => $token,
      ], 'layouts/auth.php');
    }

    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $password)) {
      return View::render('auth/reset.php', [
        'title' => 'Setel Password Baru',
        'error' => 'Password minimal 8 karakter dan harus mengandung huruf besar, huruf kecil, angka, dan karakter spesial.',
        'email' => $email,
        'token' => $token,
      ], 'layouts/auth.php');
    }

    if ($password !== $confirm) {
      return View::render('auth/reset.php', [
        'title' => 'Setel Password Baru',
        'error' => 'Password dan konfirmasi password tidak sama.',
        'email' => $email,
        'token' => $token,
      ], 'layouts/auth.php');
    }

    $tokenHash = Token::hash($token);
    $pdo = DB::conn();

    $stmt = $pdo->prepare('
            SELECT email, expires_at 
            FROM password_resets 
            WHERE token_hash = ? AND email = ?
            LIMIT 1
        ');
    $stmt->execute([$tokenHash, $email]);
    $reset = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reset) {
      Session::put('error', 'Link reset tidak valid atau sudah digunakan.');
      header('Location: /forgot');
      return '';
    }

    if (strtotime($reset['expires_at']) < time()) {
      Session::put('error', 'Link reset sudah kadaluarsa. Silakan minta link baru.');
      header('Location: /forgot');
      return '';
    }

    $stmt = $pdo->prepare('SELECT id, status FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
      Session::put('error', 'User tidak ditemukan.');
      header('Location: /forgot');
      return '';
    }

    if ($user['status'] !== 'approved') {
      Session::put('error', 'Akun Anda belum disetujui. Silakan hubungi admin.');
      header('Location: /forgot');
      return '';
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
    $stmt->execute([$hashedPassword, $user['id']]);

    $stmt = $pdo->prepare('DELETE FROM password_resets WHERE token_hash = ?');
    $stmt->execute([$tokenHash]);

    Session::put('success', 'Password berhasil direset. Silakan login dengan password baru Anda.');
    header('Location: /login');
    return '';
  }

  /** 
   * Logout 
   */
  public function logout()
  {
    // Hapus remember token jika ada
    $user = Session::get('user');
    if ($user && isset($user['id'])) {
      $this->clearRememberToken($user['id']);
    }

    Session::flush();
    header('Location: /login');
    return '';
  }
}
