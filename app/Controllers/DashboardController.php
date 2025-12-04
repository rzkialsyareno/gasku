<?php

namespace App\Controllers;

use App\Helpers\View;
use App\Services\Session;
use App\Services\DB;
use App\Middleware\Guard;
use PDO;

class DashboardController
{
  /** Halaman dashboard user */
  public function index()
  {
    // ⛔ Hanya user
    Guard::userOnly();

    $user = Session::get('user');
    $userId = $user['id'];
    $pdo = DB::conn();

    // Set timezone WIB
    date_default_timezone_set('Asia/Jakarta');

    // ===== STATISTIK =====

    // 1. Total Anggota
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM anggota WHERE user_id = ?');
    $stmt->execute([$userId]);
    $totalAnggota = (int)$stmt->fetchColumn();

    // 2. Total Pembelian Bulan Ini
    $stmt = $pdo->prepare('
      SELECT COUNT(*) 
      FROM riwayat_pembelian 
      WHERE user_id = ? 
      AND MONTH(tanggal) = MONTH(CURRENT_DATE()) 
      AND YEAR(tanggal) = YEAR(CURRENT_DATE())
    ');
    $stmt->execute([$userId]);
    $totalPembelianBulanIni = (int)$stmt->fetchColumn();

    // 3. Transaksi Terakhir (7 hari terakhir)
    $stmt = $pdo->prepare('
      SELECT COUNT(*) 
      FROM riwayat_pembelian 
      WHERE user_id = ? 
      AND tanggal >= DATE_SUB(CURRENT_DATE(), INTERVAL 7 DAY)
    ');
    $stmt->execute([$userId]);
    $transaksiTerakhir = (int)$stmt->fetchColumn();

    // ===== DATA ANGGOTA (Semua untuk dropdown) =====
    $stmt = $pdo->prepare('
      SELECT id, nama, nik, rt, keterangan
      FROM anggota
      WHERE user_id = ?
      ORDER BY nama ASC
    ');
    $stmt->execute([$userId]);
    $anggotaList = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // ===== DATA ANGGOTA (10 Terbaru untuk tabel) =====
    $stmt = $pdo->prepare('
      SELECT nama, nik, kk, rt, alamat, wa, keterangan, created_at
      FROM anggota
      WHERE user_id = ?
      ORDER BY created_at DESC
      LIMIT 10
    ');
    $stmt->execute([$userId]);
    $anggota = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // ===== DATA PEMBELIAN (10 Terbaru) =====
    $stmt = $pdo->prepare('
      SELECT 
        rp.tanggal,
        a.nik,
        a.nama,
        rp.jumlah,
        rp.keterangan
      FROM riwayat_pembelian rp
      LEFT JOIN anggota a ON rp.anggota_id = a.id
      WHERE rp.user_id = ?
      ORDER BY rp.tanggal DESC, rp.id DESC
      LIMIT 10
    ');
    $stmt->execute([$userId]);
    $pembelian = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Render dengan layout
    return View::render('user/dashboard.php', [
      'title' => 'Dashboard',
      'user'  => $user,
      'totalAnggota' => $totalAnggota,
      'totalPembelianBulanIni' => $totalPembelianBulanIni,
      'transaksiTerakhir' => $transaksiTerakhir,
      'anggotaList' => $anggotaList,
      'anggota' => $anggota,
      'pembelian' => $pembelian,
    ], 'layouts/main.php');
  }

  /** Tambah pembelian baru */
  public function storePembelian()
  {
    Guard::userOnly();

    $user = Session::get('user');
    $userId = $user['id'];

    // Set timezone WIB
    date_default_timezone_set('Asia/Jakarta');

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

    // Validasi
    if ($anggotaId <= 0) {
      Session::put('error', 'Pilih anggota terlebih dahulu.');
      header('Location: /dashboard');
      exit;
    }

    if ($jumlah <= 0) {
      Session::put('error', 'Jumlah tabung harus lebih dari 0.');
      header('Location: /dashboard');
      exit;
    }

    // Cek apakah anggota milik user ini
    $pdo = DB::conn();
    $stmt = $pdo->prepare('SELECT id, keterangan FROM anggota WHERE id = ? AND user_id = ? LIMIT 1');
    $stmt->execute([$anggotaId, $userId]);
    $anggota = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$anggota) {
      Session::put('error', 'Anggota tidak ditemukan.');
      header('Location: /dashboard');
      exit;
    }

    // Validasi jumlah berdasarkan keterangan
    $maxJumlah = ($anggota['keterangan'] === 'Bisnis') ? 2 : 1;
    if ($jumlah > $maxJumlah) {
      Session::put('error', "Anggota {$anggota['keterangan']} maksimal {$maxJumlah} tabung.");
      header('Location: /dashboard');
      exit;
    }

    // Simpan ke database
    $stmt = $pdo->prepare('
      INSERT INTO riwayat_pembelian (user_id, anggota_id, jumlah, keterangan, tanggal)
      VALUES (?, ?, ?, ?, ?)
    ');
    $stmt->execute([$userId, $anggotaId, $jumlah, $keterangan, $tanggal]);

    Session::put('success', 'Pembelian berhasil ditambahkan.');
    header('Location: /dashboard');
    exit;
  }
}
