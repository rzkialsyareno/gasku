<?php

namespace App\Middleware;

use App\Controllers\AuthController;
use App\Services\Session;
use App\Services\DB;
use PDO;

class Guard
{
    /** 
     * Cek apakah user sudah login 
     */
    public static function check(): bool
    {
        // Cek session dulu
        if (!empty($_SESSION['user'])) {
            return true;
        }

        // Jika tidak ada session, coba cek remember token
        $user = AuthController::checkRememberToken();
        if ($user) {
            // Auto-login dari remember token
            session_regenerate_id(true);
            Session::put('user', $user);
            return true;
        }

        return false;
    }

    /** 
     * Data user saat ini 
     */
    public static function user(): ?array
    {
        return Session::get('user') ?: null;
    }

    /** 
     * Role user saat ini 
     */
    public static function role(): ?string
    {
        $u = self::user();
        return $u['role'] ?? null;
    }

    /**
     * Cek apakah user aktif (cek database secara real-time)
     */
    public static function isActive(): bool
    {
        $user = self::user();
        if (!$user) return false;

        // Admin selalu aktif
        if (($user['role'] ?? 'user') === 'admin') return true;

        // Cek is_active dari database (real-time check)
        try {
            $pdo = DB::conn();
            $stmt = $pdo->prepare("SELECT is_active FROM users WHERE id = ? LIMIT 1");
            $stmt->execute([$user['id']]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                return (int)($result['is_active'] ?? 0) === 1;
            }
            return false;
        } catch (\Exception $e) {
            // Fallback ke session jika database error
            return (int)($user['is_active'] ?? 1) === 1;
        }
    }

    /** 
     * Redirect sesuai role 
     */
    public static function redirectByRole(): void
    {
        $role = self::role() ?: 'user';
        $dest = ($role === 'admin') ? '/admin' : '/dashboard';
        header('Location: ' . $dest);
        exit;
    }

    /** 
     * Hanya tamu yang boleh (login/register/forgot/reset) 
     */
    public static function guestOnly(): void
    {
        if (self::check()) {
            self::redirectByRole();
        }
    }

    /** 
     * Harus login 
     */
    public static function authOnly(): void
    {
        if (!self::check()) {
            header('Location: /login');
            exit;
        }
    }

    /** 
     * Role-only (admin-only atau user-only) 
     */
    public static function roleOnly(string $role): void
    {
        self::authOnly();
        if (self::role() !== $role) {
            self::redirectByRole();
        }
    }

    /** 
     * Alias: khusus halaman admin 
     */
    public static function adminOnly(): void
    {
        self::roleOnly('admin');
    }

    /** 
     * Alias: khusus halaman user 
     */
    public static function userOnly(): void
    {
        self::roleOnly('user');

        // Tambahan: cek apakah user aktif
        if (!self::isActive()) {
            Session::put('error', 'Akun Anda sedang dinonaktifkan. Hubungi admin untuk informasi lebih lanjut.');
            Session::flush(); // Hapus session
            header('Location: /login');
            exit;
        }
    }

    /** 
     * Hanya user aktif yang boleh akses (alternative method)
     */
    public static function activeUserOnly(): void
    {
        self::userOnly();

        if (!self::isActive()) {
            Session::put('error', 'Akun Anda sedang dinonaktifkan. Hubungi admin untuk informasi lebih lanjut.');
            Session::flush();
            header('Location: /login');
            exit;
        }
    }

    public static function any()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
    }
}
