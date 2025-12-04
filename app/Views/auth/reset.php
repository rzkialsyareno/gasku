<?php

use App\Middleware\Guard;
use App\Services\Session;

Guard::guestOnly();

// Ambil dari controller ATAU session
$error = $error ?? Session::get('error');

// Clear setelah ambil
Session::forget('error');
?>

<div class="relative rounded-2xl border border-white/5 bg-[#0f1428] shadow-[0_10px_30px_rgba(0,0,0,.35),_0_0_0_1px_rgba(255,255,255,.04)_inset] p-7">
  <div class="mb-6">
    <h1 class="text-2xl font-semibold tracking-tight">Reset Password</h1>
    <p class="text-sm text-slate-400">Masukkan password baru untuk akun Anda.</p>
  </div>

  <!-- NOTE persyaratan password -->
  <div class="mb-4 rounded-lg bg-white/5 border border-white/10 px-4 py-3 text-xs sm:text-sm text-slate-300">
    <p class="font-medium mb-2">Syarat Password:</p>
    <ul class="list-disc ml-5 space-y-1">
      <li>Password minimal <b>8 karakter</b>.</li>
      <li>Harus mengandung <b>huruf besar</b> (A-Z).</li>
      <li>Harus mengandung <b>huruf kecil</b> (a-z).</li>
      <li>Harus mengandung <b>angka</b> (0-9).</li>
      <li>Harus mengandung <b>karakter spesial</b> (!@#$%^&*).</li>
    </ul>
  </div>

  <?php if (!empty($error)): ?>
    <div class="mb-4 rounded-lg bg-red-500/10 border border-red-500/20 px-4 py-3 text-sm text-red-400">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <form class="space-y-4" action="/reset" method="post" autocomplete="off" autocapitalize="none" autocorrect="off" spellcheck="false">
    <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">
    <input type="hidden" name="email" value="<?= htmlspecialchars($email ?? '') ?>">
    <input type="text" style="display:none" autocomplete="off">
    <input type="password" style="display:none" autocomplete="new-password">

    <div>
      <label for="password" class="block text-sm font-medium mb-1">Password Baru</label>
      <input id="password" name="password" type="password" placeholder="min. 8 karakter" autocomplete="new-password" autocapitalize="none" autocorrect="off" spellcheck="false" minlength="8" class="w-full rounded-xl bg-[#0f1428]/70 border border-white/5 text-slate-100 px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-400/60" required />
    </div>

    <div>
      <label for="confirm" class="block text-sm font-medium mb-1">Konfirmasi Password</label>
      <input id="confirm" name="confirm" type="password" placeholder="ulangi password baru" autocomplete="new-password" autocapitalize="none" autocorrect="off" spellcheck="false" minlength="8" class="w-full rounded-xl bg-[#0f1428]/70 border border-white/5 text-slate-100 px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-400/60" required />
    </div>

    <div class="pt-2">
      <button type="submit" class="w-full rounded-xl py-3 font-semibold text-white bg-[linear-gradient(180deg,#747bdf,#6067d8)] hover:brightness-105 transition-all">
        Simpan Password
      </button>
    </div>
  </form>

  <div class="mt-4 text-sm text-slate-400">
    <a href="/login" class="text-indigo-300 hover:text-indigo-200 no-underline">&larr; Kembali ke Login</a>
  </div>

  <div class="pointer-events-none absolute inset-0 rounded-2xl ring-1 ring-white/5"></div>
</div>