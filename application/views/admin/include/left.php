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
                    <a href="<?= base_url('admin/Dashboard') ?>" class="nav-link <?= ($controller == "Dashboard") ? "active" : ''; ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>
                <li class="nav-item <?= ($controller == "setting") ? "menu-open" : ''; ?>">
                    <a href="#" class="nav-link <?= ($controller == "setting") ? "active" : ''; ?>">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>
                            Setting
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/setting/software_setting') ?>" class="nav-link <?= ($menu == "software_setting") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Admin Setting</p>
                            </a>
                        </li>
                    </ul>
                </li><i class=""></i>

                <!-- Master Setup -->
                <li class="nav-item <?= ($controller == "Master_setup") ? "menu-open" : ''; ?>">
                    <a href="#" class="nav-link <?= ($controller == "Master_setup") ? "active" : ''; ?>">
                        <i class="nav-icon fas fa-user-cog"></i>
                        <p>
                            Master Setup
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/Master_setup/service_categories') ?>" class="nav-link <?= ($menu == "service_categories") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Aayam Categories</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/Master_setup/services') ?>" class="nav-link <?= ($menu == "services") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Aayam</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/Master_setup/create_financial_yr') ?>" class="nav-link <?= ($menu == "create_financial_yr") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Create Financial Year</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/Master_setup/quarters') ?>" class="nav-link <?= ($menu == "quarters") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Quarters</p>
                            </a>
                        </li>
                    </ul>
                    <!-- <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/Master_setup/unlock_submission') ?>" class="nav-link <?= ($menu == "unlock_submission") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Unlock Submission</p>
                            </a>
                        </li>
                    </ul> -->
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/Master_setup/create_kshetra') ?>" class="nav-link <?= ($menu == "create_kshetra") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Create Kshetra</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/Master_setup/create_prant') ?>" class="nav-link <?= ($menu == "create_prant") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Create Prant</p>
                            </a>
                        </li>
                    </ul>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/Master_setup/create_zila') ?>" class="nav-link <?= ($menu == "create_zila") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Create Zila</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item <?= ($controller == "User_management") ? "menu-open" : ''; ?>">
                    <a href="#" class="nav-link <?= ($controller == "User_management") ? "active" : ''; ?>">
                        <i class="nav-icon fas fa-user-plus"></i>
                        <p>
                            User Management
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/User_management/create_kshetra_head') ?>" class="nav-link <?= ($menu == "create_kshetra_head") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Create Kshetra Head</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/User_management/create_prant_head') ?>" class="nav-link <?= ($menu == "create_prant_head") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Create Prant Head</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/User_management/create_zila_head') ?>" class="nav-link <?= ($menu == "create_zila_head") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Create Zila Head</p>
                            </a>
                        </li>
                    </ul>
                    <!-- <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/User_management/assign_state_prant') ?>" class="nav-link <?= ($menu == "assign_state_prant") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Assign State/Prant</p>
                            </a>
                        </li>
                    </ul> -->
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/User_management/reset_password') ?>" class="nav-link <?= ($menu == "reset_password") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Reset Password</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Review Submission -->
                <li class="nav-item <?= ($controller == "Review_submission") ? "menu-open" : ''; ?>">
                    <a href="#" class="nav-link <?= ($controller == "Review_submission") ? "active" : ''; ?>">
                        <i class="nav-icon fas fa-user-cog"></i>
                        <p>
                            Review Submission
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/Review_submission/pending_states') ?>" class="nav-link <?= ($menu == "pending_states") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Pending States</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/Review_submission/submitted_states') ?>" class="nav-link <?= ($menu == "submitted_states") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>Submitted States</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Reports -->
                <li class="nav-item <?= ($controller == "Reports") ? "menu-open" : ''; ?>">
                    <a href="#" class="nav-link <?= ($controller == "Reports") ? "active" : ''; ?>">
                        <i class="nav-icon fas fa-user-cog"></i>
                        <p>
                            Reports
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/Reports/national_report') ?>" class="nav-link <?= ($menu == "national_report") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>National Report</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/Reports/state_wise_report') ?>" class="nav-link <?= ($menu == "state_wise_report") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>prant-wise Reports</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('admin/Reports/zila_wise_report') ?>" class="nav-link <?= ($menu == "zila_wise_report") ? "active" : ''; ?>">
                                <i class="fa fa-arrow-right nav-icon"></i>
                                <p>zila-wise Reports</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>