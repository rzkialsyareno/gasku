<?php

namespace App\Controllers;

use App\Helpers\View;
use App\Helpers\Url;
use App\Services\DB;
use App\Services\Mailer;
use App\Services\Session;
use App\Middleware\Guard;
use PDO;

class AdminController
{
    /** 
     * Halaman utama admin (dashboard) 
     */
    public function index()
    {
        Guard::adminOnly();

        $pdo = DB::conn();

        // Total Pangkalan = user approved
        $totalPangkalan = (int)($pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user' AND status = 'approved'")->fetchColumn() ?: 0);

        // Total Pengajuan = user pending
        $totalPengajuan = (int)($pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user' AND status = 'pending'")->fetchColumn() ?: 0);

        // Get all pending users (client-side pagination)
        $stmt = $pdo->prepare("
            SELECT id, nip, email, username, created_at, doc_path
            FROM users
            WHERE role = 'user' AND status = 'pending'
            ORDER BY created_at DESC
        ");
        $stmt->execute();
        $pending = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        return View::render('admin/dashboard_admin.php', [
            'title' => 'Dashboard Admin',
            'totalPangkalan' => $totalPangkalan,
            'totalPengajuan' => $totalPengajuan,
            'pending' => $pending,
        ], 'layouts/main.php');
    }

    /** 
     * Approve pengajuan 
     */
    public function approve()
    {
        Guard::adminOnly();

        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo = DB::conn();

            // Ambil data user
            $stmt = $pdo->prepare("SELECT email, username FROM users WHERE id = ? AND role = 'user' AND status = 'pending'");
            $stmt->execute([$id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Update status
                $stmt = $pdo->prepare("UPDATE users SET status = 'approved' WHERE id = ?");
                $stmt->execute([$id]);

                // Kirim email
                try {
                    $mailer = new Mailer();
                    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
                    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
                    $loginUrl = $protocol . '://' . $host . '/login';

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
                                            <td style='background: linear-gradient(135deg, #10b981 0%, #059669 100%); padding: 40px 30px; text-align: center;'>
                                                <div style='width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);'>
                                                    <svg width='48' height='48' viewBox='0 0 24 24' fill='none' stroke='#ffffff' stroke-width='2.5'>
                                                        <path d='M22 11.08V12a10 10 0 1 1-5.93-9.14'/>
                                                        <polyline points='22 4 12 14.01 9 11.01'/>
                                                    </svg>
                                                </div>
                                                <h1 style='color: #ffffff; margin: 0; font-size: 28px; font-weight: 600; letter-spacing: -0.5px;'>Pendaftaran Disetujui</h1>
                                            </td>
                                        </tr>
                                        <!-- Content -->
                                        <tr>
                                            <td style='padding: 40px 30px;'>
                                                <p style='color: #e2e8f0; font-size: 16px; line-height: 1.6; margin: 0 0 12px 0;'>Halo <strong style='color: #ffffff;'>{$user['username']}</strong>,</p>
                                                <p style='color: #94a3b8; font-size: 15px; line-height: 1.7; margin: 0 0 24px 0;'>Selamat! Akun Anda telah <strong style='color: #10b981;'>disetujui</strong> oleh admin Gasku. Anda sekarang dapat mengakses semua fitur sistem manajemen gas kami.</p>

                                                <div style='background: rgba(16, 185, 129, 0.1); border-left: 4px solid #10b981; padding: 16px 20px; border-radius: 8px; margin: 24px 0;'>
                                                    <p style='color: #10b981; margin: 0; font-size: 14px; font-weight: 500;'>✓ Akun Aktif</p>
                                                    <p style='color: #94a3b8; margin: 8px 0 0 0; font-size: 13px;'>Silakan login menggunakan kredensial yang telah Anda daftarkan.</p>
                                                </div>

                                                <table width='100%' cellpadding='0' cellspacing='0' style='margin: 32px 0;'>
                                                    <tr>
                                                        <td align='center'>
                                                            <a href='{$loginUrl}' style='display: inline-block; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: #ffffff; padding: 14px 32px; text-decoration: none; border-radius: 10px; font-weight: 600; font-size: 15px; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4); transition: all 0.3s;'>
                                                                Login Sekarang →
                                                            </a>
                                                        </td>
                                                    </tr>
                                                </table>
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

                    $emailSent = $mailer->send($user['email'], 'Pendaftaran Disetujui - Gasku', $emailBody);

                    if ($emailSent) {
                        Session::put('success', "Pendaftaran {$user['username']} telah disetujui dan email notifikasi berhasil dikirim.");
                    } else {
                        Session::put('success', "Pendaftaran {$user['username']} disetujui, tapi email notifikasi gagal dikirim.");
                    }
                } catch (\Exception $e) {
                    Session::put('success', "Pendaftaran {$user['username']} disetujui, tapi email notifikasi gagal dikirim.");
                }
            } else {
                Session::put('error', 'User tidak ditemukan atau sudah diproses.');
            }
        }
        header('Location: /admin');
        exit;
    }

    /** 
     * Reject pengajuan 
     */
    public function reject()
    {
        Guard::adminOnly();

        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo = DB::conn();

            // Ambil data user
            $stmt = $pdo->prepare("SELECT email, username FROM users WHERE id = ? AND role = 'user' AND status = 'pending'");
            $stmt->execute([$id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Update status
                $stmt = $pdo->prepare("UPDATE users SET status = 'rejected' WHERE id = ?");
                $stmt->execute([$id]);

                // Kirim email
                try {
                    $mailer = new Mailer();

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
                                            <td style='background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); padding: 40px 30px; text-align: center;'>
                                                <div style='width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);'>
                                                    <svg width='48' height='48' viewBox='0 0 24 24' fill='none' stroke='#ffffff' stroke-width='2.5'>
                                                        <circle cx='12' cy='12' r='10'/>
                                                        <line x1='15' y1='9' x2='9' y2='15'/>
                                                        <line x1='9' y1='9' x2='15' y2='15'/>
                                                    </svg>
                                                </div>
                                                <h1 style='color: #ffffff; margin: 0; font-size: 28px; font-weight: 600; letter-spacing: -0.5px;'>Pendaftaran Ditolak</h1>
                                            </td>
                                        </tr>
                                        <!-- Content -->
                                        <tr>
                                            <td style='padding: 40px 30px;'>
                                                <p style='color: #e2e8f0; font-size: 16px; line-height: 1.6; margin: 0 0 12px 0;'>Halo <strong style='color: #ffffff;'>{$user['username']}</strong>,</p>
                                                <p style='color: #94a3b8; font-size: 15px; line-height: 1.7; margin: 0 0 24px 0;'>Mohon maaf, pendaftaran Anda untuk pangkalan gas <strong style='color: #ef4444;'>ditolak</strong> oleh admin.</p>

                                                <div style='background: rgba(239, 68, 68, 0.1); border-left: 4px solid #ef4444; padding: 16px 20px; border-radius: 8px; margin: 24px 0;'>
                                                    <p style='color: #ef4444; margin: 0 0 12px 0; font-size: 14px; font-weight: 500;'>Kemungkinan Alasan Penolakan:</p>
                                                    <ul style='color: #94a3b8; margin: 0; padding-left: 20px; font-size: 13px; line-height: 1.8;'>
                                                        <li>Data yang diberikan tidak lengkap</li>
                                                        <li>Dokumen lampiran tidak valid</li>
                                                        <li>NIP tidak terdaftar di sistem</li>
                                                    </ul>
                                                </div>

                                                <p style='color: #94a3b8; font-size: 14px; line-height: 1.7; margin: 24px 0 0 0;'>Silakan hubungi admin untuk informasi lebih lanjut atau daftar ulang dengan data yang benar.</p>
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

                    $emailSent = $mailer->send($user['email'], 'Pendaftaran Ditolak - Gasku', $emailBody);

                    if ($emailSent) {
                        Session::put('success', "Pendaftaran {$user['username']} telah ditolak dan email notifikasi berhasil dikirim.");
                    } else {
                        Session::put('success', "Pendaftaran {$user['username']} ditolak, tapi email notifikasi gagal dikirim.");
                    }
                } catch (\Exception $e) {
                    Session::put('success', "Pendaftaran {$user['username']} ditolak, tapi email notifikasi gagal dikirim.");
                }
            } else {
                Session::put('error', 'User tidak ditemukan atau sudah diproses.');
            }
        }
        header('Location: /admin');
        exit;
    }

    public function pangkalan()
    {
        Guard::adminOnly();

        $pdo = DB::conn();

        // Count totals
        $totalPangkalan = (int)($pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user' AND status = 'approved'")->fetchColumn() ?: 0);
        $totalAktif = (int)($pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user' AND status = 'approved' AND is_active = 1")->fetchColumn() ?: 0);
        $totalNonaktif = (int)($pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user' AND status = 'approved' AND is_active = 0")->fetchColumn() ?: 0);

        // Get all data (client-side pagination & filter)
        $stmt = $pdo->prepare("
        SELECT
            u.id,
            u.nip,
            u.email,
            u.username,
            u.last_login,
            u.created_at,
            u.is_active,
            u.doc_path,
            COUNT(a.id) as total_anggota
        FROM users u
        LEFT JOIN anggota a ON u.id = a.user_id
        WHERE role = 'user' AND status = 'approved'
        GROUP BY u.id
        ORDER BY u.created_at DESC
    ");
        $stmt->execute();
        $pangkalan = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        return View::render('admin/kelola_pangkalan.php', [
            'title' => 'Kelola Pangkalan',
            'totalPangkalan' => $totalPangkalan,
            'totalAktif' => $totalAktif,
            'totalNonaktif' => $totalNonaktif,
            'pangkalan' => $pangkalan,
        ], 'layouts/main.php');
    }

    /** 
     * Aktifkan Pangkalan 
     */
    public function activatePangkalan()
    {
        Guard::adminOnly();

        $id = (int)($_POST['pangkalan_id'] ?? 0);
        if ($id > 0) {
            $pdo = DB::conn();

            // Get user data
            $stmt = $pdo->prepare("SELECT username, email FROM users WHERE id = ? AND role = 'user' AND status = 'approved'");
            $stmt->execute([$id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Update status
                $stmt = $pdo->prepare("UPDATE users SET is_active = 1 WHERE id = ?");
                $stmt->execute([$id]);

                // Optional: Send email notification
                try {
                    $mailer = new Mailer();
                    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
                    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
                    $loginUrl = $protocol . '://' . $host . '/login';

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
                                            <td style='background: linear-gradient(135deg, #10b981 0%, #059669 100%); padding: 40px 30px; text-align: center;'>
                                                <div style='width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);'>
                                                    <svg width='48' height='48' viewBox='0 0 24 24' fill='none' stroke='#ffffff' stroke-width='2.5'>
                                                        <path d='M8 11V7a4 4 0 0 1 8 0v4M5 11h14a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2z'/>
                                                        <path d='M12 17v-2'/>
                                                    </svg>
                                                </div>
                                                <h1 style='color: #ffffff; margin: 0; font-size: 28px; font-weight: 600; letter-spacing: -0.5px;'>Akun Diaktifkan</h1>
                                            </td>
                                        </tr>
                                        <!-- Content -->
                                        <tr>
                                            <td style='padding: 40px 30px;'>
                                                <p style='color: #e2e8f0; font-size: 16px; line-height: 1.6; margin: 0 0 12px 0;'>Halo <strong style='color: #ffffff;'>{$user['username']}</strong>,</p>
                                                <p style='color: #94a3b8; font-size: 15px; line-height: 1.7; margin: 0 0 24px 0;'>Akun pangkalan Anda telah <strong style='color: #10b981;'>diaktifkan kembali</strong> oleh admin.</p>

                                                <div style='background: rgba(16, 185, 129, 0.1); border-left: 4px solid #10b981; padding: 16px 20px; border-radius: 8px; margin: 24px 0;'>
                                                    <p style='color: #10b981; margin: 0; font-size: 14px; font-weight: 500;'>✓ Akses Dipulihkan</p>
                                                    <p style='color: #94a3b8; margin: 8px 0 0 0; font-size: 13px;'>Anda sekarang dapat melakukan transaksi dan mengakses semua fitur sistem.</p>
                                                </div>

                                                <table width='100%' cellpadding='0' cellspacing='0' style='margin: 32px 0;'>
                                                    <tr>
                                                        <td align='center'>
                                                            <a href='{$loginUrl}' style='display: inline-block; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: #ffffff; padding: 14px 32px; text-decoration: none; border-radius: 10px; font-weight: 600; font-size: 15px; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4); transition: all 0.3s;'>
                                                                Login Sekarang →
                                                            </a>
                                                        </td>
                                                    </tr>
                                                </table>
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

                    $mailer->send($user['email'], 'Akun Diaktifkan - Gasku', $emailBody);
                } catch (\Exception $e) {
                    // Silent fail for email
                }

                Session::put('success', "Pangkalan {$user['username']} berhasil diaktifkan.");
            } else {
                Session::put('error', 'Pangkalan tidak ditemukan.');
            }
        }

        header('Location: /admin/pangkalan' . (isset($_GET['status']) ? '?status=' . $_GET['status'] : ''));
        exit;
    }

    /** 
     * Nonaktifkan Pangkalan 
     */
    public function deactivatePangkalan()
    {
        Guard::adminOnly();

        $id = (int)($_POST['pangkalan_id'] ?? 0);
        if ($id > 0) {
            $pdo = DB::conn();

            // Get user data
            $stmt = $pdo->prepare("SELECT username, email FROM users WHERE id = ? AND role = 'user' AND status = 'approved'");
            $stmt->execute([$id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Update status
                $stmt = $pdo->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
                $stmt->execute([$id]);

                // Optional: Send email notification
                try {
                    $mailer = new Mailer();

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
                                            <td style='background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); padding: 40px 30px; text-align: center;'>
                                                <div style='width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);'>
                                                    <svg width='48' height='48' viewBox='0 0 24 24' fill='none' stroke='#ffffff' stroke-width='2.5'>
                                                        <path d='M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z'/>
                                                        <line x1='12' y1='9' x2='12' y2='13'/>
                                                        <line x1='12' y1='17' x2='12.01' y2='17'/>
                                                    </svg>
                                                </div>
                                                <h1 style='color: #ffffff; margin: 0; font-size: 28px; font-weight: 600; letter-spacing: -0.5px;'>Akun Dinonaktifkan</h1>
                                            </td>
                                        </tr>
                                        <!-- Content -->
                                        <tr>
                                            <td style='padding: 40px 30px;'>
                                                <p style='color: #e2e8f0; font-size: 16px; line-height: 1.6; margin: 0 0 12px 0;'>Halo <strong style='color: #ffffff;'>{$user['username']}</strong>,</p>
                                                <p style='color: #94a3b8; font-size: 15px; line-height: 1.7; margin: 0 0 24px 0;'>Akun pangkalan Anda telah <strong style='color: #f59e0b;'>dinonaktifkan sementara</strong> oleh admin.</p>

                                                <div style='background: rgba(245, 158, 11, 0.1); border-left: 4px solid #f59e0b; padding: 16px 20px; border-radius: 8px; margin: 24px 0;'>
                                                    <p style='color: #f59e0b; margin: 0; font-size: 14px; font-weight: 500;'>⚠ Akses Ditangguhkan</p>
                                                    <p style='color: #94a3b8; margin: 8px 0 0 0; font-size: 13px;'>Anda tidak dapat melakukan transaksi hingga akun diaktifkan kembali.</p>
                                                </div>

                                                <p style='color: #94a3b8; font-size: 14px; line-height: 1.7; margin: 24px 0 0 0;'>Jika Anda memiliki pertanyaan, silakan hubungi administrator sistem.</p>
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

                    $mailer->send($user['email'], 'Akun Dinonaktifkan - Gasku', $emailBody);
                } catch (\Exception $e) {
                    // Silent fail for email
                }

                Session::put('success', "Pangkalan {$user['username']} berhasil dinonaktifkan.");
            } else {
                Session::put('error', 'Pangkalan tidak ditemukan.');
            }
        }

        header('Location: /admin/pangkalan' . (isset($_GET['status']) ? '?status=' . $_GET['status'] : ''));
        exit;
    }
}
