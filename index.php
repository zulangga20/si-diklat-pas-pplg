<?php
require_once 'config/database.php';

// Query relasional LEFT JOIN & GROUP BY untuk menghitung peserta diterima & sisa kuota secara otomatis
$query  = "SELECT pl.*, 
                  COUNT(CASE WHEN pd.status_verifikasi = 'Diterima' THEN 1 END) AS total_diterima,
                  (pl.kuota - COUNT(CASE WHEN pd.status_verifikasi = 'Diterima' THEN 1 END)) AS sisa_kuota
           FROM pelatihan pl
           LEFT JOIN pendaftaran pd ON pl.id_pelatihan = pd.id_pelatihan
           GROUP BY pl.id_pelatihan
           ORDER BY pl.id_pelatihan ASC";
$result = mysqli_query($koneksi, $query);
$jumlah_program = mysqli_num_rows($result);

function formatJadwal($mulai, $selesai) {
    $bulan = [
        '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
        '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
        '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des'
    ];
    $s = strtotime($mulai);
    $e = strtotime($selesai);
    if (date('m', $s) === date('m', $e) && date('Y', $s) === date('Y', $e)) {
        return date('d', $s) . ' - ' . date('d', $e) . ' ' . $bulan[date('m', $e)] . ' ' . date('Y', $e);
    }
    return date('d', $s) . ' ' . $bulan[date('m', $s)] . ' - ' . date('d', $e) . ' ' . $bulan[date('m', $e)] . ' ' . date('Y', $e);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI-DIKLAT - Sistem Pendaftaran Pelatihan Diklat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <nav class="navbar-diklat sticky-top d-flex align-items-center">
        <div class="container-mockup w-100 d-flex align-items-center justify-content-between">
            <a href="index.php" class="d-flex align-items-center gap-2 text-decoration-none">
                <div class="brand-icon">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <span class="brand-title">SI-DIKLAT</span>
                    <span class="brand-subtitle">Lembaga Pelatihan Kerja</span>
                </div>
            </a>

            <div class="d-flex align-items-center gap-4">
                <a href="index.php" class="nav-link-diklat active d-none d-md-inline">Beranda</a>
                <a href="#daftar-program" class="nav-link-diklat inactive d-none d-md-inline">Jadwal Diklat</a>
                <a href="admin_diklat/login_admin.php" class="btn-login-admin">
                    <i class="fa-solid fa-right-to-bracket me-2"></i>Login Admin
                </a>
            </div>
        </div>
    </nav>

    <section class="hero-section text-center">
        <div class="container-mockup">
            <span class="hero-badge">Pendaftaran Pelatihan Tahun Anggaran 2026</span>
            <h1 class="hero-title">Tingkatkan Kompetensi Melalui Pelatihan Diklat Bersertifikat</h1>
            <p class="hero-desc">
                Daftarkan diri Anda secara daring pada program pelatihan berbasis kompetensi untuk mempersiapkan keahlian kerja yang siap pakai di dunia industri.
            </p>
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                <a href="#daftar-program" class="btn-primary-diklat">Lihat Daftar Pelatihan</a>
                <a href="formulir_pendaftaran.php" class="btn-secondary-diklat">Langsung Daftar</a>
            </div>
        </div>
    </section>

    <section id="daftar-program" class="katalog-section">
        <div class="container-mockup">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-4">
                <div>
                    <h2 class="fw-bold mb-1" style="font-size: 1.5rem; color: #0F172A;">Program Pelatihan Tersedia</h2>
                    <p class="mb-0" style="font-size: 0.875rem; color: #64748B;">Pilih program kejuruan yang sesuai dengan minat dan kebutuhan Anda.</p>
                </div>
                <div>
                    <span class="count-pill">Menampilkan <strong><?= $jumlah_program; ?></strong> Program Diklat</span>
                </div>
            </div>

            <div class="row g-4">
                <?php if ($jumlah_program > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <?php $sisa = max(0, (int)$row['sisa_kuota']); ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card-diklat">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="card-icon-box">
                                            <i class="fa-solid fa-laptop-code"></i>
                                        </div>
                                        <?php if ($row['status_buka'] === 'Buka' && $sisa > 0): ?>
                                            <span class="badge-status-buka">Pendaftaran Dibuka</span>
                                        <?php elseif ($row['status_buka'] === 'Buka' && $sisa <= 0): ?>
                                            <span class="badge-status-tutup">Kuota Penuh</span>
                                        <?php else: ?>
                                            <span class="badge-status-tutup">Pendaftaran Ditutup</span>
                                        <?php endif; ?>
                                    </div>
                                    <h3 class="card-diklat-title"><?= htmlspecialchars($row['nama_pelatihan']); ?></h3>
                                    <p class="card-diklat-desc"><?= htmlspecialchars($row['deskripsi']); ?></p>
                                </div>

                                <div class="card-diklat-footer">
                                    <div class="card-meta">
                                        <span><i class="fa-regular fa-calendar me-1" style="color: #1E3A8A;"></i><?= formatJadwal($row['jadwal_mulai'], $row['jadwal_selesai']); ?></span>
                                        <span><i class="fa-solid fa-users me-1" style="color: #1E3A8A;"></i>Sisa Kuota: <strong><?= $sisa; ?>/<?= (int)$row['kuota']; ?></strong></span>
                                    </div>
                                    <?php if ($row['status_buka'] === 'Buka' && $sisa > 0): ?>
                                        <a href="formulir_pendaftaran.php?id_pelatihan=<?= $row['id_pelatihan']; ?>" class="btn-card-daftar">
                                            Daftar Sekarang
                                        </a>
                                    <?php elseif ($row['status_buka'] === 'Buka' && $sisa <= 0): ?>
                                        <button type="button" disabled class="btn-card-tutup">Kuota Terpenuhi</button>
                                    <?php else: ?>
                                        <button type="button" disabled class="btn-card-tutup">Pendaftaran Ditutup</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5 text-muted">Belum ada program pelatihan tersedia.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer class="footer-diklat">
        <div class="container-mockup d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 text-center text-sm-start">
            <div>
                <p class="fw-semibold mb-0" style="color: #1E293B;">UPT Balai Latihan Kerja & Diklat Terpadu</p>
                <p class="mb-0" style="font-size: 0.75rem;">Jl. Raya Gunung Putri Km.4, Tlajung Udik, Gn. Putri, Bogor, Jawa Barat 16962, Indonesia</p>
            </div>
            <p class="mb-0" style="font-size: 0.75rem;">© 2026 Proyek Akhir PKL - Rekayasa Perangkat Lunak (PPLG)</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>