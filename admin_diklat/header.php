<?php
$nama_admin_login = $_SESSION['nama_admin'] ?? 'Panitia Diklat';
// Mengambil 2 huruf inisial nama admin untuk lingkaran avatar
$inisial = strtoupper(substr($nama_admin_login, 0, 2));
?>
<header class="admin-topbar">
    <h2 class="fw-bold mb-0" style="font-size: 1.125rem; color: #1E293B;">
        <?= $judul_halaman ?? 'Dashboard Admin'; ?>
    </h2>
    <div class="d-flex align-items-center gap-3">
        <div class="text-end d-none d-sm-block">
            <span class="fw-semibold d-block" style="font-size: 0.75rem; color: #1E293B;"><?= htmlspecialchars($nama_admin_login); ?></span>
            <span class="d-block" style="font-size: 11px; color: #64748B;">Administrator</span>
        </div>
        <div class="admin-avatar">
            <?= $inisial; ?>
        </div>
        <a href="logout.php" class="btn-logout-top">Logout</a>
    </div>
</header>