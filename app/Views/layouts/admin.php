<?= $this->include('layouts/header') ?>

<!-- Sidebar -->
<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('admin/dashboard') ?>">
        <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-envelope"></i></div>
        <div class="sidebar-brand-text mx-3">E-Surat</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('admin/dashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i> <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Admin</div>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('admin/users') ?>">
            <i class="fas fa-users"></i> <span>Data User</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('admin/surat/masuk') ?>">
            <i class="fas fa-inbox"></i> <span>Surat Masuk</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('admin/surat/keluar') ?>">
            <i class="fas fa-share-square"></i> <span>Surat Keluar</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">
</ul>
<!-- End Sidebar -->

<!-- Content -->
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown no-arrow">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                        <span class="mr-2 text-gray-600 small"><?= session()->get('username') ?></span>
                        <img class="img-profile rounded-circle" src="<?= base_url('sbadmin2/img/undraw_profile.svg') ?>">
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow">
                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>Logout
                        </a>
                    </div>
                </li>
            </ul>
        </nav>

        <div class="container-fluid">
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <footer class="sticky-footer bg-white">
        <div class="container my-auto">
            <div class="copyright text-center my-auto">
                <span>© E-Surat <?= date('Y') ?></span>
            </div>
        </div>
    </footer>
</div>

<?= $this->include('layouts/footer') ?>
