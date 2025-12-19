<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid p-0">
  <div class="d-flex align-items-center mb-4">
    <div class="avatar avatar-md bg-label-danger me-3 p-2">
      <i class="ti ti-device-imac-cog fs-2"></i>
    </div>
    <div>
      <h4 class="fw-bold mb-0">Pengaturan & Pemeliharaan Sistem</h4>
      <small class="text-muted">Kelola kebersihan data dan integritas basis data</small>
    </div>
  </div>

  <?php if($this->session->flashdata('error')): ?>
  <script>
  Swal.fire({
    icon: 'error',
    title: 'Konfirmasi Gagal!',
    text: '<?= $this->session->flashdata('error'); ?>',
    confirmButtonColor: '#ea5455',
    customClass: {
      popup: 'rounded-4'
    }
  });
  </script>
  <?php endif; ?>

  <?php if($this->session->flashdata('msg')): ?>
  <script>
  Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '<?= $this->session->flashdata('msg'); ?>',
    confirmButtonColor: '#7367f0',
    customClass: {
      popup: 'rounded-4'
    }
  });
  </script>
  <?php endif; ?>

  <div class="row">
    <div class="col-12">
      <div class="card border-0 shadow-sm overflow-hidden">
        <div class="row g-0">
          <div class="col-md-4 bg-label-danger d-flex align-items-center justify-content-center p-5">
            <div class="text-center text-danger">
              <i class="ti ti-alert-octagon mb-3" style="font-size: 80px;"></i>
              <h3 class="fw-bold">ZONA KRITIS</h3>
              <p class="px-3 small">Tindakan pembersihan data bersifat permanen dan tidak dapat dipulihkan kembali.</p>
            </div>
          </div>

          <div class="col-md-8 p-5">
            <h5 class="fw-bold mb-3">Reset Data Operasional</h5>
            <p class="text-muted mb-4">
              Fitur ini digunakan untuk membersihkan sistem saat memasuki periode tahun akademik baru.
              Data yang akan dihapus meliputi:
              <span class="badge bg-label-secondary">Pengajuan Topik</span>
              <span class="badge bg-label-secondary">Nilai TOPSIS</span>
              <span class="badge bg-label-secondary">Bobot AHP</span>.
            </p>

            <div class="alert alert-warning d-flex align-items-start mb-4" role="alert">
              <span class="alert-icon text-warning me-3">
                <i class="ti ti-info-circle ti-md"></i>
              </span>
              <div>
                <h6 class="alert-heading fw-bold mb-1">Penting!</h6>
                <span>Dataset historis <b>Naive Bayes</b> tidak akan dihapus agar kecerdasan sistem tetap
                  terjaga.</span>
              </div>
            </div>

            <form action="<?= base_url('sistem/eksekusi_reset'); ?>" method="POST" id="formReset">
              <div class="mb-4">
                <label class="form-label fw-bold">Konfirmasi Keamanan</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="ti ti-shield-lock"></i></span>
                  <input type="text" name="konfirmasi" class="form-control form-control-lg"
                    placeholder="Ketik 'HAPUS SEMUA' untuk melanjutkan" required autocomplete="off">
                </div>
                <small class="text-danger mt-2 d-block">*Gunakan huruf kapital sesuai instruksi.</small>
              </div>

              <div class="d-flex justify-content-end gap-3">
                <a href="<?= base_url('dashboard') ?>" class="btn btn-label-secondary">Batalkan</a>
                <button type="submit" class="btn btn-danger px-5 shadow">
                  <i class="ti ti-trash-x me-2"></i> Jalankan Pembersihan Total
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 mt-4">
      <div class="card shadow-none border bg-light p-3">
        <div class="d-flex align-items-center">
          <i class="ti ti-history me-2"></i>
          <span class="small fw-bold">Status Database: <span class="text-success">Optimal</span></span>
          <span class="mx-3 text-muted">|</span>
          <i class="ti ti-server me-2"></i>
          <span class="small fw-bold">Relasi Data: <span class="text-primary">Terlindungi (FK Enabled)</span></span>
        </div>
      </div>
    </div>
  </div>
</div>

[Image of a database administrator console for database cleanup and maintenance]

<script>
// Konfirmasi ganda sebelum submit form
document.getElementById('formReset').addEventListener('submit', function(e) {
  let timerInterval;
  const inputVal = this.querySelector('input[name="konfirmasi"]').value;

  if (inputVal === 'HAPUS SEMUA') {
    e.preventDefault();
    Swal.fire({
      title: 'Apakah Anda Yakin?',
      text: "Database akan dikosongkan sekarang juga!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#ea5455',
      cancelButtonColor: '#7367f0',
      confirmButtonText: 'Ya, Bersihkan!',
      cancelButtonText: 'Batal',
      customClass: {
        popup: 'rounded-4'
      }
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({
          title: 'Menghapus Data...',
          html: 'Sinkronisasi relasi database dalam <b></b> milidetik.',
          timer: 2000,
          timerProgressBar: true,
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
            const b = Swal.getHtmlContainer().querySelector('b');
            timerInterval = setInterval(() => {
              b.textContent = Swal.getTimerLeft();
            }, 100);
          },
          willClose: () => {
            clearInterval(timerInterval);
          }
        }).then(() => {
          this.submit();
        });
      }
    });
  }
});
</script>