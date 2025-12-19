<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="row">
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-12">
        <div class="alert alert-primary d-flex align-items-center" role="alert">
          <span class="alert-icon text-primary me-2">
            <i class="ti ti-info-circle ti-xs"></i>
          </span>
          <span>
            Judul dan deskripsi yang Anda masukkan akan diproses oleh <strong>Sistem Intelligence (NBC)</strong> untuk
            menentukan skor awal kelayakan secara objektif.
          </span>
        </div>

        <div class="card shadow-sm border-0">
          <div class="card-header border-bottom d-flex justify-content-between align-items-center p-4">
            <div>
              <h5 class="mb-0 fw-bold text-body">Form Pengajuan Topik Skripsi Baru</h5>
              <small class="text-muted">Lengkapi detail ide penelitian Anda di bawah ini.</small>
            </div>
            <span class="badge bg-label-primary rounded-pill px-3 py-2">TAHAP 1: NBC ANALYTICS</span>
          </div>
          <div class="card-body p-4">
            <form action="<?= base_url('topik/simpan_pengajuan'); ?>" method="POST" id="formAjukan">
              <div class="mb-4">
                <label class="form-label fw-bold">Judul Rencana Skripsi</label>
                <div class="input-group input-group-merge shadow-none">
                  <span class="input-group-text border-primary-subtle"><i class="ti ti-notes"></i></span>
                  <input type="text" name="judul_topik" class="form-control border-primary-subtle form-control-lg"
                    placeholder="Contoh: Implementasi Algoritma Naive Bayes..." required autocomplete="off" />
                </div>
                <div class="form-text small">Gunakan judul yang spesifik agar akurasi sistem NBC meningkat.</div>
              </div>

              <div class="mb-4">
                <label class="form-label fw-bold">Deskripsi / Ringkasan Ide</label>
                <textarea name="deskripsi" class="form-control border-primary-subtle" rows="6"
                  placeholder="Jelaskan secara singkat latar belakang, masalah yang diangkat, dan metode yang akan digunakan..."
                  required></textarea>
                <div class="form-text small">Deskripsi mendalam membantu mesin mengenali kata kunci teknis.</div>
              </div>

              <div class="d-flex justify-content-between align-items-center mt-5">
                <a href="<?= base_url('dashboard'); ?>" class="btn btn-label-secondary">
                  <i class="ti ti-arrow-left me-1"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary px-4 py-2 shadow">
                  <i class="ti ti-send me-1"></i> Ajukan & Analisis Judul
                </button>
              </div>
            </form>
          </div>
        </div>

        <div class="row mt-4 g-3">
          <div class="col-md-6">
            <div class="card bg-label-info border-0 shadow-none h-100">
              <div class="card-body py-3">
                <h6 class="fw-bold mb-1 small">Apa itu NBC?</h6>
                <p class="mb-0 x-small text-muted">Algoritma yang memprediksi peluang kelancaran skripsi berdasarkan
                  kemiripan pola kata dengan data alumni.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card bg-label-warning border-0 shadow-none h-100">
              <div class="card-body py-3">
                <h6 class="fw-bold mb-1 small">Tahap Selanjutnya?</h6>
                <p class="mb-0 x-small text-muted">Setelah skor NBC keluar, Dosen akan melakukan validasi kriteria lain
                  menggunakan metode AHP-TOPSIS.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
    $(document).ready(function() {
      // Handling Notifikasi Sukses
      <?php if($this->session->flashdata('msg')): ?>
      Swal.fire({
        icon: 'success',
        title: 'Pengajuan Terkirim!',
        text: '<?= $this->session->flashdata('msg'); ?>',
        confirmButtonText: '<i class="ti ti-chart-dots me-1"></i> Lihat Status Analisis',
        customClass: {
          confirmButton: 'btn btn-primary shadow'
        },
        buttonsStyling: false
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = "<?= base_url('topik/status'); ?>";
        }
      });
      <?php endif; ?>

      // Loading State saat Analisis
      $('#formAjukan').on('submit', function() {
        Swal.fire({
          title: 'Menganalisis Kosa Kata...',
          html: `
                <div class="py-3 text-center">
                    <div class="spinner-border text-primary mb-3" role="status"></div>
                    <p class="mb-0 fw-semibold">Menghitung probabilitas Bayes...</p>
                    <small class="text-muted">Proses ini memakan waktu beberapa detik untuk mencocokkan kosa kata teknis di database.</small>
                </div>
            `,
          showConfirmButton: false,
          allowOutsideClick: false,
          customClass: {
            popup: 'rounded-4'
          }
        });
      });
    });
    </script>