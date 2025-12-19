<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="card shadow-sm border-0">
  <div class="card-header d-flex justify-content-between align-items-center border-bottom p-4">
    <h5 class="mb-0 fw-bold">Penilaian Kriteria Subjektif</h5>
    <span class="badge bg-label-primary rounded-pill px-3">Proses TOPSIS</span>
  </div>
  <div class="table-responsive text-nowrap">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th class="text-center">No</th>
          <th>Mahasiswa</th>
          <th>Judul Topik</th>
          <th class="text-center">Skor C3 (NBC)</th>
          <th class="text-center">Status</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; foreach($topik as $t): ?>
        <tr>
          <td class="text-center"><?= $no++; ?></td>
          <td><span class="fw-bold"><?= $t['mahasiswa']; ?></span></td>
          <td><span class="text-wrap d-block" style="max-width: 350px;"><?= $t['judul_topik']; ?></span></td>
          <td class="text-center">
            <span class="badge bg-label-info"><?= number_format($t['nilai_nbc_konversi'], 2); ?></span>
          </td>
          <td class="text-center">
            <?php if($t['sudah_dinilai']): ?>
            <span class="badge bg-label-success rounded-pill px-3">Sudah Dinilai</span>
            <?php elseif
            ($t['status_validasi'] == 'ditolak'): ?>
            <span class="badge bg-label-danger rounded-pill">Ditolak</span>
            <?php else: ?>
            <span class="badge bg-label-warning rounded-pill px-3">Belum Dinilai</span>
            <?php endif; ?>
          </td>
          <td class="text-center">
            <button type="button" class="btn btn-primary btn-sm btn-nilai shadow-sm" data-bs-toggle="modal"
              data-bs-target="#modalNilai" data-id="<?= $t['id_topik']; ?>" data-judul="<?= $t['judul_topik']; ?>"
              data-mhs="<?= $t['mahasiswa']; ?>">
              <i class="ti ti-edit-circle me-1"></i> Nilai
            </button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalNilai" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content border-0 shadow-lg" action="<?= base_url('topsis/simpan_penilaian'); ?>" method="POST">
      <div class="modal-header bg-primary p-4">
        <h5 class="modal-title text-white fw-bold">Form Penilaian Dosen</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4 text-start">
        <input type="hidden" name="id_topik" id="id_topik_input">
        <div class="bg-label-primary rounded p-3 mb-4">
          <small class="text-muted d-block fw-bold mb-1">MAHASISWA & JUDUL:</small>
          <h6 id="judul_display" class="mb-0 fw-bold lh-base"></h6>
        </div>

        <?php foreach($kriteria_subjektif as $ks): ?>
        <div class="mb-4">
          <label class="form-label fw-bold mb-2"><?= $ks['kode_kriteria']; ?> - <?= $ks['nama_kriteria']; ?></label>
          <div class="btn-group w-100 shadow-none" role="group">
            <?php for($i=1; $i<=5; $i++): ?>
            <input type="radio" class="btn-check" name="nilai[<?= $ks['id_kriteria']; ?>]"
              id="k<?= $ks['id_kriteria']; ?>_<?= $i; ?>" value="<?= $i; ?>" required>
            <label class="btn btn-outline-primary py-2" for="k<?= $ks['id_kriteria']; ?>_<?= $i; ?>"><?= $i; ?></label>
            <?php endfor; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="modal-footer border-top p-4">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary px-4 shadow">Simpan Penilaian</button>
      </div>
    </form>
  </div>
</div>

<script>
$(document).ready(function() {
  <?php if($this->session->flashdata('msg')): ?>
  Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '<?= $this->session->flashdata("msg"); ?>',
    showConfirmButton: false,
    timer: 2000
  });
  <?php endif; ?>

  $(document).on('click', '.btn-nilai', function() {
    const id = $(this).data('id');
    const judul = $(this).data('judul');
    const mhs = $(this).data('mhs');
    $('#id_topik_input').val(id);
    $('#judul_display').html('<span class="text-primary">' + mhs + '</span><br>' + judul);
    $('input[type="radio"]').prop('checked', false);
  });
});
</script>