<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php?pesan=belum_login");
    exit;
}

$judul_halaman = "Dashboard Admin";

$q_program    = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pelatihan");
$total_prog   = mysqli_fetch_assoc($q_program)['total'] ?? 0;

$q_pendaftar  = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pendaftaran");
$total_pend   = mysqli_fetch_assoc($q_pendaftar)['total'] ?? 0;

$q_menunggu   = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pendaftaran WHERE status_verifikasi = 'Menunggu'");
$total_tunggu = mysqli_fetch_assoc($q_menunggu)['total'] ?? 0;

$q_diterima   = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pendaftaran WHERE status_verifikasi = 'Diterima'");
$total_terima = mysqli_fetch_assoc($q_diterima)['total'] ?? 0;

// Query JOIN untuk menampilkan 5 pendaftar terbaru
$query_terbaru = "SELECT p.id_pendaftaran, p.no_registrasi, p.tanggal_daftar, p.status_verifikasi,
                         ps.nama_lengkap, pl.nama_pelatihan
                  FROM pendaftaran p
                  JOIN peserta ps ON p.id_peserta = ps.id_peserta
                  JOIN pelatihan pl ON p.id_pelatihan = pl.id_pelatihan
                  ORDER BY p.id_pendaftaran DESC
                  LIMIT 5";
$result_terbaru = mysqli_query($koneksi, $query_terbaru);

// Query rekapitulasi per program pelatihan menggunakan LEFT JOIN & GROUP BY
$query_rekap_program = "SELECT pl.nama_pelatihan, pl.kuota, pl.status_buka,
                               COUNT(pd.id_pendaftaran) AS total_pendaftar,
                               COUNT(CASE WHEN pd.status_verifikasi = 'Menunggu' THEN 1 END) AS jml_menunggu,
                               COUNT(CASE WHEN pd.status_verifikasi = 'Diterima' THEN 1 END) AS jml_diterima,
                               COUNT(CASE WHEN pd.status_verifikasi = 'Ditolak' THEN 1 END) AS jml_ditolak
                        FROM pelatihan pl
                        LEFT JOIN pendaftaran pd ON pl.id_pelatihan = pd.id_pelatihan
                        GROUP BY pl.id_pelatihan, pl.nama_pelatihan, pl.kuota, pl.status_buka
                        ORDER BY pl.id_pelatihan ASC";
$result_rekap_program = mysqli_query($koneksi, $query_rekap_program);

function formatTanggalSingkat($datetime) {
    $bulan = [
        '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
        '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
        '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des'
    ];
    $ts = strtotime($datetime);
    return date('d', $ts) . ' ' . $bulan[date('m', $ts)] . ' ' . date('Y', $ts);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SI-DIKLAT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>

        <div class="admin-main">
            <?php include 'header.php'; ?>

            <main class="p-3 p-sm-4">
                <div class="row g-3 g-lg-4 mb-4">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="stat-card">
                            <div>
                                <p class="mb-1 fw-medium" style="font-size: 0.75rem; color: #64748B;">Total Program Diklat</p>
                                <h3 class="fw-bold mb-0" style="font-size: 1.5rem; color: #1E293B;"><?= $total_prog; ?></h3>
                            </div>
                            <div class="stat-icon" style="background-color: #EFF6FF; color: #1E3A8A;">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="stat-card">
                            <div>
                                <p class="mb-1 fw-medium" style="font-size: 0.75rem; color: #64748B;">Total Pendaftar</p>
                                <h3 class="fw-bold mb-0" style="font-size: 1.5rem; color: #1E293B;"><?= $total_pend; ?></h3>
                            </div>
                            <div class="stat-icon" style="background-color: #EEF2FF; color: #2563EB;">
                                <i class="fa-solid fa-users"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="stat-card">
                            <div>
                                <p class="mb-1 fw-medium" style="font-size: 0.75rem; color: #64748B;">Menunggu Verifikasi</p>
                                <h3 class="fw-bold mb-0" style="font-size: 1.5rem; color: #D97706;"><?= $total_tunggu; ?></h3>
                            </div>
                            <div class="stat-icon" style="background-color: #FFFBEB; color: #D97706;">
                                <i class="fa-solid fa-hourglass-half"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="stat-card">
                            <div>
                                <p class="mb-1 fw-medium" style="font-size: 0.75rem; color: #64748B;">Peserta Diterima</p>
                                <h3 class="fw-bold mb-0" style="font-size: 1.5rem; color: #16A34A;"><?= $total_terima; ?></h3>
                            </div>
                            <div class="stat-icon" style="background-color: #ECFDF5; color: #16A34A;">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabel 5 Pendaftar Terbaru -->
                <div class="admin-table-card">
                    <div class="px-4 py-3 d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #E2E8F0;">
                        <div>
                            <h3 class="fw-bold mb-0" style="font-size: 1rem; color: #1E293B;">Pendaftar Terbaru</h3>
                            <p class="mb-0" style="font-size: 0.75rem; color: #64748B;">Menampilkan 5 pendaftar terakhir yang masuk ke sistem</p>
                        </div>
                        <a href="data_peserta.php" class="text-decoration-none fw-semibold" style="font-size: 0.75rem; color: #2563EB;">
                            Lihat Semua →
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table-diklat">
                            <thead>
                                <tr>
                                    <th>Nama Peserta</th>
                                    <th>Program Diklat</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($result_terbaru) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result_terbaru)): ?>
                                        <tr>
                                            <td class="fw-medium" style="color: #1E293B;"><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                                            <td style="color: #475569;"><?= htmlspecialchars($row['nama_pelatihan']); ?></td>
                                            <td style="color: #64748B; font-size: 0.75rem;"><?= formatTanggalSingkat($row['tanggal_daftar']); ?></td>
                                            <td>
                                                <?php if ($row['status_verifikasi'] === 'Diterima'): ?>
                                                    <span class="badge-status-buka">Diterima</span>
                                                <?php elseif ($row['status_verifikasi'] === 'Ditolak'): ?>
                                                    <span class="badge-status-tutup">Ditolak</span>
                                                <?php else: ?>
                                                    <span class="badge-menunggu">Menunggu Verifikasi</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <a href="detail_pendaftaran.php?id=<?= $row['id_pendaftaran']; ?>" class="btn-aksi-detail">
                                                    Lihat Detail
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data pendaftar yang masuk.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tabel Rekapitulasi per Program (Hasil Query GROUP BY) -->
                <div class="admin-table-card mt-4">
                    <div class="px-4 py-3 d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #E2E8F0;">
                        <div>
                            <h3 class="fw-bold mb-0" style="font-size: 1rem; color: #1E293B;">Rekapitulasi Kuota & Pendaftar per Program</h3>
                            <p class="mb-0" style="font-size: 0.75rem; color: #64748B;">Ringkasan distribusi peserta berdasarkan program pelatihan diklat</p>
                        </div>
                        <a href="cetak_laporan.php" class="btn btn-sm btn-outline-primary" style="border-radius: 6px; font-size: 0.75rem;">
                            <i class="fa-solid fa-print me-1"></i>Cetak Laporan
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table-diklat">
                            <thead>
                                <tr>
                                    <th>Program Pelatihan</th>
                                    <th class="text-center">Kuota</th>
                                    <th class="text-center">Total Daftar</th>
                                    <th class="text-center">Menunggu</th>
                                    <th class="text-center">Diterima</th>
                                    <th class="text-center">Ditolak</th>
                                    <th class="text-center">Sisa Kuota</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($rp = mysqli_fetch_assoc($result_rekap_program)): ?>
                                    <?php $sisa_kp = max(0, (int)$rp['kuota'] - (int)$rp['jml_diterima']); ?>
                                    <tr>
                                        <td class="fw-medium" style="color: #1E293B;"><?= htmlspecialchars($rp['nama_pelatihan']); ?></td>
                                        <td class="text-center"><?= (int)$rp['kuota']; ?></td>
                                        <td class="text-center fw-semibold"><?= (int)$rp['total_pendaftar']; ?></td>
                                        <td class="text-center" style="color: #D97706;"><?= (int)$rp['jml_menunggu']; ?></td>
                                        <td class="text-center fw-semibold" style="color: #16A34A;"><?= (int)$rp['jml_diterima']; ?></td>
                                        <td class="text-center" style="color: #DC2626;"><?= (int)$rp['jml_ditolak']; ?></td>
                                        <td class="text-center fw-bold" style="color: #1E3A8A;"><?= $sisa_kp; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>