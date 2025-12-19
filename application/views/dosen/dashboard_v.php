<div class="row">
  <div class="col-lg-8">
    <div class="card border-0 mb-4 position-relative overflow-hidden"
      style="background: linear-gradient(72.47deg, #7367f0 22.16%, rgba(115, 103, 240, 0.7) 76.47%); color: white;">
      <div class="card-body d-flex justify-content-between align-items-center p-4">
        <div>
          <h3 class="fw-bold mb-2 text-white">Selamat Datang, Dosen Penguji! 🎓</h3>
          <p class="mb-0 opacity-75">Sistem telah mendeteksi ada <span
              class="badge bg-white text-primary fw-bold mx-1"><?= $pending_penilaian ?></span> judul mahasiswa yang
            memerlukan penilaian Anda segera.</p>
        </div>
        <div class="avatar avatar-xl bg-white bg-opacity-25 rounded p-2">
          <i class="ti ti-school fs-1 text-white"></i>
        </div>
      </div>
      <div class="position-absolute"
        style="bottom: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;">
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-4">
        <div class="card h-100 border-0 shadow-sm overflow-hidden">
          <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
            <div class="avatar avatar-lg bg-label-primary rounded-circle mb-3">
              <i class="ti ti-file-description fs-2"></i>
            </div>
            <h2 class="fw-extrabold text-primary mb-1"><?= $pending_penilaian ?></h2>
            <p class="text-muted fw-medium mb-3">Judul Belum Dinilai</p>
            <a href="<?= base_url('topsis/penilaian') ?>" class="btn btn-primary w-100 shadow-none">
              <i class="ti ti-external-link me-1"></i> Mulai Menilai
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-6 mb-4">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
            <div
              class="avatar avatar-lg <?= $ahp_filled ? 'bg-label-success' : 'bg-label-danger' ?> rounded-circle mb-3">
              <i class="ti <?= $ahp_filled ? 'ti-check' : 'ti-alert-triangle' ?> fs-2"></i>
            </div>
            <p class="text-muted fw-medium mb-1 small uppercase tracking-wider">Status Bobot AHP</p>
            <h5 class="fw-bold mb-0 <?= $ahp_filled ? 'text-success' : 'text-danger' ?>">
              <?= $ahp_filled ? 'Data Lengkap' : 'Belum Diisi' ?>
            </h5>
            <div class="mt-3">
              <span class="badge rounded-pill bg-label-secondary">Sistem Pendukung Keputusan</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-header d-flex align-items-center border-bottom">
        <i class="ti ti-list-check me-2 text-primary fs-4"></i>
        <h5 class="card-title mb-0">Alur Penilaian</h5>
      </div>
      <div class="card-body pt-4">
        <div class="d-flex mb-4">
          <div class="avatar flex-shrink-0 me-3">
            <span class="avatar-initial rounded bg-label-secondary text-primary fw-bold">1</span>
          </div>
          <div>
            <h6 class="mb-1 fw-bold">Tentukan Bobot AHP</h6>
            <small class="text-muted">Atur prioritas kriteria penilaian.</small>
          </div>
        </div>
        <div class="d-flex mb-4">
          <div class="avatar flex-shrink-0 me-3">
            <span class="avatar-initial rounded bg-label-secondary text-primary fw-bold">2</span>
          </div>
          <div>
            <h6 class="mb-1 fw-bold">Input Skor Judul</h6>
            <small class="text-muted">Beri nilai C1 & C2 pada setiap judul.</small>
          </div>
        </div>
        <div class="d-flex">
          <div class="avatar flex-shrink-0 me-3">
            <span class="avatar-initial rounded bg-label-secondary text-primary fw-bold">3</span>
          </div>
          <div>
            <h6 class="mb-1 fw-bold">Hasil TOPSIS</h6>
            <small class="text-muted">Lihat peringkat rekomendasi akhir.</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>