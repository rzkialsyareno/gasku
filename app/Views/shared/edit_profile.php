<?php

use App\Services\Session;

$toast = Session::get('toast');
if ($toast) {
    Session::forget('toast');
}
?>

<!-- Page Header -->
<div class="page-title">
    <h1>Edit Profile</h1>
    <div class="page-subtitle">Kelola informasi akun dan keamanan Anda.</div>
</div>

<!-- Profile Content -->
<div class="profile-content">

    <!-- Informasi Akun Card (Read Only) -->
    <div class="card">
        <div class="card-header">
            <div class="card-icon">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                </svg>
            </div>
            <div>
                <h3>Informasi Akun</h3>
                <p>Data akun Anda yang terdaftar di sistem</p>
            </div>
        </div>

        <div class="card-body">
            <div class="info-grid">
                <div class="info-item">
                    <label class="info-label">NIP</label>
                    <div class="info-value">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                            <path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z" />
                        </svg>
                        <?= htmlspecialchars($user['nip'] ?? '-') ?>
                    </div>
                </div>

                <div class="info-item">
                    <label class="info-label">Email</label>
                    <div class="info-value">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                        </svg>
                        <?= htmlspecialchars($user['email'] ?? '-') ?>
                    </div>
                </div>

                <div class="info-item">
                    <label class="info-label">Username</label>
                    <div class="info-value">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                        </svg>
                        <?= htmlspecialchars($user['username'] ?? '-') ?>
                    </div>
                </div>

                <div class="info-item">
                    <label class="info-label">Role</label>
                    <div class="info-value">
                        <?php if ($user['role'] === 'admin'): ?>
                            <span class="badge badge-purple">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
                                    <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z" />
                                </svg>
                                Admin
                            </span>
                        <?php else: ?>
                            <span class="badge badge-blue">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                                </svg>
                                User
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="info-item">
                    <label class="info-label">Terdaftar Sejak</label>
                    <div class="info-value">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                            <path d="M9 11H7v2h2v-2zm4 0h-2v2h2v-2zm4 0h-2v2h2v-2zm2-7h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z" />
                        </svg>
                        <?= date('d M Y, H:i', strtotime($user['created_at'])) ?>
                    </div>
                </div>

                <div class="info-item">
                    <label class="info-label">Terakhir Login</label>
                    <div class="info-value">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                            <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z" />
                        </svg>
                        <?= $user['last_login'] ? date('d M Y, H:i', strtotime($user['last_login'])) : 'Belum pernah' ?>
                    </div>
                </div>
            </div>

            <div class="info-note">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
                </svg>
                <span>Data akun seperti NIP, Email, dan Username tidak dapat diubah. Untuk perubahan data, hubungi administrator.</span>
            </div>
        </div>
    </div>

    <!-- ================== UBAH PASSWORD (DROP-IN) ================== -->
    <div class="panel" id="ubah-password">
        <div class="panel-title">Ubah Password</div>
        <div class="panel-subtitle">Pastikan password Anda kuat dan aman</div>

        <form method="post" action="/profile/update" id="pwdForm">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'] ?? '') ?>" />

            <!-- Password Lama -->
            <div class="field">
                <label class="label" for="old_password">Password Lama <span class="req">*</span></label>
                <div class="control with-icon">
                    <input id="old_password" name="old_password" type="password" class="input" placeholder="••••••••" required>
                    <button type="button" class="eye-btn" data-toggle="#old_password" aria-label="Tampilkan/Sembunyikan password">👁</button>
                </div>
                <p class="hint">Masukkan password yang saat ini digunakan.</p>
            </div>

            <!-- Password Baru -->
            <div class="field">
                <label class="label" for="new_password">Password Baru <span class="req">*</span></label>
                <div class="control with-icon">
                    <input id="new_password" name="new_password" type="password" class="input" placeholder="Min. 8 karakter; campuran huruf, angka & simbol" minlength="8" required>
                    <button type="button" class="eye-btn" data-toggle="#new_password" aria-label="Tampilkan/Sembunyikan password">👁</button>
                </div>

                <!-- Bar Kekuatan -->
                <div class="strength-wrap">
                    <div class="strength">
                        <div id="strengthBar"></div>
                    </div>
                    <div id="strengthLabel" class="muted">Kekuatan Password: —</div>
                </div>

                <!-- Tips -->
                <ul class="tips">
                    <li>Gunakan kombinasi <b>huruf besar</b>, <b>huruf kecil</b>, <b>angka</b>, dan <b>simbol</b>.</li>
                    <li>Hindari kata-kata umum (nama, tanggal lahir, “password123”).</li>
                </ul>
            </div>

            <!-- Konfirmasi -->
            <div class="field">
                <label class="label" for="confirm_password">Konfirmasi Password Baru <span class="req">*</span></label>
                <div class="control with-icon">
                    <input id="confirm_password" name="confirm_password" type="password" class="input" placeholder="Ketik ulang password baru" required>
                    <button type="button" class="eye-btn" data-toggle="#confirm_password" aria-label="Tampilkan/Sembunyikan password">👁</button>
                </div>
            </div>

            <!-- Aksi -->
            <div class="actions">
                <button type="reset" class="btn btn-ghost">Reset</button>
                <button type="submit" class="btn btn-primary">Ubah Password</button>
            </div>
        </form>
    </div>
    <!-- ================== /UBAH PASSWORD ================== -->


</div>

<script>
    // Show/Hide password
    document.querySelectorAll('#ubah-password .eye-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = document.querySelector(btn.dataset.toggle);
            if (!target) return;
            target.type = (target.type === 'password') ? 'text' : 'password';
            btn.classList.toggle('active');
        });
    });

    // Strength meter
    const newPwd = document.getElementById('new_password');
    const bar = document.getElementById('strengthBar');
    const label = document.getElementById('strengthLabel');

    function score(p) {
        let s = 0;
        if (p.length >= 8) s += 20;
        if (/[A-Z]/.test(p)) s += 20;
        if (/[a-z]/.test(p)) s += 20;
        if (/[0-9]/.test(p)) s += 20;
        if (/[^A-Za-z0-9]/.test(p)) s += 20;
        return s;
    }

    function render(val) {
        bar.style.width = val + '%';
        let txt = 'Lemah';
        if (val >= 80) txt = 'Sangat Kuat';
        else if (val >= 60) txt = 'Kuat';
        else if (val >= 40) txt = 'Sedang';
        label.textContent = 'Kekuatan Password: ' + txt;
    }
    newPwd && newPwd.addEventListener('input', e => render(score(e.target.value)));

    // Validate confirm on submit
    document.getElementById('pwdForm').addEventListener('submit', function(e) {
        const a = document.getElementById('new_password').value;
        const b = document.getElementById('confirm_password').value;
        if (a !== b) {
            e.preventDefault();
            alert('Konfirmasi password tidak cocok.');
        }
    });
</script>

<script>
    // === Notif ringan, sama persis dengan kelola_anggota ===
    function showNotif(msg, type = 'success') {
        // hilangkan notif lama biar tidak numpuk
        document.querySelectorAll('.__notif').forEach(n => n.remove());

        const notif = document.createElement('div');
        notif.className = '__notif';
        notif.style.cssText = `
      position: fixed; top: 20px; right: 20px; z-index: 99999;
      padding: 16px 24px; border-radius: 8px;
      background: ${type === 'success' ? '#10b981' : '#ef4444'};
      color: white; font-weight: 500; box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      max-width: calc(100vw - 40px);
    `;
        notif.textContent = msg;
        document.body.appendChild(notif);
        setTimeout(() => notif.remove(), 3000);
    }

    // Intercept submit form -> kirim ke controller, lalu tampilkan notif
    const form = document.getElementById('pwdForm');
    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const fd = new FormData(form);
            try {
                const res = await fetch('/profile/update', {
                    method: 'POST',
                    body: fd
                });
                const data = await res.json();
                if (data.success) {
                    showNotif(data.message || 'Password berhasil diperbarui.', 'success');
                    form.reset();
                } else {
                    showNotif(data.message || 'Terjadi kesalahan saat memperbarui password.', 'error');
                }
            } catch (err) {
                showNotif('Tidak dapat terhubung ke server.', 'error');
            }
        });
    }
</script>