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

<!-- ===== Page Header ===== -->
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Dashboard Admin</h1>
        <p class="admin-page-subtitle">Selamat datang kembali! Pantau aktivitas sistem secara real-time.</p>
    </div>
</div>

<!-- ===== Stats Cards ===== -->
<div class="admin-stats-grid">
    <div class="admin-stat-card stat-primary">
        <div class="stat-icon-wrapper">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                </svg>
            </div>
        </div>
        <div class="stat-content">
            <div class="stat-label">Total Pangkalan</div>
            <div class="stat-value"><?= (int)$totalPangkalan ?></div>
            <div class="stat-description">Pangkalan aktif terdaftar</div>
        </div>
        <div class="stat-badge badge-success">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
            </svg>
            Active
        </div>
    </div>

    <div class="admin-stat-card stat-warning">
        <div class="stat-icon-wrapper">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 6v6l4 2" stroke="white" stroke-width="2" />
                </svg>
            </div>
        </div>
        <div class="stat-content">
            <div class="stat-label">Pendaftaran Pending</div>
            <div class="stat-value"><?= (int)$totalPengajuan ?></div>
            <div class="stat-description">Menunggu persetujuan</div>
        </div>
        <?php if ($totalPengajuan > 0): ?>
            <div class="stat-badge badge-warning">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
                </svg>
                Pending
            </div>
        <?php else: ?>
            <div class="stat-badge badge-info">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                </svg>
                Clear
            </div>
        <?php endif; ?>
    </div>

</div>

<!-- ===== Quick Actions ===== -->
<?php if ($totalPengajuan > 0): ?>
    <div class="admin-alert">
        <div class="alert-icon">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
            </svg>
        </div>
        <div class="alert-content">
            <div class="alert-title">Perhatian!</div>
            <div class="alert-message">
                Terdapat <strong><?= $totalPengajuan ?> pendaftaran baru</strong> yang menunggu persetujuan Anda.
                Segera review untuk memberikan akses kepada pangkalan gas baru.
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- ===== Main Panel ===== -->
<div class="admin-panel">
    <div class="panel-header-advanced">
        <div class="panel-header-left">
            <div class="panel-icon">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z" />
                </svg>
            </div>
            <div>
                <h2 class="panel-title-large">Pendaftaran Pending</h2>
                <p class="panel-subtitle-large">Review data pendaftaran dan berikan keputusan</p>
            </div>
        </div>
        <div class="panel-header-right" style="display: flex; align-items: center; gap: 16px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <label style="color: #94a3b8; white-space: nowrap; font-size: 14px;">Tampilkan:</label>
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
            <div class="filter-tabs">
                <button type="button" class="filter-tab active" id="sortDesc">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                        <path d="M7 10l5 5 5-5z" />
                    </svg>
                    Terbaru
                </button>
                <button type="button" class="filter-tab" id="sortAsc">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                        <path d="M7 14l5-5 5 5z" />
                    </svg>
                    Terlama
                </button>
            </div>
        </div>
    </div>

    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th style="min-width: 140px;">NIP</th>
                    <th style="min-width: 200px;">Email</th>
                    <th style="min-width: 140px;">Username</th>
                    <th style="min-width: 160px;">Tanggal Daftar</th>
                    <th style="width: 100px; text-align: center;">Dokumen</th>
                    <th style="width: 160px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php if (empty($pending)): ?>
                    <tr id="emptyRow">
                        <td colspan="7" class="admin-empty-state">
                            <div class="empty-icon">
                                <svg viewBox="0 0 24 24" width="64" height="64" fill="currentColor">
                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                </svg>
                            </div>
                            <div class="empty-title">Semua Bersih!</div>
                            <div class="empty-message">Tidak ada pengajuan pendaftaran yang menunggu persetujuan.</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php
                    $no = 1;
                    foreach ($pending as $row):
                        // Format tanggal
                        $tanggal = date('d M Y, H:i', strtotime($row['created_at']));
                        $timestamp = strtotime($row['created_at']);
                    ?>
                        <tr class="admin-table-row data-row"
                            data-timestamp="<?= $timestamp ?>"
                            data-nip="<?= strtolower(htmlspecialchars($row['nip'] ?? '')) ?>"
                            data-email="<?= strtolower(htmlspecialchars($row['email'] ?? '')) ?>"
                            data-username="<?= strtolower(htmlspecialchars($row['username'] ?? '')) ?>">
                            <td class="text-center">
                                <div class="row-number"><?= $no++ ?></div>
                            </td>
                            <td>
                                <div class="data-nip"><?= htmlspecialchars($row['nip'] ?? '') ?></div>
                            </td>
                            <td>
                                <div class="data-email"><?= htmlspecialchars($row['email'] ?? '') ?></div>
                            </td>
                            <td>
                                <div class="data-username">
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
                                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                                    </svg>
                                    <?= htmlspecialchars($row['username'] ?? '') ?>
                                </div>
                            </td>
                            <td>
                                <div class="data-date">
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
                                        <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z" />
                                    </svg>
                                    <?= $tanggal ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php if (!empty($row['doc_path'])): ?>
                                    <button type="button" class="action-btn btn-view" title="Lihat Dokumen"
                                        onclick="showDocModal('<?= htmlspecialchars($row['doc_path']) ?>', '<?= htmlspecialchars($row['username']) ?>')">
                                        <svg viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" />
                                        </svg>
                                    </button>
                                <?php else: ?>
                                    <button class="action-btn btn-disabled" disabled title="Tidak ada dokumen">
                                        <svg viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
                                        </svg>
                                    </button>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    <button type="button" class="action-btn btn-approve" title="Setujui"
                                        onclick="showModal('approve', <?= (int)$row['id'] ?>, '<?= htmlspecialchars($row['username']) ?>')">
                                        <svg viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                        </svg>
                                    </button>
                                    <button type="button" class="action-btn btn-reject" title="Tolak"
                                        onclick="showModal('reject', <?= (int)$row['id'] ?>, '<?= htmlspecialchars($row['username']) ?>')">
                                        <svg viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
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

    <!-- Pagination (Client-side) -->
    <div id="paginationContainer"></div>
    <?php if (false): ?>
        <div class="admin-pagination">
            <div class="pagination-info">
                <?php
                $startRow = (($page - 1) * $perPage) + 1;
                $endRow = min($page * $perPage, $totalRows);
                ?>
                Menampilkan <strong><?= $startRow ?>-<?= $endRow ?></strong> dari <strong><?= $totalRows ?></strong> data
            </div>

            <div class="pagination-controls">
                <?php $qsSort = $sort === 'desc' ? 'desc' : 'asc'; ?>

                <?php if ($page > 1): ?>
                    <a href="?page=1&sort=<?= $qsSort ?>" class="pagination-btn" title="Halaman Pertama">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                            <path d="M18.41 16.59L13.82 12l4.59-4.59L17 6l-6 6 6 6zM6 6h2v12H6z" />
                        </svg>
                    </a>
                    <a href="?page=<?= $page - 1 ?>&sort=<?= $qsSort ?>" class="pagination-btn" title="Sebelumnya">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                            <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z" />
                        </svg>
                    </a>
                <?php else: ?>
                    <span class="pagination-btn disabled">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                            <path d="M18.41 16.59L13.82 12l4.59-4.59L17 6l-6 6 6 6zM6 6h2v12H6z" />
                        </svg>
                    </span>
                    <span class="pagination-btn disabled">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                            <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z" />
                        </svg>
                    </span>
                <?php endif; ?>

                <?php
                $startPage = max(1, $page - 2);
                $endPage = min($totalPages, $page + 2);

                if ($startPage > 1) {
                    echo '<a href="?page=1&sort=' . $qsSort . '" class="pagination-number">1</a>';
                    if ($startPage > 2) echo '<span class="pagination-dots">...</span>';
                }

                for ($i = $startPage; $i <= $endPage; $i++): ?>
                    <a href="?page=<?= $i ?>&sort=<?= $qsSort ?>"
                        class="pagination-number <?= $i === $page ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor;

                if ($endPage < $totalPages) {
                    if ($endPage < $totalPages - 1) echo '<span class="pagination-dots">...</span>';
                    echo '<a href="?page=' . $totalPages . '&sort=' . $qsSort . '" class="pagination-number">' . $totalPages . '</a>';
                }
                ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>&sort=<?= $qsSort ?>" class="pagination-btn" title="Berikutnya">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                            <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z" />
                        </svg>
                    </a>
                    <a href="?page=<?= $totalPages ?>&sort=<?= $qsSort ?>" class="pagination-btn" title="Halaman Terakhir">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                            <path d="M5.59 7.41L10.18 12l-4.59 4.59L7 18l6-6-6-6zM16 6h2v12h-2z" />
                        </svg>
                    </a>
                <?php else: ?>
                    <span class="pagination-btn disabled">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                            <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z" />
                        </svg>
                    </span>
                    <span class="pagination-btn disabled">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                            <path d="M5.59 7.41L10.18 12l-4.59 4.59L7 18l6-6-6-6zM16 6h2v12h-2z" />
                        </svg>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    <?php elseif (!empty($totalRows)): ?>
        <div class="admin-pagination">
            <div class="pagination-info">
                Menampilkan <strong><?= $totalRows ?></strong> data
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- ===== Modal Konfirmasi ===== -->
<div class="modal-backdrop" id="backdrop"></div>
<div class="modal" id="modalConfirm">
    <div class="confirm-modal-card">
        <button type="button" class="confirm-modal-close" onclick="closeModal()">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
            </svg>
        </button>

        <div class="confirm-modal-icon" id="modalIcon">
            <svg viewBox="0 0 24 24" width="32" height="32" fill="currentColor">
                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
            </svg>
        </div>

        <h3 class="confirm-modal-title" id="modalTitle">Konfirmasi</h3>
        <p class="confirm-modal-message" id="modalMessage">Apakah Anda yakin?</p>

        <div class="confirm-modal-actions">
            <button type="button" class="confirm-btn confirm-btn-cancel" onclick="closeModal()">Batal</button>
            <form id="modalForm" method="POST" style="display: inline;">
                <input type="hidden" name="id" id="modalUserId">
                <button type="submit" class="confirm-btn confirm-btn-primary" id="modalConfirmBtn">Konfirmasi</button>
            </form>
        </div>
    </div>
</div>

<style>
/* Clean & Modern Confirm Modal */
.confirm-modal-card {
    position: relative;
    width: 100%;
    max-width: 420px;
    background: #0f172a;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
    text-align: center;
}

.confirm-modal-close {
    position: absolute;
    top: 16px;
    right: 16px;
    width: 32px;
    height: 32px;
    border: none;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 8px;
    color: #94a3b8;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.confirm-modal-close:hover {
    background: rgba(255, 255, 255, 0.1);
    color: #e5e7eb;
}

.confirm-modal-icon {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    transition: all 0.3s;
}

.confirm-modal-title {
    font-size: 22px;
    font-weight: 600;
    color: #fff;
    margin: 0 0 12px 0;
}

.confirm-modal-message {
    font-size: 14px;
    color: #94a3b8;
    line-height: 1.6;
    margin: 0 0 28px 0;
}

.confirm-modal-actions {
    display: flex;
    gap: 12px;
    justify-content: center;
}

.confirm-btn {
    flex: 1;
    padding: 12px 24px;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    font-family: 'Poppins', sans-serif;
}

.confirm-btn-cancel {
    background: rgba(255, 255, 255, 0.05);
    color: #94a3b8;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.confirm-btn-cancel:hover {
    background: rgba(255, 255, 255, 0.08);
    color: #e5e7eb;
}

.confirm-btn-primary {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

.confirm-btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
}

.confirm-btn-primary.btn-success {
    background: linear-gradient(135deg, #10b981, #059669);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

.confirm-btn-primary.btn-success:hover {
    box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
}

.confirm-btn-primary.btn-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

.confirm-btn-primary.btn-danger:hover {
    box-shadow: 0 6px 16px rgba(239, 68, 68, 0.4);
}

@media (max-width: 500px) {
    .confirm-modal-card {
        padding: 24px;
        max-width: 90%;
    }

    .confirm-modal-actions {
        flex-direction: column;
    }
}
</style>

<!-- ===== Modal Preview Dokumen ===== -->
<div class="modal" id="modalDoc">
    <div class="modal-card modal-doc-preview">
        <div class="modal-header-modern">
            <div>
                <h3 class="modal-title-doc">Lampiran Dokumen</h3>
                <p class="modal-subtitle-doc" id="docUsername"></p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeDocModal()">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                </svg>
            </button>
        </div>
        <div class="doc-preview-container" id="docContainer">
            <!-- Preview akan dimuat di sini -->
        </div>
        <div class="modal-footer-modern">
            <a id="docDownloadBtn" href="#" download class="btn-modern btn-download">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3" />
                </svg>
                Download Dokumen
            </a>
            <button type="button" class="btn-modern btn-primary" onclick="closeDocModal()">Tutup</button>
        </div>
    </div>
</div>

<style>
    /* Doc Preview Specific Styles */
    .doc-preview-container {
        border-radius: 8px;
        background: rgba(0, 0, 0, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 500px;
        overflow: hidden;
        margin: 20px 0;
    }

    .doc-preview-container iframe {
        width: 100%;
        height: 70vh;
        border: none;
        border-radius: 8px;
    }

    .doc-preview-container img {
        max-width: 100%;
        max-height: 70vh;
        object-fit: contain;
        border-radius: 8px;
    }
</style>

<script>
    // ===== Modal Functions =====
    function showModal(action, userId, username) {
        const backdrop = document.getElementById('backdrop');
        const modal = document.getElementById('modalConfirm');
        const title = document.getElementById('modalTitle');
        const message = document.getElementById('modalMessage');
        const form = document.getElementById('modalForm');
        const confirmBtn = document.getElementById('modalConfirmBtn');
        const userIdInput = document.getElementById('modalUserId');
        const modalIcon = document.getElementById('modalIcon');

        userIdInput.value = userId;

        if (action === 'approve') {
            title.textContent = 'Setujui Pendaftaran';
            message.textContent = `Apakah Anda yakin ingin menyetujui pendaftaran ${username}?`;
            form.action = '/admin/approve';
            confirmBtn.textContent = 'Ya, Setujui';
            confirmBtn.classList.remove('btn-danger');
            confirmBtn.classList.add('btn-success');
            modalIcon.innerHTML = '<svg viewBox="0 0 24 24" width="32" height="32" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>';
            modalIcon.style.background = 'rgba(16, 185, 129, 0.15)';
            modalIcon.style.color = '#10b981';
        } else {
            title.textContent = 'Tolak Pendaftaran';
            message.textContent = `Apakah Anda yakin ingin menolak pendaftaran ${username}?`;
            form.action = '/admin/reject';
            confirmBtn.textContent = 'Ya, Tolak';
            confirmBtn.classList.remove('btn-success');
            confirmBtn.classList.add('btn-danger');
            modalIcon.innerHTML = '<svg viewBox="0 0 24 24" width="32" height="32" fill="currentColor"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>';
            modalIcon.style.background = 'rgba(239, 68, 68, 0.15)';
            modalIcon.style.color = '#ef4444';
        }

        backdrop.classList.add('show');
        modal.classList.add('show');
    }

    function closeModal() {
        document.getElementById('backdrop').classList.remove('show');
        document.getElementById('modalConfirm').classList.remove('show');
    }

    function showDocModal(docPath, username) {
        const backdrop = document.getElementById('backdrop');
        const modal = document.getElementById('modalDoc');
        const container = document.getElementById('docContainer');
        const usernameEl = document.getElementById('docUsername');
        const downloadBtn = document.getElementById('docDownloadBtn');

        usernameEl.textContent = 'User: ' + username;
        downloadBtn.href = '/' + docPath;
        downloadBtn.download = docPath.split('/').pop();

        container.innerHTML = '<div style="color: #94a3b8;">Memuat dokumen...</div>';

        const ext = docPath.split('.').pop().toLowerCase();
        const fullPath = '/' + docPath;

        setTimeout(() => {
            container.innerHTML = '';

            if (ext === 'pdf') {
                const iframe = document.createElement('iframe');
                iframe.src = fullPath;
                container.appendChild(iframe);
            } else if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) {
                const img = document.createElement('img');
                img.src = fullPath;
                img.alt = 'Lampiran Dokumen';
                container.appendChild(img);
            } else {
                container.innerHTML = '<div style="color: #94a3b8; text-align: center; padding: 40px;">Format file tidak dapat di-preview. Silakan download untuk melihat.</div>';
            }
        }, 300);

        backdrop.classList.add('show');
        modal.classList.add('show');
    }

    function closeDocModal() {
        document.getElementById('backdrop').classList.remove('show');
        document.getElementById('modalDoc').classList.remove('show');
    }

    document.getElementById('backdrop').addEventListener('click', () => {
        closeModal();
        closeDocModal();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
            closeDocModal();
        }
    });

    // ===== Client-Side Pagination System =====
    let currentPage = 1;
    let rowsPerPage = 10;
    let allRows = [];
    let currentSort = 'desc'; // desc = terbaru, asc = terlama

    function initPagination() {
        allRows = Array.from(document.querySelectorAll('.data-row'));
        renderPagination();
    }

    function renderPagination() {
        const tableBody = document.getElementById('tableBody');

        // Sort rows based on timestamp
        let sortedRows = [...allRows];
        sortedRows.sort((a, b) => {
            const timeA = parseInt(a.getAttribute('data-timestamp'));
            const timeB = parseInt(b.getAttribute('data-timestamp'));
            // desc = newest first (larger timestamps first)
            // asc = oldest first (smaller timestamps first)
            return currentSort === 'desc' ? timeB - timeA : timeA - timeB;
        });

        const totalPages = Math.ceil(sortedRows.length / rowsPerPage);
        const startIndex = (currentPage - 1) * rowsPerPage;
        const endIndex = startIndex + rowsPerPage;

        // Hide all rows first
        allRows.forEach(row => row.style.display = 'none');

        // Reorder and show rows for current page
        sortedRows.slice(startIndex, endIndex).forEach((row, index) => {
            row.style.display = '';
            const numberCell = row.querySelector('.row-number');
            if (numberCell) numberCell.textContent = startIndex + index + 1;
            // Reorder in DOM for proper visual sorting
            tableBody.appendChild(row);
        });

        // Update pagination controls
        updatePaginationControls(totalPages, sortedRows.length);
    }

    function updatePaginationControls(totalPages, totalRows) {
        const container = document.getElementById('paginationContainer');

        if (totalPages <= 1 && totalRows > 0) {
            container.innerHTML = `
                <div class="admin-pagination">
                    <div class="pagination-info">Menampilkan <strong>${totalRows}</strong> data</div>
                </div>
            `;
            return;
        }

        if (totalRows === 0) {
            container.innerHTML = '';
            return;
        }

        const startRow = ((currentPage - 1) * rowsPerPage) + 1;
        const endRow = Math.min(currentPage * rowsPerPage, totalRows);

        let paginationHTML = `
            <div class="admin-pagination">
                <div class="pagination-info">
                    Menampilkan <strong>${startRow}-${endRow}</strong> dari <strong>${totalRows}</strong> data
                </div>
                <div class="pagination-controls">
                    <button class="pagination-btn" id="btnFirst" ${currentPage === 1 ? 'disabled' : ''} title="Halaman Pertama">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                            <path d="M18.41 16.59L13.82 12l4.59-4.59L17 6l-6 6 6 6zM6 6h2v12H6z"/>
                        </svg>
                    </button>
                    <button class="pagination-btn" id="btnPrev" ${currentPage === 1 ? 'disabled' : ''} title="Sebelumnya">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                            <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
                        </svg>
                    </button>
        `;

        // Page numbers
        const startPage = Math.max(1, currentPage - 2);
        const endPage = Math.min(totalPages, currentPage + 2);

        if (startPage > 1) {
            paginationHTML += `<button class="pagination-number" data-page="1">1</button>`;
            if (startPage > 2) paginationHTML += `<span class="pagination-dots">...</span>`;
        }

        for (let i = startPage; i <= endPage; i++) {
            paginationHTML += `<button class="pagination-number ${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
        }

        if (endPage < totalPages) {
            if (endPage < totalPages - 1) paginationHTML += `<span class="pagination-dots">...</span>`;
            paginationHTML += `<button class="pagination-number" data-page="${totalPages}">${totalPages}</button>`;
        }

        paginationHTML += `
                    <button class="pagination-btn" id="btnNext" ${currentPage === totalPages ? 'disabled' : ''} title="Berikutnya">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                            <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
                        </svg>
                    </button>
                    <button class="pagination-btn" id="btnLast" ${currentPage === totalPages ? 'disabled' : ''} title="Halaman Terakhir">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                            <path d="M5.59 7.41L10.18 12l-4.59 4.59L7 18l6-6-6-6zM16 6h2v12h-2z"/>
                        </svg>
                    </button>
                </div>
            </div>
        `;

        container.innerHTML = paginationHTML;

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

        document.querySelectorAll('.pagination-number').forEach(btn => {
            btn.addEventListener('click', () => {
                currentPage = parseInt(btn.getAttribute('data-page'));
                renderPagination();
            });
        });
    }

    // ===== Custom Dropdown for Page Size =====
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

    // ===== Sort Functionality =====
    const sortDesc = document.getElementById('sortDesc');
    const sortAsc = document.getElementById('sortAsc');

    sortDesc.addEventListener('click', () => {
        currentSort = 'desc';
        sortDesc.classList.add('active');
        sortAsc.classList.remove('active');
        currentPage = 1;
        renderPagination();
    });

    sortAsc.addEventListener('click', () => {
        currentSort = 'asc';
        sortAsc.classList.add('active');
        sortDesc.classList.remove('active');
        currentPage = 1;
        renderPagination();
    });

    // Initialize pagination on page load
    if (allRows.length > 0 || document.querySelectorAll('.data-row').length > 0) {
        initPagination();
    }
</script>