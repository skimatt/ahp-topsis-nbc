<div class="container-fluid p-0">
  <div class="d-flex align-items-center mb-4">
    <div class="avatar avatar-md bg-label-warning me-3 p-2 shadow-sm">
      <i class="ti ti-award fs-2 text-warning"></i>
    </div>
    <div>
      <h4 class="fw-bold mb-0 text-body">Hasil Rekomendasi Akhir</h4>
      <small class="text-muted small">Integrasi Kecerdasan Buatan (NBC) dan Keputusan Pakar (AHP-TOPSIS).</small>
    </div>
  </div>

  <?php if (!$my_rank): ?>
  <div class="card shadow-none border-dashed border-secondary py-5">
    <div class="card-body text-center">
      <div class="avatar avatar-xl bg-label-secondary mx-auto mb-3">
        <i class="ti ti-hourglass-empty fs-1"></i>
      </div>
      <h5 class="text-secondary fw-bold">Penilaian Belum Selesai</h5>
      <p class="text-muted">Dosen sedang melakukan penilaian kriteria subjektif. Silakan cek kembali nanti.</p>
    </div>
  </div>
  <?php else: ?>

  <div class="row g-4">
    <div class="col-xl-4 col-lg-5">
      <div class="card h-100 shadow-lg border-0 overflow-hidden">
        <div class="bg-primary p-5 text-center position-relative">
          <i class="ti ti-confetti position-absolute start-0 top-0 opacity-25" style="font-size: 80px;"></i>
          <i class="ti ti-confetti position-absolute end-0 bottom-0 opacity-25" style="font-size: 80px;"></i>
          <div class="avatar avatar-xl bg-white shadow-lg mx-auto mb-3 border border-white border-4">
            <span class="avatar-initial rounded-circle text-warning"><i class="ti ti-trophy fs-1"></i></span>
          </div>
          <h3 class="text-white fw-bold mb-0 text-uppercase">Lulus Analisis</h3>
          <p class="text-white opacity-75 small mb-0">Judul Berhasil Melewati Uji Kelayakan</p>
        </div>

        <div class="card-body p-4 text-center">
          <p class="text-muted mb-4 small text-uppercase fw-semibold tracking-wider">Skor Preferensi Akhir (V)</p>

          <div class="position-relative mb-4 d-flex align-items-center justify-content-center">
            <div class="py-4 px-3 rounded-4 w-100"
              style="background-color: rgba(var(--bs-primary-rgb), 0.06); border: 2px dashed rgba(var(--bs-primary-rgb), 0.3);">
              <h1 class="display-2 fw-bold text-primary mb-0"><?= number_format($my_rank['nilai'], 4); ?></h1>
              <div class="progress mt-3 shadow-none bg-white" style="height: 8px; border-radius: 10px;">
                <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" role="progressbar"
                  style="width: <?= $my_rank['nilai'] * 100; ?>%"></div>
              </div>
              <span class="badge bg-primary mt-3 px-3">Tingkat Kelayakan:
                <?= number_format($my_rank['nilai'] * 100, 1); ?>%</span>
            </div>
          </div>

          <div class="row g-2">
            <div class="col-6">
              <div class="card bg-label-secondary border-0 shadow-none py-3 h-100">
                <h6 class="text-muted small mb-1 uppercase">Peringkat</h6>
                <h4 class="fw-bold mb-0 text-body">#<?= $posisi; ?></h4>
              </div>
            </div>
            <div class="col-6">
              <?php 
                                $status = "DIREKOMENDASIKAN";
                                $color = "success";
                                if($my_rank['nilai'] < 0.5) { $status = "DIPERTIMBANGKAN"; $color = "warning"; }
                            ?>
              <div class="card bg-label-<?= $color; ?> border-0 shadow-none py-3 h-100">
                <h6 class="text-muted small mb-1 uppercase">Kesimpulan</h6>
                <h6 class="fw-bold mb-0 text-<?= $color; ?>"><?= $status; ?></h6>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-8 col-lg-7">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-header border-bottom p-4 d-flex justify-content-between align-items-center">
          <h5 class="mb-0 fw-bold"><i class="ti ti-news me-2 text-primary"></i>Bedah Kelayakan Judul</h5>
          <span class="text-muted small fst-italic">Metode: AHP-TOPSIS</span>
        </div>
        <div class="card-body p-4 p-md-5">
          <div class="mb-5">
            <label class="badge bg-label-primary mb-2 px-3 py-2 text-uppercase fw-bold">Judul yang diajukan</label>
            <div
              class="p-4 rounded-4 bg-label-secondary border-start border-primary border-5 shadow-sm bg-pattern-subtle">
              <h3 class="mb-0 text-body fw-bold lh-base">"<?= $my_rank['judul']; ?>"</h3>
            </div>
          </div>

          <h6 class="fw-bold mb-3"><i class="ti ti-adjustments-horizontal me-2 text-primary"></i>Skor Per-Kriteria
            (Prakiraan)</h6>
          <div class="row g-4 mb-5">
            <div class="col-md-6">
              <div class="d-flex flex-column h-100 p-3 border rounded-3 bg-light">
                <div class="d-flex align-items-center mb-2">
                  <div class="badge bg-label-info p-2 me-2"><i class="ti ti-robot"></i></div>
                  <h6 class="mb-0 fw-bold small">Objektivitas AI (NBC)</h6>
                </div>
                <p class="small text-muted mb-2">Hasil analisis pola kata kunci judul terhadap historis kelulusan.</p>
                <div class="progress" style="height: 6px;">
                  <div class="progress-bar bg-info" style="width: 85%"></div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="d-flex flex-column h-100 p-3 border rounded-3 bg-light">
                <div class="d-flex align-items-center mb-2">
                  <div class="badge bg-label-success p-2 me-2"><i class="ti ti-users"></i></div>
                  <h6 class="mb-0 fw-bold small">Subjektivitas Pakar (Dosen)</h6>
                </div>
                <p class="small text-muted mb-2">Validasi dosen terhadap orisinalitas dan relevansi keilmuan.</p>
                <div class="progress" style="height: 6px;">
                  <div class="progress-bar bg-success" style="width: 90%"></div>
                </div>
              </div>
            </div>
          </div>



          <hr class="my-5">

          <div class="alert alert-dark border-0 bg-label-secondary p-3 rounded-pill d-flex align-items-center">
            <i class="ti ti-info-circle text-primary me-2 ms-2"></i>
            <small class="mb-0">Keputusan ini adalah hasil rekomendasi sistem pendukung keputusan (SPK). Keputusan final
              tetap merujuk pada sidang komisi prodi.</small>
          </div>
        </div>
        <div class="card-footer bg-transparent border-0 p-4 pt-0 text-end">
          <button onclick="window.print()" class="btn btn-primary px-4">
            <i class="ti ti-printer me-2"></i>Cetak Laporan Resmi
          </button>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<style>
.bg-pattern-subtle {
  background-image: radial-gradient(#666cff10 1px, transparent 1px);
  background-size: 20px 20px;
}

.uppercase {
  text-transform: uppercase;
}

@media print {

  .btn,
  .sidebar,
  .layout-navbar,
  .footer,
  .badge-label-primary {
    display: none !important;
  }

  .card {
    border: 1px solid #ddd !important;
    box-shadow: none !important;
  }

  body {
    background: #fff !important;
  }

  .container-fluid {
    padding: 0 !important;
  }
}
</style>