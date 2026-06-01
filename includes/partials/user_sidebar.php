<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
<script>
    (function () {
        var savedTheme = localStorage.getItem('userTheme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    })();
</script>
<div class="sidebar">
    <div class="sidebar-top">
        <a href="dashboard.php" class="brand">
            <span class="brand-mark">TK</span>
            TiketKu
        </a>

        <button type="button" class="theme-toggle" id="themeToggle" aria-pressed="false" aria-label="Ubah mode tampilan">
            <span class="theme-icon" id="themeIcon" aria-hidden="true">&#9728;</span>
        </button>
    </div>

    <div class="menu-label">Menu User</div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="menu-item <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            <span class="menu-icon">&#128205;</span>
            <span>Jelajahi Event</span>
        </a>
        <a href="riwayat.php" class="menu-item <?= in_array($currentPage, ['riwayat.php', 'detail_tiket.php'], true) ? 'active' : '' ?>">
            <span class="menu-icon">&#128220;</span>
            <span>Riwayat Order</span>
        </a>
        <a href="profil.php" class="menu-item <?= $currentPage === 'profil.php' ? 'active' : '' ?>">
            <span class="menu-icon">&#128100;</span>
            <span>Profil Saya</span>
        </a>
    </nav>

    <div class="logout-box">
        <a href="../logout.php" class="menu-item logout">
            <span class="menu-icon">&#128682;</span>
            <span>Keluar</span>
        </a>
    </div>
</div>
<script>
    (function () {
        var button = document.getElementById('themeToggle');
        var icon = document.getElementById('themeIcon');

        function setTheme(theme) {
            var isDark = theme === 'dark';
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('userTheme', theme);
            button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            button.setAttribute('aria-label', isDark ? 'Mode gelap aktif' : 'Mode terang aktif');
            icon.innerHTML = isDark ? '&#9790;' : '&#9728;';
        }

        setTheme(localStorage.getItem('userTheme') || 'light');
        button.addEventListener('click', function () {
            var currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
            setTheme(currentTheme === 'dark' ? 'light' : 'dark');
        });
    })();
</script>
