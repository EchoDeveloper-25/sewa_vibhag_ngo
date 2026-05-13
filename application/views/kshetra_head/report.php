<!DOCTYPE html>
<html>

<head>
    <title>Kshetra Reports</title>
    <?php $this->load->view('kshetra_head/include/css'); ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <div class="wrapper">

        <?php $this->load->view('kshetra_head/include/header'); ?>
        <?php $this->load->view('kshetra_head/include/left'); ?>

        <div class="content-wrapper">

            <section class="content mt-3">
                <div class="container-fluid">

                    <div class="card card-primary">

                        <div class="card-header">
                            <h3 class="card-title">
                                Prant PDF Report
                            </h3>
                        </div>

                        <form method="post" action="<?= base_url('kshetra_head/reports/print_report') ?>">

                            <div class="card-body">

                                <div class="row">

                                    <!-- Quarter -->
                                    <div class="col-md-4">
                                        <div class="form-group">

                                            <label>Select Quarter</label>

                                            <select name="quarter_id" class="form-control" required>

                                                <option value="">-- Select Quarter --</option>

                                                <?php foreach ($quarters as $q): ?>

                                                    <option value="<?= $q->quarter_id ?>">
                                                        <?= $q->quarter ?>
                                                    </option>

                                                <?php endforeach; ?>

                                            </select>

                                        </div>
                                    </div>


                                    <!-- Module -->
                                    <div class="col-md-4">
                                        <div class="form-group">

                                            <label>Select Module</label>

                                            <select name="module" class="form-control" required>

                                                <option value="">-- Select Module --</option>
                                                <option value="upkram">Upkram Vrutt</option>
                                                <option value="sewa">Sewa Vrutt</option>

                                            </select>

                                        </div>
                                    </div>


                                    <!-- Button -->
                                    <div class="col-md-4 d-flex align-items-end">

                                        <button type="submit" class="btn btn-success btn-block">

                                            <i class="fas fa-download"></i>
                                            Download PDF

                                        </button>

                                    </div>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>
            </section>

        </div>

    </div>

    <?php $this->load->view('kshetra_head/include/js'); ?>

</body>

</html>