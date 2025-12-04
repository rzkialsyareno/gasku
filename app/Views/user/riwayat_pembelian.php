<!-- ===== Page Title ===== -->
<div class="page-title">
    <h1>Riwayat Pembelian</h1>
    <div class="page-subtitle">Lihat dan kelola riwayat pembelian tabung gas.</div>
</div>

<!-- ===== Toolbar ===== -->
<div class="toolbar">
    <div class="toolbar-left" style="flex-wrap: wrap; gap: 10px;">
        <div style="position: relative; flex: 1; min-width: 200px;">
            <svg viewBox="0 0 24 24" width="18" height="18" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); fill: #64748b; pointer-events: none;">
                <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z" />
            </svg>
            <input
                type="text"
                id="searchInput"
                placeholder="Cari NIK, Nama, Tanggal..."
                class="input"
                style="padding-left: 40px; width: 100%;">
        </div>
        <div style="display: flex; align-items: center; gap: 8px;">
            <label style="color: #94a3b8; white-space: nowrap;">Tampilkan:</label>
            <div class="custom-select-wrapper" style="min-width: 80px;">
                <div class="custom-select" id="customPageSizeSelect">
                    <div class="custom-select-trigger">
                        <span id="selectedPageSize">10</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M7 10l5 5 5-5z"/>
                        </svg>
                    </div>
                    <div class="custom-options" id="pageSizeOptions">
                        <div class="custom-option selected" data-value="10">10</div>
                        <div class="custom-option" data-value="25">25</div>
                        <div class="custom-option" data-value="50">50</div>
                        <div class="custom-option" data-value="100">100</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== Panel: Tabel ===== -->
<div class="panel">
    <div class="table-wrap">
        <table class="table" id="tbl">
            <thead>
                <tr>
                    <th style="min-width: 40px;">No</th>
                    <th style="min-width: 180px;">Tanggal</th>
                    <th style="min-width: 130px;">NIK</th>
                    <th style="min-width: 150px;">Nama Anggota</th>
                    <th style="min-width: 100px; text-align: center;">Jumlah</th>
                    <th style="min-width: 150px;">Keterangan</th>
                    <th style="min-width: 120px;">Status</th>
                    <th style="min-width: 130px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php if (empty($riwayat)): ?>
                    <tr id="emptyRow">
                        <td colspan="8" style="text-align: center; color: #94a3b8; padding: 40px;">
                            Belum ada data riwayat pembelian.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php
                    $no = 1;
                    foreach ($riwayat as $row):
                    ?>
                        <tr class="data-row"
                            data-tanggal="<?= strtolower(htmlspecialchars($row['tanggal'])) ?>"
                            data-nik="<?= strtolower(htmlspecialchars($row['nik'] ?? '')) ?>"
                            data-nama="<?= strtolower(htmlspecialchars($row['nama'] ?? '')) ?>"
                            data-jumlah="<?= htmlspecialchars($row['jumlah']) ?>"
                            data-ket="<?= strtolower(htmlspecialchars($row['keterangan'])) ?>">
                            <td class="text-center">
                                <div class="row-number"><?= $no++ ?></div>
                            </td>
                            <td><?php
                                $timestamp = strtotime($row['tanggal']);
                                echo date('d/m/Y H:i', $timestamp) . ' WIB';
                                ?></td>
                            <td><?= htmlspecialchars($row['nik'] ?? '-') ?></td>
                            <td style="font-weight: 500;"><?= htmlspecialchars($row['nama'] ?? 'Tidak Diketahui') ?></td>
                            <td style="text-align: center; font-weight: 600; color: #6366f1;"><?= htmlspecialchars($row['jumlah']) ?></td>
                            <td><?= htmlspecialchars($row['keterangan']) ?></td>
                            <td>
                                <?php if ($row['anggota_keterangan'] === 'Bisnis'): ?>
                                    <span class="badge badge-blue">Bisnis</span>
                                <?php else: ?>
                                    <span class="badge badge-green">Rumah Tangga</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div style="display: inline-flex; gap: 6px; justify-content: center; flex-wrap: wrap;">
                                    <button class="act" title="Lihat" onclick="openRead(<?= $row['id'] ?>)">
                                        <svg viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" />
                                        </svg>
                                    </button>
                                    <button class="act" title="Edit" onclick="openEdit(<?= $row['id'] ?>)">
                                        <svg viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1.003 1.003 0 0 0 0-1.42l-2.34-2.34a1.003 1.003 0 0 0-1.42 0l-1.83 1.83 3.75 3.75 1.84-1.82z" />
                                        </svg>
                                    </button>
                                    <button class="act" title="Hapus" onclick="openDelete(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nama'] ?? 'Tidak Diketahui', ENT_QUOTES) ?>', '<?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?>')">
                                        <svg viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ===== Modal Backdrop ===== -->
<div class="modal-backdrop" id="backdrop"></div>

<!-- ===== Modal Tambah ===== -->
<div class="modal" id="modalAdd">
    <div class="modal-card">
        <div class="modal-header">
            <div class="modal-title">Tambah Riwayat Pembelian</div>
            <button class="act" id="btnCloseAdd" type="button">
                <svg viewBox="0 0 24 24">
                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                </svg>
            </button>
        </div>
        <form id="formAdd" autocomplete="off">
            <div class="modal-body">
                <div class="full-row">
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Pilih Anggota *</label>
                    <select class="select" name="anggota_id" id="add_anggota" required style="width: 100%;">
                        <option value="">-- Pilih Anggota --</option>
                        <?php foreach ($anggotaList as $anggota): ?>
                            <option value="<?= $anggota['id'] ?>" data-max="<?= $anggota['keterangan'] === 'Bisnis' ? 2 : 1 ?>">
                                <?= htmlspecialchars($anggota['nama']) ?> - NIK: <?= htmlspecialchars($anggota['nik']) ?> (<?= htmlspecialchars($anggota['keterangan']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Tanggal & Waktu *</label>
                    <input class="input" type="datetime-local" name="tanggal" id="add_tanggal" required>
                </div>
                <div>
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Jumlah Tabung *</label>
                    <input class="input" type="number" name="jumlah" id="add_jumlah" required min="1" max="1" value="1" placeholder="Masukkan jumlah tabung">
                    <small id="add_max_info" style="color: #64748b; font-size: 11px; display: block; margin-top: 4px;">Max: 1 tabung</small>
                </div>
                <div class="full-row">
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Keterangan</label>
                    <input class="input" name="keterangan" value="Tabung gas 3kg" placeholder="Contoh: Tabung gas 3kg">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px">
                <button type="button" class="btn-ghost" id="btnCancelAdd">Batal</button>
                <button type="submit" class="btn-primary" style="justify-content:center">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== Modal READ (Detail) ===== -->
<div class="modal" id="modalRead">
    <div class="modal-card">
        <div class="modal-header">
            <div class="modal-title">Detail Riwayat Pembelian</div>
            <button class="act" id="btnCloseRead" type="button">
                <svg viewBox="0 0 24 24">
                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <div class="full-row">
                <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Nama Anggota</label>
                <input class="input" id="r_nama" readonly>
            </div>
            <div>
                <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">NIK</label>
                <input class="input" id="r_nik" readonly>
            </div>
            <div>
                <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Tanggal & Waktu</label>
                <input class="input" id="r_tanggal" readonly>
            </div>
            <div>
                <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Jumlah Tabung</label>
                <input class="input" id="r_jumlah" readonly>
            </div>
            <div class="full-row">
                <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Keterangan</label>
                <textarea class="textarea" id="r_ket" readonly></textarea>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr;gap:12px;margin-top:12px">
            <button type="button" class="btn-primary" id="btnCloseRead2" style="justify-content:center">Tutup</button>
        </div>
    </div>
</div>

<!-- ===== Modal EDIT ===== -->
<div class="modal" id="modalEdit">
    <div class="modal-card">
        <div class="modal-header">
            <div class="modal-title">Edit Riwayat Pembelian</div>
            <button class="act" id="btnCloseEdit" type="button">
                <svg viewBox="0 0 24 24">
                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                </svg>
            </button>
        </div>
        <form id="formEdit" autocomplete="off">
            <input type="hidden" name="id" id="e_id">
            <div class="modal-body">
                <div class="full-row">
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Pilih Anggota *</label>
                    <select class="select" name="anggota_id" id="e_anggota" required style="width: 100%;">
                        <option value="">-- Pilih Anggota --</option>
                        <?php foreach ($anggotaList as $anggota): ?>
                            <option value="<?= $anggota['id'] ?>" data-max="<?= $anggota['keterangan'] === 'Bisnis' ? 2 : 1 ?>">
                                <?= htmlspecialchars($anggota['nama']) ?> - NIK: <?= htmlspecialchars($anggota['nik']) ?> (<?= htmlspecialchars($anggota['keterangan']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Tanggal & Waktu *</label>
                    <input class="input" type="datetime-local" name="tanggal" id="e_tanggal" required>
                </div>
                <div>
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Jumlah Tabung *</label>
                    <input class="input" type="number" name="jumlah" id="e_jumlah" required min="1" max="1" value="1" placeholder="Masukkan jumlah tabung">
                    <small id="e_max_info" style="color: #64748b; font-size: 11px; display: block; margin-top: 4px;">Max: 1 tabung</small>
                </div>
                <div class="full-row">
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Keterangan</label>
                    <input class="input" name="keterangan" id="e_ket" placeholder="Contoh: Tabung gas 3kg">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px">
                <button type="button" class="btn-ghost" id="btnCancelEdit">Batal</button>
                <button type="submit" class="btn-primary" style="justify-content:center">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== Modal DELETE ===== -->
<div class="modal" id="modalDelete">
    <div class="modal-card" style="max-width: 480px;">
        <div class="modal-header">
            <div class="modal-title">Hapus Riwayat Pembelian</div>
            <button class="act" id="btnCloseDel" type="button">
                <svg viewBox="0 0 24 24">
                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                </svg>
            </button>
        </div>
        <div style="margin-bottom: 16px;">
            <p style="color: #e5e7eb; margin: 0;">Yakin ingin menghapus data riwayat pembelian berikut?</p>
            <p id="del_info" style="color: #94a3b8; margin-top: 8px;"></p>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <button type="button" class="btn-ghost" id="btnCancelDel">Batal</button>
            <button type="button" class="btn-primary" id="btnYesDel" style="justify-content:center; background: linear-gradient(135deg, #dc2626, #b91c1c);">Ya, Hapus</button>
        </div>
    </div>
</div>

<script>
    (function() {
        'use strict';

        // ===== Search Functionality
        const searchInput = document.getElementById('searchInput');
        const tableBody = document.getElementById('tableBody');
        const dataRows = document.querySelectorAll('.data-row');

        searchInput.addEventListener('input', (e) => {
            const keyword = e.target.value.toLowerCase().trim();
            let visibleCount = 0;

            dataRows.forEach(row => {
                const tanggal = row.getAttribute('data-tanggal') || '';
                const nik = row.getAttribute('data-nik') || '';
                const nama = row.getAttribute('data-nama') || '';
                const jumlah = row.getAttribute('data-jumlah') || '';
                const ket = row.getAttribute('data-ket') || '';

                const match = tanggal.includes(keyword) ||
                    nik.includes(keyword) ||
                    nama.includes(keyword) ||
                    jumlah.includes(keyword) ||
                    ket.includes(keyword);

                if (keyword === '' || match) {
                    row.style.display = '';
                    visibleCount++;
                    const numberCell = row.querySelector('.row-number');
                    if (numberCell) numberCell.textContent = visibleCount;
                } else {
                    row.style.display = 'none';
                }
            });

            if (visibleCount === 0 && dataRows.length > 0) {
                if (!document.getElementById('noResultRow')) {
                    const noResultRow = document.createElement('tr');
                    noResultRow.id = 'noResultRow';
                    noResultRow.innerHTML = `
                <td colspan="8" style="text-align: center; color: #94a3b8; padding: 40px;">
                    Data tidak ditemukan. Coba kata kunci lain.
                </td>
            `;
                    tableBody.appendChild(noResultRow);
                }
            } else {
                const noResultRow = document.getElementById('noResultRow');
                if (noResultRow) noResultRow.remove();
            }
        });

        // ===== Modal helpers
        const backdrop = document.getElementById('backdrop');

        function show(el) {
            // Prevent layout shift by adding padding when scrollbar disappears
            const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
            document.body.style.paddingRight = scrollbarWidth + 'px';
            document.body.style.overflow = 'hidden';

            el.classList.add('show');
            backdrop.classList.add('show');
        }

        function hide(el) {
            el.classList.remove('show');
            backdrop.classList.remove('show');

            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        }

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

        // ===== Handle Anggota Selection (Update Max Jumlah)
        function updateMaxJumlah(selectId, jumlahId, infoId) {
            const select = document.getElementById(selectId);
            const jumlah = document.getElementById(jumlahId);
            const info = document.getElementById(infoId);

            if (!select || !jumlah || !info) return;

            select.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const maxValue = selectedOption.getAttribute('data-max') || 1;

                jumlah.max = maxValue;
                if (parseInt(jumlah.value) > parseInt(maxValue)) {
                    jumlah.value = maxValue;
                }
                info.textContent = `Max: ${maxValue} tabung`;
            });
        }

        updateMaxJumlah('e_anggota', 'e_jumlah', 'e_max_info');

        // ===== Custom Dropdown for Page Size
        const customPageSizeSelect = document.getElementById('customPageSizeSelect');
        const pageSizeTrigger = customPageSizeSelect.querySelector('.custom-select-trigger');
        const pageSizeOptions = document.getElementById('pageSizeOptions');
        const selectedPageSizeSpan = document.getElementById('selectedPageSize');

        pageSizeTrigger.addEventListener('click', (e) => {
            e.stopPropagation();
            customPageSizeSelect.classList.toggle('open');
        });

        pageSizeOptions.querySelectorAll('.custom-option').forEach(option => {
            option.addEventListener('click', (e) => {
                e.stopPropagation();

                // Remove selected class from all options
                pageSizeOptions.querySelectorAll('.custom-option').forEach(opt => {
                    opt.classList.remove('selected');
                });

                // Add selected class to clicked option
                option.classList.add('selected');

                // Update display
                const value = option.getAttribute('data-value');
                selectedPageSizeSpan.textContent = value;

                // Update pagination
                rowsPerPage = parseInt(value);
                currentPage = 1;
                renderPagination();

                // Close dropdown
                customPageSizeSelect.classList.remove('open');
            });
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!customPageSizeSelect.contains(e.target)) {
                customPageSizeSelect.classList.remove('open');
            }
        });

        // ===== Modal READ
        const mRead = document.getElementById('modalRead');

        window.openRead = async function(id) {
            try {
                const res = await fetch('/riwayat/show?id=' + id);
                const result = await res.json();

                if (result.success) {
                    const d = result.data;
                    document.getElementById('r_nama').value = d.anggota_nama || 'Tidak Diketahui';
                    document.getElementById('r_nik').value = d.anggota_nik || '-';

                    // Format tanggal untuk display
                    const tanggalObj = new Date(d.tanggal);
                    const formatted = tanggalObj.toLocaleString('id-ID', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false
                    }) + ' WIB';
                    document.getElementById('r_tanggal').value = formatted;

                    document.getElementById('r_jumlah').value = d.jumlah + ' tabung';
                    document.getElementById('r_ket').value = d.keterangan || '';
                    show(mRead);
                } else {
                    showNotif(result.message, 'error');
                }
            } catch (err) {
                showNotif('Gagal memuat data', 'error');
                console.error(err);
            }
        };

        document.getElementById('btnCloseRead').addEventListener('click', () => hide(mRead));
        document.getElementById('btnCloseRead2').addEventListener('click', () => hide(mRead));

        // ===== Modal EDIT
        const mEdit = document.getElementById('modalEdit');

        window.openEdit = async function(id) {
            try {
                const res = await fetch('/riwayat/show?id=' + id);
                const result = await res.json();

                if (result.success) {
                    const d = result.data;
                    document.getElementById('e_id').value = d.id || '';
                    document.getElementById('e_anggota').value = d.anggota_id || '';
                    document.getElementById('e_tanggal').value = d.tanggal_formatted || '';
                    document.getElementById('e_jumlah').value = d.jumlah || 1;
                    document.getElementById('e_ket').value = d.keterangan || '';

                    // Trigger change untuk update max jumlah
                    const selectEvent = new Event('change');
                    document.getElementById('e_anggota').dispatchEvent(selectEvent);

                    show(mEdit);
                } else {
                    showNotif(result.message, 'error');
                }
            } catch (err) {
                showNotif('Gagal memuat data', 'error');
                console.error(err);
            }
        };

        document.getElementById('btnCloseEdit').addEventListener('click', () => hide(mEdit));
        document.getElementById('btnCancelEdit').addEventListener('click', () => hide(mEdit));

        document.getElementById('formEdit').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);

            try {
                const res = await fetch('/riwayat/update', {
                    method: 'POST',
                    body: formData
                });
                const result = await res.json();

                if (result.success) {
                    showNotif(result.message, 'success');
                    hide(mEdit);
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showNotif(result.message, 'error');
                }
            } catch (err) {
                showNotif('Terjadi kesalahan sistem', 'error');
                console.error(err);
            }
        });

        // ===== Modal DELETE
        const mDel = document.getElementById('modalDelete');
        let delId = null;

        window.openDelete = function(id, nama, tanggal) {
            delId = id;
            document.getElementById('del_info').textContent = nama + ' — ' + tanggal + ' WIB';
            show(mDel);
        };

        document.getElementById('btnCloseDel').addEventListener('click', () => hide(mDel));
        document.getElementById('btnCancelDel').addEventListener('click', () => hide(mDel));

        document.getElementById('btnYesDel').addEventListener('click', async () => {
            if (!delId) return;

            const formData = new FormData();
            formData.append('id', delId);

            try {
                const res = await fetch('/riwayat/destroy', {
                    method: 'POST',
                    body: formData
                });
                const result = await res.json();

                if (result.success) {
                    showNotif(result.message, 'success');
                    hide(mDel);
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showNotif(result.message, 'error');
                }
            } catch (err) {
                showNotif('Terjadi kesalahan sistem', 'error');
                console.error(err);
            }
        });

        // backdrop click close all modals
        backdrop.addEventListener('click', () => {
            [mRead, mEdit, mDel].forEach(m => m.classList.remove('show'));
            backdrop.classList.remove('show');
            document.body.style.overflow = '';
        });

        // Close modal with Escape key
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                [mRead, mEdit, mDel].forEach(m => m.classList.remove('show'));
                backdrop.classList.remove('show');
                document.body.style.overflow = '';
            }
        });

    })();
    // ===== Pagination System =====
    let currentPage = 1;
    let rowsPerPage = 10;
    let allRows = [];

    function initPagination() {
        allRows = Array.from(document.querySelectorAll('.data-row'));
        currentPage = 1;
        renderPagination();
    }

    function renderPagination() {
        // Filter rows based on search first
        const searchKeyword = searchInput.value.toLowerCase().trim();
        const filteredRows = allRows.filter(row => {
            if (searchKeyword === '') return true;

            const tanggal = row.getAttribute('data-tanggal') || '';
            const nik = row.getAttribute('data-nik') || '';
            const nama = row.getAttribute('data-nama') || '';
            const jumlah = row.getAttribute('data-jumlah') || '';
            const ket = row.getAttribute('data-ket') || '';

            return tanggal.includes(searchKeyword) ||
                nik.includes(searchKeyword) ||
                nama.includes(searchKeyword) ||
                jumlah.includes(searchKeyword) ||
                ket.includes(searchKeyword);
        });

        const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
        const startIndex = (currentPage - 1) * rowsPerPage;
        const endIndex = startIndex + rowsPerPage;

        // Hide all rows first
        allRows.forEach(row => row.style.display = 'none');

        // Show only rows for current page
        let visibleCount = 0;
        filteredRows.slice(startIndex, endIndex).forEach(row => {
            row.style.display = '';
            visibleCount++;
            const numberCell = row.querySelector('.row-number');
            if (numberCell) numberCell.textContent = startIndex + visibleCount;
        });

        // Handle empty state
        const noResultRow = document.getElementById('noResultRow');
        if (noResultRow) noResultRow.remove();

        if (filteredRows.length === 0 && allRows.length > 0) {
            const newNoResultRow = document.createElement('tr');
            newNoResultRow.id = 'noResultRow';
            newNoResultRow.innerHTML = `
            <td colspan="8" style="text-align: center; color: #94a3b8; padding: 40px;">
                Data tidak ditemukan. Coba kata kunci lain.
            </td>
        `;
            tableBody.appendChild(newNoResultRow);
        }

        // Create/Update pagination controls
        updatePaginationControls(totalPages, filteredRows.length);
    }

    function updatePaginationControls(totalPages, totalRows) {
        let paginationDiv = document.getElementById('paginationControls');

        if (!paginationDiv) {
            paginationDiv = document.createElement('div');
            paginationDiv.id = 'paginationControls';
            paginationDiv.style.cssText = `
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding: 16px 0;
            flex-wrap: wrap;
            gap: 12px;
        `;
            document.querySelector('.panel').appendChild(paginationDiv);
        }

        const startRow = totalRows > 0 ? ((currentPage - 1) * rowsPerPage) + 1 : 0;
        const endRow = Math.min(currentPage * rowsPerPage, totalRows);

        if (totalRows === 0) {
            paginationDiv.innerHTML = `
            <div style="color: #94a3b8; font-size: 14px;">
                Menampilkan 0 data
            </div>
        `;
        } else {
            paginationDiv.innerHTML = `
            <div style="color: #94a3b8; font-size: 14px;">
                Menampilkan ${startRow}-${endRow} dari ${totalRows} data
            </div>
            <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                <button class="pagination-btn" id="btnFirst" ${currentPage === 1 || totalPages <= 1 ? 'disabled' : ''}>
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                        <path d="M18.41 16.59L13.82 12l4.59-4.59L17 6l-6 6 6 6zM6 6h2v12H6z"/>
                    </svg>
                </button>
                <button class="pagination-btn" id="btnPrev" ${currentPage === 1 || totalPages <= 1 ? 'disabled' : ''}>
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                        <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
                    </svg>
                </button>
                <span style="color: #e5e7eb; font-size: 14px; padding: 0 8px;">
                    Halaman ${currentPage} dari ${totalPages}
                </span>
                <button class="pagination-btn" id="btnNext" ${currentPage === totalPages || totalPages <= 1 ? 'disabled' : ''}>
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                        <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
                    </svg>
                </button>
                <button class="pagination-btn" id="btnLast" ${currentPage === totalPages || totalPages <= 1 ? 'disabled' : ''}>
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                        <path d="M5.59 7.41L10.18 12l-4.59 4.59L7 18l6-6-6-6zM16 6h2v12h-2z"/>
                    </svg>
                </button>
            </div>
        `;
        }

        // Add event listeners
        document.getElementById('btnFirst')?.addEventListener('click', () => {
            currentPage = 1;
            renderPagination();
        });

        document.getElementById('btnPrev')?.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                renderPagination();
            }
        });

        document.getElementById('btnNext')?.addEventListener('click', () => {
            if (currentPage < totalPages) {
                currentPage++;
                renderPagination();
            }
        });

        document.getElementById('btnLast')?.addEventListener('click', () => {
            currentPage = totalPages;
            renderPagination();
        });
    }

    // Event Listeners
    searchInput.addEventListener('input', () => {
        currentPage = 1;
        renderPagination();
    });

    // Initialize pagination on page load
    if (allRows.length > 0 || document.querySelectorAll('.data-row').length > 0) {
        initPagination();
    }
</script>