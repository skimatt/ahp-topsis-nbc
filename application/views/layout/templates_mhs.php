<!doctype html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
  data-theme="theme-default" data-assets-path="<?= base_url('assets/') ?>"
  data-template="vertical-menu-template-starter" data-style="light">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>Mahasiswa - SPK Penentuan Topik Skripsi</title>

  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon/favicon.ico') ?>" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
    rel="stylesheet" />

  <link rel="stylesheet" href="<?= base_url('assets/vendor/fonts/tabler-icons.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/css/rtl/core.css') ?>"
    class="template-customizer-core-css" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/css/rtl/theme-default.css') ?>"
    class="template-customizer-theme-css" />
  <link rel="stylesheet" href="<?= base_url('assets/css/demo.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/libs/node-waves/node-waves.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') ?>" />

  <script src="<?= base_url('assets/vendor/js/helpers.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/js/template-customizer.js') ?>"></script>
  <script src="<?= base_url('assets/js/config.js') ?>"></script>

  <style>
  /* Tambahan agar lebih lega */
  .menu-vertical .menu-item {
    margin: 0.15rem 0;
  }

  .layout-navbar {
    backdrop-filter: blur(8px);
    background: rgba(255, 255, 255, 0.8) !important;
  }
  </style>
</head>

<body>
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

      <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme shadow-lg">
        <div class="app-brand demo py-3">
          <a href="<?= base_url('dashboard') ?>" class="app-brand-link">
            <span class="app-brand-logo demo">
              <svg width="32" height="22" viewBox="0 0 32 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M0.00172773 0V6.85398C0.00172773 6.85398 -0.133178 9.01207 1.98092 10.8388L13.6912 21.9964L19.7809 21.9181L18.8042 9.88248L16.4951 7.17289L9.23799 0H0.00172773Z"
                  fill="#7367F0" />
                <path opacity="0.1"
                  d="M0.00172773 0H9.23799L16.4951 7.17289L18.8042 9.88248L19.7809 21.9181L13.6912 21.9964L1.98092 10.8388C-0.133178 9.01207 0.00172773 6.85398 0.00172773 6.85398V0Z"
                  fill="#161616" />
                <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M7.77295 16.3566L23.6563 0H32V6.88383C32 6.88383 31.8262 9.17836 30.6591 10.4057L19.7824 22H13.6938L7.77295 16.3566Z"
                  fill="#7367F0" />
              </svg>
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-2">SPK SKRIPSI</span>
          </a>
          <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="ti menu-toggle-icon d-none d-xl-block align-middle"></i>
            <i class="ti ti-x d-block d-xl-none ti-md align-middle"></i>
          </a>
        </div>

        <div class="menu-inner-shadow"></div>

        <ul class="menu-inner py-3">
          <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Utama</span>
          </li>

          <li class="menu-item active">
            <a href="<?= base_url('dashboard') ?>" class="menu-link">
              <i class="menu-icon tf-icons ti ti-smart-home"></i>
              <div data-i18n="Dashboard">Dashboard</div>
            </a>
          </li>

          <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Alur Akademik</span>
          </li>

          <li class="menu-item">
            <a href="<?= base_url('topik/ajukan') ?>" class="menu-link">
              <i class="menu-icon tf-icons ti ti-file-plus"></i>
              <div data-i18n="Ajukan">Ajukan Topik</div>
              <span class="badge rounded-pill bg-label-primary ms-auto">New</span>
            </a>
          </li>

          <li class="menu-item">
            <a href="<?= base_url('topik/status') ?>" class="menu-link">
              <i class="menu-icon tf-icons ti ti-analyze"></i>
              <div data-i18n="Status">Analisis NBC</div>
            </a>
          </li>

          <li class="menu-item">
            <a href="<?= base_url('hasil/rekomendasi') ?>" class="menu-link">
              <i class="menu-icon tf-icons ti ti-award"></i>
              <div data-i18n="Hasil">Hasil Rekomendasi</div>
              <div class="badge bg-label-success rounded-pill ms-auto px-2">TOPSIS</div>
            </a>
          </li>

          <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Skripsi</span>
          </li>
          <!-- <li class="menu-item">
            <a href="#" class="menu-link text-danger">
              <i class="menu-icon tf-icons ti ti-help-circle"></i>
              <div data-i18n="Panduan">Panduan Sistem</div>
            </a> -->
          </li>
        </ul>
      </aside>

      <div class="layout-page">
        <nav
          class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
          id="layout-navbar">
          <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
              <i class="ti ti-menu-2 ti-md"></i>
            </a>
          </div>

          <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
            <div class="navbar-nav align-items-center">
              <span class="text-muted d-none d-md-inline-block">Halo, Selamat Datang di Portal Skripsi 👋</span>
            </div>

            <ul class="navbar-nav flex-row align-items-center ms-auto">
              <li class="nav-item dropdown-style-switcher dropdown me-2 me-xl-0">
                <a class="nav-link btn btn-text-secondary btn-icon rounded-pill dropdown-toggle hide-arrow"
                  href="javascript:void(0);" data-bs-toggle="dropdown">
                  <i class="ti ti-md"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-styles">
                  <li><a class="dropdown-item" href="javascript:void(0);" data-theme="light"><span><i
                          class="ti ti-sun me-3"></i>Light</span></a></li>
                  <li><a class="dropdown-item" href="javascript:void(0);" data-theme="dark"><span><i
                          class="ti ti-moon-stars me-3"></i>Dark</span></a></li>
                  <li><a class="dropdown-item" href="javascript:void(0);" data-theme="system"><span><i
                          class="ti ti-device-desktop-analytics me-3"></i>System</span></a></li>
                </ul>
              </li>

              <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                  <div class="avatar avatar-online border-2 border-primary rounded-circle p-1">
                    <img src="<?= base_url('assets/img/avatars/5.png') ?>" alt class="rounded-circle shadow-sm" />
                  </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                  <li>
                    <a class="dropdown-item mt-0 py-3" href="javascript:void(0);">
                      <div class="d-flex align-items-center">
                        <div class="avatar avatar-online me-2">
                          <img src="<?= base_url('assets/img/avatars/5.png') ?>" alt class="rounded-circle" />
                        </div>
                        <div class="flex-grow-1">
                          <h6 class="mb-0 fw-bold"><?= $this->session->userdata('nama'); ?></h6>
                          <small class="text-muted">NIM: 202100123</small>
                        </div>
                      </div>
                    </a>
                  </li>
                  <li>
                    <div class="dropdown-divider my-1 mx-n2"></div>
                  </li>
                  <li><a class="dropdown-item" href="#"><i class="ti ti-user-check me-3"></i><span>Profil
                        Saya</span></a></li>
                  <li><a class="dropdown-item" href="#"><i class="ti ti-settings me-3"></i><span>Pengaturan</span></a>
                  </li>
                  <li>
                    <div class="dropdown-divider my-1 mx-n2"></div>
                  </li>
                  <li class="p-2">
                    <a class="btn btn-label-danger btn-sm w-100 d-flex align-items-center justify-content-center"
                      href="<?= base_url('auth/logout') ?>">
                      <i class="ti ti-logout me-2"></i> Keluar
                    </a>
                  </li>
                </ul>
              </li>
            </ul>
          </div>
        </nav>

        <div class="content-wrapper">
          <div class="container-xxl flex-grow-1 container-p-y">
            <div class="d-flex align-items-center justify-content-between mb-4">
              <h4 class="fw-bold mb-0">
                <span class="text-muted fw-light">Portal /</span> Dashboard
              </h4>
              <span class="badge bg-label-primary fw-bold px-3 py-2">Smt Ganjil 2025</span>
            </div>

            <?php $this->load->view($konten); ?>
          </div>

          <footer class="content-footer footer bg-footer-theme">
            <div
              class="container-xxl d-flex flex-md-row flex-column justify-content-between align-items-md-center py-4">
              <div class="mb-2 mb-md-0">
                © <?= date('Y'); ?> <span class="fw-bold">Universitas Almuslim</span>.
                Made with ❤️ for Academic Excellence.
              </div>
              <div class="d-none d-lg-inline-block">
                <a href="#" class="footer-link me-4">Dokumentasi</a>
                <a href="#" class="footer-link">Support</a>
              </div>
            </div>
          </footer>
        </div>
      </div>
    </div>
    <div class="layout-overlay layout-menu-toggle"></div>
  </div>

  <script src="<?= base_url('assets/vendor/libs/jquery/jquery.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/libs/popper/popper.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/js/bootstrap.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/libs/node-waves/node-waves.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/js/menu.js') ?>"></script>
  <script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>

</html>