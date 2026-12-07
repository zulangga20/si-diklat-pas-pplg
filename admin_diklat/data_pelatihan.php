<?php
session_start();
require_once '../config/database.php';

// Proteksi halaman admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php?pesan=belum_login");
    exit;
}

$judul_halaman = "Data Pelatihan Diklat";
$pesan_sukses  = "";
$pesan_error   = "";

// 1. PROSES TAMBAH PROGRAM PELATIHAN BARU (CREATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_pelatihan'])) {
    $nama_pelatihan  = mysqli_real_escape_string($koneksi, trim($_POST['nama_pelatihan']));
    $deskripsi       = mysqli_real_escape_string($koneksi, trim($_POST['deskripsi']));
    $jadwal_mulai    = mysqli_real_escape_string($koneksi, $_POST['jadwal_mulai']);
    $jadwal_selesai  = mysqli_real_escape_string($koneksi, $_POST['jadwal_selesai']);
    $kuota           = (int)$_POST['kuota'];
    $status_buka     = mysqli_real_escape_string($koneksi, $_POST['status_buka']);

    if ($jadwal_selesai < $jadwal_mulai) {
        $pesan_error = "Tanggal selesai tidak boleh lebih awal dari tanggal mulai.";
    } else {
        $sql_insert = "INSERT INTO pelatihan (nama_pelatihan, deskripsi, jadwal_mulai, jadwal_selesai, kuota, status_buka)
                       VALUES ('$nama_pelatihan', '$deskripsi', '$jadwal_mulai', '$jadwal_selesai', $kuota, '$status_buka')";
        if (mysqli_query($koneksi, $sql_insert)) {
            $pesan_sukses = "Program pelatihan baru berhasil ditambahkan.";
        } else {
            $pesan_error = "Gagal menambahkan program pelatihan: " . mysqli_error($koneksi);
        }
    }
}

// 2. PROSES EDIT PROGRAM PELATIHAN (UPDATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_pelatihan'])) {
    $id_pelatihan    = (int)$_POST['id_pelatihan'];
    $nama_pelatihan  = mysqli_real_escape_string($koneksi, trim($_POST['nama_pelatihan']));
    $deskripsi       = mysqli_real_escape_string($koneksi, trim($_POST['deskripsi']));
    $jadwal_mulai    = mysqli_real_escape_string($koneksi, $_POST['jadwal_mulai']);
    $jadwal_selesai  = mysqli_real_escape_string($koneksi, $_POST['jadwal_selesai']);
    $kuota           = (int)$_POST['kuota'];
    $status_buka     = mysqli_real_escape_string($koneksi, $_POST['status_buka']);

    if ($jadwal_selesai < $jadwal_mulai) {
        $pesan_error = "Tanggal selesai tidak boleh lebih awal dari tanggal mulai.";
    } else {
        $sql_update = "UPDATE pelatihan 
                       SET nama_pelatihan = '$nama_pelatihan',
                           deskripsi = '$deskripsi',
                           jadwal_mulai = '$jadwal_mulai',
                           jadwal_selesai = '$jadwal_selesai',
                           kuota = $kuota,
                           status_buka = '$status_buka'
                       WHERE id_pelatihan = $id_pelatihan";
        if (mysqli_query($koneksi, $sql_update)) {
            $pesan_sukses = "Program pelatihan berhasil diperbarui.";
        } else {
            $pesan_error = "Gagal memperbarui program pelatihan: " . mysqli_error($koneksi);
        }
    }
}

// 3. PROSES HAPUS PROGRAM PELATIHAN (DELETE)
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];

    // Cek apakah sudah ada peserta yang mendaftar di pelatihan ini agar tidak merusak relasi data
    $cek_relasi = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pendaftaran WHERE id_pelatihan = $id_hapus");
    $jml_pendaftar = mysqli_fetch_assoc($cek_relasi)['total'] ?? 0;

    if ((int)$jml_pendaftar > 0) {
        $pesan_error = "Program pelatihan tidak dapat dihapus karena sudah memiliki $jml_pendaftar data pendaftar. Ubah statusnya menjadi Ditutup jika pendaftaran sudah berakhir.";
    } else {
        if (mysqli_query($koneksi, "DELETE FROM pelatihan WHERE id_pelatihan = $id_hapus")) {
            $pesan_sukses = "Program pelatihan berhasil dihapus.";
        } else {
            $pesan_error = "Gagal menghapus program pelatihan: " . mysqli_error($koneksi);
        }
    }
}

// 4. AMBIL SEMUA DATA PELATIHAN (READ)
$query_pelatihan  = "SELECT * FROM pelatihan ORDER BY id_pelatihan ASC";
$result_pelatihan = mysqli_query($koneksi, $query_pelatihan);

function formatJadwalTabel($tgl_mulai, $tgl_selesai) {
    $bulan = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    ];
    $s = strtotime($tgl_mulai);
    $e = strtotime($tgl_selesai);
    if (date('m', $s) === date('m', $e) && date('Y', $s) === date('Y', $e)) {
        return date('d', $s) . ' - ' . date('d', $e) . ' ' . $bulan[date('m', $e)] . ' ' . date('Y', $e);
    } elseif (date('Y', $s) === date('Y', $e)) {
        return date('d', $s) . ' ' . $bulan[date('m', $s)] . ' - ' . date('d', $e) . ' ' . $bulan[date('m', $e)] . ' ' . date('Y', $e);
    }
    return date('d', $s) . ' ' . $bulan[date('m', $s)] . ' ' . date('Y', $s) . ' - ' . date('d', $e) . ' ' . $bulan[date('m', $e)] . ' ' . date('Y', $e);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelatihan Diklat - SI-DIKLAT</title>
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

            <!-- Konten Data Pelatihan -->
            <main class="p-3 p-sm-4">
                <?php if (!empty($pesan_sukses)): ?>
                    <div class="alert alert-success alert-dismissible fade show py-2 px-3 mb-3" role="alert" style="font-size: 0.875rem; border-radius: 10px;">
                        <i class="fa-solid fa-circle-check me-2"></i><?= $pesan_sukses; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 0.75rem;"></button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($pesan_error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-3" role="alert" style="font-size: 0.875rem; border-radius: 10px;">
                        <i class="fa-solid fa-circle-exclamation me-2"></i><?= $pesan_error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 0.75rem;"></button>
                    </div>
                <?php endif; ?>

                <div class="admin-table-card">
                    <!-- Header Kartu Tabel -->
                    <div class="p-3 p-sm-4 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3" style="border-bottom: 1px solid #E2E8F0;">
                        <div>
                            <h3 class="fw-bold mb-1" style="font-size: 1rem; color: #1E293B;">Manajemen Program Diklat</h3>
                            <p class="mb-0" style="font-size: 0.75rem; color: #64748B;">Tambah, ubah jadwal, atau atur status pendaftaran program pelatihan</p>
                        </div>
                        <button type="button" onclick="bukaModalTambah()" class="btn-tambah-program align-self-start align-self-sm-auto">
                            <i class="fa-solid fa-plus me-2"></i>Tambah Pelatihan Baru
                        </button>
                    </div>

                    <!-- Tabel Daftar Pelatihan -->
                    <div class="table-responsive">
                        <table class="table-diklat">
                            <thead>
                                <tr>
                                    <th style="width: 48px;">No</th>
                                    <th>Nama Pelatihan</th>
                                    <th>Jadwal Pelaksanaan</th>
                                    <th>Kuota</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($result_pelatihan) > 0): ?>
                                    <?php $no = 1; ?>
                                    <?php while ($prog = mysqli_fetch_assoc($result_pelatihan)): ?>
                                        <tr>
                                            <td style="color: #64748B;"><?= $no++; ?></td>
                                            <td style="max-width: 340px;">
                                                <div class="fw-semibold" style="color: #1E293B;"><?= htmlspecialchars($prog['nama_pelatihan']); ?></div>
                                                <div class="line-clamp-1" style="font-size: 0.75rem; color: #64748B;">
                                                    <?= htmlspecialchars($prog['deskripsi']); ?>
                                                </div>
                                            </td>
                                            <td class="text-nowrap" style="color: #475569;">
                                                <?= formatJadwalTabel($prog['jadwal_mulai'], $prog['jadwal_selesai']); ?>
                                            </td>
                                            <td class="fw-medium text-nowrap" style="color: #334155;">
                                                <?= (int)$prog['kuota']; ?> Peserta
                                            </td>
                                            <td class="text-nowrap">
                                                <?php if ($prog['status_buka'] === 'Buka'): ?>
                                                    <span class="badge-status-buka">Pendaftaran Dibuka</span>
                                                <?php else: ?>
                                                    <span class="badge-status-tutup">Pendaftaran Ditutup</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end text-nowrap">
                                                <button type="button"
                                                    onclick='bukaModalEdit(<?= json_encode($prog, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
                                                    class="btn-aksi-edit me-1">
                                                    Edit
                                                </button>
                                                <button type="button"
                                                    onclick="bukaModalHapusProgram(<?= $prog['id_pelatihan']; ?>, '<?= htmlspecialchars(addslashes($prog['nama_pelatihan'])); ?>')"
                                                    class="btn-aksi-hapus">
                                                    Hapus
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">Belum ada data program pelatihan.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Tambah / Edit Program Pelatihan (Sesuai Mockup) -->
    <div class="modal fade" id="modalProgram" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 512px;">
            <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header modal-header-navy">
                    <h5 class="modal-title fw-bold" id="modalProgramTitle" style="font-size: 1rem;">Tambah Pelatihan Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="" method="POST">
                    <div class="modal-body p-4">
                        <input type="hidden" name="id_pelatihan" id="form-id-pelatihan">

                        <div class="mb-3">
                            <label class="d-block fw-semibold mb-1" style="font-size: 0.75rem; color: #334155;">
                                Nama Pelatihan <span style="color: #DC2626;">*</span>
                            </label>
                            <input type="text" name="nama_pelatihan" id="form-nama-pelatihan" required placeholder="Contoh: Pemrograman Web Dasar" class="form-control form-control-diklat">
                        </div>

                        <div class="mb-3">
                            <label class="d-block fw-semibold mb-1" style="font-size: 0.75rem; color: #334155;">
                                Deskripsi Singkat <span style="color: #DC2626;">*</span>
                            </label>
                            <textarea name="deskripsi" id="form-deskripsi" rows="2" required placeholder="Penjelasan singkat materi yang dipelajari..." class="form-control form-control-diklat"></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-sm-6">
                                <label class="d-block fw-semibold mb-1" style="font-size: 0.75rem; color: #334155;">
                                    Tanggal Mulai <span style="color: #DC2626;">*</span>
                                </label>
                                <input type="date" name="jadwal_mulai" id="form-jadwal-mulai" required class="form-control form-control-diklat">
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="d-block fw-semibold mb-1" style="font-size: 0.75rem; color: #334155;">
                                    Tanggal Selesai <span style="color: #DC2626;">*</span>
                                </label>
                                <input type="date" name="jadwal_selesai" id="form-jadwal-selesai" required class="form-control form-control-diklat">
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label class="d-block fw-semibold mb-1" style="font-size: 0.75rem; color: #334155;">
                                    Kuota Peserta <span style="color: #DC2626;">*</span>
                                </label>
                                <input type="number" name="kuota" id="form-kuota" min="1" value="20" required class="form-control form-control-diklat">
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="d-block fw-semibold mb-1" style="font-size: 0.75rem; color: #334155;">
                                    Status Pendaftaran
                                </label>
                                <select name="status_buka" id="form-status-buka" class="form-select form-select-diklat">
                                    <option value="Buka">Pendaftaran Dibuka</option>
                                    <option value="Tutup">Pendaftaran Ditutup</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer px-4 py-3" style="border-top: 1px solid #E2E8F0; background-color: #FFFFFF;">
                        <button type="button" class="btn-batal-diklat border-0" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="tambah_pelatihan" id="btnSubmitProgram" class="btn-tambah-program px-4 py-2">
                            Simpan Program
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Program -->
    <div class="modal fade" id="modalHapusProgram" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 384px;">
            <div class="modal-content border-0 shadow" style="border-radius: 12px;">
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background-color: #FEE2E2; color: #DC2626;">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <h5 class="fw-bold mb-0" style="font-size: 1.125rem; color: #1E293B;">Konfirmasi Hapus</h5>
                    </div>
                    <p id="teks-hapus-program" class="mb-4" style="font-size: 0.875rem; color: #475569;">
                        Hapus program pelatihan ini dari daftar?
                    </p>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light btn-sm px-3 py-2 fw-medium" data-bs-dismiss="modal" style="border-radius: 6px; background-color: #F1F5F9;">Batal</button>
                        <a href="#" id="link-ya-hapus-program" class="btn btn-danger btn-sm px-3 py-2 fw-medium" style="border-radius: 6px; background-color: #DC2626;">Ya, Hapus</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function bukaModalTambah() {
            document.getElementById('modalProgramTitle').textContent = 'Tambah Pelatihan Baru';
            document.getElementById('form-id-pelatihan').value = '';
            document.getElementById('form-nama-pelatihan').value = '';
            document.getElementById('form-deskripsi').value = '';
            document.getElementById('form-jadwal-mulai').value = '';
            document.getElementById('form-jadwal-selesai').value = '';
            document.getElementById('form-kuota').value = 20;
            document.getElementById('form-status-buka').value = 'Buka';

            const btnSubmit = document.getElementById('btnSubmitProgram');
            btnSubmit.name = 'tambah_pelatihan';
            btnSubmit.textContent = 'Simpan Program';

            const modal = new bootstrap.Modal(document.getElementById('modalProgram'));
            modal.show();
        }

        function bukaModalEdit(data) {
            document.getElementById('modalProgramTitle').textContent = 'Edit Program Pelatihan';
            document.getElementById('form-id-pelatihan').value = data.id_pelatihan;
            document.getElementById('form-nama-pelatihan').value = data.nama_pelatihan;
            document.getElementById('form-deskripsi').value = data.deskripsi;
            document.getElementById('form-jadwal-mulai').value = data.jadwal_mulai;
            document.getElementById('form-jadwal-selesai').value = data.jadwal_selesai;
            document.getElementById('form-kuota').value = data.kuota;
            document.getElementById('form-status-buka').value = data.status_buka;

            const btnSubmit = document.getElementById('btnSubmitProgram');
            btnSubmit.name = 'edit_pelatihan';
            btnSubmit.textContent = 'Simpan Perubahan';

            const modal = new bootstrap.Modal(document.getElementById('modalProgram'));
            modal.show();
        }

        function bukaModalHapusProgram(id, nama) {
            document.getElementById('teks-hapus-program').textContent = 'Hapus program pelatihan "' + nama + '" dari daftar?';
            document.getElementById('link-ya-hapus-program').href = 'data_pelatihan.php?hapus=' + id;
            const modal = new bootstrap.Modal(document.getElementById('modalHapusProgram'));
            modal.show();
        }
    </script>
</body>
</html>