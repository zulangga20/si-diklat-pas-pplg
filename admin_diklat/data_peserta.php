<?php
session_start();
require_once '../config/database.php';

// Proteksi halaman admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php?pesan=belum_login");
    exit;
}

$judul_halaman = "Data Peserta Diklat";
$pesan_notif   = "";

// Proses hapus data pendaftaran jika tombol hapus dikonfirmasi
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];

    // Ambil nama file KTP & Foto dulu agar ikut terhapus dari folder uploads
    $q_file = mysqli_query($koneksi, "SELECT file_ktp, file_foto FROM pendaftaran WHERE id_pendaftaran = $id_hapus");
    if ($f = mysqli_fetch_assoc($q_file)) {
        if (!empty($f['file_ktp']) && file_exists("../uploads/ktp/" . $f['file_ktp'])) {
            unlink("../uploads/ktp/" . $f['file_ktp']);
        }
        if (!empty($f['file_foto']) && file_exists("../uploads/foto/" . $f['file_foto'])) {
            unlink("../uploads/foto/" . $f['file_foto']);
        }
    }

    if (mysqli_query($koneksi, "DELETE FROM pendaftaran WHERE id_pendaftaran = $id_hapus")) {
        $pesan_notif = "Data pendaftaran peserta berhasil dihapus.";
    }
}

// Menangkap kata kunci pencarian & filter status
$cari          = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, trim($_GET['cari'])) : '';
$filter_status = isset($_GET['status']) ? mysqli_real_escape_string($koneksi, $_GET['status']) : 'Semua';

$where_clauses = [];
if ($cari !== '') {
    $where_clauses[] = "(ps.nama_lengkap LIKE '%$cari%' OR ps.nik LIKE '%$cari%' OR p.no_registrasi LIKE '%$cari%')";
}
if ($filter_status !== 'Semua' && in_array($filter_status, ['Menunggu', 'Diterima', 'Ditolak'])) {
    $where_clauses[] = "p.status_verifikasi = '$filter_status'";
}

$where_sql = "";
if (count($where_clauses) > 0) {
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
}

$query_peserta = "SELECT p.id_pendaftaran, p.no_registrasi, p.status_verifikasi,
                         ps.nama_lengkap, ps.nik, ps.no_wa,
                         pl.nama_pelatihan
                  FROM pendaftaran p
                  JOIN peserta ps ON p.id_peserta = ps.id_peserta
                  JOIN pelatihan pl ON p.id_pelatihan = pl.id_pelatihan
                  $where_sql
                  ORDER BY p.id_pendaftaran DESC";
$result_peserta = mysqli_query($koneksi, $query_peserta);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta Diklat - SI-DIKLAT</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- CSS Kustom Terpisah -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="admin-wrapper">
        <!-- Sidebar Kiri -->
        <?php include 'sidebar.php'; ?>

        <!-- Kontainer Kanan -->
        <div class="admin-main">
            <!-- Header Atas -->
            <?php include 'header.php'; ?>

            <!-- Konten Data Peserta -->
            <main class="p-3 p-sm-4">
                <?php if (!empty($pesan_notif)): ?>
                    <div class="alert alert-success alert-dismissible fade show py-2 px-3 mb-3" role="alert" style="font-size: 0.875rem; border-radius: 10px;">
                        <i class="fa-solid fa-circle-check me-2"></i><?= $pesan_notif; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 0.75rem;"></button>
                    </div>
                <?php endif; ?>

                <div class="admin-table-card">
                    <!-- Baris Kontrol Atas (Judul + Pencarian + Filter Status) -->
                    <div class="p-3 p-sm-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3" style="border-bottom: 1px solid #E2E8F0;">
                        <div>
                            <h3 class="fw-bold mb-1" style="font-size: 1rem; color: #1E293B;">Daftar Seluruh Peserta</h3>
                            <p class="mb-0" style="font-size: 0.75rem; color: #64748B;">Kelola dan verifikasi berkas calon peserta pelatihan</p>
                        </div>

                        <form action="" method="GET" class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
                            <!-- Input Cari -->
                            <div class="input-icon-group">
                                <span class="input-icon-left" style="padding-left: 0.75rem;">
                                    <i class="fa-solid fa-magnifying-glass" style="font-size: 0.75rem;"></i>
                                </span>
                                <input type="text" name="cari" value="<?= htmlspecialchars($cari); ?>" placeholder="Cari nama atau NIK..." class="form-control form-control-sm" style="padding-left: 2rem; border-radius: 8px; min-width: 210px;">
                            </div>

                            <!-- Dropdown Filter Status -->
                            <select name="status" onchange="this.form.submit()" class="form-select form-select-sm" style="border-radius: 8px; min-width: 170px;">
                                <option value="Semua" <?= ($filter_status === 'Semua') ? 'selected' : ''; ?>>Semua Status</option>
                                <option value="Menunggu" <?= ($filter_status === 'Menunggu') ? 'selected' : ''; ?>>Menunggu Verifikasi</option>
                                <option value="Diterima" <?= ($filter_status === 'Diterima') ? 'selected' : ''; ?>>Diterima</option>
                                <option value="Ditolak" <?= ($filter_status === 'Ditolak') ? 'selected' : ''; ?>>Ditolak</option>
                            </select>

                            <button type="submit" class="btn btn-sm btn-primary" style="border-radius: 8px; background-color: #2563EB;">
                                Cari
                            </button>
                            <?php if ($cari !== '' || $filter_status !== 'Semua'): ?>
                                <a href="data_peserta.php" class="btn btn-sm btn-light border" style="border-radius: 8px;">Reset</a>
                            <?php endif; ?>
                        </form>
                    </div>

                    <!-- Tabel Data Peserta -->
                    <div class="table-responsive">
                        <table class="table-diklat">
                            <thead>
                                <tr>
                                    <th style="width: 48px;">No</th>
                                    <th>Nama Peserta</th>
                                    <th>NIK</th>
                                    <th>Program Diklat</th>
                                    <th>No. WhatsApp</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($result_peserta) > 0): ?>
                                    <?php $no = 1; ?>
                                    <?php while ($row = mysqli_fetch_assoc($result_peserta)): ?>
                                        <tr>
                                            <td style="color: #64748B;"><?= $no++; ?></td>
                                            <td>
                                                <div class="fw-semibold" style="color: #1E293B;"><?= htmlspecialchars($row['nama_lengkap']); ?></div>
                                                <div style="font-size: 11px; color: #94A3B8;"><?= htmlspecialchars($row['no_registrasi']); ?></div>
                                            </td>
                                            <td class="font-monospace" style="font-size: 0.75rem; color: #475569;"><?= htmlspecialchars($row['nik']); ?></td>
                                            <td style="color: #334155;"><?= htmlspecialchars($row['nama_pelatihan']); ?></td>
                                            <td style="color: #475569;"><?= htmlspecialchars($row['no_wa']); ?></td>
                                            <td>
                                                <?php if ($row['status_verifikasi'] === 'Diterima'): ?>
                                                    <span class="badge-status-buka">Diterima</span>
                                                <?php elseif ($row['status_verifikasi'] === 'Ditolak'): ?>
                                                    <span class="badge-status-tutup">Ditolak</span>
                                                <?php else: ?>
                                                    <span class="badge-menunggu">Menunggu Verifikasi</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end text-nowrap">
                                                <a href="detail_pendaftaran.php?id=<?= $row['id_pendaftaran']; ?>" class="btn-aksi-detail me-1">
                                                    Detail
                                                </a>
                                                <button type="button" onclick="bukaModalHapus(<?= $row['id_pendaftaran']; ?>, '<?= htmlspecialchars(addslashes($row['nama_lengkap'])); ?>')" class="btn-aksi-hapus">
                                                    Hapus
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">Data peserta tidak ditemukan.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Peserta (Sesuai Mockup) -->
    <div class="modal fade" id="modalHapusPeserta" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 384px;">
            <div class="modal-content border-0 shadow" style="border-radius: 12px;">
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background-color: #FEE2E2; color: #DC2626;">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <h5 class="fw-bold mb-0" style="font-size: 1.125rem; color: #1E293B;">Konfirmasi Hapus</h5>
                    </div>
                    <p id="teks-konfirmasi-hapus" class="mb-4" style="font-size: 0.875rem; color: #475569;">
                        Apakah Anda yakin ingin menghapus data peserta ini?
                    </p>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light btn-sm px-3 py-2 fw-medium" data-bs-dismiss="modal" style="border-radius: 6px; background-color: #F1F5F9;">Batal</button>
                        <a href="#" id="link-ya-hapus" class="btn btn-danger btn-sm px-3 py-2 fw-medium" style="border-radius: 6px; background-color: #DC2626;">Ya, Hapus</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function bukaModalHapus(id, nama) {
            document.getElementById('teks-konfirmasi-hapus').textContent = 'Apakah Anda yakin ingin menghapus data peserta "' + nama + '"?';
            document.getElementById('link-ya-hapus').href = 'data_peserta.php?hapus=' + id;
            const modal = new bootstrap.Modal(document.getElementById('modalHapusPeserta'));
            modal.show();
        }
    </script>
</body>
</html>