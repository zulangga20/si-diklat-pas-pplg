<?php
require_once 'config/database.php';

$id_pilih = isset($_GET['id_pelatihan']) ? (int)$_GET['id_pelatihan'] : 0;

$q_pelatihan = mysqli_query($koneksi, "SELECT * FROM pelatihan WHERE status_buka = 'Buka' ORDER BY nama_pelatihan ASC");

$pesan_sukses = "";
$pesan_error  = "";
$no_reg_baru  = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_pendaftaran'])) {
    $id_pelatihan  = (int)$_POST['id_pelatihan'];
    $nik           = mysqli_real_escape_string($koneksi, trim($_POST['nik']));
    $nama_lengkap  = mysqli_real_escape_string($koneksi, trim($_POST['nama_lengkap']));
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tempat_lahir  = mysqli_real_escape_string($koneksi, trim($_POST['tempat_lahir']));
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $no_wa         = mysqli_real_escape_string($koneksi, trim($_POST['no_wa']));
    $email         = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $alamat        = mysqli_real_escape_string($koneksi, trim($_POST['alamat']));

    if (!preg_match('/^[0-9]{16}$/', $nik)) {
        $pesan_error = "NIK harus terdiri dari tepat 16 digit angka.";
    } elseif (!isset($_FILES['file_ktp']) || $_FILES['file_ktp']['error'] !== 0 || !isset($_FILES['file_foto']) || $_FILES['file_foto']['error'] !== 0) {
        $pesan_error = "Harap unggah berkas Scan KTP dan Pas Foto dengan lengkap.";
    } else {
        $ext_ktp  = strtolower(pathinfo($_FILES['file_ktp']['name'], PATHINFO_EXTENSION));
        $ext_foto = strtolower(pathinfo($_FILES['file_foto']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext_ktp, ['jpg', 'jpeg', 'png', 'pdf'])) {
            $pesan_error = "Format Scan KTP harus berupa JPG, PNG, atau PDF.";
        } elseif (!in_array($ext_foto, ['jpg', 'jpeg', 'png'])) {
            $pesan_error = "Format Pas Foto harus berupa JPG atau PNG.";
        } elseif ($_FILES['file_ktp']['size'] > 2097152 || $_FILES['file_foto']['size'] > 2097152) {
            $pesan_error = "Ukuran masing-masing file maksimal 2MB.";
        } else {
            // Cek atau simpan data peserta berdasarkan NIK
            $cek_peserta = mysqli_query($koneksi, "SELECT id_peserta FROM peserta WHERE nik = '$nik' LIMIT 1");
            if (mysqli_num_rows($cek_peserta) > 0) {
                $row_p = mysqli_fetch_assoc($cek_peserta);
                $id_peserta = (int)$row_p['id_peserta'];
                mysqli_query($koneksi, "UPDATE peserta SET nama_lengkap='$nama_lengkap', jenis_kelamin='$jenis_kelamin', tempat_lahir='$tempat_lahir', tanggal_lahir='$tanggal_lahir', no_wa='$no_wa', email='$email', alamat='$alamat' WHERE id_peserta=$id_peserta");
            } else {
                mysqli_query($koneksi, "INSERT INTO peserta (nik, nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, no_wa, email, alamat) VALUES ('$nik', '$nama_lengkap', '$jenis_kelamin', '$tempat_lahir', '$tanggal_lahir', '$no_wa', '$email', '$alamat')");
                $id_peserta = mysqli_insert_id($koneksi);
            }

            // Cegah pendaftaran ganda di program yang sama
            $cek_ganda = mysqli_query($koneksi, "SELECT id_pendaftaran FROM pendaftaran WHERE id_peserta = $id_peserta AND id_pelatihan = $id_pelatihan");
            if (mysqli_num_rows($cek_ganda) > 0) {
                $pesan_error = "NIK Anda sudah terdaftar pada program pelatihan yang dipilih.";
            } else {
                // Cek status program dan sisa kuota (Integritas Kuota)
                $q_kuota = mysqli_query($koneksi, "SELECT pl.kuota, pl.status_buka,
                                                          COUNT(CASE WHEN pd.status_verifikasi = 'Diterima' THEN 1 END) AS terisi
                                                   FROM pelatihan pl
                                                   LEFT JOIN pendaftaran pd ON pl.id_pelatihan = pd.id_pelatihan
                                                   WHERE pl.id_pelatihan = $id_pelatihan
                                                   GROUP BY pl.id_pelatihan");
                $d_kuota = mysqli_fetch_assoc($q_kuota);

                if (!$d_kuota || $d_kuota['status_buka'] !== 'Buka' || ((int)$d_kuota['kuota'] - (int)$d_kuota['terisi']) <= 0) {
                    $pesan_error = "Maaf, pendaftaran program pelatihan ini sudah ditutup atau kuota telah terpenuhi.";
                } else {
                    if (!is_dir('uploads/ktp')) mkdir('uploads/ktp', 0777, true);
                    if (!is_dir('uploads/foto')) mkdir('uploads/foto', 0777, true);

                    $nama_file_ktp  = "ktp_" . $nik . "_" . time() . "." . $ext_ktp;
                    $nama_file_foto = "foto_" . $nik . "_" . time() . "." . $ext_foto;

                    if (move_uploaded_file($_FILES['file_ktp']['tmp_name'], "uploads/ktp/" . $nama_file_ktp) &&
                        move_uploaded_file($_FILES['file_foto']['tmp_name'], "uploads/foto/" . $nama_file_foto)) {

                        $q_max  = mysqli_query($koneksi, "SELECT MAX(id_pendaftaran) AS max_id FROM pendaftaran");
                        $d_max  = mysqli_fetch_assoc($q_max);
                        $urutan = ($d_max['max_id'] ?? 0) + 1;
                        $no_reg_baru = "REG-" . date('Y') . "-" . str_pad($urutan, 3, "0", STR_PAD_LEFT);

                        $sql_daftar = "INSERT INTO pendaftaran (no_registrasi, id_peserta, id_pelatihan, file_ktp, file_foto, status_verifikasi)
                                       VALUES ('$no_reg_baru', $id_peserta, $id_pelatihan, '$nama_file_ktp', '$nama_file_foto', 'Menunggu')";

                        if (mysqli_query($koneksi, $sql_daftar)) {
                            $pesan_sukses = "Pendaftaran berhasil dikirim dan tersimpan di sistem.";
                        } else {
                            $pesan_error = "Gagal menyimpan data pendaftaran: " . mysqli_error($koneksi);
                        }
                    } else {
                        $pesan_error = "Gagal mengunggah berkas ke server.";
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Diklat - SI-DIKLAT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <nav class="navbar-ringkas d-flex align-items-center">
        <div class="container-mockup w-100 d-flex align-items-center justify-content-between">
            <a href="index.php" class="d-flex align-items-center gap-2 text-decoration-none">
                <div class="brand-icon-sm">
                    <i class="fa-solid fa-graduation-cap" style="font-size: 0.875rem;"></i>
                </div>
                <span class="fw-bold" style="color: #1E3A8A;">SI-DIKLAT</span>
            </a>
            <a href="index.php" class="text-decoration-none fw-medium" style="font-size: 0.875rem; color: #475569;">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda
            </a>
        </div>
    </nav>

    <div class="form-wrapper">
        <?php if (!empty($pesan_sukses)): ?>
            <div class="p-4 mb-4 rounded-3 text-center" style="background-color: #ECFDF5; border: 1px solid #A7F3D0;">
                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 48px; height: 48px; background-color: #D1FAE5; color: #16A34A; font-size: 1.25rem;">
                    <i class="fa-solid fa-check"></i>
                </div>
                <h3 class="fw-bold mb-1" style="font-size: 1.125rem; color: #065F46;">Pendaftaran Berhasil Dikirim!</h3>
                <p class="mb-2" style="font-size: 0.875rem; color: #047857;">
                    Data dan berkas Anda telah tersimpan dengan Nomor Registrasi: <strong><?= htmlspecialchars($no_reg_baru); ?></strong>
                </p>
                <p class="mb-3" style="font-size: 0.75rem; color: #059669;">
                    Status saat ini: <strong>Menunggu Verifikasi Admin</strong>. Simpan nomor registrasi Anda sebagai bukti pendaftaran.
                </p>
                <a href="index.php" class="btn-primary-diklat py-2 px-4">Kembali ke Halaman Utama</a>
            </div>
        <?php endif; ?>

        <?php if (!empty($pesan_error)): ?>
            <div class="alert alert-danger py-2 px-3 mb-4" style="font-size: 0.875rem; border-radius: 10px;">
                <i class="fa-solid fa-circle-exclamation me-2"></i><?= $pesan_error; ?>
            </div>
        <?php endif; ?>

        <!-- Kotak Peringatan Validasi JavaScript -->
        <div id="alert-validasi-js" class="alert alert-danger py-2 px-3 mb-4 d-none" style="font-size: 0.875rem; border-radius: 10px;"></div>

        <div class="card-form">
            <div class="card-form-header">
                <h1 class="fw-bold mb-1" style="font-size: 1.25rem;">Formulir Pendaftaran Pelatihan Diklat</h1>
                <p class="mb-0" style="font-size: 0.75rem; color: #DBEAFE;">Lengkapi biodata sesuai identitas KTP dan unggah dokumen persyaratan dengan jelas.</p>
            </div>

            <form id="formPendaftaranDiklat" action="" method="POST" enctype="multipart/form-data" class="p-4">
                <div class="mb-3">
                    <label class="form-label-diklat">Program Pelatihan yang Dipilih <span class="text-danger">*</span></label>
                    <select name="id_pelatihan" required class="form-select form-select-diklat">
                        <option value="">-- Pilih Program Pelatihan --</option>
                        <?php while ($p = mysqli_fetch_assoc($q_pelatihan)): ?>
                            <option value="<?= $p['id_pelatihan']; ?>" <?= ($id_pilih === (int)$p['id_pelatihan']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($p['nama_pelatihan']); ?> (Kuota: <?= (int)$p['kuota']; ?> Peserta)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-6">
                        <label class="form-label-diklat">Nomor Induk Kependudukan (NIK) <span class="text-danger">*</span></label>
                        <input type="text" id="input-nik" name="nik" maxlength="16" pattern="[0-9]{16}" required placeholder="16 digit angka sesuai KTP" class="form-control form-control-diklat">
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label-diklat">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lengkap" required placeholder="Nama lengkap tanpa disingkat" class="form-control form-control-diklat">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-4">
                        <label class="form-label-diklat">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin" required class="form-select form-select-diklat">
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-4">
                        <label class="form-label-diklat">Tempat Lahir <span class="text-danger">*</span></label>
                        <input type="text" name="tempat_lahir" required placeholder="Kota kelahiran" class="form-control form-control-diklat">
                    </div>
                    <div class="col-12 col-sm-4">
                        <label class="form-label-diklat">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_lahir" required class="form-control form-control-diklat">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-6">
                        <label class="form-label-diklat">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                        <input type="tel" id="input-wa" name="no_wa" required placeholder="0812xxxxxxxx" class="form-control form-control-diklat">
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label-diklat">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" required placeholder="nama@email.com" class="form-control form-control-diklat">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label-diklat">Alamat Domisili Lengkap <span class="text-danger">*</span></label>
                    <textarea name="alamat" rows="2" required placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten" class="form-control form-control-diklat"></textarea>
                </div>

                <div class="row g-3 mb-4 pt-2">
                    <div class="col-12 col-sm-6">
                        <div class="upload-box">
                            <label class="d-block fw-semibold mb-1" style="font-size: 0.75rem; color: #334155;">
                                <i class="fa-solid fa-id-card me-1" style="color: #1E3A8A;"></i>Unggah Scan KTP <span class="text-danger">*</span>
                            </label>
                            <input type="file" id="input-ktp" name="file_ktp" accept=".jpg,.jpeg,.png,.pdf" required class="form-control form-control-sm">
                            <span class="d-block mt-1" style="font-size: 11px; color: #64748B;">Format: JPG, PNG, PDF (Maks. 2MB)</span>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="upload-box">
                            <label class="d-block fw-semibold mb-1" style="font-size: 0.75rem; color: #334155;">
                                <i class="fa-solid fa-image-portrait me-1" style="color: #1E3A8A;"></i>Unggah Pas Foto 3x4 <span class="text-danger">*</span>
                            </label>
                            <input type="file" id="input-foto" name="file_foto" accept=".jpg,.jpeg,.png" required class="form-control form-control-sm">
                            <span class="d-block mt-1" style="font-size: 11px; color: #64748B;">Format: JPG, PNG (Maks. 2MB)</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 d-flex flex-column flex-sm-row justify-content-end gap-2" style="border-top: 1px solid #F1F5F9;">
                    <a href="index.php" class="btn-batal-diklat text-center">Batal</a>
                    <button type="submit" name="kirim_pendaftaran" class="btn-primary-diklat py-2 px-4">
                        Kirim Pendaftaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/validasi.js"></script>
</body>
</html>