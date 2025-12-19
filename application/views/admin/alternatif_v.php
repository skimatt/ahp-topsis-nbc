<div class="container-fluid p-0">
  <!-- Section 1: Hero / Welcome Card -->
  <!-- Menggunakan row g-4 agar jarak antar elemen konsisten -->


  <!-- Section 4: Data Table Alternatif -->
  <!-- Menambahkan tabel dengan style Vuexy -->
  <div class="row">
    <div class="col-12">
      <div class="card shadow-sm border-0">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center">
          <div>
            <h5 class="card-title mb-0 fw-bold">Daftar Alternatif (Topik Skripsi)</h5>
            <small class="text-muted">Data pengajuan terbaru mahasiswa</small>
          </div>
          <!-- Dummy Search untuk tampilan -->
          <div class="d-none d-sm-block">
            <div class="input-group input-group-merge input-group-sm">
              <span class="input-group-text"><i class="ti ti-search"></i></span>
              <input type="text" class="form-control" placeholder="Cari..." disabled>
            </div>
          </div>
        </div>
        <div class="table-responsive text-nowrap">
          <table class="table table-hover">
            <thead class="table-light">
              <tr>
                <th class="fw-bold text-muted text-uppercase small py-3 ps-4">No</th>
                <th class="fw-bold text-muted text-uppercase small py-3">Mahasiswa</th>
                <th class="fw-bold text-muted text-uppercase small py-3" style="width: 35%;">Judul (Alternatif)</th>
                <th class="fw-bold text-muted text-uppercase small py-3 text-center">Skor NBC (C3)</th>
                <th class="fw-bold text-muted text-uppercase small py-3 text-center">Status</th>
                <th class="fw-bold text-muted text-uppercase small py-3 text-center">Aksi</th>
              </tr>
            </thead>
            <tbody class="table-border-bottom-0">
              <?php if (empty($alternatif)) : ?>
              <tr>
                <td colspan="6" class="text-center py-5">
                  <div class="d-flex flex-column align-items-center">
                    <div class="bg-label-secondary p-3 rounded-circle mb-2">
                      <i class="ti ti-folder-off fs-2"></i>
                    </div>
                    <p class="mb-0 text-muted">Belum ada data pengajuan topik.</p>
                  </div>
                </td>
              </tr>
              <?php else : ?>
              <?php $no=1; foreach($alternatif as $a): 
                    // Membuat inisial dan warna background acak berdasarkan huruf depan
                    $initial = substr($a['mahasiswa'], 0, 1);
                    $colors = ['primary', 'success', 'warning', 'info', 'danger', 'secondary'];
                    // Menggunakan ord() agar warna konsisten untuk nama yang sama
                    $colorIndex = ord(strtoupper($initial)) % 6; 
                    $bgClass = 'bg-label-' . $colors[$colorIndex];
                ?>
              <tr>
                <td class="ps-4"><span class="text-muted"><?= $no++; ?></span></td>

                <!-- Kolom Mahasiswa dengan Avatar -->
                <td>
                  <div class="d-flex justify-content-start align-items-center">
                    <div class="avatar-wrapper">
                      <div class="avatar avatar-sm me-2">
                        <span class="avatar-initial rounded-circle <?= $bgClass ?> fw-bold">
                          <?= $initial ?>
                        </span>
                      </div>
                    </div>
                    <div class="d-flex flex-column">
                      <span class="text-heading fw-semibold"><?= $a['mahasiswa']; ?></span>
                      <small class="text-muted">ID: #<?= substr(md5($a['mahasiswa']), 0, 6) ?></small>
                    </div>
                  </div>
                </td>

                <!-- Kolom Judul dengan Truncate -->
                <td>
                  <div class="d-flex align-items-center">
                    <i class="ti ti-file-description me-2 text-muted"></i>
                    <span class="fw-medium text-wrap" style="max-width: 300px; line-height: 1.4;">
                      <?= $a['judul_topik']; ?>
                    </span>
                  </div>
                </td>

                <!-- Kolom Skor NBC -->
                <td class="text-center">
                  <span class="badge bg-label-info fw-bold fs-tiny">
                    <?= $a['nilai_nbc_konversi']; ?>
                  </span>
                </td>

                <!-- Kolom Status -->
                <td class="text-center">
                  <?php 
                        $statusClass = $a['status_validasi'] == 'pending' ? 'bg-label-warning' : 'bg-label-success';
                        $statusIcon = $a['status_validasi'] == 'pending' ? 'ti-clock' : 'ti-circle-check';
                    ?>
                  <span class="badge <?= $statusClass ?> d-inline-flex align-items-center gap-1">
                    <i class="ti <?= $statusIcon ?> ti-xs"></i>
                    <?= strtoupper($a['status_validasi']); ?>
                  </span>
                </td>

                <!-- Kolom Aksi -->
                <td class="text-center">
                  <button onclick="confirmDelete('<?= $a['id_topik'] ?>')" class="btn btn-icon btn-label-danger btn-sm"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus Data">
                    <i class="ti ti-trash"></i>
                  </button>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <!-- Footer Tabel (Pagination Dummy) -->
        <div class="card-footer d-flex align-items-center justify-content-between border-top">
          <small class="text-muted">Menampilkan <?= count($alternatif) ?> data terbaru</small>
          <ul class="pagination pagination-sm mb-0">
            <li class="page-item disabled"><a class="page-link" href="javascript:void(0);"><i
                  class="ti ti-chevron-left"></i></a></li>
            <li class="page-item active"><a class="page-link" href="javascript:void(0);">1</a></li>
            <li class="page-item disabled"><a class="page-link" href="javascript:void(0);"><i
                  class="ti ti-chevron-right"></i></a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Menambahkan tooltip (pastikan bootstrap JS dimuat di layout utama)
document.addEventListener("DOMContentLoaded", function() {
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });
});

function confirmDelete(id) {
  Swal.fire({
    title: 'Hapus Alternatif?',
    text: "Data pengajuan mahasiswa ini akan dihapus permanen! Skor NBC yang terkait juga akan hilang.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, Hapus',
    customClass: {
      confirmButton: 'btn btn-danger me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = "<?= base_url('alternatif/hapus/'); ?>" + id;
    }
  });
}
</script>