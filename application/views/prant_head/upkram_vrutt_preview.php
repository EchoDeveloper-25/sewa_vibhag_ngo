<!DOCTYPE html>
<html>

<head>

    <title>Upkram Preview</title>

    <?php $this->load->view('prant_head/include/css'); ?>

    <link rel="stylesheet"
        href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <div class="wrapper">

        <?php $this->load->view('prant_head/include/header'); ?>
        <?php $this->load->view('prant_head/include/left'); ?>

        <div class="content-wrapper">

            <section class="content mt-3">

                <div class="container-fluid">

                    <div class="card">

                        <div class="card-header">

                            <h3 class="card-title">

                                Upkram Entered Data

                            </h3>

                        </div>

                        <div class="card-body table-responsive">

                            <table id="previewTable"
                                class="table table-bordered table-striped">

                                <thead class="bg-light">

                                    <tr>
                                        <th>Service</th>
                                        <th>No of Upkram</th>
                                        <th>Beneficiaries</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php

                                    $total_upkram = 0;
                                    $total_beneficiaries = 0;

                                    foreach ($entries as $row):

                                        $total_upkram += $row->no_of_upkram;
                                        $total_beneficiaries += $row->beneficiaries;

                                    ?>

                                        <tr>

                                            <td><?= $row->service_name ?></td>

                                            <td><?= $row->no_of_upkram ?></td>

                                            <td><?= $row->beneficiaries ?></td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                                <tfoot class="bg-light font-weight-bold">

                                    <tr>

                                        <th>Grand Total</th>

                                        <th><?= $total_upkram ?></th>

                                        <th><?= $total_beneficiaries ?></th>

                                    </tr>

                                </tfoot>

                            </table>

                        </div>

                    </div>

                </div>

            </section>

        </div>

    </div>

    <?php $this->load->view('prant_head/include/js'); ?>

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {

            $('#previewTable').DataTable({

                pageLength: 10,
                ordering: true,
                searching: true

            });

        });
    </script>

</body>

</html>