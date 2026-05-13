<?php
    $controller = $this->uri->segment(2);
    $menu = $this->uri->segment(3);
?>
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= base_url() ?>" class="brand-link">
        <img src="<?php echo base_url() ?>media/images/logo.png" alt="Camwel" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light"><?php echo $this->session->userdata('company_name') ?></span>
    </a>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?php echo base_url() ?>media/images/pic.png" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block"><?php echo $this->session->userdata('name'); ?></a>
            </div>
        </div>
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                <li class="nav-item">
                    <a href="<?= base_url('prant_head/Dashboard') ?>" class="nav-link <?= ($controller == "Dashboard") ? "active" : ''; ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('prant_head/Upkram_vrutt/upkram_vrutt') ?>" class="nav-link <?= ($controller == "Upkram_vrutt") ? "active" : ''; ?>">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>
                            Upkram Vrutt Form
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('prant_head/Sewa_vrutt/sewa_vrutt') ?>" class="nav-link <?= ($controller == "Sewa_vrutt") ? "active" : ''; ?>">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>
                            Sewa Vrutt Form
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('prant_head/Review_enteries/review') ?>" class="nav-link <?= ($controller == "Review_enteries") ? "active" : ''; ?>">
                        <i class="nav-icon fas fa-check-circle"></i>
                        <p>
                            Review Entries
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('prant_head/Reports/report') ?>" class="nav-link <?= ($controller == "Reports") ? "active" : ''; ?>">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>
                            Reports
                        </p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>