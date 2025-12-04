<?php

use App\Middleware\Guard;
use App\Services\Session;

Guard::guestOnly();

// Ambil dari session ATAU dari controller (untuk error login)
$error = $error ?? Session::get('error');
$success = Session::get('success');

// Clear setelah ambil
Session::forget('error');
Session::forget('success');
?>

<div class="relative rounded-2xl border border-white/5 bg-[#0f1428] shadow-[0_10px_30px_rgba(0,0,0,.35),_0_0_0_1px_rgba(255,255,255,.04)_inset] p-7">
  <div class="mb-6">
    <h1 class="text-2xl font-semibold tracking-tight">Masuk Akun</h1>
    <p class="text-sm text-slate-400">
      Belum punya akun?
      <a href="/register" class="text-indigo-300 hover:text-indigo-200 no-underline">Daftar Sekarang</a>
    </p>
  </div>

  <?php if (!empty($success)): ?>
    <div class="mb-4 rounded-lg bg-green-500/10 border border-green-500/20 px-4 py-3 text-sm text-green-400">
      <?= htmlspecialchars($success) ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($error)): ?>
    <div class="mb-4 rounded-lg bg-red-500/10 border border-red-500/20 px-4 py-3 text-sm text-red-400">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <form class="space-y-4" action="/login" method="post" autocomplete="off" autocapitalize="none" autocorrect="off" spellcheck="false">
    <input type="text" style="display:none" autocomplete="off">
    <input type="password" style="display:none" autocomplete="new-password">

    <div>
      <label for="user" class="block text-sm font-medium mb-1">Alamat Email</label>
      <input id="user" name="user" type="text" placeholder="Masukkan Alamat Email" autocomplete="off" autocapitalize="none" autocorrect="off" spellcheck="false" class="w-full rounded-xl bg-[#0f1428]/70 border border-white/5 text-slate-100 px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-400/60" required />
    </div>

    <div>
      <label for="password" class="block text-sm font-medium mb-1">Password</label>
      <input id="password" name="password" type="password" placeholder="Masukkan Password" autocomplete="new-password" autocapitalize="none" autocorrect="off" spellcheck="false" class="w-full rounded-xl bg-[#0f1428]/70 border border-white/5 text-slate-100 px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-400/60" required />
    </div>

    <div class="flex items-center justify-between text-sm">
      <label class="flex items-center cursor-pointer">
        <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded border-white/10 bg-[#0f1428]/70 text-indigo-500 focus:ring-2 focus:ring-indigo-400/60 focus:ring-offset-0">
        <span class="ml-2 text-slate-300">Ingat Saya</span>
      </label>
      <a href="/forgot" class="text-indigo-300 hover:text-indigo-200 no-underline">Lupa kata sandi?</a>
    </div>

    <div class="pt-2">
      <button type="submit" class="w-full rounded-xl py-3 font-semibold text-white bg-[linear-gradient(180deg,#747bdf,#6067d8)] hover:brightness-105 transition-all">
        Masuk Sekarang
      </button>
    </div>
  </form>

  <div class="pointer-events-none absolute inset-0 rounded-2xl ring-1 ring-white/5"></div>
</div>