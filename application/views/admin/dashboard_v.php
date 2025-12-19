<div class="container-fluid p-0">
  <!-- Section 1: Hero / Welcome Card -->
  <!-- Menggunakan row g-4 agar jarak antar elemen konsisten -->
  <div class="row g-4 mb-4">
    <div class="col-12">
      <div class="card bg-primary text-white shadow-lg h-100 position-relative overflow-hidden border-0">
        <!-- Dekorasi background abstrak (opsional, bawaan vuexy biasanya ada class decorative) -->
        <div class="card-body p-4">
          <div class="row align-items-center">
            <div class="col-md-8">
              <h4 class="text-white fw-bold mb-2">Halo, Administrator! 👋</h4>
              <p class="mb-0 opacity-90" style="max-width: 600px; line-height: 1.6;">
                Sistem Pendukung Keputusan Penentuan Topik Skripsi <strong>(NBC + AHP-TOPSIS)</strong> siap dikelola.
                Pantau performa model dan data mahasiswa secara <em>real-time</em> di sini.
              </p>
              <div class="mt-4">
                <button type="button" class="btn btn-white text-primary fw-bold shadow-sm">
                  <i class="ti ti-chart-bar me-1"></i> Lihat Laporan
                </button>
              </div>
            </div>
            <!-- Ikon Besar Transparan di Kanan untuk Estetika -->
            <div class="col-md-4 d-none d-md-flex justify-content-end">
              <i class="ti ti-settings-automation text-white opacity-25"
                style="font-size: 8rem; position: absolute; right: -20px; bottom: -20px;"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Section 2: Statistics Cards -->
  <!-- Menggunakan layout cards widget vuexy yang bersih -->
  <div class="row g-4 mb-4">
    <!-- Card 1: Mahasiswa -->
    <div class="col-sm-6 col-lg-3">
      <div class="card card-border-shadow-primary h-100 shadow-sm hover-lift">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div class="card-title mb-0">
            <h5 class="mb-0 me-2 fw-bold"><?= $count_mhs ?></h5>
            <small class="text-muted">Mahasiswa Terdaftar</small>
          </div>
          <div class="card-icon">
            <span class="badge bg-label-primary rounded p-2">
              <i class="ti ti-users ti-sm"></i>
            </span>
          </div>
        </div>
        <div class="card-footer border-0 pt-0 pb-3">
          <small class="text-muted">Total pengguna aktif</small>
        </div>
      </div>
    </div>

    <!-- Card 2: Dataset -->
    <div class="col-sm-6 col-lg-3">
      <div class="card card-border-shadow-info h-100 shadow-sm hover-lift">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div class="card-title mb-0">
            <h5 class="mb-0 me-2 fw-bold"><?= $count_dataset ?></h5>
            <small class="text-muted">Dataset Historis</small>
          </div>
          <div class="card-icon">
            <span class="badge bg-label-info rounded p-2">
              <i class="ti ti-database ti-sm"></i>
            </span>
          </div>
        </div>
        <div class="card-footer border-0 pt-0 pb-3">
          <small class="text-muted">Basis pengetahuan NBC</small>
        </div>
      </div>
    </div>

    <!-- Card 3: Topik -->
    <div class="col-sm-6 col-lg-3">
      <div class="card card-border-shadow-warning h-100 shadow-sm hover-lift">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div class="card-title mb-0">
            <h5 class="mb-0 me-2 fw-bold"><?= $count_topik ?></h5>
            <small class="text-muted">Alternatif Topik</small>
          </div>
          <div class="card-icon">
            <span class="badge bg-label-warning rounded p-2">
              <i class="ti ti-file-description ti-sm"></i>
            </span>
          </div>
        </div>
        <div class="card-footer border-0 pt-0 pb-3">
          <small class="text-muted">Diajukan mahasiswa</small>
        </div>
      </div>
    </div>

    <!-- Card 4: Dosen -->
    <div class="col-sm-6 col-lg-3">
      <div class="card card-border-shadow-success h-100 shadow-sm hover-lift">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div class="card-title mb-0">
            <h5 class="mb-0 me-2 fw-bold"><?= $count_dsn ?></h5>
            <small class="text-muted">Dosen Penilai</small>
          </div>
          <div class="card-icon">
            <span class="badge bg-label-success rounded p-2">
              <i class="ti ti-check ti-sm"></i>
            </span>
          </div>
        </div>
        <div class="card-footer border-0 pt-0 pb-3">
          <small class="text-muted">Tim pengambil keputusan</small>
        </div>
      </div>
    </div>
  </div>

  <!-- Section 3: Workflow & Help -->
  <div class="row g-4">
    <!-- Workflow Timeline -->
    <div class="col-lg-8">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-header d-flex align-items-center justify-content-between pb-3 border-bottom-0">
          <div>
            <h5 class="card-title mb-0 fw-bold">Workflow Kesiapan Sistem</h5>
            <small class="text-muted">Status integritas algoritma saat ini</small>
          </div>
          <div class="dropdown">
            <button class="btn p-0" type="button" id="timelineDropdown" data-bs-toggle="dropdown" aria-haspopup="true"
              aria-expanded="false">
              <i class="ti ti-dots-vertical text-muted"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="timelineDropdown">
              <a class="dropdown-item" href="javascript:void(0);">Refresh Status</a>
            </div>
          </div>
        </div>
        <div class="card-body pt-4">
          <ul class="timeline timeline-dashed">

            <!-- Step 1 -->
            <li class="timeline-item timeline-item-transparent pb-4 border-left-dashed">
              <span class="timeline-point timeline-point-primary"></span>
              <div class="timeline-event">
                <div class="timeline-header mb-1">
                  <h6 class="mb-0 fw-bold">Input Dataset Historis</h6>
                  <span class="badge rounded-pill bg-label-<?= $count_dataset > 0 ? 'primary' : 'secondary' ?>">
                    Step 1
                  </span>
                </div>
                <p class="text-muted mb-2">Menyediakan data referensi kelulusan mahasiswa terdahulu.</p>
                <div class="d-flex align-items-center">
                  <span class="badge bg-light text-primary border border-primary">
                    Status: <?= $count_dataset > 0 ? 'Tersedia' : 'Kosong' ?>
                  </span>
                </div>
              </div>
            </li>

            <!-- Step 2 -->
            <li class="timeline-item timeline-item-transparent pb-4 border-left-dashed">
              <span
                class="timeline-point <?= $nbc_ready ? 'timeline-point-success' : 'timeline-point-danger' ?>"></span>
              <div class="timeline-event">
                <div class="timeline-header mb-1">
                  <h6 class="mb-0 fw-bold">Training Naive Bayes</h6>
                  <span class="badge rounded-pill bg-label-<?= $nbc_ready ? 'success' : 'danger' ?>">
                    Step 2
                  </span>
                </div>
                <p class="text-muted mb-2">Sistem mempelajari pola untuk mengisi Kriteria C3 otomatis.</p>
                <div class="d-flex align-items-center gap-2">
                  <i class="ti <?= $nbc_ready ? 'ti-check text-success' : 'ti-x text-danger' ?>"></i>
                  <span
                    class="fw-medium text-heading"><?= $nbc_ready ? 'Model Trained & Ready' : 'Need Training' ?></span>
                </div>
              </div>
            </li>

            <!-- Step 3 -->
            <li class="timeline-item timeline-item-transparent border-transparent">
              <span
                class="timeline-point <?= $ahp_ready ? 'timeline-point-success' : 'timeline-point-warning' ?>"></span>
              <div class="timeline-event">
                <div class="timeline-header mb-1">
                  <h6 class="mb-0 fw-bold">Pembobotan AHP</h6>
                  <span class="badge rounded-pill bg-label-<?= $ahp_ready ? 'success' : 'warning' ?>">
                    Step 3
                  </span>
                </div>
                <p class="text-muted mb-2">Menentukan prioritas bobot kriteria C1, C2, dan C3.</p>
                <div class="d-flex align-items-center gap-2">
                  <i class="ti <?= $ahp_ready ? 'ti-check text-success' : 'ti-clock text-warning' ?>"></i>
                  <span
                    class="fw-medium text-heading"><?= $ahp_ready ? 'Weights Calculated' : 'Menunggu Penilaian Dosen' ?></span>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Help / Maintenance Card -->
    <div class="col-lg-4">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body text-center d-flex flex-column justify-content-center align-items-center p-4">
          <div class="bg-label-danger p-3 rounded-circle mb-3">
            <i class="ti ti-lifebuoy fs-1 text-danger"></i>
          </div>
          <h5 class="fw-bold mb-2">Butuh Bantuan Sistem?</h5>
          <p class="text-muted mb-4 small">
            Jika terdapat ketidakkonsistenan data (CR > 0.1) atau error pada algoritma, Admin dapat melakukan
            <strong>Hard Reset</strong>.
          </p>
          <img src="<?= base_url('assets/img/illustrations/page-misc-under-maintenance.png') ?>" alt="misc-error"
            class="img-fluid mb-4 w-50" style="max-height: 120px; object-fit: contain;">

          <a href="<?= base_url('sistem/reset') ?>" class="btn btn-danger w-100 fw-bold">
            <i class="ti ti-refresh me-1"></i> Buka Kontrol Reset
          </a>
        </div>
      </div>
    </div>
  </div>
</div>