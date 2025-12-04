<!-- ===== Page Title ===== -->
<div class="page-title">
    <h1>Kelola Data Anggota</h1>
    <div class="page-subtitle">Kelola data anggota pangkalan Anda dengan mudah.</div>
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
                placeholder="Cari NIK, Nama, RT..."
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
    <div class="toolbar-right">
        <button id="btnAdd" class="btn-primary">
            Tambah Anggota
        </button>
    </div>
</div>

<!-- ===== Panel: Tabel ===== -->
<div class="panel">
    <div class="table-wrap">
        <table class="table" id="tbl">
            <thead>
                <tr>
                    <th style="min-width: 40px;">No</th>
                    <th style="min-width: 130px;">NIK</th>
                    <th style="min-width: 130px;">No KK</th>
                    <th style="min-width: 150px;">Nama Lengkap</th>
                    <th style="min-width: 60px;">RT</th>
                    <th style="min-width: 180px;">Alamat</th>
                    <th style="min-width: 120px;">No WhatsApp</th>
                    <th style="min-width: 120px;">Keterangan</th>
                    <th style="min-width: 130px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php if (empty($anggota)): ?>
                    <tr id="emptyRow">
                        <td colspan="9" style="text-align: center; color: #94a3b8; padding: 40px;">
                            Belum ada data anggota. Klik tombol "Tambah Anggota" untuk menambahkan data.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php
                    $no = 1;
                    foreach ($anggota as $row):
                    ?>
                        <tr class="data-row"
                            data-nik="<?= strtolower(htmlspecialchars($row['nik'])) ?>"
                            data-kk="<?= strtolower(htmlspecialchars($row['kk'])) ?>"
                            data-nama="<?= strtolower(htmlspecialchars($row['nama'])) ?>"
                            data-rt="<?= strtolower(htmlspecialchars($row['rt'])) ?>"
                            data-alamat="<?= strtolower(htmlspecialchars($row['alamat'])) ?>"
                            data-wa="<?= strtolower(htmlspecialchars($row['wa'])) ?>"
                            data-ket="<?= strtolower(htmlspecialchars($row['keterangan'])) ?>">
                            <td class="text-center">
                                <div class="row-number"><?= $no++ ?></div>
                            </td>
                            <td><?= htmlspecialchars($row['nik']) ?></td>
                            <td><?= htmlspecialchars($row['kk']) ?></td>
                            <td style="font-weight: 500;"><?= htmlspecialchars($row['nama']) ?></td>
                            <td style="text-align: center;"><?= htmlspecialchars($row['rt']) ?></td>
                            <td><?= htmlspecialchars($row['alamat']) ?></td>
                            <td><?= htmlspecialchars($row['wa']) ?></td>
                            <td>
                                <?php if ($row['keterangan'] === 'Rumah Tangga'): ?>
                                    <span class="badge badge-green">Rumah Tangga</span>
                                <?php else: ?>
                                    <span class="badge badge-blue">Bisnis</span>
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
                                    <button class="act" title="Hapus" onclick="openDelete(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nama'], ENT_QUOTES) ?>', '<?= htmlspecialchars($row['nik'], ENT_QUOTES) ?>')">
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
            <div class="modal-title">Tambah Anggota</div>
            <button class="act" id="btnCloseAdd" type="button">
                <svg viewBox="0 0 24 24">
                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                </svg>
            </button>
        </div>
        <form id="formAdd" autocomplete="off">
            <div class="modal-body">
                <div>
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">NIK *</label>
                    <input class="input" name="nik" required inputmode="numeric" maxlength="16" placeholder="Masukkan NIK 16 digit">
                </div>
                <div>
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">No KK *</label>
                    <input class="input" name="kk" required inputmode="numeric" maxlength="16" placeholder="Masukkan No KK 16 digit">
                </div>
                <div>
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Nama Lengkap *</label>
                    <input class="input" name="nama" required placeholder="Masukkan nama lengkap">
                </div>
                <div>
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">RT *</label>
                    <input class="input" name="rt" required inputmode="numeric" maxlength="3" placeholder="Contoh: 001">
                </div>
                <div>
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">No WhatsApp *</label>
                    <input class="input" name="wa" required inputmode="numeric" placeholder="08xxxxxxxxxx">
                </div>
                <div class="custom-select-wrapper">
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Keterangan *</label>
                    <input type="hidden" name="keterangan" id="add_ket_hidden" value="Rumah Tangga">
                    <div class="custom-select" id="customSelectAdd">
                        <div class="custom-select-trigger">
                            <span id="add_ket_label">Rumah Tangga</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" style="fill: #cbd5e1;">
                                <path d="M7 10l5 5 5-5z" />
                            </svg>
                        </div>
                        <div class="custom-select-dropdown">
                            <div class="custom-select-option" data-value="Rumah Tangga">Rumah Tangga</div>
                            <div class="custom-select-option" data-value="Bisnis">Bisnis</div>
                        </div>
                    </div>
                </div>
                <div class="full-row">
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Alamat Lengkap *</label>
                    <textarea class="textarea" name="alamat" required placeholder="Tulis alamat lengkap..."></textarea>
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
            <div class="modal-title">Detail Anggota</div>
            <button class="act" id="btnCloseRead" type="button">
                <svg viewBox="0 0 24 24">
                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <div>
                <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">NIK</label>
                <input class="input" id="r_nik" readonly>
            </div>
            <div>
                <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">No KK</label>
                <input class="input" id="r_kk" readonly>
            </div>
            <div>
                <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Nama Lengkap</label>
                <input class="input" id="r_nama" readonly>
            </div>
            <div>
                <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">RT</label>
                <input class="input" id="r_rt" readonly>
            </div>
            <div>
                <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">No WhatsApp</label>
                <input class="input" id="r_wa" readonly>
            </div>
            <div>
                <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Keterangan</label>
                <input class="input" id="r_ket" readonly>
            </div>
            <div class="full-row">
                <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Alamat Lengkap</label>
                <textarea class="textarea" id="r_alamat" readonly></textarea>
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
            <div class="modal-title">Edit Anggota</div>
            <button class="act" id="btnCloseEdit" type="button">
                <svg viewBox="0 0 24 24">
                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                </svg>
            </button>
        </div>
        <form id="formEdit" autocomplete="off">
            <input type="hidden" name="id" id="e_id">
            <div class="modal-body">
                <div>
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">NIK *</label>
                    <input class="input" name="nik" id="e_nik" required inputmode="numeric" maxlength="16">
                </div>
                <div>
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">No KK *</label>
                    <input class="input" name="kk" id="e_kk" required inputmode="numeric" maxlength="16">
                </div>
                <div>
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Nama Lengkap *</label>
                    <input class="input" name="nama" id="e_nama" required>
                </div>
                <div>
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">RT *</label>
                    <input class="input" name="rt" id="e_rt" required inputmode="numeric" maxlength="3">
                </div>
                <div>
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">No WhatsApp *</label>
                    <input class="input" name="wa" id="e_wa" required inputmode="numeric">
                </div>
                <div class="custom-select-wrapper">
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Keterangan *</label>
                    <input type="hidden" name="keterangan" id="edit_ket_hidden" value="Rumah Tangga">
                    <div class="custom-select" id="customSelectEdit">
                        <div class="custom-select-trigger">
                            <span id="edit_ket_label">Rumah Tangga</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" style="fill: #cbd5e1;">
                                <path d="M7 10l5 5 5-5z" />
                            </svg>
                        </div>
                        <div class="custom-select-dropdown">
                            <div class="custom-select-option" data-value="Rumah Tangga">Rumah Tangga</div>
                            <div class="custom-select-option" data-value="Bisnis">Bisnis</div>
                        </div>
                    </div>
                </div>
                <div class="full-row">
                    <label style="color: #94a3b8; font-size: 13px; margin-bottom: 4px; display: block;">Alamat Lengkap *</label>
                    <textarea class="textarea" name="alamat" id="e_alamat" required></textarea>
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
            <div class="modal-title">Hapus Anggota</div>
            <button class="act" id="btnCloseDel" type="button">
                <svg viewBox="0 0 24 24">
                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                </svg>
            </button>
        </div>
        <div style="margin-bottom: 16px;">
            <p style="color: #e5e7eb; margin: 0;">Yakin ingin menghapus data anggota berikut?</p>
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
        const emptyRow = document.getElementById('emptyRow');

        searchInput.addEventListener('input', (e) => {
            const keyword = e.target.value.toLowerCase().trim();
            let visibleCount = 0;

            dataRows.forEach(row => {
                const nik = row.getAttribute('data-nik') || '';
                const kk = row.getAttribute('data-kk') || '';
                const nama = row.getAttribute('data-nama') || '';
                const rt = row.getAttribute('data-rt') || '';
                const alamat = row.getAttribute('data-alamat') || '';
                const wa = row.getAttribute('data-wa') || '';
                const ket = row.getAttribute('data-ket') || '';

                const match = nik.includes(keyword) ||
                    kk.includes(keyword) ||
                    nama.includes(keyword) ||
                    rt.includes(keyword) ||
                    alamat.includes(keyword) ||
                    wa.includes(keyword) ||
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
                <td colspan="9" style="text-align: center; color: #94a3b8; padding: 40px;">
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

        // ===== Custom Select for Keterangan
        function initCustomSelect(selectId, hiddenId, labelId) {
            const customSelect = document.getElementById(selectId);
            if (!customSelect) return;

            const trigger = customSelect.querySelector('.custom-select-trigger');
            const dropdown = customSelect.querySelector('.custom-select-dropdown');
            const options = customSelect.querySelectorAll('.custom-select-option');
            const hidden = document.getElementById(hiddenId);
            const label = document.getElementById(labelId);

            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                customSelect.classList.toggle('open');

                document.querySelectorAll('.custom-select').forEach(sel => {
                    if (sel !== customSelect) sel.classList.remove('open');
                });
            });

            options.forEach(option => {
                option.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const value = option.getAttribute('data-value');
                    hidden.value = value;
                    label.textContent = value;
                    customSelect.classList.remove('open');
                });
            });

            document.addEventListener('click', (e) => {
                if (!customSelect.contains(e.target)) {
                    customSelect.classList.remove('open');
                }
            });
        }

        initCustomSelect('customSelectAdd', 'add_ket_hidden', 'add_ket_label');
        initCustomSelect('customSelectEdit', 'edit_ket_hidden', 'edit_ket_label');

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

        // ===== Modal Tambah
        const mAdd = document.getElementById('modalAdd');
        document.getElementById('btnAdd').addEventListener('click', () => {
            document.getElementById('formAdd').reset();
            document.getElementById('add_ket_hidden').value = 'Rumah Tangga';
            document.getElementById('add_ket_label').textContent = 'Rumah Tangga';
            show(mAdd);
        });
        document.getElementById('btnCloseAdd').addEventListener('click', () => hide(mAdd));
        document.getElementById('btnCancelAdd').addEventListener('click', () => hide(mAdd));

        document.getElementById('formAdd').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);

            try {
                const res = await fetch('/anggota/store', {
                    method: 'POST',
                    body: formData
                });
                const result = await res.json();

                if (result.success) {
                    showNotif(result.message, 'success');
                    hide(mAdd);
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showNotif(result.message, 'error');
                }
            } catch (err) {
                showNotif('Terjadi kesalahan sistem', 'error');
                console.error(err);
            }
        });

        // ===== Modal READ
        const mRead = document.getElementById('modalRead');

        window.openRead = async function(id) {
            try {
                const res = await fetch('/anggota/show?id=' + id);
                const result = await res.json();

                if (result.success) {
                    const d = result.data;
                    document.getElementById('r_nik').value = d.nik || '';
                    document.getElementById('r_kk').value = d.kk || '';
                    document.getElementById('r_nama').value = d.nama || '';
                    document.getElementById('r_rt').value = d.rt || '';
                    document.getElementById('r_wa').value = d.wa || '';
                    document.getElementById('r_ket').value = d.keterangan || '';
                    document.getElementById('r_alamat').value = d.alamat || '';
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
                const res = await fetch('/anggota/show?id=' + id);
                const result = await res.json();

                if (result.success) {
                    const d = result.data;
                    document.getElementById('e_id').value = d.id || '';
                    document.getElementById('e_nik').value = d.nik || '';
                    document.getElementById('e_kk').value = d.kk || '';
                    document.getElementById('e_nama').value = d.nama || '';
                    document.getElementById('e_rt').value = d.rt || '';
                    document.getElementById('e_wa').value = d.wa || '';
                    document.getElementById('e_alamat').value = d.alamat || '';

                    const ketValue = d.keterangan || 'Rumah Tangga';
                    document.getElementById('edit_ket_hidden').value = ketValue;
                    document.getElementById('edit_ket_label').textContent = ketValue;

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
                const res = await fetch('/anggota/update', {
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

        window.openDelete = function(id, nama, nik) {
            delId = id;
            document.getElementById('del_info').textContent = nama + ' — NIK ' + nik;
            show(mDel);
        };

        document.getElementById('btnCloseDel').addEventListener('click', () => hide(mDel));
        document.getElementById('btnCancelDel').addEventListener('click', () => hide(mDel));

        document.getElementById('btnYesDel').addEventListener('click', async () => {
            if (!delId) return;

            const formData = new FormData();
            formData.append('id', delId);

            try {
                const res = await fetch('/anggota/destroy', {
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
            [mAdd, mRead, mEdit, mDel].forEach(m => m.classList.remove('show'));
            backdrop.classList.remove('show');
            document.body.style.overflow = '';
        });

        // Close modal with Escape key
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                [mAdd, mRead, mEdit, mDel].forEach(m => m.classList.remove('show'));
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

            const nik = row.getAttribute('data-nik') || '';
            const kk = row.getAttribute('data-kk') || '';
            const nama = row.getAttribute('data-nama') || '';
            const rt = row.getAttribute('data-rt') || '';
            const alamat = row.getAttribute('data-alamat') || '';
            const wa = row.getAttribute('data-wa') || '';
            const ket = row.getAttribute('data-ket') || '';

            return nik.includes(searchKeyword) ||
                kk.includes(searchKeyword) ||
                nama.includes(searchKeyword) ||
                rt.includes(searchKeyword) ||
                alamat.includes(searchKeyword) ||
                wa.includes(searchKeyword) ||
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
            <td colspan="9" style="text-align: center; color: #94a3b8; padding: 40px;">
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