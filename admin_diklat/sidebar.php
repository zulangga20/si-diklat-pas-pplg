<?php
$halaman_aktif = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
    <div class="admin-sidebar-brand">
        <div class="admin-sidebar-icon">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <div>
            <span class="fw-bold d-block" style="font-size: 1rem; line-height: 1.2;">ADMIN DIKLAT</span>
            <span class="d-block" style="font-size: 11px; color: #BFDBFE;">Panel Pengelola</span>
        </div>
    </div>

    <nav class="admin-nav">
        <a href="dashboard_admin.php" class="admin-nav-link <?= ($halaman_aktif === 'dashboard_admin.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-gauge-high text-center" style="width: 16px;"></i>
            <span>Dashboard</span>
        </a>
        <a href="data_pelatihan.php" class="admin-nav-link <?= ($halaman_aktif === 'data_pelatihan.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-book-open text-center" style="width: 16px;"></i>
            <span>Data Pelatihan Diklat</span>
        </a>
        <a href="data_peserta.php" class="admin-nav-link <?= ($halaman_aktif === 'data_peserta.php' || $halaman_aktif === 'detail_pendaftaran.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-users text-center" style="width: 16px;"></i>
            <span>Data Peserta</span>
        </a>
        <a href="cetak_laporan.php" class="admin-nav-link <?= ($halaman_aktif === 'cetak_laporan.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-print text-center" style="width: 16px;"></i>
            <span>Laporan Diklat</span>
        </a>

        <div class="d-none d-md-block my-2" style="border-top: 1px solid #1E40AF;"></div>

        <a href="logout.php" class="admin-nav-link logout">
            <i class="fa-solid fa-right-from-bracket text-center" style="width: 16px;"></i>
            <span>Keluar</span>
        </a>
    </nav>
</aside>