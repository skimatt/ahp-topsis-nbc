<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Riwayat Pengajuan & Status Analisis NBC</h5>
  </div>
  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>No</th>
          <th>Judul Topik</th>
          <th>Tanggal</th>
          <th>Probabilitas NBC (Objektif)</th>
          <th>Skor C3</th>
          <th>Status Validasi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        <?php $no=1; foreach($riwayat as $r): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td>
            <span class="fw-medium"><?= $r['judul_topik']; ?></span>
          </td>
          <td><?= date('d/m/Y', strtotime($r['tanggal_pengajuan'])); ?></td>
          <td>
            <div class="d-flex align-items-center">
              <span class="me-2"><?= round($r['nilai_nbc_raw'] * 100); ?>%</span>
              <div class="progress w-100" style="height: 8px;">
                <div class="progress-bar bg-primary" role="progressbar"
                  style="width: <?= $r['nilai_nbc_raw'] * 100; ?>%" aria-valuenow="<?= $r['nilai_nbc_raw'] * 100; ?>"
                  aria-valuemin="0" aria-valuemax="100">
                </div>
              </div>
            </div>
          </td>
          <td>
            <span class="badge bg-label-info">Skor: <?= $r['nilai_nbc_konversi']; ?></span>
          </td>
          <td>
            <?php 
                            $status_label = 'bg-label-warning';
                            if($r['status_validasi'] == 'diterima') $status_label = 'bg-label-success';
                            if($r['status_validasi'] == 'ditolak') $status_label = 'bg-label-danger';
                        ?>
            <span class="badge <?= $status_label; ?>">
              <?= strtoupper($r['status_validasi']); ?>
            </span>
          </td>
        </tr>
        <?php endforeach; if(empty($riwayat)): ?>
        <tr>
          <td colspan="6" class="text-center">Belum ada data pengajuan.</td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="mt-4">
  <div class="card">
    <div class="card-body">
      <h6><i class="ti ti-info-circle me-2"></i> Informasi Penilaian</h6>
      <p class="mb-0 small text-muted">
        * <strong>Probabilitas NBC:</strong> Dihitung otomatis oleh sistem berdasarkan dataset historis skripsi
        alumni[cite: 63, 132].<br>
        * <strong>Skor C3:</strong> Hasil konversi probabilitas ke skala 1-5 untuk kebutuhan perhitungan TOPSIS[cite:
        68, 103].<br>
        * <strong>Status Validasi:</strong> Ditentukan oleh Dosen setelah melalui proses penilaian kriteria subjektif
        (Relevansi & Ketersediaan Data)[cite: 107, 114].
      </p>
    </div>
  </div>
</div>