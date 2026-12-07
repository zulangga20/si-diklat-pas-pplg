document.addEventListener('DOMContentLoaded', function () {
    const formPendaftaran = document.getElementById('formPendaftaranDiklat');
    const inputNik = document.getElementById('input-nik');
    const inputWa = document.getElementById('input-wa');
    const inputKtp = document.getElementById('input-ktp');
    const inputFoto = document.getElementById('input-foto');
    const alertClient = document.getElementById('alert-validasi-js');

    function tampilkanErrorJS(pesan) {
        if (!alertClient) return;
        alertClient.innerHTML = '<i class="fa-solid fa-circle-exclamation me-2"></i>' + pesan;
        alertClient.classList.remove('d-none');
        alertClient.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function sembunyikanErrorJS() {
        if (alertClient) alertClient.classList.add('d-none');
    }

    // Filter otomatis hanya angka untuk NIK dan Nomor WhatsApp
    if (inputNik) {
        inputNik.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);
        });
    }

    if (inputWa) {
        inputWa.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);
        });
    }

    // Validasi ukuran & ekstensi file secara langsung saat file dipilih
    function cekFile(inputEl, allowedExt, labelBerkas) {
        if (!inputEl || !inputEl.files || inputEl.files.length === 0) return true;
        const file = inputEl.files[0];
        const ext = file.name.split('.').pop().toLowerCase();
        const maxBytes = 2 * 1024 * 1024; // 2 MB

        if (!allowedExt.includes(ext)) {
            tampilkanErrorJS('Format ' + labelBerkas + ' tidak valid. Gunakan: ' + allowedExt.join(', ').toUpperCase() + '.');
            inputEl.value = '';
            return false;
        }
        if (file.size > maxBytes) {
            tampilkanErrorJS('Ukuran file ' + labelBerkas + ' melebihi batas maksimal 2 MB.');
            inputEl.value = '';
            return false;
        }
        sembunyikanErrorJS();
        return true;
    }

    if (inputKtp) {
        inputKtp.addEventListener('change', function () {
            cekFile(this, ['jpg', 'jpeg', 'png', 'pdf'], 'Scan KTP');
        });
    }

    if (inputFoto) {
        inputFoto.addEventListener('change', function () {
            cekFile(this, ['jpg', 'jpeg', 'png'], 'Pas Foto');
        });
    }

    // Validasi menyeluruh saat tombol Kirim Pendaftaran ditekan
    if (formPendaftaran) {
        formPendaftaran.addEventListener('submit', function (e) {
            sembunyikanErrorJS();

            if (inputNik && !/^[0-9]{16}$/.test(inputNik.value.trim())) {
                e.preventDefault();
                tampilkanErrorJS('NIK wajib terdiri dari tepat 16 digit angka sesuai KTP.');
                inputNik.focus();
                return;
            }

            if (inputWa && !/^08[0-9]{8,13}$/.test(inputWa.value.trim())) {
                e.preventDefault();
                tampilkanErrorJS('Nomor WhatsApp harus diawali 08 dan berisi 10–15 digit angka.');
                inputWa.focus();
                return;
            }

            if (!cekFile(inputKtp, ['jpg', 'jpeg', 'png', 'pdf'], 'Scan KTP')) {
                e.preventDefault();
                return;
            }

            if (!cekFile(inputFoto, ['jpg', 'jpeg', 'png'], 'Pas Foto')) {
                e.preventDefault();
                return;
            }
        });
    }
});