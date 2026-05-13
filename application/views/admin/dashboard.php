<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <?php $this->load->view('admin/include/css'); ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php $this->load->view('admin/include/header'); ?>
        <?php $this->load->view('admin/include/left'); ?>

        <div class="content-wrapper">
            <section class="content mt-3">
                <div class="container-fluid">

                    <div class="row">

                        <!-- Total States -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3><?= $total_states ?></h3>
                                    <p>Total Prants</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-map"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Active Quarters -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3><?= $active_quarters ?></h3>
                                    <p>Active Quarters</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-calendar"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Submitted States -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-primary">
                                <div class="inner">
                                    <h3><?= $submitted_states ?></h3>
                                    <p>Submitted States (Current)</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Pending States -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3><?= $pending_states ?></h3>
                                    <p>Pending States</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                        </div>

                    </div>

                    <br>

                    <!-- Last Submission Info -->
                    <div class="card">
                        <div class="card-header bg-warning">
                            <h3 class="card-title">Last Submission Activity</h3>
                        </div>
                        <div class="card-body">
                            <?php if ($last_submission): ?>
                                <p><strong>Last Submission Time:</strong>
                                    <?= date('d-m-Y h:i A', strtotime($last_submission->submitted_at)) ?>
                                </p>
                            <?php else: ?>
                                <p>No submissions yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <br>

                    <!-- Quick Actions -->
                    <div class="card">
                        <div class="card-header bg-secondary">
                            <h3 class="card-title">Quick Actions</h3>
                        </div>
                        <div class="card-body">
                            <a href="<?= base_url('admin/Review_submission/pending_states') ?>"
                                class="btn btn-danger mr-2">
                                View Pending List
                            </a>

                            <a href="<?= base_url('admin/Reports/national_report') ?>"
                                class="btn btn-success">
                                Jump to Reports
                            </a>
                        </div>
                    </div>

                </div>
            </section>
        </div>

    </div>

    <?php $this->load->view('admin/include/js'); ?>
</body>

</html>