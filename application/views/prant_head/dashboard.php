<!DOCTYPE html>
<html>

<head>
    <title>State Head Dashboard</title>
    <?php $this->load->view('prant_head/include/css'); ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php $this->load->view('prant_head/include/header'); ?>
        <?php $this->load->view('prant_head/include/left'); ?>

        <div class="content-wrapper">
            <section class="content mt-3">
                <div class="container-fluid">

                    <div class="row">

                        <!-- Current State -->
                        <div class="col-lg-4 col-12">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h4>
                                        <?= ($current_state) ? $current_state->prant_name : 'No Active State' ?>
                                    </h4>
                                    <p>Current Prant</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Current Quarter -->
                        <div class="col-lg-4 col-12">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h4>
                                        <?= ($current_quarter) ? $current_quarter->quarter : 'No Active Quarter' ?>
                                    </h4>
                                    <p>Current Quarter</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-calendar"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Completion % -->
                        <div class="col-lg-4 col-12">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3><?= $completion ?>%</h3>
                                    <p>Completion Status</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-chart-pie"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Status -->
                        <div class="col-lg-4 col-12">
                            <div class="small-box 
    <?= (isset($submission->status) && $submission->status == 'submitted') ? 'bg-success' : 'bg-danger' ?>">
                                <div class="inner">
                                    <h4>
                                        <?= (isset($submission->status)) ? ucfirst($submission->status) : 'Not Started' ?>
                                    </h4>
                                    <p>Submission Status</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-file-upload"></i>
                                </div>
                            </div>
                        </div>

                    </div>

                    <br>

                    <!-- Progress Bar -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Overall Progress</h3>
                        </div>
                        <div class="card-body">

                            <div class="progress">
                                <div class="progress-bar 
    <?= ($completion < 100) ? 'bg-danger' : 'bg-success' ?>"
                                    role="progressbar"
                                    style="width: <?= $completion ?>%">
                                    <?= $completion ?>%
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </section>
        </div>

    </div>

    <?php $this->load->view('prant_head/include/js'); ?>
</body>

</html>