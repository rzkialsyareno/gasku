<?php

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\AdminController;
use App\Controllers\AnggotaController;
use App\Controllers\RiwayatController;
use App\Controllers\ProfileController;

return [
  ['GET',  '/',            [AuthController::class, 'redirectToLogin']],
  ['GET',  '/login',       [AuthController::class, 'showLogin']],
  ['POST', '/login',       [AuthController::class, 'login']],
  ['GET',  '/register',    [AuthController::class, 'showRegister']],
  ['POST', '/register',    [AuthController::class, 'register']],
  ['GET',  '/forgot',      [AuthController::class, 'showForgot']],
  ['POST', '/forgot',      [AuthController::class, 'sendResetLink']],
  ['GET',  '/reset',       [AuthController::class, 'showReset']],
  ['POST', '/reset',       [AuthController::class, 'resetPassword']],
  ['POST', '/logout',      [AuthController::class, 'logout']],
  ['GET',  '/dashboard',   [DashboardController::class, 'index']],

  ['GET',  '/admin',                      [AdminController::class, 'index']],
  ['POST', '/admin/approve',              [AdminController::class, 'approve']],
  ['POST', '/admin/reject',               [AdminController::class, 'reject']],
  ['GET',  '/admin/pangkalan',            [AdminController::class, 'pangkalan']],
  ['POST', '/admin/pangkalan/activate',   [AdminController::class, 'activatePangkalan']],
  ['POST', '/admin/pangkalan/deactivate', [AdminController::class, 'deactivatePangkalan']],

  // Anggota Routes
  ['GET',  '/anggota',         [AnggotaController::class, 'index']],
  ['POST', '/anggota/store',   [AnggotaController::class, 'store']],
  ['GET',  '/anggota/show',    [AnggotaController::class, 'show']],
  ['POST', '/anggota/update',  [AnggotaController::class, 'update']],
  ['POST', '/anggota/destroy', [AnggotaController::class, 'destroy']],

  // Riwayat Pembelian Routes
  ['GET',  '/riwayat',         [RiwayatController::class, 'index']],
  ['POST', '/riwayat/store',   [RiwayatController::class, 'store']],
  ['GET',  '/riwayat/show',    [RiwayatController::class, 'show']],
  ['POST', '/riwayat/update',  [RiwayatController::class, 'update']],
  ['POST', '/riwayat/destroy', [RiwayatController::class, 'destroy']],

  // Halaman edit profile
  ['GET', '/profile', [ProfileController::class, 'edit']],
  ['POST', '/profile/update', [ProfileController::class, 'updatePassword']],
];
