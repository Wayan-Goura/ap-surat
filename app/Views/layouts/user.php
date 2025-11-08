<?= $this->include('layouts/header') ?>

<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('user/dashboard') ?>">
        <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-envelope"></i></div>
        <div class="sidebar-brand-text mx-3">E-Surat</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('user/dashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Surat</div>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('user/surat/skak') ?>">
            <i class="fas fa-envelope"></i><span>Surat Keterangan Aktif Kuliah</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">
</ul>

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
