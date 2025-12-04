<!-- ===== Page Title ===== -->
<div class="page-title">
  <h1>Dashboard Pangkalan</h1>
  <div class="page-subtitle">Pantau anggota & pembelian pangkalan kamu.</div>
</div>

<!-- ===== Flash Messages ===== -->
<?php if (isset($_SESSION['success'])): ?>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    showNotif('<?= addslashes($_SESSION['success']) ?>', 'success');
  });
</script>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    showNotif('<?= addslashes($_SESSION['error']) ?>', 'error');
  });
</script>
<?php unset($_SESSION['error']); ?>
<?php endif; ?>

<script>
  function showNotif(msg, type = 'success') {
    const notif = document.createElement('div');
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
</script>

<!-- ===== Stats Cards ===== -->
<div class="stats-row">
  <div class="card">
    <div class="card-content">
      <div class="card-label">Total Anggota</div>
      <div class="card-value"><?= $totalAnggota ?></div>
    </div>
    <div class="card-icon">
      <svg viewBox="0 0 24 24" fill="currentColor">
        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z" />
      </svg>
    </div>
  </div>

  <div class="card">
    <div class="card-content">
      <div class="card-label">Total Pembelian Bulan Ini</div>
      <div class="card-value"><?= $totalPembelianBulanIni ?></div>
    </div>
    <div class="card-icon">
      <svg viewBox="0 0 24 24" fill="currentColor">
        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z" />
      </svg>
    </div>
  </div>

  <div class="card">
    <div class="card-content">
      <div class="card-label">Transaksi 7 Hari Terakhir</div>
      <div class="card-value"><?= $transaksiTerakhir ?></div>
    </div>
    <div class="card-icon">
      <svg viewBox="0 0 24 24" fill="currentColor">
        <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z" />
      </svg>
    </div>
  </div>
</div>

<!-- ===== Section: Form Tambah Pembelian ===== -->
<div class="panel" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.08), rgba(139, 92, 246, 0.04)); border: 1px solid rgba(99, 102, 241, 0.15);">
  <div class="panel-title" style="margin-bottom: 4px;">Tambah Pembelian Baru</div>
  <div class="panel-subtitle" style="margin-bottom: 16px;">Catat pembelian gas anggota dengan cepat.</div>

  <?php if (empty($anggotaList)): ?>
    <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 8px; padding: 16px;">
      <p style="color: #fca5a5; margin: 0; display: flex; align-items: start; gap: 8px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" style="flex-shrink: 0; margin-top: 2px;">
          <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z" />
        </svg>
        <span>
          <strong>Belum ada anggota terdaftar.</strong><br>
          Silakan tambahkan anggota terlebih dahulu di halaman <a href="/anggota" style="color: #fca5a5; text-decoration: underline; font-weight: 500;">Kelola Anggota</a>.
        </span>
      </p>
    </div>
  <?php else: ?>
    <form method="POST" action="/dashboard/pembelian/store">
      <input type="hidden" name="anggota_id" id="selectedAnggotaId">

      <!-- Row 1: Search Anggota & Tanggal -->
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 12px;">

        <!-- Search Anggota -->
        <div style="position: relative;">
          <label style="color: #94a3b8; font-size: 13px; margin-bottom: 6px; display: block; font-weight: 500;">Cari Anggota *</label>
          <div style="position: relative;">
            <input
              type="text"
              id="searchAnggota"
              class="input"
              placeholder="Ketik nama atau NIK anggota..."
              autocomplete="off"
              style="height: 44px;">
          </div>

          <!-- Dropdown Results -->
          <div id="searchResults" style="display: none; position: absolute; top: 100%; left: 0; right: 0; background: #1e293b; border: 1px solid #3b82f6; border-top: none; border-radius: 0 0 8px 8px; max-height: 250px; overflow-y: auto; z-index: 1000; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3); margin-top: -1px;">
            <!-- Results will be inserted here -->
          </div>

          <!-- Selected Anggota Display -->
          <div id="selectedAnggota" style="display: none; margin-top: 8px; padding: 10px 14px; background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.3); border-radius: 8px;">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
              <div style="font-size: 13px; color: #e5e7eb; line-height: 1.5;">
                <span style="font-weight: 600;" id="selectedName"></span> •
                NIK: <span id="selectedNik"></span> •
                RT: <span id="selectedRt"></span> •
                <span id="selectedKet" style="font-weight: 500;"></span>
              </div>
              <button type="button" onclick="clearSelection()" style="background: rgba(239, 68, 68, 0.2); border: none; color: #fca5a5; padding: 4px 8px; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 500; flex-shrink: 0;">
                Batal
              </button>
            </div>
          </div>
        </div>

        <!-- Tanggal -->
        <div>
          <label style="color: #94a3b8; font-size: 13px; margin-bottom: 6px; display: block; font-weight: 500;">Tanggal *</label>
          <input
            type="datetime-local"
            name="tanggal"
            id="tanggalInput"
            class="input"
            required
            step="60"
            style="height: 44px;">
        </div>

      </div>

      <!-- Row 2: Keterangan & Jumlah -->
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 12px;">

        <!-- Keterangan -->
        <div>
          <label style="color: #94a3b8; font-size: 13px; margin-bottom: 6px; display: block; font-weight: 500;">Keterangan</label>
          <input
            autocomplete="off"
            type="text"
            name="keterangan"
            class="input"
            value="Tabung gas 3kg"
            placeholder="Contoh: Tabung gas 3kg"
            style="height: 44px;">
        </div>

        <!-- Jumlah Tabung -->
        <div>
          <label style="color: #94a3b8; font-size: 13px; margin-bottom: 6px; display: block; font-weight: 500;">Jumlah *</label>
          <div style="display: flex; align-items: center; gap: 8px;">
            <button type="button" id="btnMinus" onclick="decreaseJumlah()" style="width: 44px; height: 44px; background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #fca5a5; border-radius: 8px; font-size: 20px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s;">−</button>
            <input
              type="number"
              name="jumlah"
              id="jumlahInput"
              class="input"
              min="1"
              max="1"
              value="1"
              required
              readonly
              style="text-align: center; height: 44px; flex: 1; font-size: 18px; font-weight: 600; color: #6366f1;">
            <button type="button" id="btnPlus" onclick="increaseJumlah()" style="width: 44px; height: 44px; background: rgba(99, 102, 241, 0.15); border: 1px solid rgba(99, 102, 241, 0.3); color: #818cf8; border-radius: 8px; font-size: 20px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s;">+</button>
          </div>
          <small id="maxInfo" style="color: #64748b; font-size: 11px; display: block; margin-top: 4px; text-align: center;">Max: 1</small>
        </div>

      </div>

      <!-- Row 3: Button Submit Full Width -->
      <div>
        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; height: 48px; font-size: 15px; font-weight: 600;">
          Simpan Pembelian
        </button>
      </div>

    </form>

    <script>
      // Set default datetime to current time in WIB with correct format
      (function setDefaultDateTime() {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');

        const datetimeLocal = `${year}-${month}-${day}T${hours}:${minutes}`;
        const inputElement = document.getElementById('tanggalInput');
        inputElement.value = datetimeLocal;
        inputElement.max = datetimeLocal;
      })();

      // Data anggota untuk search
      const anggotaData = <?= json_encode($anggotaList, JSON_UNESCAPED_UNICODE) ?>;

      const searchInput = document.getElementById('searchAnggota');
      const searchResults = document.getElementById('searchResults');
      const selectedAnggota = document.getElementById('selectedAnggota');
      const selectedAnggotaId = document.getElementById('selectedAnggotaId');
      const jumlahInput = document.getElementById('jumlahInput');
      const maxInfo = document.getElementById('maxInfo');
      const btnMinus = document.getElementById('btnMinus');
      const btnPlus = document.getElementById('btnPlus');

      let currentSelection = null;

      // Increase/Decrease jumlah functions
      function increaseJumlah() {
        const max = parseInt(jumlahInput.max);
        const current = parseInt(jumlahInput.value);
        if (current < max) {
          jumlahInput.value = current + 1;
          updateButtonStates();
        }
      }

      function decreaseJumlah() {
        const current = parseInt(jumlahInput.value);
        if (current > 1) {
          jumlahInput.value = current - 1;
          updateButtonStates();
        }
      }

      // Expose functions to global scope
      window.increaseJumlah = increaseJumlah;
      window.decreaseJumlah = decreaseJumlah;

      function updateButtonStates() {
        const current = parseInt(jumlahInput.value);
        const max = parseInt(jumlahInput.max);

        // Disable minus if at minimum
        if (current <= 1) {
          btnMinus.style.opacity = '0.4';
          btnMinus.style.cursor = 'not-allowed';
        } else {
          btnMinus.style.opacity = '1';
          btnMinus.style.cursor = 'pointer';
        }

        // Disable plus if at maximum
        if (current >= max) {
          btnPlus.style.opacity = '0.4';
          btnPlus.style.cursor = 'not-allowed';
        } else {
          btnPlus.style.opacity = '1';
          btnPlus.style.cursor = 'pointer';
        }
      }

      // Search functionality
      searchInput.addEventListener('input', function() {
        const keyword = this.value.toLowerCase().trim();

        if (keyword === '') {
          searchResults.style.display = 'none';
          return;
        }

        // Filter anggota
        const filtered = anggotaData.filter(a =>
          a.nama.toLowerCase().includes(keyword) ||
          a.nik.toLowerCase().includes(keyword)
        );

        if (filtered.length === 0) {
          searchResults.innerHTML = '<div style="padding: 12px; color: #94a3b8; text-align: center;">Tidak ada anggota ditemukan</div>';
          searchResults.style.display = 'block';
          return;
        }

        // Render results
        searchResults.innerHTML = filtered.map(a => `
          <div class="search-result-item" 
               data-id="${a.id}"
               data-nama="${escapeHtml(a.nama)}"
               data-nik="${escapeHtml(a.nik)}"
               data-rt="${escapeHtml(a.rt || '-')}"
               data-keterangan="${escapeHtml(a.keterangan)}"
               data-max="${a.keterangan === 'Bisnis' ? 2 : 1}"
               style="padding: 12px; cursor: pointer; border-bottom: 1px solid rgba(255,255,255,0.06); transition: background 0.15s;">
            <div style="font-weight: 500; color: #e5e7eb; margin-bottom: 4px;">${escapeHtml(a.nama)}</div>
            <div style="font-size: 12px; color: #94a3b8;">
              NIK: ${escapeHtml(a.nik)} • 
              <span style="color: ${a.keterangan === 'Bisnis' ? '#3b82f6' : '#10b981'}; font-weight: 500;">${escapeHtml(a.keterangan)}</span>
            </div>
          </div>
        `).join('');

        searchResults.style.display = 'block';

        // Add click handlers
        document.querySelectorAll('.search-result-item').forEach(item => {
          item.addEventListener('mouseenter', function() {
            this.style.background = 'rgba(99, 102, 241, 0.15)';
          });
          item.addEventListener('mouseleave', function() {
            this.style.background = 'transparent';
          });
          item.addEventListener('click', function() {
            selectAnggota(this.dataset);
          });
        });
      });

      function selectAnggota(data) {
        currentSelection = data;

        // Hide search and show selected
        searchInput.value = '';
        searchResults.style.display = 'none';
        searchInput.style.display = 'none';
        selectedAnggota.style.display = 'block';

        // Fill selected info
        document.getElementById('selectedName').textContent = data.nama;
        document.getElementById('selectedNik').textContent = data.nik;
        document.getElementById('selectedRt').textContent = data.rt;
        document.getElementById('selectedKet').textContent = data.keterangan;
        document.getElementById('selectedKet').style.color = data.keterangan === 'Bisnis' ? '#3b82f6' : '#10b981';
        selectedAnggotaId.value = data.id;

        // Update jumlah max
        const maxJumlah = parseInt(data.max);
        jumlahInput.max = maxJumlah;
        jumlahInput.value = Math.min(parseInt(jumlahInput.value), maxJumlah);
        maxInfo.textContent = `Max: ${maxJumlah} (${data.keterangan})`;
        maxInfo.style.color = data.keterangan === 'Bisnis' ? '#3b82f6' : '#10b981';
        maxInfo.style.fontWeight = '500';

        updateButtonStates();
      }

      function clearSelection() {
        currentSelection = null;
        searchInput.style.display = 'block';
        selectedAnggota.style.display = 'none';
        selectedAnggotaId.value = '';
        jumlahInput.max = 1;
        jumlahInput.value = 1;
        maxInfo.textContent = 'Max: 1';
        maxInfo.style.color = '#64748b';
        maxInfo.style.fontWeight = '400';
        searchInput.focus();
        updateButtonStates();
      }

      // Expose clearSelection to global scope
      window.clearSelection = clearSelection;

      // Close dropdown when click outside
      document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
          searchResults.style.display = 'none';
        }
      });

      // Initialize button states
      updateButtonStates();

      function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
      }
    </script>
  <?php endif; ?>
</div>

<!-- ===== Panel: 10 Anggota Terbaru ===== -->
<div class="panel">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
    <div>
      <div class="panel-title" style="margin-bottom: 4px;">Data Anggota</div>
      <div class="panel-subtitle" style="margin: 0;">Menampilkan <strong>10 anggota terakhir</strong> yang ditambahkan.</div>
    </div>
  </div>

  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th style="width: 50px;">No</th>
          <th>Nama</th>
          <th>NIK</th>
          <th>No KK</th>
          <th style="width: 80px;">RT</th>
          <th>Alamat</th>
          <th>No WhatsApp</th>
          <th style="width: 140px;">Keterangan</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($anggota)): ?>
          <tr>
            <td colspan="8" style="text-align: center; color: #94a3b8; padding: 40px;">
              <svg viewBox="0 0 24 24" width="48" height="48" fill="currentColor" style="opacity: 0.3; margin-bottom: 12px;">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
              </svg>
              <div>Belum ada data anggota.</div>
              <div style="margin-top: 8px;">Silakan tambahkan anggota di halaman <a href="/anggota" style="color: #6366f1; text-decoration: underline;">Kelola Anggota</a>.</div>
            </td>
          </tr>
        <?php else: ?>
          <?php $no = 1;
          foreach ($anggota as $a): ?>
            <tr>
              <td style="text-align: center;"><?= $no++ ?></td>
              <td style="font-weight: 500;"><?= htmlspecialchars($a['nama']) ?></td>
              <td><?= htmlspecialchars($a['nik']) ?></td>
              <td><?= htmlspecialchars($a['kk']) ?></td>
              <td style="text-align: center;"><?= htmlspecialchars($a['rt']) ?></td>
              <td><?= htmlspecialchars($a['alamat']) ?></td>
              <td><?= htmlspecialchars($a['wa']) ?></td>
              <td>
                <?php if ($a['keterangan'] === 'Bisnis'): ?>
                  <span class="badge badge-blue">Bisnis</span>
                <?php else: ?>
                  <span class="badge badge-green">Rumah Tangga</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ===== Panel: 10 Pembelian Terakhir ===== -->
<div class="panel">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
    <div>
      <div class="panel-title" style="margin-bottom: 4px;">Data Pembelian</div>
      <div class="panel-subtitle" style="margin: 0;">Menampilkan <strong>10 pembelian terakhir</strong> berdasarkan tanggal transaksi.</div>
    </div>
  </div>

  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th style="width: 50px;">No</th>
          <th style="width: 180px;">Tanggal</th>
          <th>NIK</th>
          <th>Nama Lengkap</th>
          <th style="width: 100px; text-align: center;">Jumlah</th>
          <th>Keterangan</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($pembelian)): ?>
          <tr>
            <td colspan="6" style="text-align: center; color: #94a3b8; padding: 40px;">
              <svg viewBox="0 0 24 24" width="48" height="48" fill="currentColor" style="opacity: 0.3; margin-bottom: 12px;">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
              </svg>
              <div>Belum ada data pembelian.</div>
              <div style="margin-top: 8px;">Transaksi pembelian akan muncul di sini setelah Anda menambahkan pembelian.</div>
            </td>
          </tr>
        <?php else: ?>
          <?php $no = 1;
          foreach ($pembelian as $p): ?>
            <tr>
              <td style="text-align: center;"><?= $no++ ?></td>
              <td><?php
                  $timestamp = strtotime($p['tanggal']);
                  echo date('d/m/Y H:i', $timestamp) . ' WIB';
                  ?></td>
              <td><?= htmlspecialchars($p['nik'] ?? '-') ?></td>
              <td style="font-weight: 500;"><?= htmlspecialchars($p['nama'] ?? 'Tidak Diketahui') ?></td>
              <td style="text-align: center; font-weight: 600; color: #6366f1;"><?= htmlspecialchars($p['jumlah']) ?></td>
              <td><?= htmlspecialchars($p['keterangan'] ?? '-') ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>