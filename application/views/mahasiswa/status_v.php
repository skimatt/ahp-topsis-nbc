<div class="container-fluid p-0">
  <div class="d-flex align-items-center mb-4">
    <div class="avatar avatar-md bg-label-primary me-3 p-2 shadow-sm">
      <i class="ti ti-chart-dots fs-2 text-primary"></i>
    </div>
    <div>
      <h4 class="fw-bold mb-0 text-body">Status & Analisis Sistem (NBC)</h4>
      <small class="text-muted small">Transparansi perhitungan probabilitas kelulusan judul Anda.</small>
    </div>
  </div>

  <?php if(!$topik): ?>
  <div class="row">
    <div class="col-12">
      <div class="card shadow-none border-dashed border-secondary py-5">
        <div class="card-body text-center">
          <img src="<?= base_url('assets/img/illustrations/page-misc-error.png') ?>" width="140"
            class="mb-3 opacity-75">
          <h5 class="text-secondary fw-bold">Belum Ada Pengajuan</h5>
          <p class="text-muted">Silakan ajukan topik skripsi terlebih dahulu untuk memulai analisis AI.</p>
          <a href="<?= base_url('topik/ajukan') ?>" class="btn btn-primary px-4 shadow">Ajukan Sekarang</a>
        </div>
      </div>
    </div>
  </div>
  <?php else: ?>

  <div class="row g-4">
    <div class="col-xl-4 col-lg-5">
      <div class="card h-100 shadow-sm border-0 overflow-hidden">
        <div class="card-body text-center d-flex flex-column justify-content-between p-4 pt-5">
          <?php 
                        // LOGIKA STATUS DINAMIS (Sesuai ENUM DB: diterima, ditolak, pending)
                        $status_db = strtolower($topik['status_validasi']); 
                        if ($status_db == 'diterima' || $status_db == 'disetujui') {
                            $badge_color = 'bg-label-success';
                            $status_label = 'Tervalidasi Dosen';
                            $icon_color = 'text-success';
                            $progress_color = 'bg-success';
                        } elseif ($status_db == 'ditolak') {
                            $badge_color = 'bg-label-danger';
                            $status_label = 'Ditolak';
                            $icon_color = 'text-danger';
                            $progress_color = 'bg-danger';
                        } else {
                            $badge_color = 'bg-label-warning';
                            $status_label = 'Menunggu Dosen';
                            $icon_color = 'text-primary';
                            $progress_color = 'bg-primary';
                        }
                    ?>

          <div>
            <div class="avatar avatar-xl bg-label-primary mx-auto mb-4 shadow-sm border border-white border-3">
              <i class="ti ti-robot fs-1 <?= $icon_color; ?>"></i>
            </div>
            <h4 class="fw-bold text-body mb-2">Skor Kriteria C3</h4>
            <p class="text-muted small px-3 mb-4">Prediksi kelancaran skripsi berdasarkan kemiripan pola data historis.
            </p>

            <div class="py-4 my-3 bg-label-primary rounded-4 border-dashed border-primary mx-2 position-relative">
              <h1 class="display-3 fw-bold mb-0 text-primary"><?= number_format($topik['nilai_nbc_konversi'], 1); ?>
              </h1>
              <small class="fw-bold tracking-widest text-uppercase">Dari Skala 5.0</small>
            </div>
          </div>

          <div class="mt-4 px-2">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="text-muted small fw-semibold">Status Validasi</span>
              <span class="badge <?= $badge_color; ?> rounded-pill shadow-sm px-3">
                <i class="ti ti-circle-check me-1 small"></i><?= $status_label; ?>
              </span>
            </div>
            <div class="progress shadow-none mb-2" style="height: 12px; border-radius: 20px; background: #eaedf1;">
              <div class="progress-bar <?= $progress_color; ?> progress-bar-striped progress-bar-animated"
                role="progressbar" style="width: <?= ($topik['nilai_nbc_konversi']/5)*100; ?>%">
              </div>
            </div>
            <?php if($status_db == 'pending' || $status_db == 'menunggu'): ?>
            <div class="d-flex align-items-center justify-content-center text-warning mt-2">
              <i class="ti ti-info-circle me-1 small"></i>
              <small style="font-size: 11px;">Menunggu dosen mengisi nilai C1 & C2</small>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-8 col-lg-7">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center p-4">
          <div>
            <h5 class="mb-0 fw-bold text-body">Bedah Kata Kunci AI</h5>
            <small class="text-muted small">Analisis probabilitas per-kata dalam judul.</small>
          </div>
          <div class="badge bg-label-secondary p-2"><i class="ti ti-brain text-primary fs-4"></i></div>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="ps-4">Kata Kunci</th>
                <th class="text-center">Lancar</th>
                <th class="text-center">Terlambat</th>
                <th class="text-center pe-4">Indikasi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($analisis_kata as $k): ?>
              <tr>
                <td class="ps-4">
                  <div class="d-flex align-items-center">
                    <div class="badge bg-label-secondary me-3 p-2 rounded"><i class="ti ti-tag-plus fs-6"></i></div>
                    <span class="fw-bold text-body text-uppercase"><?= $k['kata']; ?></span>
                  </div>
                </td>
                <td class="text-center text-success fw-semibold"><?= number_format($k['prob_lancar'], 4); ?></td>
                <td class="text-center text-danger fw-semibold"><?= number_format($k['prob_terlambat'], 4); ?></td>
                <td class="text-center pe-4">
                  <?php if($k['prob_lancar'] > $k['prob_terlambat']): ?>
                  <span class="badge bg-label-success px-3 py-2 rounded-pill w-100">
                    <i class="ti ti-trending-up me-1"></i> Positif
                  </span>
                  <?php else: ?>
                  <span class="badge bg-label-danger px-3 py-2 rounded-pill w-100">
                    <i class="ti ti-trending-down me-1"></i> Negatif
                  </span>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="card-footer bg-label-secondary border-0 p-4">
          <div class="d-flex align-items-start">
            <span class="avatar avatar-sm bg-warning rounded me-3 shadow-sm"><i
                class="ti ti-bulb text-white"></i></span>
            <p class="mb-0 small text-muted lh-base">
              <strong>Sistem Informasi:</strong> Nilai C3 dihitung menggunakan <em>Naive Bayes Classifier</em>. Semakin
              banyak kosa kata yang tergolong <strong>Positif</strong>, semakin besar peluang judul Anda dianggap layak
              berdasarkan dataset historis.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>