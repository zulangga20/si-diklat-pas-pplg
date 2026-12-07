<?php
session_start();
require_once '../config/database.php';

// Proteksi halaman admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php?pesan=belum_login");
    exit;
}

$judul_halaman = "Detail Pendaftaran Peserta";

// Validasi parameter ID pendaftaran
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: data_peserta.php");
    exit;
}

$id_pendaftaran = (int)$_GET['id'];
$pesan_sukses   = "";
$pesan_error    = "";

// Proses penyimpanan perubahan status verifikasi & catatan admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_verifikasi'])) {
    $status_baru  = mysqli_real_escape_string($koneksi, $_POST['status_verifikasi']);
    $catatan_baru = mysqli_real_escape_string($koneksi, trim($_POST['catatan_admin']));

    if (in_array($status_baru, ['Menunggu', 'Diterima', 'Ditolak'])) {
        $sql_update = "UPDATE pendaftaran 
                       SET status_verifikasi = '$status_baru', catatan_admin = '$catatan_baru' 
                       WHERE id_pendaftaran = $id_pendaftaran";

        if (mysqli_query($koneksi, $sql_update)) {
            $pesan_sukses = 'Status peserta berhasil diperbarui menjadi "' . $status_baru . '".';
        } else {
            $pesan_error = "Gagal memperbarui status: " . mysqli_error($koneksi);
        }
    }
}

// Ambil detail lengkap pendaftaran + peserta + pelatihan
$query_detail = "SELECT p.*, 
                        ps.nik, ps.nama_lengkap, ps.jenis_kelamin, ps.tempat_lahir, ps.tanggal_lahir, ps.no_wa, ps.email, ps.alamat,
                        pl.nama_pelatihan, pl.jadwal_mulai, pl.jadwal_selesai
                 FROM pendaftaran p
                 JOIN peserta ps ON p.id_peserta = ps.id_peserta
                 JOIN pelatihan pl ON p.id_pelatihan = pl.id_pelatihan
                 WHERE p.id_pendaftaran = $id_pendaftaran
                 LIMIT 1";
$result_detail = mysqli_query($koneksi, $query_detail);

if (!$result_detail || mysqli_num_rows($result_detail) === 0) {
    header("Location: data_peserta.php");
    exit;
}

$data = mysqli_fetch_assoc($result_detail);

function formatTanggalLahir($tgl) {
    $bulan = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    ];
    $ts = strtotime($tgl);
    return date('d', $ts) . ' ' . $bulan[date('m', $ts)] . ' ' . date('Y', $ts);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran - SI-DIKLAT</title>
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

            <!-- Konten Detail Pendaftaran -->
            <main class="p-3 p-sm-4">
                <div class="mb-3">
                    <a href="data_peserta.php" class="btn-kembali-admin">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Kembali ke Data Peserta</span>
                    </a>
                </div>

                <?php if (!empty($pesan_sukses)): ?>
                    <div class="alert alert-success alert-dismissible fade show py-2 px-3 mb-4" role="alert" style="font-size: 0.875rem; border-radius: 10px;">
                        <i class="fa-solid fa-circle-check me-2"></i><?= $pesan_sukses; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 0.75rem;"></button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($pesan_error)): ?>
                    <div class="alert alert-danger py-2 px-3 mb-4" role="alert" style="font-size: 0.875rem; border-radius: 10px;">
                        <i class="fa-solid fa-circle-exclamation me-2"></i><?= $pesan_error; ?>
                    </div>
                <?php endif; ?>

                <!-- Tata Letak 2 Kolom (Kiri 8 Kolom Biodata, Kanan 4 Kolom Berkas & Keputusan) -->
                <div class="row g-4">
                    <!-- Kolom Kiri: Biodata Lengkap Peserta -->
                    <div class="col-12 col-lg-8">
                        <div class="detail-card">
                            <div class="px-4 py-3 d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #E2E8F0;">
                                <div>
                                    <span class="fw-bold text-uppercase d-block" style="font-size: 0.75rem; color: #2563EB; letter-spacing: 0.05em;">
                                        <?= htmlspecialchars($data['no_registrasi']); ?>
                                    </span>
                                    <h3 class="fw-bold mb-0" style="font-size: 1.125rem; color: #1E293B;">Biodata Lengkap Calon Peserta</h3>
                                </div>
                                <div>
                                    <?php if ($data['status_verifikasi'] === 'Diterima'): ?>
                                        <span class="badge-status-buka">Diterima</span>
                                    <?php elseif ($data['status_verifikasi'] === 'Ditolak'): ?>
                                        <span class="badge-status-tutup">Ditolak</span>
                                    <?php else: ?>
                                        <span class="badge-menunggu">Menunggu Verifikasi</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="p-4">
                                <div class="row g-3" style="font-size: 0.875rem;">
                                    <div class="col-12">
                                        <div class="detail-program-box">
                                            <span class="d-block" style="font-size: 0.75rem; color: #64748B;">Program Pelatihan yang Dipilih</span>
                                            <span class="fw-bold d-block mt-1" style="font-size: 1rem; color: #1E3A8A;">
                                                <?= htmlspecialchars($data['nama_pelatihan']); ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6">
                                        <span class="d-block" style="font-size: 0.75rem; color: #64748B;">Nomor Induk Kependudukan (NIK)</span>
                                        <span class="fw-semibold d-block mt-1" style="color: #1E293B;"><?= htmlspecialchars($data['nik']); ?></span>
                                    </div>

                                    <div class="col-12 col-sm-6">
                                        <span class="d-block" style="font-size: 0.75rem; color: #64748B;">Nama Lengkap</span>
                                        <span class="fw-semibold d-block mt-1" style="color: #1E293B;"><?= htmlspecialchars($data['nama_lengkap']); ?></span>
                                    </div>

                                    <div class="col-12 col-sm-6">
                                        <span class="d-block" style="font-size: 0.75rem; color: #64748B;">Tempat, Tanggal Lahir</span>
                                        <span class="fw-medium d-block mt-1" style="color: #1E293B;">
                                            <?= htmlspecialchars($data['tempat_lahir']); ?>, <?= formatTanggalLahir($data['tanggal_lahir']); ?>
                                        </span>
                                    </div>

                                    <div class="col-12 col-sm-6">
                                        <span class="d-block" style="font-size: 0.75rem; color: #64748B;">Jenis Kelamin</span>
                                        <span class="fw-medium d-block mt-1" style="color: #1E293B;"><?= htmlspecialchars($data['jenis_kelamin']); ?></span>
                                    </div>

                                    <div class="col-12 col-sm-6">
                                        <span class="d-block" style="font-size: 0.75rem; color: #64748B;">Nomor WhatsApp</span>
                                        <span class="fw-medium d-block mt-1" style="color: #1E293B;"><?= htmlspecialchars($data['no_wa']); ?></span>
                                    </div>

                                    <div class="col-12 col-sm-6">
                                        <span class="d-block" style="font-size: 0.75rem; color: #64748B;">Alamat Email</span>
                                        <span class="fw-medium d-block mt-1" style="color: #1E293B;"><?= htmlspecialchars($data['email']); ?></span>
                                    </div>

                                    <div class="col-12">
                                        <span class="d-block" style="font-size: 0.75rem; color: #64748B;">Alamat Lengkap</span>
                                        <span class="fw-medium d-block mt-1" style="color: #1E293B;"><?= nl2br(htmlspecialchars($data['alamat'])); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Lampiran Berkas & Panel Keputusan -->
                    <div class="col-12 col-lg-4">
                        <div class="d-flex flex-column gap-4">
                            <!-- Kotak Lampiran Berkas -->
                            <div class="detail-card p-4">
                                <h4 class="fw-bold mb-3" style="font-size: 0.875rem; color: #1E293B;">Lampiran Berkas Peserta</h4>
                                <div class="d-flex flex-column gap-3">
                                    <!-- Pratinjau Scan KTP -->
                                    <div class="berkas-preview-box">
                                        <div class="d-flex align-items-center justify-content-between mb-2" style="font-size: 0.75rem;">
                                            <span class="fw-semibold" style="color: #334155;">
                                                <i class="fa-solid fa-id-card me-1" style="color: #1E3A8A;"></i>Scan KTP
                                            </span>
                                            <a href="../uploads/ktp/<?= urlencode($data['file_ktp']); ?>" target="_blank" class="text-decoration-none fw-medium" style="color: #2563EB;">
                                                <i class="fa-solid fa-up-right-from-square me-1"></i>Buka File
                                            </a>
                                        </div>
                                        <?php $ext_ktp = strtolower(pathinfo($data['file_ktp'], PATHINFO_EXTENSION)); ?>
                                        <?php if (in_array($ext_ktp, ['jpg', 'jpeg', 'png']) && file_exists("../uploads/ktp/" . $data['file_ktp'])): ?>
                                            <img src="../uploads/ktp/<?= htmlspecialchars($data['file_ktp']); ?>" alt="Scan KTP" class="w-100 rounded border" style="height: 110px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="rounded d-flex flex-column align-items-center justify-content-center p-2 text-center" style="height: 96px; background: linear-gradient(90deg, #E0F2FE 0%, #DBEAFE 100%); border: 1px solid #BFDBFE; color: #1E3A8A;">
                                                <i class="fa-regular fa-address-card fs-4 mb-1"></i>
                                                <span class="text-truncate w-100" style="font-size: 11px; font-weight: 500;"><?= htmlspecialchars($data['file_ktp']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Pratinjau Pas Foto -->
                                    <div class="berkas-preview-box">
                                        <div class="d-flex align-items-center justify-content-between mb-2" style="font-size: 0.75rem;">
                                            <span class="fw-semibold" style="color: #334155;">
                                                <i class="fa-solid fa-image-portrait me-1" style="color: #1E3A8A;"></i>Pas Foto
                                            </span>
                                            <a href="../uploads/foto/<?= urlencode($data['file_foto']); ?>" target="_blank" class="text-decoration-none fw-medium" style="color: #2563EB;">
                                                <i class="fa-solid fa-up-right-from-square me-1"></i>Buka File
                                            </a>
                                        </div>
                                        <?php if (file_exists("../uploads/foto/" . $data['file_foto'])): ?>
                                            <img src="../uploads/foto/<?= htmlspecialchars($data['file_foto']); ?>" alt="Pas Foto" class="w-100 rounded border" style="height: 120px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="rounded d-flex flex-column align-items-center justify-content-center p-2 text-center" style="height: 96px; background-color: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C;">
                                                <i class="fa-solid fa-user-tie fs-4 mb-1"></i>
                                                <span class="text-truncate w-100" style="font-size: 11px; font-weight: 500;"><?= htmlspecialchars($data['file_foto']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Panel Keputusan Admin -->
                            <div class="detail-card p-4">
                                <h4 class="fw-bold mb-3" style="font-size: 0.875rem; color: #1E293B;">Panel Keputusan Admin</h4>
                                <form action="" method="POST">
                                    <div class="mb-3">
                                        <label class="d-block fw-semibold mb-1" style="font-size: 0.75rem; color: #334155;">Status Verifikasi</label>
                                        <select name="status_verifikasi" class="form-select form-select-sm" style="border-radius: 8px; padding: 0.5rem 0.75rem; font-size: 0.875rem;">
                                            <option value="Menunggu" <?= ($data['status_verifikasi'] === 'Menunggu') ? 'selected' : ''; ?>>Menunggu Verifikasi</option>
                                            <option value="Diterima" <?= ($data['status_verifikasi'] === 'Diterima') ? 'selected' : ''; ?>>Setujui / Diterima</option>
                                            <option value="Ditolak" <?= ($data['status_verifikasi'] === 'Ditolak') ? 'selected' : ''; ?>>Tolak Pendaftaran</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="d-block fw-semibold mb-1" style="font-size: 0.75rem; color: #334155;">Catatan Admin (Opsional)</label>
                                        <textarea name="catatan_admin" rows="3" placeholder="Contoh: Berkas lengkap, silakan hadir pembukaan pada hari Senin." class="form-control" style="border-radius: 8px; font-size: 0.75rem;"><?= htmlspecialchars($data['catatan_admin'] ?? ''); ?></textarea>
                                    </div>

                                    <button type="submit" name="simpan_verifikasi" class="btn-login-submit">
                                        Simpan Perubahan Status
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>