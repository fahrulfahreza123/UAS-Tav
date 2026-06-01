<style>
    .sidebar { width: 260px; height: 100vh; position: fixed; top: 0; left: 0; background-color: #0f172a; color: #94a3b8; padding: 24px; z-index: 100; }
    .sidebar-brand { color: #fff; font-size: 1.25rem; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 10px; margin-bottom: 32px; }
    .nav-menu { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px; }
    .nav-menu-link { display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #94a3b8; text-decoration: none; border-radius: 10px; font-weight: 500; font-size: 0.95rem; transition: all 0.2s ease; }
    .nav-menu-link:hover { background-color: rgba(255,255,255,0.05); color: #f1f5f9; }
    .nav-menu-link.active { background-color: #4f46e5; color: #fff; font-weight: 600; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }
    .sidebar-logout { position: absolute; bottom: 24px; left: 24px; right: 24px; }
</style>
<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
<div class="sidebar">
    <a href="dashboard.php" class="sidebar-brand">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:#4f46e5"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
        <span>KelolaTiket</span>
    </a>
    <ul class="nav-menu">
        <li><a href="dashboard.php" class="nav-menu-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a></li>
        <li><a href="venue.php" class="nav-menu-link <?= $currentPage === 'venue.php' || $currentPage === 'venue_tambah.php' || $currentPage === 'venue_edit.php' ? 'active' : '' ?>">Kelola Venue</a></li>
        <li><a href="event.php" class="nav-menu-link <?= $currentPage === 'event.php' || $currentPage === 'event_tambah.php' || $currentPage === 'event_edit.php' ? 'active' : '' ?>">Kelola Event</a></li>
        <li><a href="tiket.php" class="nav-menu-link <?= $currentPage === 'tiket.php' || $currentPage === 'tiket_tambah.php' || $currentPage === 'tiket_edit.php' ? 'active' : '' ?>">Kelola Tiket</a></li>
        <li><a href="voucher.php" class="nav-menu-link <?= $currentPage === 'voucher.php' || $currentPage === 'voucher_tambah.php' || $currentPage === 'voucher_edit.php' ? 'active' : '' ?>">Kelola Voucher</a></li>
        <li><a href="checkin.php" class="nav-menu-link <?= $currentPage === 'checkin.php' ? 'active' : '' ?>">Check-in Tiket</a></li>
    </ul>
    <div class="sidebar-logout">
        <a href="../logout.php" class="nav-menu-link text-danger w-100" style="background: rgba(239, 68, 68, 0.1); color: #ef4444 !important;" onclick="return confirm('Yakin ingin keluar aplikasi?')">Keluar System</a>
    </div>
</div>
