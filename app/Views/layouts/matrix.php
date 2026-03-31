<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <meta name="keywords" content="wrappixel, admin dashboard, html css dashboard, web dashboard, bootstrap 5 admin, Matrix lite admin bootstrap 5 dashboard" />
  <meta name="description" content="Matrix Admin Lite Free Version is powerful and clean admin dashboard template, inspired from Bootstrap Framework" />
  <meta name="robots" content="noindex,nofollow" />

  <title><?= esc($title ?? 'Sistema Biblioteka'); ?></title>

  <!-- Favicon icon -->
  <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('templates/matrix-admin/assets/images/favicon.png'); ?>" />

  <!-- Custom CSS -->
  <link href="<?= base_url('templates/matrix-admin/assets/libs/flot/css/float-chart.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('templates/matrix-admin/dist/css/style.min.css'); ?>" rel="stylesheet" />

  <!--[if lt IE 9]>
    <script src="https:/oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https:/oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
  <![endif]-->
</head>

<body>
  <!-- Preloader -->
  <div class="preloader">
    <div class="lds-ripple">
      <div class="lds-pos"></div>
      <div class="lds-pos"></div>
    </div>
  </div>

  <div
    id="main-wrapper"
    data-layout="vertical"
    data-navbarbg="skin5"
    data-sidebartype="full"
    data-sidebar-position="absolute"
    data-header-position="absolute"
    data-boxed-layout="full"
  >

    <!-- Topbar header -->
    <header class="topbar" data-navbarbg="skin5">
      <nav class="navbar top-navbar navbar-expand-md navbar-dark">
        <div class="navbar-header" data-logobg="skin5">
          <a class="navbar-brand" href="<?= base_url('home'); ?>">
            <h3 class="mb-0 text-white">Sistema Biblioteka</h3>
          </a>

          <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)">
            <i class="ti-menu ti-close"></i>
          </a>
        </div>

        <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">

          <!-- LEFT NAV -->
          <ul class="navbar-nav float-start me-auto">

            <li class="nav-item d-none d-lg-block">
              <a class="nav-link sidebartoggler waves-effect waves-light" href="javascript:void(0)" data-sidebartype="mini-sidebar">
                <i class="mdi mdi-menu font-24"></i>
              </a>
            </li>

            <!-- Create New -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownCreate" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="d-none d-md-block">Create New <i class="fa fa-angle-down"></i></span>
                <span class="d-block d-md-none"><i class="fa fa-plus"></i></span>
              </a>

              <ul class="dropdown-menu" aria-labelledby="navbarDropdownCreate">
                <li><a class="dropdown-item" href="<?= base_url('buku/addbuku'); ?>">Tambah Buku</a></li>
                <li><a class="dropdown-item" href="<?= base_url('peminjaman/create'); ?>">Pinjam Buku</a></li>
              </ul>
            </li>

            <!-- Search (optional) -->
            <li class="nav-item search-box">
              <a class="nav-link waves-effect waves-dark" href="javascript:void(0)">
                <i class="mdi mdi-magnify fs-4"></i>
              </a>
              <form class="app-search position-absolute">
                <input type="text" class="form-control" placeholder="Search &amp; enter" />
                <a class="srh-btn"><i class="mdi mdi-window-close"></i></a>
              </form>
            </li>

          </ul>

          <!-- RIGHT NAV -->
          <ul class="navbar-nav float-end">

            <!-- Messages icon (optional) -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle waves-effect waves-dark" href="#" id="navbarDropdownMsg" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="font-24 mdi mdi-comment-processing"></i>
              </a>

              <ul class="dropdown-menu dropdown-menu-end mailbox animated bounceInDown" aria-labelledby="navbarDropdownMsg">
                <li>
                  <a href="javascript:void(0)" class="dropdown-item">
                    <div class="d-flex no-block align-items-center">
                      <span class="btn btn-success btn-circle d-flex align-items-center justify-content-center">
                        <i class="mdi mdi-calendar text-white fs-4"></i>
                      </span>
                      <div class="ms-2">
                        <h6 class="mb-0">Event today</h6>
                        <small class="text-muted">Just a reminder that event</small>
                      </div>
                    </div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- User profile -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic" href="#" id="navbarDropdownUser" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img
                  src="<?= base_url('templates/matrix-admin/assets/images/users/1.jpg'); ?>"
                  alt="user"
                  class="rounded-circle"
                  width="31"
                />
              </a>

              <ul class="dropdown-menu dropdown-menu-end user-dd animated" aria-labelledby="navbarDropdownUser">
                <li>
                  <div class="dropdown-item text-muted">
                    <i class="mdi mdi-account me-1 ms-1"></i>
                    <?= esc(session('username') ?? 'User'); ?>
                  </div>
                </li>
                <li><div class="dropdown-divider"></div></li>
                <li>
                  <!-- Logout -->
                  <a class="dropdown-item" href="<?= base_url('logout'); ?>">
                    <i class="fa fa-power-off me-1 ms-1"></i> Logout
                  </a>
                </li>
              </ul>
            </li>

          </ul>
        </div>
      </nav>
    </header>

    <!-- Left Sidebar -->
    <aside class="left-sidebar" data-sidebarbg="skin5">
      <div class="scroll-sidebar">
        <nav class="sidebar-nav">
          <ul id="sidebarnav" class="pt-4">

            <li class="sidebar-item">
              <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= base_url('home'); ?>" aria-expanded="false">
                <i class="mdi mdi-view-dashboard"></i>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= base_url('buku'); ?>" aria-expanded="false">
                <i class="mdi mdi-book-open-page-variant"></i>
                <span class="hide-menu">Daftar Buku</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= base_url('peminjaman'); ?>" aria-expanded="false">
                <i class="mdi mdi-swap-horizontal"></i>
                <span class="hide-menu">Peminjaman</span>
              </a>
            </li>

          </ul>
        </nav>
      </div>
    </aside>

    <!-- Page wrapper -->
    <div class="page-wrapper">

      <div class="page-breadcrumb">
        <div class="row">
          <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title"><?= esc($pageTitle ?? 'Dashboard'); ?></h4>

            <div class="ms-auto text-end">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="<?= base_url('home'); ?>">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page"><?= esc($breadcrumb ?? 'Library'); ?></li>
                </ol>
              </nav>
            </div>

          </div>
        </div>
      </div>

      <div class="container-fluid">
        <?= $this->renderSection('content') ?>
      </div>

      <footer class="footer text-center">
        All Rights Reserved by Matrix-admin. Designed and Developed by
        <a href="https:/www.wrappixel.com">WrapPixel</a>.
      </footer>

    </div>
  </div>

  <!-- JS -->
  <script src="<?= base_url('templates/matrix-admin/assets/libs/jquery/dist/jquery.min.js'); ?>"></script>
  <script src="<?= base_url('templates/matrix-admin/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js'); ?>"></script>
  <script src="<?= base_url('templates/matrix-admin/assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js'); ?>"></script>
  <script src="<?= base_url('templates/matrix-admin/assets/extra-libs/sparkline/sparkline.js'); ?>"></script>
  <script src="<?= base_url('templates/matrix-admin/dist/js/waves.js'); ?>"></script>
  <script src="<?= base_url('templates/matrix-admin/dist/js/sidebarmenu.js'); ?>"></script>
  <script src="<?= base_url('templates/matrix-admin/dist/js/custom.min.js'); ?>"></script>

  <!-- Charts (opsional) -->
  <script src="<?= base_url('templates/matrix-admin/assets/libs/flot/excanvas.js'); ?>"></script>
  <script src="<?= base_url('templates/matrix-admin/assets/libs/flot/jquery.flot.js'); ?>"></script>
  <script src="<?= base_url('templates/matrix-admin/assets/libs/flot/jquery.flot.pie.js'); ?>"></script>
  <script src="<?= base_url('templates/matrix-admin/assets/libs/flot/jquery.flot.time.js'); ?>"></script>
  <script src="<?= base_url('templates/matrix-admin/assets/libs/flot/jquery.flot.stack.js'); ?>"></script>
  <script src="<?= base_url('templates/matrix-admin/assets/libs/flot/jquery.flot.crosshair.js'); ?>"></script>
  <script src="<?= base_url('templates/matrix-admin/assets/libs/flot.tooltip/js/jquery.flot.tooltip.min.js'); ?>"></script>
  <script src="<?= base_url('templates/matrix-admin/dist/js/pages/chart/chart-page-init.js'); ?>"></script>
</body>
</html>