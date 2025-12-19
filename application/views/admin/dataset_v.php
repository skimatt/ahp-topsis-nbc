<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="card shadow-sm border-0">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3 py-3">
    <div class="card-title mb-0">
      <h5 class="mb-1 fw-bold">Dataset Historis</h5>
      <small class="text-muted">Training Data Naive Bayes Classifier (NBC)</small>
    </div>
    <button type="button" class="btn btn-primary d-flex align-items-center shadow-none" id="btnTambahDataset">
      <i class="ti ti-plus me-1 ti-xs"></i> Tambah Data Latih
    </button>
  </div>

  <div class="table-responsive">
    <table class="table table-hover border-top">
      <thead class="table-light">
        <tr>
          <th class="fw-bold text-uppercase py-3" style="font-size: 0.75rem;">No</th>
          <th class="fw-bold text-uppercase py-3" style="font-size: 0.75rem;">Judul Skripsi</th>
          <th class="fw-bold text-uppercase py-3" style="font-size: 0.75rem;">Kategori</th>
          <th class="fw-bold text-uppercase py-3" style="font-size: 0.75rem;">Status Kelulusan</th>
          <th class="fw-bold text-uppercase py-3 text-center" style="font-size: 0.75rem;">Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        <?php $no=1; foreach($dataset as $d): ?>
        <tr>
          <td><span class="text-muted"><?= $no++; ?></span></td>
          <td style="max-width: 400px;">
            <div class="d-flex align-items-center">
              <div class="avatar avatar-sm me-3">
                <span class="avatar-initial rounded-circle bg-label-primary">
                  <i class="ti ti-book-2 ti-xs"></i>
                </span>
              </div>
              <div class="d-flex flex-column">
                <span class="fw-medium text-heading text-truncate" title="<?= $d['judul_skripsi']; ?>">
                  <?= (strlen($d['judul_skripsi']) > 60) ? substr($d['judul_skripsi'], 0, 60) . '...' : $d['judul_skripsi']; ?>
                </span>
              </div>
            </div>
          </td>
          <td>
            <span class="badge rounded-pill bg-label-info"><?= $d['kategori_topik']; ?></span>
          </td>
          <td>
            <?php if($d['status_kelulusan'] == 'tepat_waktu'): ?>
            <span class="badge bg-label-success d-inline-flex align-items-center">
              <i class="ti ti-circle-check-filled ti-xs me-1"></i> TEPAT WAKTU
            </span>
            <?php else: ?>
            <span class="badge bg-label-danger d-inline-flex align-items-center">
              <i class="ti ti-circle-x-filled ti-xs me-1"></i> TERLAMBAT
            </span>
            <?php endif; ?>
          </td>
          <td class="text-center">
            <div class="d-flex align-items-center justify-content-center">
              <button type="button" class="btn btn-icon btn-label-primary waves-effect me-2 btn-edit-dataset"
                data-id="<?= $d['id_data'] ?>" data-judul="<?= $d['judul_skripsi'] ?>"
                data-abstrak="<?= $d['abstrak'] ?>" data-kategori="<?= $d['kategori_topik'] ?>"
                data-status="<?= $d['status_kelulusan'] ?>">
                <i class="ti ti-edit"></i>
              </button>
              <button type="button" class="btn btn-icon btn-label-danger waves-effect btn-hapus-dataset"
                data-id="<?= $d['id_data'] ?>" data-nama="<?= substr($d['judul_skripsi'], 0, 30); ?>...">
                <i class="ti ti-trash"></i>
              </button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="datasetModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form class="modal-content border-0 shadow-lg" action="<?= base_url('dataset/simpan'); ?>" method="POST">
      <div class="modal-header border-bottom py-3">
        <h5 class="modal-title fw-bold" id="modalTitle">Form Data Latih</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body py-4">
        <input type="hidden" name="id_data" id="id_dataset_input">

        <div class="mb-4">
          <label class="form-label fw-bold">Judul Skripsi Historis</label>
          <div class="input-group input-group-merge">
            <span class="input-group-text"><i class="ti ti-notebook"></i></span>
            <input type="text" name="judul_skripsi" id="judul_input" class="form-control"
              placeholder="Masukkan judul skripsi terdahulu" required />
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label fw-bold">Abstrak <span class="text-muted fw-normal">(Optional)</span></label>
          <textarea name="abstrak" id="abstrak_input" class="form-control" rows="4"
            placeholder="Tempel abstrak di sini untuk meningkatkan akurasi Naive Bayes..."></textarea>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Kategori Topik</label>
            <select name="kategori_topik" id="kategori_input" class="form-select select2">
              <option value="AI">Artificial Intelligence</option>
              <option value="SPK">Sistem Pendukung Keputusan</option>
              <option value="Web">Web Development</option>
              <option value="Mobile">Mobile Programming</option>
              <option value="Jaringan">Jaringan Komputer</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Label Status <span class="text-primary">(Target Class)</span></label>
            <select name="status_kelulusan" id="status_input" class="form-select">
              <option value="tepat_waktu">Tepat Waktu (Lancar)</option>
              <option value="terlambat">Terlambat (Bermasalah)</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer border-top bg-light-secondary py-3">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary px-4 shadow-none">
          <i class="ti ti-device-floppy me-1"></i> Simpan Dataset
        </button>
      </div>
    </form>
  </div>
</div>

<script>
$(document).ready(function() {
  // Notifikasi Flashdata (Vuexy Style)
  <?php if($this->session->flashdata('msg')): ?>
  Swal.fire({
    icon: 'success',
    title: 'Good Job!',
    text: '<?= $this->session->flashdata('msg'); ?>',
    showConfirmButton: false,
    timer: 2000,
    customClass: {
      confirmButton: 'btn btn-primary'
    },
    buttonsStyling: false
  });
  <?php endif; ?>

  // Tambah Data
  $('#btnTambahDataset').on('click', function() {
    $('#modalTitle').html('<i class="ti ti-plus me-1 text-primary"></i> Tambah Dataset Baru');
    $('#id_dataset_input').val('');
    $('#judul_input').val('');
    $('#abstrak_input').val('');
    $('#datasetModal').modal('show');
  });

  // Edit Data
  $(document).on('click', '.btn-edit-dataset', function() {
    $('#modalTitle').html('<i class="ti ti-edit me-1 text-primary"></i> Edit Dataset Historis');
    $('#id_dataset_input').val($(this).data('id'));
    $('#judul_input').val($(this).data('judul'));
    $('#abstrak_input').val($(this).data('abstrak'));
    $('#kategori_input').val($(this).data('kategori'));
    $('#status_input').val($(this).data('status'));
    $('#datasetModal').modal('show');
  });

  // Hapus Data (SweetAlert2 Custom Styling)
  $(document).on('click', '.btn-hapus-dataset', function() {
    const id = $(this).data('id');
    const nama = $(this).data('nama');

    Swal.fire({
      title: 'Hapus Data?',
      html: `Apakah Anda yakin ingin menghapus data <br><strong>"${nama}"</strong>?`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal',
      customClass: {
        confirmButton: 'btn btn-danger me-3 waves-effect waves-light',
        cancelButton: 'btn btn-label-secondary waves-effect'
      },
      buttonsStyling: false
    }).then(function(result) {
      if (result.isConfirmed) {
        window.location.href = "<?= base_url('dataset/hapus/'); ?>" + id;
      }
    });
  });
});
</script>