<div class="row">
  <div class="col-12 mb-4">
    <div class="card border-0 shadow-none bg-label-primary overflow-hidden">
      <div class="card-body d-flex align-items-center p-4">
        <div class="avatar avatar-lg me-3">
          <span class="avatar-initial rounded-circle bg-primary shadow-lg animate-pulse">
            <i class="ti ti-rocket fs-2 text-white"></i>
          </span>
        </div>
        <div>
          <h4 class="mb-1 fw-extrabold text-primary">Rekomendasi Topik Pintar 🚀</h4>
          <p class="mb-0 text-muted leading-relaxed">Sistem cerdas sedang menganalisis potensi kelulusan topik skripsi
            Anda menggunakan mesin <span class="fw-bold text-primary italic">Hybrid NBC-TOPSIS</span>.</p>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-8 mb-4">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-header border-bottom d-flex align-items-center justify-content-between py-3">
        <h5 class="card-title mb-0 fw-bold"><i class="ti ti-route me-2 text-primary"></i>Langkah Pengajuan</h5>
        <span class="badge bg-label-secondary small">Proses Real-time</span>
      </div>
      <div class="card-body pt-5">
        <?php 
                    // LOGIKA PROGRESS DINAMIS
                    $step_percent = '0%';
                    $step1_active = false;
                    $step2_active = false;
                    $step3_active = false;

                    if ($my_topik) {
                        $step_percent = '15%'; // Sudah input judul
                        $step1_active = true;
                        
                        // Jika sudah ada nilai NBC (C3)
                        if ($my_topik['nilai_nbc_konversi'] > 0) {
                            $step_percent = '65%';
                            $step2_active = true;
                        }

                        // Jika sudah ada hasil ranking (V) / Status Diterima
                        if (isset($my_rank) && $my_rank != null) {
                            $step_percent = '100%';
                            $step3_active = true;
                        }
                    }
                ?>
        <div class="d-flex justify-content-between align-items-start px-2 position-relative">
          <div class="position-absolute top-0 start-0 w-100 bg-light"
            style="height: 6px; z-index: 0; transform: translateY(22px); border-radius: 10px;">
            <div class="bg-primary h-100 transition-all shadow-sm"
              style="width: <?= $step_percent ?>; transition: 1.5s cubic-bezier(0.65, 0, 0.35, 1);">
            </div>
          </div>

          <div class="text-center position-relative" style="width: 30%; z-index: 1;">
            <div
              class="avatar avatar-lg mx-auto mb-3 shadow-sm border border-3 <?= $step1_active ? 'bg-success border-label-success' : 'bg-primary border-label-primary' ?> transition-all">
              <i class="ti <?= $step1_active ? 'ti-check' : 'ti-file-plus' ?> fs-3 text-white"></i>
            </div>
            <h6 class="fw-bold mb-1 text-heading">Input Judul</h6>
            <div class="badge <?= $step1_active ? 'bg-label-success' : 'bg-label-primary' ?> rounded-pill">
              <?= $step1_active ? 'Selesai' : 'Siap Diisi' ?>
            </div>
          </div>

          <div class="text-center position-relative" style="width: 30%; z-index: 1;">
            <div
              class="avatar avatar-lg mx-auto mb-3 shadow-sm border border-3 <?= $step2_active ? 'bg-success border-label-success' : ($step1_active ? 'bg-primary border-label-primary' : 'bg-secondary border-label-secondary') ?> transition-all">
              <i class="ti <?= $step2_active ? 'ti-check' : 'ti-robot' ?> fs-3 text-white"></i>
            </div>
            <h6 class="fw-bold mb-1 text-heading">Analisis AI</h6>
            <div
              class="badge <?= $step2_active ? 'bg-label-success' : ($step1_active ? 'bg-label-primary' : 'bg-label-secondary') ?> rounded-pill">
              <?= $step2_active ? 'Selesai' : ($step1_active ? 'Sedang Proses' : 'Menunggu') ?>
            </div>
          </div>

          <div class="text-center position-relative" style="width: 30%; z-index: 1;">
            <div
              class="avatar avatar-lg mx-auto mb-3 shadow-sm border border-3 <?= $step3_active ? 'bg-success border-label-success' : ($step2_active ? 'bg-primary border-label-primary' : 'bg-secondary border-label-secondary') ?> transition-all">
              <i class="ti <?= $step3_active ? 'ti-award' : 'ti-certificate' ?> fs-3 text-white"></i>
            </div>
            <h6 class="fw-bold mb-1 text-heading">Hasil Rekomendasi</h6>
            <div
              class="badge <?= $step3_active ? 'bg-label-success' : ($step2_active ? 'bg-label-primary' : 'bg-label-secondary') ?> rounded-pill">
              <?= $step3_active ? 'Terbit' : 'Konfirmasi' ?>
            </div>
          </div>
        </div>
      </div>

      <div class="card-footer bg-transparent border-0 pb-4">
        <div class="alert alert-dark bg-label-secondary border-0 mb-0 d-flex align-items-center">
          <i class="ti ti-info-circle me-2 text-primary"></i>
          <small class="text-muted">
            <?php if(!$step1_active): ?>
            Silakan ajukan judul Anda untuk memulai proses analisis kecerdasan buatan.
            <?php elseif(!$step2_active): ?>
            Judul Anda sedang diproses oleh mesin NBC untuk melihat probabilitas kelulusan.
            <?php elseif(!$step3_active): ?>
            Menunggu penilaian pakar (dosen) untuk mendapatkan skor preferensi TOPSIS akhir.
            <?php else: ?>
            Hasil rekomendasi sudah tersedia. Silakan cek menu "Hasil Rekomendasi".
            <?php endif; ?>
          </small>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-4 mb-4">
    <div class="card h-100 border-0 shadow-sm position-relative overflow-hidden bg-gradient-primary"
      style="background: linear-gradient(135deg, #7367f0 0%, #4834d4 100%);">
      <i class="ti ti-certificate position-absolute text-white opacity-10"
        style="font-size: 180px; right: -30px; bottom: -30px; z-index: 0; transform: rotate(-15deg);"></i>

      <div
        class="card-body text-center d-flex flex-column justify-content-center align-items-center position-relative p-4"
        style="z-index: 1;">
        <div class="avatar avatar-md bg-white bg-opacity-25 mb-3 rounded shadow-sm p-2">
          <i class="ti ti-files text-white fs-3"></i>
        </div>
        <p class="text-white opacity-75 mb-1 text-uppercase fw-semibold small tracking-widest">Total Judul Terinput</p>
        <h1 class="display-3 fw-extrabold text-white mb-4"><?= $total_approved ?></h1>

        <div class="w-100">
          <a href="<?= base_url('topik/ajukan') ?>"
            class="btn btn-white text-primary w-100 fw-bold py-2 shadow-lg waves-effect transition-all">
            <i class="ti ti-plus me-2"></i> Ajukan Topik Baru
          </a>
          <p class="text-white small opacity-50 mt-3 mb-0 italic">Sistem diperbarui secara otomatis</p>
        </div>
      </div>
    </div>
  </div>
</div>



<style>
.transition-all {
  transition: all 0.5s ease-in-out;
}

.animate-pulse {
  animation: pulse-primary 2s infinite;
}

@keyframes pulse-primary {
  0% {
    box-shadow: 0 0 0 0 rgba(115, 103, 240, 0.7);
  }

  70% {
    box-shadow: 0 0 0 15px rgba(115, 103, 240, 0);
  }

  100% {
    box-shadow: 0 0 0 0 rgba(115, 103, 240, 0);
  }
}

.fw-extrabold {
  font-weight: 800;
}
</style>