<!DOCTYPE html>
<html>

<head>

    <title>Zila Reports</title>

    <?php $this->load->view('admin/include/css'); ?>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <div class="wrapper">

        <?php $this->load->view('admin/include/header'); ?>
        <?php $this->load->view('admin/include/left'); ?>

        <div class="content-wrapper">

            <section class="content mt-3">

                <div class="container-fluid">

                    <div class="card card-primary">

                        <div class="card-header">

                            <h3 class="card-title">
                                Zila PDF Report
                            </h3>

                        </div>



                        <form method="post"
                            action="<?= base_url('admin/reports/print_report') ?>">

                            <div class="card-body">

                                <div class="row">


                                    <!-- ZILA -->

                                    <div class="col-md-3">

                                        <div class="form-group">

                                            <label>Select Zila</label>

                                            <select name="zila_id"
                                                class="form-control"
                                                required>

                                                <option value="">
                                                    -- Select Zila --
                                                </option>

                                                <?php foreach ($zila as $z): ?>

                                                    <option value="<?= $z->id ?>">

                                                        <?= $z->zila_name ?>

                                                    </option>

                                                <?php endforeach; ?>

                                            </select>

                                        </div>

                                    </div>



                                    <!-- QUARTER -->

                                    <div class="col-md-3">

                                        <div class="form-group">

                                            <label>Select Quarter</label>

                                            <select name="quarter_id"
                                                class="form-control"
                                                required>

                                                <option value="">
                                                    -- Select Quarter --
                                                </option>

                                                <?php foreach ($quarters as $q): ?>

                                                    <option value="<?= $q->quarter_id ?>">

                                                        <?= $q->quarter ?>

                                                    </option>

                                                <?php endforeach; ?>

                                            </select>

                                        </div>

                                    </div>



                                    <!-- MODULE -->

                                    <div class="col-md-3">

                                        <div class="form-group">

                                            <label>Select Module</label>

                                            <select name="module"
                                                class="form-control"
                                                required>

                                                <option value="">
                                                    -- Select Module --
                                                </option>

                                                <option value="upkram">
                                                    Upkram Vrutt
                                                </option>

                                                <option value="sewa">
                                                    Sewa Vrutt
                                                </option>

                                            </select>

                                        </div>

                                    </div>



                                    <!-- BUTTON -->

                                    <div class="col-md-3 d-flex align-items-end">

                                        <button type="submit"
                                            class="btn btn-success btn-block">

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

    <?php $this->load->view('admin/include/js'); ?>

</body>

</html>