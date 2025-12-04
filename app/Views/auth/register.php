<?php

use App\Middleware\Guard;

Guard::guestOnly();
?>

<div class="relative rounded-2xl border border-white/5 bg-[#0f1428] shadow-[0_10px_30px_rgba(0,0,0,.35),_0_0_0_1px_rgba(255,255,255,.04)_inset] p-7">
  <div class="mb-6">
    <h1 class="text-2xl font-semibold tracking-tight">Daftar Akun</h1>
    <p class="text-sm text-slate-400">
      Sudah punya akun?
      <a href="/login" class="text-indigo-300 hover:text-indigo-200 no-underline">Masuk</a>
    </p>
  </div>

  <!-- NOTE persyaratan -->
  <div class="mb-4 rounded-lg bg-white/5 border border-white/10 px-4 py-3 text-xs sm:text-sm text-slate-300">
    <p class="font-medium mb-2">Syarat Pendaftaran:</p>
    <ul class="list-disc ml-5 space-y-1">
      <li>NIP harus <b>16 digit angka</b>.</li>
      <li>Email harus <b>format valid</b>.</li>
      <li>Username minimal <b>6 karakter</b>.</li>
      <li>Password minimal <b>8 karakter</b> dan mengandung <b>huruf besar</b>, <b>huruf kecil</b>, <b>angka</b>, dan <b>karakter spesial</b>.</li>
      <li>Lampiran berkas <b>PDF/JPG/PNG</b> maksimal <b>5MB</b>.</li>
    </ul>
  </div>

  <!-- ALERT success -->
  <?php if (!empty($success)): ?>
    <div class="mb-4 rounded-lg bg-green-500/10 border border-green-500/20 px-4 py-3 text-sm text-green-400">
      <?= htmlspecialchars($success) ?>
    </div>
  <?php endif; ?>

  <!-- ALERT error list -->
  <?php if (!empty($errors) && is_array($errors)): ?>
    <div class="mb-4 rounded-lg bg-rose-600/20 border border-rose-500/40 px-4 py-3 text-sm">
      <p class="font-medium mb-1">Periksa kembali isian Anda:</p>
      <ul class="list-disc ml-5 space-y-1">
        <?php foreach ($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <!-- Form -->
  <form
    class="space-y-4"
    action="/register"
    method="post"
    enctype="multipart/form-data"
    autocomplete="off"
    autocapitalize="none"
    autocorrect="off"
    spellcheck="false">

    <!-- trap autofill -->
    <input type="text" style="display:none" autocomplete="off">
    <input type="password" style="display:none" autocomplete="new-password">

    <div>
      <label for="nip" class="block text-sm font-medium mb-1">No Induk Pangkalan / NIP</label>
      <input id="nip" name="nip" type="text" inputmode="numeric"
        value="<?= htmlspecialchars($old['nip'] ?? '') ?>"
        placeholder="Masukkan Nomor Induk Pangkalan"
        class="w-full rounded-xl bg-[#0f1428]/70 border border-white/5 text-slate-100 px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-400/60"
        required />
    </div>

    <div>
      <label for="email" class="block text-sm font-medium mb-1">Alamat Email</label>
      <input id="email" name="email" type="email"
        value="<?= htmlspecialchars($old['email'] ?? '') ?>"
        placeholder="Masukkan Alamat Email"
        class="w-full rounded-xl bg-[#0f1428]/70 border border-white/5 text-slate-100 px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-400/60"
        required />
    </div>

    <div>
      <label for="username" class="block text-sm font-medium mb-1">Username</label>
      <input id="username" name="username" type="text"
        value="<?= htmlspecialchars($old['username'] ?? '') ?>"
        placeholder="Masukkan Username"
        class="w-full rounded-xl bg-[#0f1428]/70 border border-white/5 text-slate-100 px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-400/60"
        required />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label for="password" class="block text-sm font-medium mb-1">Password</label>
        <input id="password" name="password" type="password"
          autocomplete="new-password" minlength="8"
          placeholder="Masukkan Password"
          class="w-full rounded-xl bg-[#0f1428]/70 border border-white/5 text-slate-100 px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-400/60"
          required />
      </div>
      <div>
        <label for="confirm" class="block text-sm font-medium mb-1">Konfirmasi Password</label>
        <input id="confirm" name="confirm" type="password"
          autocomplete="new-password" minlength="8"
          placeholder="Ulangi password"
          class="w-full rounded-xl bg-[#0f1428]/70 border border-white/5 text-slate-100 px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-400/60"
          required />
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Upload File Lampiran</label>
      <input id="lampiran" name="lampiran" type="file" accept=".pdf,.jpg,.jpeg,.png"
        class="block w-full text-sm text-white
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-lg file:border-0 file:text-sm file:font-semibold
                    file:bg-white file:text-[#1a2036]
                    hover:file:bg-slate-200" />
      <p class="mt-2 text-xs text-slate-400">PDF/JPG/PNG (maks 5MB)</p>
    </div>

    <div class="pt-2">
      <button type="submit" class="w-full rounded-xl py-3 font-semibold text-white bg-[linear-gradient(180deg,#747bdf,#6067d8)] hover:brightness-105 transition-all">
        Daftar
      </button>
    </div>
  </form>

  <div class="pointer-events-none absolute inset-0 rounded-2xl ring-1 ring-white/5"></div>
</div>