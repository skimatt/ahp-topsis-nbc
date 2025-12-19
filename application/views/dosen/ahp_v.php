<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid p-0">
  <div class="row mb-4">
    <div class="col-12">
      <h4 class="fw-bold"><i class="ti ti-arrows-maximize me-2 text-primary"></i>Pembobotan Kriteria (AHP)</h4>
      <p class="text-muted small">Tentukan tingkat kepentingan antar kriteria menggunakan skala Saaty (1-9) untuk
        menghasilkan bobot global (W).</p>
    </div>
  </div>

  <div class="row">
    <div class="col-12 mb-3">
      <div class="card bg-label-primary border-0 shadow-none">
        <div class="card-body py-3 d-flex flex-wrap gap-4 justify-content-center">
          <?php foreach($kriteria as $k): ?>
          <div class="d-flex align-items-center">
            <span class="badge bg-primary me-2"><?= $k['kode_kriteria']; ?></span>
            <span class="small fw-bold"><?= $k['nama_kriteria']; ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card shadow-sm border-0">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Matriks Perbandingan Berpasangan</h5>
          <span class="badge bg-label-info">Segitiga Atas Aktif</span>
        </div>
        <div class="card-body pt-4">
          <form action="<?= base_url('ahp/simpan_ahp'); ?>" method="POST" id="formAhp">
            <div class="table-responsive">
              <table class="table table-bordered table-hover text-center align-middle">
                <thead>
                  <tr class="table-light">
                    <th style="width: 150px;">Kriteria</th>
                    <?php foreach($kriteria as $k): ?>
                    <th class="fw-bold"><?= $k['kode_kriteria']; ?></th>
                    <?php endforeach; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach($kriteria as $i => $k_baris): ?>
                  <tr>
                    <td class="table-light fw-bold text-primary"><?= $k_baris['kode_kriteria']; ?></td>
                    <?php foreach($kriteria as $j => $k_kolom): ?>
                    <td style="min-width: 180px;">
                      <?php if($i == $j): ?>
                      <div class="bg-light rounded py-2 fw-bold text-muted">1.000</div>
                      <input type="hidden" name="nilai[<?= $k_baris['id_kriteria'].'-'.$k_kolom['id_kriteria']; ?>]"
                        value="1">

                      <?php elseif($i < $j): ?>
                      <select name="nilai[<?= $k_baris['id_kriteria'].'-'.$k_kolom['id_kriteria']; ?>]"
                        class="form-select select-ahp border-primary"
                        data-pair="<?= $k_kolom['id_kriteria'].'-'.$k_baris['id_kriteria']; ?>">
                        <option value="1">1 (Sama Penting)</option>
                        <option value="3">3 (Sedikit Lebih Penting)</option>
                        <option value="5">5 (Lebih Penting)</option>
                        <option value="7">7 (Sangat Penting)</option>
                        <option value="9">9 (Mutlak Penting)</option>
                        <option value="0.333">1/3 (Kebalikan)</option>
                        <option value="0.2">1/5 (Kebalikan)</option>
                        <option value="0.143">1/7 (Kebalikan)</option>
                        <option value="0.111">1/9 (Kebalikan)</option>
                      </select>

                      <?php else: ?>
                      <input type="text" id="inv-<?= $k_baris['id_kriteria'].'-'.$k_kolom['id_kriteria']; ?>"
                        class="form-control text-center bg-light border-0" value="1.000" readonly>
                      <?php endif; ?>
                    </td>
                    <?php endforeach; ?>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <div class="mt-4 text-end">
              <button type="submit" class="btn btn-primary btn-lg shadow">
                <i class="ti ti-device-floppy me-2"></i> Hitung & Simpan Bobot
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-12 mt-4">
      <div class="card border-0 shadow-none bg-label-secondary">
        <div class="card-body">
          <h6 class="fw-bold"><i class="ti ti-info-circle me-2"></i>Aturan Pengisian Skala Saaty:</h6>
          <div class="row small">
            <div class="col-md-4">
              <strong>1:</strong> Sama pentingnya<br>
              <strong>3:</strong> Sedikit lebih penting
            </div>
            <div class="col-md-4">
              <strong>5:</strong> Lebih penting<br>
              <strong>7:</strong> Sangat penting
            </div>
            <div class="col-md-4">
              <strong>9:</strong> Mutlak lebih penting<br>
              <strong>1/x:</strong> Kebalikan dari nilai di atas
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

[Image of the Saaty scale for AHP pairwise comparison]

<script>
$(document).ready(function() {
  // Alert sukses dari controller
  <?php if($this->session->flashdata('msg')): ?>
  Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '<?= $this->session->flashdata('msg'); ?>',
    showConfirmButton: false,
    timer: 2000
  });
  <?php endif; ?>

  // Logika Otomatis Kebalikan (Inverse)
  $('.select-ahp').on('change', function() {
    const val = parseFloat($(this).val());
    const pairId = $(this).data('pair'); // misal: id_kriteria_kolom-id_kriteria_baris

    // Hitung kebalikan (1/nilai)
    const invVal = (1 / val).toFixed(3);

    // Tampilkan di input yang sesuai di segitiga bawah
    $('#inv-' + pairId).val(invVal);

    // Efek animasi highlight agar user sadar ada yang berubah
    $('#inv-' + pairId).addClass('bg-label-info').delay(500).queue(function(next) {
      $(this).removeClass('bg-label-info');
      next();
    });
  });
});
</script>