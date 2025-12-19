<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<div class="container-fluid p-0">
  <div class="row">
    <div class="col-12">

      <div class="card border-0 shadow-lg overflow-hidden card-training">
        <div class="row g-0 h-100">

          <div
            class="col-lg-4 col-md-5 bg-hero-pattern d-flex flex-column align-items-center justify-content-center p-5 position-relative text-center">
            <div class="z-2 position-relative">
              <div class="avatar-wrapper mb-4 animate__animated animate__fadeInDown">
                <div class="avatar-box shadow-sm">
                  <i class="ti ti-database-cog text-primary icon-main"></i>
                </div>
              </div>
              <h3 class="fw-bold text-primary mb-3 tracking-tight">Model Intelligence</h3>
              <p class="text-secondary mb-0 px-2 lh-lg" style="font-size: 0.95rem;">
                Naive Bayes Classifier mempelajari pola historis untuk menentukan probabilitas kriteria (C3) secara
                otomatis dan objektif.
              </p>
            </div>

            <i class="ti ti-brain icon-bg-watermark"></i>
          </div>

          <div class="col-lg-8 col-md-7 bg-white p-5 d-flex flex-column justify-content-center">

            <div
              class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-5 border-bottom pb-3">
              <div class="mb-3 mb-sm-0">
                <h4 class="mb-1 fw-bolder text-dark">Training Engine</h4>
                <small class="text-muted">Manajemen basis pengetahuan sistem (Knowledge Base).</small>
              </div>
              <span id="data-status" class="badge rounded-pill shadow-sm transition-base"></span>
            </div>

            <div class="row g-4 mb-5">
              <div class="col-6">
                <div class="stat-card bg-soft-secondary text-center p-4 rounded-4">
                  <h2 class="fw-black mb-1 text-primary counter-value" id="total-dataset">
                    <?= number_format($total_data); ?>
                  </h2>
                  <div class="d-flex align-items-center justify-content-center text-muted gap-1">
                    <i class="ti ti-database fs-6"></i>
                    <small class="text-uppercase fw-bold text-xs tracking-wide">Total Dataset</small>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="stat-card bg-soft-info text-center p-4 rounded-4">
                  <h2 class="fw-black mb-1 text-info counter-value" id="data-baru">
                    <?= number_format($data_baru); ?>
                  </h2>
                  <div class="d-flex align-items-center justify-content-center text-muted gap-1">
                    <i class="ti ti-new-section fs-6"></i>
                    <small class="text-uppercase fw-bold text-xs tracking-wide">Judul Baru</small>
                  </div>
                </div>
              </div>
            </div>

            <div class="d-grid gap-2">
              <button type="button"
                class="btn btn-primary btn-lg py-3 btn-training shadow-md position-relative overflow-hidden"
                id="btnStartTraining">
                <span class="position-relative z-1 d-flex align-items-center justify-content-center gap-2">
                  <i class="ti ti-refresh-dot fs-4 spin-hover"></i>
                  <span class="fw-bold ls-1">JALANKAN PELATIHAN ULANG</span>
                </span>
              </button>
            </div>

            <div class="mt-4 text-center">
              <p class="small text-muted fst-italic mb-0">
                <i class="ti ti-clock-edit me-1"></i> Terakhir diperbarui:
                <span class="fw-bold text-dark"><?= date('d M Y, H:i'); ?> WIB</span>
              </p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<style>
:root {
  --primary-soft: #f4f6ff;
  --primary-color: #666cff;
  /* Sesuaikan dengan warna tema utama Anda */
  --info-soft: #e1f5fe;
  --info-color: #03c3ec;
  --text-secondary: #697a8d;
}

/* Card Styling */
.card-training {
  border-radius: 1.5rem;
  box-shadow: 0 10px 40px -10px rgba(76, 78, 100, 0.1) !important;
  background: #fff;
}

/* Left Hero Section */
.bg-hero-pattern {
  background: linear-gradient(135deg, var(--primary-soft) 0%, #ffffff 100%);
  overflow: hidden;
}

.avatar-box {
  width: 100px;
  height: 100px;
  background: #fff;
  border-radius: 24px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto;
  transition: transform 0.3s ease;
}

.avatar-wrapper:hover .avatar-box {
  transform: scale(1.05) rotate(3deg);
}

.icon-main {
  font-size: 50px;
}

.icon-bg-watermark {
  position: absolute;
  bottom: -40px;
  right: -30px;
  font-size: 180px;
  color: var(--primary-color);
  opacity: 0.05;
  transform: rotate(-15deg);
  pointer-events: none;
}

/* Right Content Section */
.fw-black {
  font-weight: 800;
}

.tracking-wide {
  letter-spacing: 1px;
}

.text-xs {
  font-size: 0.75rem;
}

/* Stat Cards */
.bg-soft-secondary {
  background-color: #f8f9fa;
  border: 1px solid #edf0f2;
  transition: all 0.3s ease;
}

.bg-soft-info {
  background-color: var(--info-soft);
  border: 1px solid transparent;
  transition: all 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

/* Buttons & Badges */
.btn-training {
  border-radius: 12px;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  border: none;
  background: linear-gradient(45deg, var(--primary-color), #8c90ff);
}

.btn-training:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(102, 108, 255, 0.3);
}

.btn-training:hover .spin-hover {
  transform: rotate(180deg);
  transition: transform 0.5s ease;
}

.badge {
  padding: 0.6em 1em;
  font-weight: 600;
}

/* Animation Utilities */
.transition-base {
  transition: all 0.3s ease;
}

.animate__fadeInDown {
  animation-duration: 0.8s;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
  .card-training {
    border-radius: 1rem;
  }

  .icon-bg-watermark {
    font-size: 120px;
    bottom: -20px;
  }
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
  // === 1. Inisialisasi Data ===
  const totalData = <?= $total_data; ?>;
  const dataBaru = <?= $data_baru; ?>;
  const $statusBadge = $('#data-status');
  const $btnTrain = $('#btnStartTraining');

  // === 2. UI Logic: Status Badge ===
  function updateUIStatus() {
    if (dataBaru > 0) {
      $statusBadge
        .removeClass('bg-label-success text-success')
        .addClass('bg-warning text-white animate__animated animate__pulse animate__infinite')
        .html('<i class="ti ti-alert-triangle-filled me-1"></i> ' + dataBaru + ' Data Baru Pending');
    } else {
      $statusBadge
        .removeClass('bg-warning text-white animate__animated animate__pulse animate__infinite')
        .addClass('bg-success bg-opacity-10 text-success border border-success border-opacity-25')
        .html('<i class="ti ti-circle-check-filled me-1"></i> Model Mutakhir');
    }
  }
  updateUIStatus(); // Run on load

  // === 3. Event Handler: Tombol Training ===
  $btnTrain.on('click', function() {
    const isUpdateNeeded = dataBaru > 0;

    const swalConfig = {
      title: isUpdateNeeded ? 'Integrasi Dataset Baru' : 'Penyegaran Model',
      html: isUpdateNeeded ?
        `<p class="text-muted">Ditemukan <b>${dataBaru} judul skripsi baru</b>. Sistem akan melakukan tokenisasi dan perhitungan ulang probabilitas C3.</p>` :
        `<p class="text-muted">Dataset sudah sinkron. Apakah Anda ingin tetap melakukan kalibrasi ulang pada bobot probabilitas?</p>`,
      icon: isUpdateNeeded ? 'warning' : 'info',
      showCancelButton: true,
      confirmButtonText: 'Mulai Pelatihan',
      cancelButtonText: 'Batalkan',
      reverseButtons: true,
      customClass: {
        confirmButton: 'btn btn-primary px-4 py-2 rounded-3 ms-2',
        cancelButton: 'btn btn-label-secondary px-4 py-2 rounded-3',
        popup: 'rounded-4 shadow-lg'
      },
      buttonsStyling: false,
      backdrop: `rgba(0,0,123,0.1) left top no-repeat`
    };

    Swal.fire(swalConfig).then((result) => {
      if (result.isConfirmed) {
        runTrainingSimulation();
      }
    });
  });

  // === 4. Core Animation Logic ===
  function runTrainingSimulation() {
    const processes = [{
        text: "Mengakses Knowledge Base...",
        progress: 15
      },
      {
        text: "Merging Dataset (Total: " + (totalData + dataBaru) + ")...",
        progress: 30
      },
      {
        text: "Tokenisasi & Stopword Removal...",
        progress: 50
      },
      {
        text: "Menghitung Probabilitas Posterior...",
        progress: 75
      },
      {
        text: "Menyimpan Model Klasifikasi...",
        progress: 95
      },
      {
        text: "Finalisasi...",
        progress: 100
      }
    ];

    Swal.fire({
      title: 'Training Engine Berjalan',
      html: `
                <div class="px-3 pb-2 pt-1">
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted fw-bold">PROGRESS</small>
                        <small class="text-primary fw-bold" id="progress-percent">0%</small>
                    </div>
                    <div class="progress mb-3" style="height: 10px; border-radius: 10px; background-color: #eff2f7;">
                        <div id="nbc-progress" class="progress-bar bg-primary progress-bar-striped progress-bar-animated" 
                             style="width: 0%; transition: width 0.4s ease;"></div>
                    </div>
                    <div id="step-text" class="text-center text-dark fw-medium animate__animated animate__fadeIn" style="font-size: 0.9rem;">
                        Inisialisasi...
                    </div>
                </div>
            `,
      allowOutsideClick: false,
      allowEscapeKey: false,
      showConfirmButton: false,
      didOpen: () => {
        let index = 0;
        const interval = setInterval(() => {
          if (index < processes.length) {
            const step = processes[index];
            $('#nbc-progress').css('width', step.progress + '%');
            $('#progress-percent').text(step.progress + '%');
            $('#step-text').html(`<i class="ti ti-loader-2 spin me-2 text-primary"></i> ${step.text}`);
            index++;
          } else {
            clearInterval(interval);

            // Efek Selesai sebelum redirect
            $('#step-text').html(`<i class="ti ti-check text-success me-2"></i> Selesai! Mengalihkan...`)
              .removeClass('text-dark').addClass('text-success fw-bold');

            setTimeout(() => {
              window.location.href = "<?= base_url('nbc/proses_hitung'); ?>";
            }, 800);
          }
        }, 1000);
      }
    });
  }
});
</script>

<style>
/* Utility tambahan untuk spinner di Swal */
.spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  100% {
    transform: rotate(360deg);
  }
}
</style>