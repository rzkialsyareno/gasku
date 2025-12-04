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

<!-- Page Header -->
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Kelola Pangkalan</h1>
        <p class="admin-page-subtitle">Kelola data pangkalan gas yang terdaftar di sistem.</p>
    </div>
</div>

<!-- Stats Overview -->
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
            <div class="stat-description">Semua pangkalan terdaftar</div>
        </div>
    </div>

    <div class="admin-stat-card stat-success">
        <div class="stat-icon-wrapper">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                </svg>
            </div>
        </div>
        <div class="stat-content">
            <div class="stat-label">Pangkalan Aktif</div>
            <div class="stat-value"><?= (int)$totalAktif ?></div>
            <div class="stat-description">Dapat melakukan transaksi</div>
        </div>
        <div class="stat-badge badge-success">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
                <circle cx="12" cy="12" r="10" />
            </svg>
            Active
        </div>
    </div>

    <div class="admin-stat-card stat-danger">
        <div class="stat-icon-wrapper">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
                </svg>
            </div>
        </div>
        <div class="stat-content">
            <div class="stat-label">Pangkalan Nonaktif</div>
            <div class="stat-value"><?= (int)$totalNonaktif ?></div>
            <div class="stat-description">Dinonaktifkan sementara</div>
        </div>
        <div class="stat-badge badge-danger">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
                <circle cx="12" cy="12" r="10" />
            </svg>
            Inactive
        </div>
    </div>
</div>

<!-- Main Panel -->
<div class="admin-panel">
    <div class="panel-header-advanced">
        <div class="panel-header-left">
            <div class="panel-icon">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z" />
                </svg>
            </div>
            <div>
                <h2 class="panel-title-large">Daftar Pangkalan</h2>
                <p class="panel-subtitle-large">Kelola status dan informasi pangkalan</p>
            </div>
        </div>
    </div>

    <!-- Toolbar with Search and Filters -->
    <div class="table-toolbar">
        <div class="toolbar-left">
            <div class="search-box">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                    <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z" />
                </svg>
                <input type="text" id="searchInput" placeholder="Cari NIP, Email, Username..." class="search-input">
            </div>
        </div>

        <div class="toolbar-right">
            <!-- Per Page Selector -->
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

            <!-- Status Filter Tabs -->
            <div class="filter-tabs">
                <button type="button" class="filter-tab active" id="filterAll" data-status="all">
                    Semua
                </button>
                <button type="button" class="filter-tab" id="filterActive" data-status="active">
                    Aktif
                </button>
                <button type="button" class="filter-tab" id="filterInactive" data-status="inactive">
                    Nonaktif
                </button>
            </div>
        </div>
    </div>

    <div class="admin-table-container">
        <table class="admin-table" id="pangkalanTable">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th style="min-width: 140px;">NIP</th>
                    <th style="min-width: 200px;">Email</th>
                    <th style="min-width: 140px;">Username</th>
                    <th style="min-width: 140px;">Total Anggota</th>
                    <th style="min-width: 160px;">Terakhir Login</th>
                    <th style="width: 120px; text-align: center;">Status</th>
                    <th style="width: 140px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php if (empty($pangkalan)): ?>
                    <tr>
                        <td colspan="8" class="admin-empty-state">
                            <div class="empty-icon">
                                <svg viewBox="0 0 24 24" width="64" height="64" fill="currentColor">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
                                </svg>
                            </div>
                            <div class="empty-title">Tidak Ada Data</div>
                            <div class="empty-message">Belum ada pangkalan yang terdaftar di sistem.</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php
                    $no = 1;
                    foreach ($pangkalan as $row):
                        $lastLogin = $row['last_login'] ? date('d M Y, H:i', strtotime($row['last_login'])) : 'Belum pernah';
                        $isActive = (int)$row['is_active'] === 1;
                        $timestamp = strtotime($row['created_at']);
                    ?>
                        <tr class="admin-table-row data-row"
                            data-timestamp="<?= $timestamp ?>"
                            data-active="<?= $isActive ? '1' : '0' ?>"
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
                            <td class="text-center">
                                <div class="stat-badge-mini badge-info">
                                    <svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor">
                                        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z" />
                                    </svg>
                                    <?= (int)$row['total_anggota'] ?>
                                </div>
                            </td>
                            <td>
                                <div class="data-date">
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
                                        <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z" />
                                    </svg>
                                    <?= $lastLogin ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php if ($isActive): ?>
                                    <span class="status-badge status-active">
                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
                                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                        </svg>
                                        Aktif
                                    </span>
                                <?php else: ?>
                                    <span class="status-badge status-inactive">
                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
                                        </svg>
                                        Nonaktif
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    <button type="button" class="action-btn btn-view" title="Detail"
                                        onclick="showDetailModal(<?= htmlspecialchars(json_encode($row)) ?>)">
                                        <svg viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" />
                                        </svg>
                                    </button>
                                    <?php if ($isActive): ?>
                                        <button type="button" class="action-btn btn-reject" title="Nonaktifkan"
                                            onclick="showToggleModal('deactivate', <?= (int)$row['id'] ?>, '<?= htmlspecialchars($row['username']) ?>')">
                                            <svg viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8 0-1.85.63-3.55 1.69-4.9L16.9 18.31C15.55 19.37 13.85 20 12 20zm6.31-3.1L7.1 5.69C8.45 4.63 10.15 4 12 4c4.42 0 8 3.58 8 8 0 1.85-.63 3.55-1.69 4.9z" />
                                            </svg>
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="action-btn btn-approve" title="Aktifkan"
                                            onclick="showToggleModal('activate', <?= (int)$row['id'] ?>, '<?= htmlspecialchars($row['username']) ?>')">
                                            <svg viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                            </svg>
                                        </button>
                                    <?php endif; ?>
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
</div>

<!-- Modal Toggle Status -->
<div class="modal-backdrop" id="backdrop"></div>
<div class="modal" id="modalToggle">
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
                <input type="hidden" name="pangkalan_id" id="modalPangkalanId">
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

<!-- Modal Detail Pangkalan -->
<div class="modal" id="modalDetail">
    <div class="modal-card modal-detail">
        <div class="modal-header-modern">
            <div>
                <h3 class="modal-title-doc">Detail Pangkalan</h3>
                <p class="modal-subtitle-doc" id="detailUsername"></p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeDetailModal()">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                </svg>
            </button>
        </div>
        <div class="detail-content">
            <div class="detail-section">
                <h4 class="detail-section-title">Informasi Akun</h4>
                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">NIP</div>
                        <div class="detail-value" id="detailNip"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Email</div>
                        <div class="detail-value" id="detailEmail"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Username</div>
                        <div class="detail-value" id="detailUsernameValue"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Status</div>
                        <div class="detail-value" id="detailStatus"></div>
                    </div>
                </div>
            </div>

            <div class="detail-section">
                <h4 class="detail-section-title">Statistik</h4>
                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">Total Anggota</div>
                        <div class="detail-value detail-stat" id="detailAnggota">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                                <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z" />
                            </svg>
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Terakhir Login</div>
                        <div class="detail-value" id="detailLastLogin"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Terdaftar Sejak</div>
                        <div class="detail-value" id="detailCreatedAt"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Dokumen</div>
                        <div class="detail-value" id="detailDoc"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer-modern">
            <button type="button" class="btn-modern btn-primary" onclick="closeDetailModal()">Tutup</button>
        </div>
    </div>
</div>

<script>
    (function() {
        'use strict';

        // ===== Client-Side Pagination System =====
        let currentPage = 1;
        let rowsPerPage = 10;
        let allRows = [];
        let currentFilter = 'all'; // all, active, inactive
        let searchKeyword = '';

        function initPagination() {
            allRows = Array.from(document.querySelectorAll('.data-row'));
            renderPagination();
        }

        function getFilteredRows() {
            return allRows.filter(row => {
                // Search filter
                if (searchKeyword) {
                    const nip = row.getAttribute('data-nip') || '';
                    const email = row.getAttribute('data-email') || '';
                    const username = row.getAttribute('data-username') || '';
                    const searchMatch = nip.includes(searchKeyword) ||
                                      email.includes(searchKeyword) ||
                                      username.includes(searchKeyword);
                    if (!searchMatch) return false;
                }

                // Status filter
                if (currentFilter !== 'all') {
                    const isActive = row.getAttribute('data-active') === '1';
                    if (currentFilter === 'active' && !isActive) return false;
                    if (currentFilter === 'inactive' && isActive) return false;
                }

                return true;
            });
        }

        function renderPagination() {
            const tableBody = document.getElementById('tableBody');

            // Get filtered rows (keep original order from database)
            let filteredRows = getFilteredRows();

            const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
            const startIndex = (currentPage - 1) * rowsPerPage;
            const endIndex = startIndex + rowsPerPage;

            // Hide all rows first
            allRows.forEach(row => row.style.display = 'none');

            // Show rows for current page
            filteredRows.slice(startIndex, endIndex).forEach((row, index) => {
                row.style.display = '';
                const numberCell = row.querySelector('.row-number');
                if (numberCell) numberCell.textContent = startIndex + index + 1;
            });

            // Update pagination controls
            updatePaginationControls(totalPages, filteredRows.length);
        }

        function updatePaginationControls(totalPages, totalRows) {
            const container = document.getElementById('paginationContainer');

            if (totalRows === 0) {
                container.innerHTML = `
                    <div class="admin-pagination">
                        <div class="pagination-info">Menampilkan <strong>0</strong> data</div>
                    </div>
                `;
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
                        <button class="pagination-btn" id="btnFirst" ${currentPage === 1 || totalPages <= 1 ? 'disabled' : ''} title="Halaman Pertama">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                                <path d="M18.41 16.59L13.82 12l4.59-4.59L17 6l-6 6 6 6zM6 6h2v12H6z"/>
                            </svg>
                        </button>
                        <button class="pagination-btn" id="btnPrev" ${currentPage === 1 || totalPages <= 1 ? 'disabled' : ''} title="Sebelumnya">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                                <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
                            </svg>
                        </button>
            `;

            // Page numbers - only show if more than 1 page
            if (totalPages > 1) {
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
            } else {
                // Show single page indicator
                paginationHTML += `<span class="pagination-number active">1</span>`;
            }

            paginationHTML += `
                        <button class="pagination-btn" id="btnNext" ${currentPage === totalPages || totalPages <= 1 ? 'disabled' : ''} title="Berikutnya">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                                <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
                            </svg>
                        </button>
                        <button class="pagination-btn" id="btnLast" ${currentPage === totalPages || totalPages <= 1 ? 'disabled' : ''} title="Halaman Terakhir">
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

        // ===== Search Functionality =====
        const searchInput = document.getElementById('searchInput');
        searchInput.addEventListener('input', (e) => {
            searchKeyword = e.target.value.toLowerCase().trim();
            currentPage = 1;
            renderPagination();
        });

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
                pageSizeOptions.querySelectorAll('.custom-option').forEach(opt => {
                    opt.classList.remove('selected');
                });
                option.classList.add('selected');
                const value = option.getAttribute('data-value');
                selectedPageSizeSpan.textContent = value;
                rowsPerPage = parseInt(value);
                currentPage = 1;
                renderPagination();
                customPageSizeSelect.classList.remove('open');
            });
        });

        document.addEventListener('click', (e) => {
            if (!customPageSizeSelect.contains(e.target)) {
                customPageSizeSelect.classList.remove('open');
            }
        });

        // ===== Status Filter Functionality =====
        const filterAll = document.getElementById('filterAll');
        const filterActive = document.getElementById('filterActive');
        const filterInactive = document.getElementById('filterInactive');

        filterAll.addEventListener('click', () => {
            currentFilter = 'all';
            filterAll.classList.add('active');
            filterActive.classList.remove('active');
            filterInactive.classList.remove('active');
            currentPage = 1;
            renderPagination();
        });

        filterActive.addEventListener('click', () => {
            currentFilter = 'active';
            filterActive.classList.add('active');
            filterAll.classList.remove('active');
            filterInactive.classList.remove('active');
            currentPage = 1;
            renderPagination();
        });

        filterInactive.addEventListener('click', () => {
            currentFilter = 'inactive';
            filterInactive.classList.add('active');
            filterAll.classList.remove('active');
            filterActive.classList.remove('active');
            currentPage = 1;
            renderPagination();
        });

        // Initialize pagination on page load
        if (allRows.length > 0 || document.querySelectorAll('.data-row').length > 0) {
            initPagination();
        }

        // Toggle Status Modal
        window.showToggleModal = function(action, pangkalanId, username) {
            const backdrop = document.getElementById('backdrop');
            const modal = document.getElementById('modalToggle');
            const title = document.getElementById('modalTitle');
            const message = document.getElementById('modalMessage');
            const form = document.getElementById('modalForm');
            const confirmBtn = document.getElementById('modalConfirmBtn');
            const modalIcon = document.getElementById('modalIcon');
            const pangkalanIdInput = document.getElementById('modalPangkalanId');

            pangkalanIdInput.value = pangkalanId;

            if (action === 'activate') {
                title.textContent = 'Aktifkan Pangkalan';
                message.textContent = `Apakah Anda yakin ingin mengaktifkan pangkalan ${username}?`;
                form.action = '/admin/pangkalan/activate';
                confirmBtn.textContent = 'Ya, Aktifkan';
                confirmBtn.classList.remove('btn-danger');
                confirmBtn.classList.add('btn-success');
                modalIcon.innerHTML = '<svg viewBox="0 0 24 24" width="32" height="32" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>';
                modalIcon.style.background = 'rgba(16, 185, 129, 0.15)';
                modalIcon.style.color = '#10b981';
            } else {
                title.textContent = 'Nonaktifkan Pangkalan';
                message.textContent = `Apakah Anda yakin ingin menonaktifkan pangkalan ${username}? Pangkalan tidak akan bisa melakukan transaksi.`;
                form.action = '/admin/pangkalan/deactivate';
                confirmBtn.textContent = 'Ya, Nonaktifkan';
                confirmBtn.classList.remove('btn-success');
                confirmBtn.classList.add('btn-danger');
                modalIcon.innerHTML = '<svg viewBox="0 0 24 24" width="32" height="32" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8 0-1.85.63-3.55 1.69-4.9L16.9 18.31C15.55 19.37 13.85 20 12 20zm6.31-3.1L7.1 5.69C8.45 4.63 10.15 4 12 4c4.42 0 8 3.58 8 8 0 1.85-.63 3.55-1.69 4.9z"/></svg>';
                modalIcon.style.background = 'rgba(239, 68, 68, 0.15)';
                modalIcon.style.color = '#ef4444';
            }

            backdrop.classList.add('show');
            modal.classList.add('show');
        };

        window.closeModal = function() {
            document.getElementById('backdrop').classList.remove('show');
            document.getElementById('modalToggle').classList.remove('show');
        };

        // Detail Modal
        window.showDetailModal = function(data) {
            const backdrop = document.getElementById('backdrop');
            const modal = document.getElementById('modalDetail');

            document.getElementById('detailUsername').textContent = 'Username: ' + data.username;
            document.getElementById('detailNip').textContent = data.nip || '-';
            document.getElementById('detailEmail').textContent = data.email || '-';
            document.getElementById('detailUsernameValue').textContent = data.username || '-';

            const statusHtml = data.is_active == 1 ?
                '<span class="status-badge status-active"><svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Aktif</span>' :
                '<span class="status-badge status-inactive"><svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg> Nonaktif</span>';
            document.getElementById('detailStatus').innerHTML = statusHtml;

            document.getElementById('detailAnggota').innerHTML =
                '<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg> ' +
                (data.total_anggota || '0') + ' anggota';

            const lastLogin = data.last_login ? formatDate(data.last_login) : 'Belum pernah login';
            document.getElementById('detailLastLogin').textContent = lastLogin;

            const createdAt = data.created_at ? formatDate(data.created_at) : '-';
            document.getElementById('detailCreatedAt').textContent = createdAt;

            const docHtml = data.doc_path ?
                '<a href="/' + data.doc_path + '" target="_blank" class="doc-link"><svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg> Lihat Dokumen</a>' :
                '<span style="color: #64748b;">Tidak ada dokumen</span>';
            document.getElementById('detailDoc').innerHTML = docHtml;

            backdrop.classList.add('show');
            modal.classList.add('show');
        };

        window.closeDetailModal = function() {
            document.getElementById('backdrop').classList.remove('show');
            document.getElementById('modalDetail').classList.remove('show');
        };

        function formatDate(dateStr) {
            const date = new Date(dateStr);
            const options = {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            return date.toLocaleDateString('id-ID', options);
        }

        // Close modals on backdrop click
        document.getElementById('backdrop').addEventListener('click', () => {
            closeModal();
            closeDetailModal();
        });

        // Close modals on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
                closeDetailModal();
            }
        });
    })();
</script>

<style>
    /* Search Box */
    .search-box {
        position: relative;
        display: flex;
        align-items: center;
    }

    .search-box svg {
        position: absolute;
        left: 12px;
        color: #64748b;
        pointer-events: none;
    }

    .search-input {
        padding: 10px 12px 10px 40px;
        background: rgba(15, 23, 42, 0.5);
        border: 1px solid rgba(148, 163, 184, 0.2);
        border-radius: 8px;
        color: #e5e7eb;
        font-size: 14px;
        width: 280px;
        transition: all 0.2s;
    }

    .search-input:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .search-input::placeholder {
        color: #64748b;
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-active {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .status-inactive {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    .stat-badge-mini {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    /* Stat Card Variants */
    .stat-success .stat-icon {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
    }

    .stat-success::before {
        background: linear-gradient(90deg, #10b981, #059669);
    }

    .stat-danger .stat-icon {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
    }

    .stat-danger::before {
        background: linear-gradient(90deg, #ef4444, #dc2626);
    }

    .badge-danger {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
    }

    /* Detail Modal */
    .modal-detail {
        max-width: 700px;
    }

    .detail-content {
        padding: 24px;
    }

    .detail-section {
        margin-bottom: 24px;
    }

    .detail-section:last-child {
        margin-bottom: 0;
    }

    .detail-section-title {
        font-size: 15px;
        font-weight: 600;
        color: #e5e7eb;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(148, 163, 184, 0.1);
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .detail-label {
        font-size: 12px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 500;
    }

    .detail-value {
        font-size: 14px;
        color: #e5e7eb;
        font-weight: 500;
    }

    .detail-stat {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #6366f1;
    }

    .doc-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #6366f1;
        text-decoration: none;
        font-size: 13px;
        transition: color 0.2s;
    }

    .doc-link:hover {
        color: #818cf8;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .search-input {
            width: 100%;
        }

        .panel-header-advanced {
            flex-direction: column;
        }

        .panel-header-right {
            width: 100%;
            flex-direction: column;
            gap: 12px;
        }

        .filter-tabs {
            width: 100%;
            justify-content: center;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>