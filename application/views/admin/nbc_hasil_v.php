<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="mb-0">Evaluasi Model Naive Bayes</h5>
      <small class="text-muted">Daftar probabilitas kata kunci terhadap kelas kelulusan</small>
    </div>
    <span class="badge bg-label-primary p-2">Total Fitur: <?= count($model_nbc); ?> Kata</span>
  </div>
  <div class="table-responsive text-nowrap">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Kata Kunci (Feature)</th>
          <th>P (Kata | Tepat Waktu)</th>
          <th>P (Kata | Terlambat)</th>
          <th>Bobot Pengaruh</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($model_nbc as $m): ?>
        <tr>
          <td><span class="fw-bold"><?= $m['kata']; ?></span></td>
          <td><?= number_format($m['prob_lancar'], 4); ?></td>
          <td><?= number_format($m['prob_terlambat'], 4); ?></td>
          <td>
            <?php if($m['prob_lancar'] > $m['prob_terlambat']): ?>
            <i class="ti ti-trending-up text-success"></i> <small>Positif</small>
            <?php else: ?>
            <i class="ti ti-trending-down text-danger"></i> <small>Negatif</small>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>