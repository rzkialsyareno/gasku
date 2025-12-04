<?php

namespace App\Controllers;

use App\Helpers\View;
use App\Services\Session;
use App\Services\DB;
use App\Middleware\Guard;
use PDO;

class RiwayatController
{
    /**
     * Halaman kelola riwayat pembelian (READ)
     */
    public function index()
    {
        // ⛔ Hanya user (bukan admin)
        Guard::userOnly();

        $user = Session::get('user');
        $userId = $user['id'];

        // Set timezone WIB
        date_default_timezone_set('Asia/Jakarta');

        // Ambil data riwayat pembelian dari database berdasarkan user_id
        $pdo = DB::conn();
        $stmt = $pdo->prepare('
            SELECT 
                rp.id,
                rp.tanggal,
                rp.jumlah,
                rp.keterangan,
                a.nik,
                a.nama,
                a.keterangan as anggota_keterangan
            FROM riwayat_pembelian rp
            LEFT JOIN anggota a ON rp.anggota_id = a.id
            WHERE rp.user_id = ?
            ORDER BY rp.tanggal DESC, rp.id DESC
        ');
        $stmt->execute([$userId]);
        $riwayat = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Ambil data anggota untuk dropdown
        $stmt = $pdo->prepare('
            SELECT id, nama, nik, keterangan
            FROM anggota
            WHERE user_id = ?
            ORDER BY nama ASC
        ');
        $stmt->execute([$userId]);
        $anggotaList = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return View::render('user/riwayat_pembelian.php', [
            'title' => 'Riwayat Pembelian',
            'riwayat' => $riwayat,
            'anggotaList' => $anggotaList,
        ], 'layouts/main.php');
    }

    /**
     * Tambah riwayat pembelian baru (CREATE)
     */
    public function store()
    {
        Guard::userOnly();

        $user = Session::get('user');
        $userId = $user['id'];

        // Set timezone WIB
        date_default_timezone_set('Asia/Jakarta');

        // Validasi input
        $errors = [];
        $anggotaId = (int)($_POST['anggota_id'] ?? 0);
        $jumlah = (int)($_POST['jumlah'] ?? 0);
        $keterangan = trim($_POST['keterangan'] ?? 'Tabung gas 3kg');

        // Handle datetime-local input
        $tanggalInput = trim($_POST['tanggal'] ?? '');
        if ($tanggalInput) {
            // Convert dari format datetime-local (YYYY-MM-DDTHH:mm) ke MySQL datetime
            $tanggal = str_replace('T', ' ', $tanggalInput) . ':00';
        } else {
            $tanggal = date('Y-m-d H:i:s');
        }

        // Validasi required
        if ($anggotaId <= 0) $errors[] = 'Pilih anggota terlebih dahulu.';
        if ($jumlah <= 0) $errors[] = 'Jumlah tabung harus lebih dari 0.';

        // Jika ada error, return JSON error
        if (!empty($errors)) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => implode(' ', $errors),
            ]);
            exit;
        }

        // Cek apakah anggota milik user ini
        $pdo = DB::conn();
        $stmt = $pdo->prepare('SELECT id, keterangan FROM anggota WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$anggotaId, $userId]);
        $anggota = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$anggota) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Anggota tidak ditemukan.',
            ]);
            exit;
        }

        // Validasi jumlah berdasarkan keterangan
        $maxJumlah = ($anggota['keterangan'] === 'Bisnis') ? 2 : 1;
        if ($jumlah > $maxJumlah) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => "Anggota {$anggota['keterangan']} maksimal {$maxJumlah} tabung.",
            ]);
            exit;
        }

        // Simpan ke database
        $stmt = $pdo->prepare('
            INSERT INTO riwayat_pembelian (user_id, anggota_id, jumlah, keterangan, tanggal)
            VALUES (?, ?, ?, ?, ?)
        ');
        $stmt->execute([$userId, $anggotaId, $jumlah, $keterangan, $tanggal]);

        // Return JSON success
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Riwayat pembelian berhasil ditambahkan.',
        ]);
        exit;
    }

    /**
     * Get data riwayat by ID (untuk edit form)
     */
    public function show()
    {
        Guard::userOnly();

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'ID tidak valid.',
            ]);
            exit;
        }

        $user = Session::get('user');
        $userId = $user['id'];
        $pdo = DB::conn();

        // Ambil data riwayat, pastikan milik user yang login
        $stmt = $pdo->prepare('
            SELECT 
                rp.id,
                rp.anggota_id,
                rp.tanggal,
                rp.jumlah,
                rp.keterangan,
                a.nama as anggota_nama,
                a.nik as anggota_nik
            FROM riwayat_pembelian rp
            LEFT JOIN anggota a ON rp.anggota_id = a.id
            WHERE rp.id = ? AND rp.user_id = ?
            LIMIT 1
        ');
        $stmt->execute([$id, $userId]);
        $riwayat = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$riwayat) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Data riwayat tidak ditemukan.',
            ]);
            exit;
        }

        // Format tanggal untuk datetime-local input (YYYY-MM-DDTHH:mm)
        $riwayat['tanggal_formatted'] = date('Y-m-d\TH:i', strtotime($riwayat['tanggal']));

        // Return JSON data
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $riwayat,
        ]);
        exit;
    }

    /**
     * Update data riwayat (UPDATE)
     */
    public function update()
    {
        Guard::userOnly();

        $user = Session::get('user');
        $userId = $user['id'];

        // Set timezone WIB
        date_default_timezone_set('Asia/Jakarta');

        // Validasi input
        $errors = [];
        $id = (int)($_POST['id'] ?? 0);
        $anggotaId = (int)($_POST['anggota_id'] ?? 0);
        $jumlah = (int)($_POST['jumlah'] ?? 0);
        $keterangan = trim($_POST['keterangan'] ?? 'Tabung gas 3kg');

        // Handle datetime-local input
        $tanggalInput = trim($_POST['tanggal'] ?? '');
        if ($tanggalInput) {
            $tanggal = str_replace('T', ' ', $tanggalInput) . ':00';
        } else {
            $tanggal = date('Y-m-d H:i:s');
        }

        if ($id <= 0) $errors[] = 'ID tidak valid.';
        if ($anggotaId <= 0) $errors[] = 'Pilih anggota terlebih dahulu.';
        if ($jumlah <= 0) $errors[] = 'Jumlah tabung harus lebih dari 0.';

        // Jika ada error
        if (!empty($errors)) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => implode(' ', $errors),
            ]);
            exit;
        }

        // Cek apakah riwayat ada dan milik user yang login
        $pdo = DB::conn();
        $stmt = $pdo->prepare('SELECT id FROM riwayat_pembelian WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$id, $userId]);
        if (!$stmt->fetch()) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Data riwayat tidak ditemukan.',
            ]);
            exit;
        }

        // Cek anggota
        $stmt = $pdo->prepare('SELECT id, keterangan FROM anggota WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$anggotaId, $userId]);
        $anggota = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$anggota) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Anggota tidak ditemukan.',
            ]);
            exit;
        }

        // Validasi jumlah berdasarkan keterangan
        $maxJumlah = ($anggota['keterangan'] === 'Bisnis') ? 2 : 1;
        if ($jumlah > $maxJumlah) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => "Anggota {$anggota['keterangan']} maksimal {$maxJumlah} tabung.",
            ]);
            exit;
        }

        // Update data
        $stmt = $pdo->prepare('
            UPDATE riwayat_pembelian
            SET anggota_id = ?, jumlah = ?, keterangan = ?, tanggal = ?
            WHERE id = ? AND user_id = ?
        ');
        $stmt->execute([$anggotaId, $jumlah, $keterangan, $tanggal, $id, $userId]);

        // Return JSON success
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Data riwayat berhasil diperbarui.',
        ]);
        exit;
    }

    /**
     * Hapus data riwayat (DELETE)
     */
    public function destroy()
    {
        Guard::userOnly();

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'ID tidak valid.',
            ]);
            exit;
        }

        $user = Session::get('user');
        $userId = $user['id'];
        $pdo = DB::conn();

        // Cek apakah riwayat ada dan milik user yang login
        $stmt = $pdo->prepare('SELECT id FROM riwayat_pembelian WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$id, $userId]);
        if (!$stmt->fetch()) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Data riwayat tidak ditemukan.',
            ]);
            exit;
        }

        // Hapus data
        $stmt = $pdo->prepare('DELETE FROM riwayat_pembelian WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);

        // Return JSON success
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Data riwayat berhasil dihapus.',
        ]);
        exit;
    }
}
