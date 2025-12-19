<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Daftar Kriteria Penilaian</h5>
    <button type="button" class="btn btn-primary" id="btnTambahKriteria">
      <i class="ti ti-plus me-1"></i> Tambah Kriteria
    </button>
  </div>

  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>No</th>
          <th>Kode</th>
          <th>Nama Kriteria</th>
          <th>Atribut</th>
          <th>Sumber Nilai</th>
          <th>Bobot Global (AHP)</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        <?php $no=1; foreach($kriteria as $k): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><span class="badge bg-label-secondary"><?= $k['kode_kriteria']; ?></span></td>
          <td><strong><?= $k['nama_kriteria']; ?></strong></td>
          <td><?= ucfirst($k['atribut']); ?></td>
          <td>
            <span class="badge bg-<?= $k['sumber_nilai'] == 'otomatis_nbc' ? 'info' : 'warning'; ?>">
              <?= str_replace('_', ' ', strtoupper($k['sumber_nilai'])); ?>
            </span>
          </td>
          <td><?= number_format($k['bobot_global'], 3); ?></td>
          <td>
            <button type="button" class="btn btn-sm btn-icon btn-text-primary rounded-pill btn-edit-kriteria"
              data-id="<?= $k['id_kriteria'] ?>" data-kode="<?= $k['kode_kriteria'] ?>"
              data-nama="<?= $k['nama_kriteria'] ?>" data-atribut="<?= $k['atribut'] ?>"
              data-sumber="<?= $k['sumber_nilai'] ?>">
              <i class="ti ti-edit"></i>
            </button>
            <button type="button" class="btn btn-sm btn-icon btn-text-danger rounded-pill btn-hapus-kriteria"
              data-id="<?= $k['id_kriteria'] ?>" data-nama="<?= $k['nama_kriteria'] ?>">
              <i class="ti ti-trash"></i>
            </button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="kriteriaModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" action="<?= base_url('kriteria/simpan'); ?>" method="POST">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Form Kriteria</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_kriteria" id="id_kriteria_input">
        <div class="row g-2">
          <div class="col mb-3">
            <label class="form-label">Kode Kriteria</label>
            <input type="text" name="kode_kriteria" id="kode_input" class="form-control" placeholder="C1" required />
          </div>
          <div class="col mb-3">
            <label class="form-label">Nama Kriteria</label>
            <input type="text" name="nama_kriteria" id="nama_input" class="form-control" placeholder="Contoh: Relevansi"
              required />
          </div>
        </div>
        <div class="row g-2">
          <div class="col mb-3">
            <label class="form-label">Atribut</label>
            <select name="atribut" id="atribut_input" class="form-select">
              <option value="benefit">Benefit (Makin Besar Makin Baik)</option>
              <option value="cost">Cost (Makin Kecil Makin Baik)</option>
            </select>
          </div>
          <div class="col mb-3">
            <label class="form-label">Sumber Nilai</label>
            <select name="sumber_nilai" id="sumber_input" class="form-select">
              <option value="input_dosen">Input Manual Dosen</option>
              <option value="otomatis_nbc">Otomatis Perhitungan NBC</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Kriteria</button>
      </div>
    </form>
  </div>
</div>

<script>
$(document).ready(function() {
  // Flashdata Notifikasi SweetAlert2
  <?php if($this->session->flashdata('msg')): ?>
  Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '<?= $this->session->flashdata('msg'); ?>',
    timer: 2000,
    showConfirmButton: false
  });
  <?php endif; ?>

  // Klik Tombol Tambah
  $('#btnTambahKriteria').on('click', function() {
    $('#modalTitle').text('Tambah Kriteria Baru');
    $('#id_kriteria_input').val('');
    $('#kode_input').val('');
    $('#nama_input').val('');
    $('#kriteriaModal').modal('show');
  });

  // Klik Tombol Edit
  $(document).on('click', '.btn-edit-kriteria', function() {
    $('#modalTitle').text('Edit Kriteria');
    $('#id_kriteria_input').val($(this).data('id'));
    $('#kode_input').val($(this).data('kode'));
    $('#nama_input').val($(this).data('nama'));
    $('#atribut_input').val($(this).data('atribut'));
    $('#sumber_input').val($(this).data('sumber'));
    $('#kriteriaModal').modal('show');
  });

  // Klik Tombol Hapus (SweetAlert2)
  $(document).on('click', '.btn-hapus-kriteria', function() {
    const id = $(this).data('id');
    const nama = $(this).data('nama');

    Swal.fire({
      title: 'Hapus Kriteria?',
      text: "Kriteria '" + nama + "' akan dihapus. Ini akan mempengaruhi perhitungan TOPSIS & AHP!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal',
      customClass: {
        confirmButton: 'btn btn-danger me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function(result) {
      if (result.isConfirmed) {
        window.location.href = "<?= base_url('kriteria/hapus/'); ?>" + id;
      }
    });
  });
});
</script>