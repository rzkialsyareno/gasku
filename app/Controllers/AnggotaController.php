<?php

namespace App\Controllers;

use App\Helpers\View;
use App\Services\Session;
use App\Services\DB;
use App\Middleware\Guard;
use PDO;

class AnggotaController
{
    /**
     * Halaman kelola anggota (READ)
     */
    public function index()
    {
        // ⛔ Hanya user (bukan admin)
        Guard::userOnly();

        $user = Session::get('user');
        $userId = $user['id'];

        // Ambil data anggota dari database berdasarkan user_id
        $pdo = DB::conn();
        $stmt = $pdo->prepare('
      SELECT id, nama, nik, kk, rt, alamat, wa, keterangan, created_at
      FROM anggota
      WHERE user_id = ?
      ORDER BY created_at DESC
    ');
        $stmt->execute([$userId]);
        $anggota = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return View::render('user/kelola_anggota.php', [
            'title' => 'Kelola Data Anggota',
            'anggota' => $anggota,
        ], 'layouts/main.php');
    }

    /**
     * Tambah anggota baru (CREATE)
     */
    public function store()
    {
        Guard::userOnly();

        // Validasi input
        $errors = [];
        $nama = trim($_POST['nama'] ?? '');
        $nik = trim($_POST['nik'] ?? '');
        $kk = trim($_POST['kk'] ?? '');
        $rt = trim($_POST['rt'] ?? '');
        $wa = trim($_POST['wa'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');

        // Validasi required
        if (empty($nama)) $errors[] = 'Nama lengkap harus diisi.';
        if (empty($nik)) $errors[] = 'NIK harus diisi.';
        if (empty($kk)) $errors[] = 'No KK harus diisi.';
        if (empty($rt)) $errors[] = 'RT harus diisi.';
        if (empty($wa)) $errors[] = 'No WhatsApp harus diisi.';
        if (empty($alamat)) $errors[] = 'Alamat harus diisi.';
        if (empty($keterangan)) $errors[] = 'Keterangan harus diisi.';

        // Validasi format NIK (16 digit angka)
        if (!empty($nik) && !preg_match('/^\d{16}$/', $nik)) {
            $errors[] = 'NIK harus 16 digit angka.';
        }

        // Validasi format KK (16 digit angka)
        if (!empty($kk) && !preg_match('/^\d{16}$/', $kk)) {
            $errors[] = 'No KK harus 16 digit angka.';
        }

        // Validasi format RT (maksimal 3 digit)
        if (!empty($rt) && !preg_match('/^\d{1,3}$/', $rt)) {
            $errors[] = 'RT harus berupa angka maksimal 3 digit.';
        }

        // Validasi format WhatsApp (08xxx minimal 10 digit)
        if (!empty($wa) && !preg_match('/^08\d{8,13}$/', $wa)) {
            $errors[] = 'No WhatsApp harus diawali 08 dan minimal 10 digit.';
        }

        // Validasi keterangan (hanya Rumah Tangga atau Bisnis)
        if (!empty($keterangan) && !in_array($keterangan, ['Rumah Tangga', 'Bisnis'])) {
            $errors[] = 'Keterangan hanya boleh Rumah Tangga atau Bisnis.';
        }

        // Jika ada error, return JSON error
        if (!empty($errors)) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => implode(' ', $errors),
            ]);
            exit;
        }

        // Cek duplikasi NIK atau KK untuk user ini
        $user = Session::get('user');
        $userId = $user['id'];
        $pdo = DB::conn();

        $stmt = $pdo->prepare('
      SELECT id FROM anggota 
      WHERE user_id = ? AND (nik = ? OR kk = ?)
      LIMIT 1
    ');
        $stmt->execute([$userId, $nik, $kk]);
        if ($stmt->fetch()) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'NIK atau No KK sudah terdaftar.',
            ]);
            exit;
        }

        // Simpan ke database
        $stmt = $pdo->prepare('
      INSERT INTO anggota (user_id, nama, nik, kk, rt, alamat, wa, keterangan, created_at)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ');
        $stmt->execute([$userId, $nama, $nik, $kk, $rt, $alamat, $wa, $keterangan]);

        // Return JSON success
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Data anggota berhasil ditambahkan.',
        ]);
        exit;
    }

    /**
     * Get data anggota by ID (untuk edit form)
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

        // Ambil data anggota, pastikan milik user yang login
        $stmt = $pdo->prepare('
      SELECT id, nama, nik, kk, rt, alamat, wa, keterangan
      FROM anggota
      WHERE id = ? AND user_id = ?
      LIMIT 1
    ');
        $stmt->execute([$id, $userId]);
        $anggota = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$anggota) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Data anggota tidak ditemukan.',
            ]);
            exit;
        }

        // Return JSON data
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $anggota,
        ]);
        exit;
    }

    /**
     * Update data anggota (UPDATE)
     */
    public function update()
    {
        Guard::userOnly();

        // Validasi input
        $errors = [];
        $id = (int)($_POST['id'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $nik = trim($_POST['nik'] ?? '');
        $kk = trim($_POST['kk'] ?? '');
        $rt = trim($_POST['rt'] ?? '');
        $wa = trim($_POST['wa'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');

        if ($id <= 0) $errors[] = 'ID tidak valid.';

        // Validasi required
        if (empty($nama)) $errors[] = 'Nama lengkap harus diisi.';
        if (empty($nik)) $errors[] = 'NIK harus diisi.';
        if (empty($kk)) $errors[] = 'No KK harus diisi.';
        if (empty($rt)) $errors[] = 'RT harus diisi.';
        if (empty($wa)) $errors[] = 'No WhatsApp harus diisi.';
        if (empty($alamat)) $errors[] = 'Alamat harus diisi.';
        if (empty($keterangan)) $errors[] = 'Keterangan harus diisi.';

        // Validasi format NIK
        if (!empty($nik) && !preg_match('/^\d{16}$/', $nik)) {
            $errors[] = 'NIK harus 16 digit angka.';
        }

        // Validasi format KK
        if (!empty($kk) && !preg_match('/^\d{16}$/', $kk)) {
            $errors[] = 'No KK harus 16 digit angka.';
        }

        // Validasi format RT
        if (!empty($rt) && !preg_match('/^\d{1,3}$/', $rt)) {
            $errors[] = 'RT harus berupa angka maksimal 3 digit.';
        }

        // Validasi format WhatsApp
        if (!empty($wa) && !preg_match('/^08\d{8,13}$/', $wa)) {
            $errors[] = 'No WhatsApp harus diawali 08 dan minimal 10 digit.';
        }

        // Validasi keterangan (hanya Rumah Tangga atau Bisnis)
        if (!empty($keterangan) && !in_array($keterangan, ['Rumah Tangga', 'Bisnis'])) {
            $errors[] = 'Keterangan hanya boleh Rumah Tangga atau Bisnis.';
        }

        // Jika ada error
        if (!empty($errors)) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => implode(' ', $errors),
            ]);
            exit;
        }

        // Cek apakah anggota ada dan milik user yang login
        $user = Session::get('user');
        $userId = $user['id'];
        $pdo = DB::conn();

        $stmt = $pdo->prepare('SELECT id FROM anggota WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$id, $userId]);
        if (!$stmt->fetch()) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Data anggota tidak ditemukan.',
            ]);
            exit;
        }

        // Cek duplikasi NIK atau KK (kecuali milik anggota yang sedang diedit)
        $stmt = $pdo->prepare('
      SELECT id FROM anggota 
      WHERE user_id = ? AND (nik = ? OR kk = ?) AND id != ?
      LIMIT 1
    ');
        $stmt->execute([$userId, $nik, $kk, $id]);
        if ($stmt->fetch()) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'NIK atau No KK sudah terdaftar pada anggota lain.',
            ]);
            exit;
        }

        // Update data
        $stmt = $pdo->prepare('
      UPDATE anggota
      SET nama = ?, nik = ?, kk = ?, rt = ?, alamat = ?, wa = ?, keterangan = ?
      WHERE id = ? AND user_id = ?
    ');
        $stmt->execute([$nama, $nik, $kk, $rt, $alamat, $wa, $keterangan, $id, $userId]);

        // Return JSON success
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Data anggota berhasil diperbarui.',
        ]);
        exit;
    }

    /**
     * Hapus data anggota (DELETE)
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

        // Cek apakah anggota ada dan milik user yang login
        $stmt = $pdo->prepare('SELECT id FROM anggota WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$id, $userId]);
        if (!$stmt->fetch()) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Data anggota tidak ditemukan.',
            ]);
            exit;
        }

        // Hapus data
        $stmt = $pdo->prepare('DELETE FROM anggota WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);

        // Return JSON success
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Data anggota berhasil dihapus.',
        ]);
        exit;
    }
}
