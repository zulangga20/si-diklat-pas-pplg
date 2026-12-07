<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php?pesan=belum_login");
    exit;
}

$judul_halaman = "Laporan Pendaftaran Diklat";

$filter_program = isset($_GET['id_pelatihan']) ? (int)$_GET['id_pelatihan'] : 0;
$filter_status  = isset($_GET['status']) ? mysqli_real_escape_string($koneksi, $_GET['status']) : 'Semua';
$tgl_awal       = isset($_GET['tgl_awal']) ? mysqli_real_escape_string($koneksi, $_GET['tgl_awal']) : '';
$tgl_akhir      = isset($_GET['tgl_akhir']) ? mysqli_real_escape_string($koneksi, $_GET['tgl_akhir']) : '';

$where = [];
if ($filter_program > 0) {
    $where[] = "p.id_pelatihan = $filter_program";
}
if ($filter_status !== 'Semua' && in_array($filter_status, ['Menunggu', 'Diterima', 'Ditolak'])) {
    $where[] = "p.status_verifikasi = '$filter_status'";
}
if ($tgl_awal !== '' && $tgl_akhir !== '') {
    $where[] = "DATE(p.tanggal_daftar) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

$where_sql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

$query_laporan = "SELECT p.no_registrasi, p.tanggal_daftar, p.status_verifikasi, p.catatan_admin,
                         ps.nik, ps.nama_lengkap, ps.jenis_kelamin, ps.no_wa,
                         pl.nama_pelatihan,
                         a.nama_admin AS verifikator
                  FROM pendaftaran p
                  JOIN peserta ps ON p.id_peserta = ps.id_peserta
                  JOIN pelatihan pl ON p.id_pelatihan = pl.id_pelatihan
                  LEFT JOIN admin a ON p.id_admin = a.id_admin
                  $where_sql
                  ORDER BY p.tanggal_daftar DESC";
$result_laporan = mysqli_query($koneksi, $query_laporan);

$list_program = mysqli_query($koneksi, "SELECT id_pelatihan, nama_pelatihan FROM pelatihan ORDER BY nama_pelatihan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendaftaran Diklat - SI-DIKLAT</title>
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
                <!-- Panel Filter & Tombol Cetak (Tersembunyi saat dicetak) -->
                <div class="admin-table-card p-3 p-sm-4 mb-4 no-print">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
                        <div>
                            <h3 class="fw-bold mb-1" style="font-size: 1rem; color: #1E293B;">Filter Laporan Rekapitulasi</h3>
                            <p class="mb-0" style="font-size: 0.75rem; color: #64748B;">Saring data peserta berdasarkan program pelatihan, status, atau periode pendaftaran</p>
                        </div>
                        <button type="button" onclick="window.print()" class="btn-tambah-program">
                            <i class="fa-solid fa-print me-2"></i>Cetak / Simpan PDF
                        </button>
                    </div>

                    <form action="" method="GET" class="row g-2 align-items-end">
                        <div class="col-12 col-md-4">
                            <label class="form-label mb-1" style="font-size: 0.75rem; font-weight: 600;">Program Pelatihan</label>
                            <select name="id_pelatihan" class="form-select form-select-sm" style="border-radius: 8px;">
                                <option value="0">-- Semua Program Diklat --</option>
                                <?php while ($pr = mysqli_fetch_assoc($list_program)): ?>
                                    <option value="<?= $pr['id_pelatihan']; ?>" <?= ($filter_program === (int)$pr['id_pelatihan']) ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($pr['nama_pelatihan']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-12 col-sm-4 col-md-2">
                            <label class="form-label mb-1" style="font-size: 0.75rem; font-weight: 600;">Status</label>
                            <select name="status" class="form-select form-select-sm" style="border-radius: 8px;">
                                <option value="Semua" <?= ($filter_status === 'Semua') ? 'selected' : ''; ?>>Semua Status</option>
                                <option value="Menunggu" <?= ($filter_status === 'Menunggu') ? 'selected' : ''; ?>>Menunggu</option>
                                <option value="Diterima" <?= ($filter_status === 'Diterima') ? 'selected' : ''; ?>>Diterima</option>
                                <option value="Ditolak" <?= ($filter_status === 'Ditolak') ? 'selected' : ''; ?>>Ditolak</option>
                            </select>
                        </div>
                        <div class="col-6 col-sm-4 col-md-2">
                            <label class="form-label mb-1" style="font-size: 0.75rem; font-weight: 600;">Dari Tanggal</label>
                            <input type="date" name="tgl_awal" value="<?= htmlspecialchars($tgl_awal); ?>" class="form-control form-control-sm" style="border-radius: 8px;">
                        </div>
                        <div class="col-6 col-sm-4 col-md-2">
                            <label class="form-label mb-1" style="font-size: 0.75rem; font-weight: 600;">Sampai Tanggal</label>
                            <input type="date" name="tgl_akhir" value="<?= htmlspecialchars($tgl_akhir); ?>" class="form-control form-control-sm" style="border-radius: 8px;">
                        </div>
                        <div class="col-12 col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-sm btn-primary w-100" style="border-radius: 8px; background-color: #2563EB;">Tampilkan</button>
                            <a href="cetak_laporan.php" class="btn btn-sm btn-light border" style="border-radius: 8px;">Reset</a>
                        </div>
                    </form>
                </div>

                <!-- Area Laporan Siap Cetak -->
                <div class="admin-table-card p-3 p-sm-4">
                    <!-- Kop Surat Resmi -->
                    <div class="text-center pb-3 mb-3" style="border-bottom: 2px solid #1E293B;">
                        <h4 class="fw-bold mb-1" style="font-size: 1.125rem; color: #0F172A;">UPT BALAI LATIHAN KERJA & DIKLAT TERPADU</h4>
                        <p class="mb-1" style="font-size: 0.75rem; color: #475569;">Jl. Raya Gunung Putri Km.4, Tlajung Udik, Gn. Putri, Bogor, Jawa Barat 16962</p>
                        <h5 class="fw-bold mt-2 mb-0 text-uppercase" style="font-size: 0.95rem; color: #1E3A8A;">LAPORAN REKAPITULASI PENDAFTARAN PESERTA DIKLAT</h5>
                        <p class="mb-0" style="font-size: 0.75rem; color: #64748B;">
                            Dicetak pada: <?= date('d/m/Y H:i'); ?> WIB | Status: <strong><?= htmlspecialchars($filter_status); ?></strong>
                        </p>
                    </div>

                    <div class="table-responsive">
                        <table class="table-diklat">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">No</th>
                                    <th>No. Registrasi</th>
                                    <th>NIK</th>
                                    <th>Nama Lengkap</th>
                                    <th>L/P</th>
                                    <th>Program Pelatihan</th>
                                    <th>No. WA</th>
                                    <th>Tgl Daftar</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($result_laporan) > 0): ?>
                                    <?php $no = 1; ?>
                                    <?php while ($lap = mysqli_fetch_assoc($result_laporan)): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td class="fw-semibold"><?= htmlspecialchars($lap['no_registrasi']); ?></td>
                                            <td class="font-monospace" style="font-size: 0.75rem;"><?= htmlspecialchars($lap['nik']); ?></td>
                                            <td><?= htmlspecialchars($lap['nama_lengkap']); ?></td>
                                            <td><?= ($lap['jenis_kelamin'] === 'Laki-laki') ? 'L' : 'P'; ?></td>
                                            <td><?= htmlspecialchars($lap['nama_pelatihan']); ?></td>
                                            <td><?= htmlspecialchars($lap['no_wa']); ?></td>
                                            <td><?= date('d/m/Y', strtotime($lap['tanggal_daftar'])); ?></td>
                                            <td class="fw-semibold"><?= htmlspecialchars($lap['status_verifikasi']); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center py-4 text-muted">Tidak ada data pendaftaran yang sesuai filter.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Kolom Tanda Tangan Panitia -->
                    <div class="row mt-4 pt-3">
                        <div class="col-7"></div>
                        <div class="col-5 text-center" style="font-size: 0.8125rem;">
                            <p class="mb-1">Bogor, <?= date('d F Y'); ?></p>
                            <p class="mb-5">Koordinator Panitia Diklat,</p>
                            <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($_SESSION['nama_admin'] ?? 'Panitia Diklat'); ?></p>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>