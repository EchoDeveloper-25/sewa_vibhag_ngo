<!DOCTYPE html>
<html>

<head>
    <title>Kshetra Head Dashboard</title>
    <?php $this->load->view('kshetra_head/include/css'); ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <div class="wrapper">

        <?php $this->load->view('kshetra_head/include/header'); ?>
        <?php $this->load->view('kshetra_head/include/left'); ?>


        <div class="content-wrapper">

            <section class="content mt-3">

                <div class="container-fluid">

                    <div class="row">

                        <!-- Current Kshetra -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-info">

                                <div class="inner">

                                    <h4>
                                        <?= ($current_kshetra) ? $current_kshetra->kshetra_name : 'No Kshetra' ?>
                                    </h4>

                                    <p>Current Kshetra</p>

                                </div>

                                <div class="icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>

                            </div>
                        </div>


                        <!-- Total Prant -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-success">

                                <div class="inner">

                                    <h3><?= $total_prant ?></h3>

                                    <p>Total Prant</p>

                                </div>

                                <div class="icon">
                                    <i class="fas fa-map"></i>
                                </div>

                            </div>
                        </div>


                        <!-- Submitted Reports -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-primary">

                                <div class="inner">

                                    <h3><?= $submitted_reports ?></h3>

                                    <p>Submitted Reports</p>

                                </div>

                                <div class="icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>

                            </div>
                        </div>


                        <!-- Pending Reports -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-danger">

                                <div class="inner">

                                    <h3><?= $pending_reports ?></h3>

                                    <p>Pending Reports</p>

                                </div>

                                <div class="icon">
                                    <i class="fas fa-clock"></i>
                                </div>

                            </div>
                        </div>


                    </div>

                </div>

            </section>

        </div>

    </div>

    <?php $this->load->view('kshetra_head/include/js'); ?>

</body>

</html>