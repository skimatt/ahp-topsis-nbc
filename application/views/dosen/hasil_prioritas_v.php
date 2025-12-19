<div class="card border-0 shadow-sm">
  <div class="card-header d-flex justify-content-between align-items-center py-3">
    <div class="head-label">
      <h5 class="card-title mb-0 text-primary fw-bold">
        <i class="ti ti-chart-bar me-2"></i>Hasil Prioritas Topik Skripsi
      </h5>
      <small class="text-muted">Berdasarkan Kalkulasi Metode TOPSIS</small>
    </div>
    <button class="btn btn-label-secondary waves-effect shadow-none btn-sm" onclick="window.print()">
      <i class="ti ti-printer me-2"></i> Cetak Laporan
    </button>
  </div>

  <div class="table-responsive text-nowrap">
    <table class="table table-hover border-top">
      <thead>
        <tr>
          <th class="bg-light text-muted fw-bold" style="width: 80px;">RANK</th>
          <th class="bg-light text-muted fw-bold">MAHASISWA</th>
          <th class="bg-light text-muted fw-bold">JUDUL SKRIPSI</th>
          <th class="bg-light text-muted fw-bold text-center">NILAI PREFERENSI (V)</th>
          <th class="bg-light text-muted fw-bold">STATUS PRIORITAS</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        <?php $no=1; foreach($ranking as $r): ?>
        <tr>
          <td class="text-center">
            <?php if($no == 1): ?>
            <div class="avatar avatar-sm flex-shrink-0">
              <span class="avatar-initial rounded-circle bg-label-warning shadow-sm animate-bounce">
                <i class="ti ti-trophy fs-5"></i>
              </span>
            </div>
            <?php elseif($no == 2): ?>
            <span class="badge badge-center rounded-pill bg-label-secondary fw-bold">2</span>
            <?php elseif($no == 3): ?>
            <span class="badge badge-center rounded-pill bg-label-warning fw-bold text-dark"
              style="background-color: #cd7f3245 !important; color: #cd7f32 !important;">3</span>
            <?php else: ?>
            <span class="text-muted fw-medium ps-2"><?= $no; ?></span>
            <?php endif; ?>
          </td>
          <td>
            <div class="d-flex justify-content-start align-items-center">
              <div class="avatar-wrapper me-3">
                <div class="avatar avatar-sm">
                  <span
                    class="avatar-initial rounded-circle bg-label-primary"><?= substr($r['mahasiswa'], 0, 1); ?></span>
                </div>
              </div>
              <div class="d-flex flex-column">
                <span class="fw-bold text-heading"><?= $r['mahasiswa']; ?></span>
                <small class="text-muted">Mahasiswa Akhir</small>
              </div>
            </div>
          </td>
          <td style="white-space: normal; min-width: 300px;">
            <span class="text-body fw-medium leading-relaxed"><?= $r['judul']; ?></span>
          </td>
          <td class="text-center">
            <div class="user-progress">
              <h6 class="mb-0 fw-extrabold text-primary"><?= number_format($r['nilai'], 4); ?></h6>
            </div>
          </td>
          <td>
            <?php if($r['nilai'] >= 0.7): ?>
            <span class="badge bg-label-success d-inline-flex align-items-center">
              <i class="ti ti-circle-filled fs-tiny me-1"></i> Tinggi
            </span>
            <?php elseif($r['nilai'] >= 0.5): ?>
            <span class="badge bg-label-info d-inline-flex align-items-center">
              <i class="ti ti-circle-filled fs-tiny me-1"></i> Sedang
            </span>
            <?php else: ?>
            <span class="badge bg-label-secondary d-inline-flex align-items-center">
              <i class="ti ti-circle-filled fs-tiny me-1"></i> Rendah
            </span>
            <?php endif; ?>
          </td>
        </tr>
        <?php $no++; endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="alert alert-glass-primary mt-4 border-0 shadow-none d-flex align-items-center" role="alert"
  style="background: rgba(115, 103, 240, 0.08);">
  <span class="p-2 bg-primary rounded me-3">
    <i class="ti ti-info-circle text-white"></i>
  </span>
  <div class="d-flex flex-column">
    <h6 class="alert-heading mb-1 fw-bold text-primary">Informasi Metodologi GDSS</h6>
    <span class="text-muted small">Hasil ini adalah konsensus cerdas yang menggabungkan <strong>Probabilitas
        NBC</strong> (Historis) & <strong>Pembobotan AHP</strong> (Kepakaran Dosen) melalui algoritma
      <strong>TOPSIS</strong>.</span>
  </div>
</div>