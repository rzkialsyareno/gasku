<?php

namespace App\Controllers;

use App\Helpers\View;
use App\Services\Session;
use App\Services\DB;
use App\Middleware\Guard;
use PDO;

class ProfileController
{
    /**
     * Halaman Edit Profile - Untuk Admin dan User
     */
    public function index()
    {
        Guard::authOnly(); // Bisa diakses admin dan user

        $user   = Session::get('user');
        $userId = $user['id'] ?? null;

        if (!$userId) {
            header('Location: /login');
            exit;
        }

        $pdo = DB::conn();

        // Ambil data user dari database
        $stmt = $pdo->prepare('
            SELECT id, nip, email, username, role, created_at, last_login
            FROM users
            WHERE id = ?
            LIMIT 1
        ');
        $stmt->execute([$userId]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);

        return View::render('shared/edit_profile.php', [
            'title' => 'Edit Profile',
            'user'  => $userData,
        ], 'layouts/main.php');
    }

    /**
     * Ubah Password - Untuk Admin dan User
     */
    public function updatePassword()
    {
        Guard::any();

        header('Content-Type: application/json');

        $old  = trim($_POST['old_password'] ?? '');
        $new  = trim($_POST['new_password'] ?? '');
        $conf = trim($_POST['confirm_password'] ?? '');

        // Validasi input
        $errors = [];
        if (empty($old))  $errors[] = 'Password lama harus diisi.';
        if (empty($new))  $errors[] = 'Password baru harus diisi.';
        if (empty($conf)) $errors[] = 'Konfirmasi password harus diisi.';
        if ($new !== $conf) $errors[] = 'Konfirmasi password tidak cocok.';
        if (strlen($new) < 8) $errors[] = 'Password baru minimal 8 karakter.';

        // Jika ada error, kirim respon JSON gagal
        if (!empty($errors)) {
            echo json_encode([
                'success' => false,
                'message' => implode(' ', $errors),
            ]);
            exit;
        }

        // Ambil user dari session
        $sess   = Session::get('user');
        $userId = $sess['id'] ?? null;
        if (!$userId) {
            echo json_encode([
                'success' => false,
                'message' => 'Sesi pengguna tidak valid.',
            ]);
            exit;
        }

        // Cek password lama di database
        $pdo = DB::conn();
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($old, $user['password'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Password lama salah.',
            ]);
            exit;
        }

        // Update password baru
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
        $update->execute([$hash, $userId]);

        // Respon sukses JSON
        echo json_encode([
            'success' => true,
            'message' => 'Password berhasil diperbarui.',
        ]);
        exit;
    }
}
