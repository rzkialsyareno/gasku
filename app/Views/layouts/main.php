<?php
// Vars: $title, $content
if (!isset($title)) $title = 'Gasku';
if (!isset($content)) $content = '';

use App\Services\Session;

$user = Session::get('user');
$isAdmin = ($user['role'] ?? 'user') === 'admin';
$partialsDir = __DIR__ . '/../partials';

// Get current page from URL
$currentPage = $_SERVER['REQUEST_URI'] ?? '/';
$currentPage = strtok($currentPage, '?'); // Remove query string
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($title) ?></title>
  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="stylesheet" href="/assets/css/layout.css">
</head>

<body>
  <div class="layout-container">

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <div class="sidebar-title">Gasku</div>
        <div class="sidebar-subtitle"><?= $isAdmin ? 'Halaman Admin' : 'Halaman User' ?></div>
      </div>
      <nav class="sidebar-menu">
        <?php if ($isAdmin): ?>
          <!-- Menu Admin -->
          <a href="/admin" class="menu-item <?= ($currentPage === '/admin') ? 'active' : '' ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="3" width="7" height="7"></rect>
              <rect x="14" y="3" width="7" height="7"></rect>
              <rect x="14" y="14" width="7" height="7"></rect>
              <rect x="3" y="14" width="7" height="7"></rect>
            </svg>
            Dashboard
          </a>
          <a href="/admin/pangkalan" class="menu-item <?= ($currentPage === '/admin/pangkalan') ? 'active' : '' ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="9" cy="7" r="4"></circle>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
            Kelola Pangkalan
          </a>
        <?php else: ?>
          <!-- Menu User -->
          <a href="/dashboard" class="menu-item <?= ($currentPage === '/dashboard') ? 'active' : '' ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="3" width="7" height="7"></rect>
              <rect x="14" y="3" width="7" height="7"></rect>
              <rect x="14" y="14" width="7" height="7"></rect>
              <rect x="3" y="14" width="7" height="7"></rect>
            </svg>
            Dashboard
          </a>
          <a href="/anggota" class="menu-item <?= ($currentPage === '/anggota') ? 'active' : '' ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="9" cy="7" r="4"></circle>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
            Data Anggota
          </a>
          <a href="/riwayat" class="menu-item <?= ($currentPage === '/riwayat') ? 'active' : '' ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
              <polyline points="14 2 14 8 20 8"></polyline>
              <line x1="16" y1="13" x2="8" y2="13"></line>
              <line x1="16" y1="17" x2="8" y2="17"></line>
              <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
            Riwayat Pembelian
          </a>
        <?php endif; ?>
      </nav>
    </aside>

    <!-- Backdrop for mobile -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">

      <!-- Navbar (dari partial) -->
      <?php include $partialsDir . '/navbar.php'; ?>

      <!-- Main Content -->
      <main class="main-content">
        <?= $content ?>
      </main>

      <!-- Footer (dari partial) -->
      <?php include $partialsDir . '/footer.php'; ?>

    </div>
  </div>

  <script>
    // Toggle Sidebar (Mobile)
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');

    if (toggleBtn && sidebar && backdrop) {
      toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        backdrop.classList.toggle('show');
      });

      backdrop.addEventListener('click', () => {
        sidebar.classList.remove('open');
        backdrop.classList.remove('show');
      });
    }
  </script>
</body>

</html>