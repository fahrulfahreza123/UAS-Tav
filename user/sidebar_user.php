<style>
    .sidebar {
        width: 260px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background: #0f172a;
        padding: 24px;
        color: #fff;
        z-index: 1000;
        display: flex;
        flex-direction: column;
    }

    .brand {
        font-size: 1.4rem;
        font-weight: 800;
        color: #fff;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 40px;
    }

    .menu-item {
        color: #94a3b8;
        text-decoration: none;
        padding: 12px 16px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: 0.3s;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .menu-item:hover,
    .menu-item.active {
        background: #4f46e5;
        color: #fff;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    .logout-box {
        margin-top: auto;
        border-top: 1px solid #1e293b;
        padding-top: 24px;
    }
</style>

<div class="sidebar">
    <a href="dashboard.php" class="brand">
        <div style="width: 32px; height: 32px; background: #4f46e5; border-radius: 8px;"></div>
        TiketKu
    </a>

    <a href="dashboard.php" class="menu-item <?= (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : '' ?>">📍 Jelajahi Event</a>
    <a href="riwayat.php" class="menu-item <?= (basename($_SERVER['PHP_SELF']) == 'riwayat.php') ? 'active' : '' ?>">📜 Riwayat Order</a>
    <a href="profil.php" class="menu-item <?= (basename($_SERVER['PHP_SELF']) == 'profil.php') ? 'active' : '' ?>">👤 Profil Saya</a>

    <div class="logout-box">
        <a href="../logout.php" class="menu-item text-danger" style="background: rgba(239, 68, 68, 0.1);">🚪 Keluar</a>
    </div>

</div>