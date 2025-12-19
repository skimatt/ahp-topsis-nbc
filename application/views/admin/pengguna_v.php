<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Manajemen Pengguna (Admin, Dosen, Mahasiswa)</h5>
    <button type="button" class="btn btn-primary" id="btnTambahUser">
      <i class="ti ti-plus me-1"></i> Tambah Pengguna
    </button>
  </div>

  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Lengkap</th>
          <th>Username</th>
          <th>Role</th>
          <th>NIDN / NIM</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        <?php $no=1; foreach($users as $u): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><strong><?= $u['nama_lengkap']; ?></strong></td>
          <td><?= $u['username']; ?></td>
          <td>
            <?php 
                            $badge = 'bg-label-primary';
                            if($u['role'] == 'admin') $badge = 'bg-label-danger';
                            if($u['role'] == 'mahasiswa') $badge = 'bg-label-success';
                        ?>
            <span class="badge <?= $badge; ?>"><?= strtoupper($u['role']); ?></span>
          </td>
          <td><?= $u['nidn_nim'] ? $u['nidn_nim'] : '-'; ?></td>
          <td>
            <button type="button" class="btn btn-sm btn-icon btn-text-primary rounded-pill btn-edit-user"
              data-id="<?= $u['id_user'] ?>" data-nama="<?= $u['nama_lengkap'] ?>" data-user="<?= $u['username'] ?>"
              data-role="<?= $u['role'] ?>" data-idno="<?= $u['nidn_nim'] ?>">
              <i class="ti ti-edit"></i>
            </button>
            <button type="button" class="btn btn-sm btn-icon btn-text-danger rounded-pill btn-hapus-user"
              data-id="<?= $u['id_user'] ?>" data-nama="<?= $u['nama_lengkap'] ?>">
              <i class="ti ti-trash"></i>
            </button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" action="<?= base_url('pengguna/simpan'); ?>" method="POST">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Form Pengguna</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_user" id="id_user_input">
        <div class="mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="nama_lengkap" id="nama_lengkap_input" class="form-control" required />
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" id="username_input" class="form-control" required />
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" id="password_input" class="form-control" />
            <small class="text-muted" id="passHelp">Kosongkan jika tidak diubah</small>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Role</label>
            <select name="role" id="role_input" class="form-select">
              <option value="admin">Administrator</option>
              <option value="dosen">Dosen Penilai</option>
              <option value="mahasiswa">Mahasiswa</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">NIDN / NIM</label>
            <input type="text" name="nidn_nim" id="nidn_nim_input" class="form-control" />
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Data</button>
      </div>
    </form>
  </div>
</div>

<script>
// Memastikan script jalan SETELAH dokumen siap
$(document).ready(function() {

  // 1. Handle Flashdata Notifikasi
  <?php if($this->session->flashdata('msg')): ?>
  Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '<?= $this->session->flashdata('msg'); ?>',
    timer: 2000,
    showConfirmButton: false
  });
  <?php endif; ?>

  // 2. Klik Tombol Tambah
  $('#btnTambahUser').on('click', function() {
    $('#modalTitle').text('Tambah Pengguna Baru');
    $('#id_user_input').val('');
    $('#nama_lengkap_input').val('');
    $('#username_input').val('');
    $('#nidn_nim_input').val('');
    $('#password_input').attr('required', true);
    $('#passHelp').hide();
    $('#userModal').modal('show');
  });

  // 3. Klik Tombol Edit (Gunakan delegation agar selalu terbaca)
  $(document).on('click', '.btn-edit-user', function() {
    const id = $(this).data('id');
    const nama = $(this).data('nama');
    const user = $(this).data('user');
    const role = $(this).data('role');
    const idno = $(this).data('idno');

    $('#modalTitle').text('Edit Pengguna');
    $('#id_user_input').val(id);
    $('#nama_lengkap_input').val(nama);
    $('#username_input').val(user);
    $('#role_input').val(role);
    $('#nidn_nim_input').val(idno);
    $('#password_input').attr('required', false);
    $('#passHelp').show();

    $('#userModal').modal('show');
  });

  // 4. Klik Tombol Hapus (SweetAlert2)
  $(document).on('click', '.btn-hapus-user', function() {
    const id = $(this).data('id');
    const nama = $(this).data('nama');

    Swal.fire({
      title: 'Hapus Data?',
      text: "User '" + nama + "' akan dihapus selamanya!",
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
        window.location.href = "<?= base_url('pengguna/hapus/'); ?>" + id;
      }
    });
  });

});
</script>