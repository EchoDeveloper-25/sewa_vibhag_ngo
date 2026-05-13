<!DOCTYPE html>
<html>

<head>

    <title>Sewa Review</title>

    <?php $this->load->view('zila_head/include/css'); ?>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/datatables.net-dt/css/jquery.dataTables.min.css">

</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <div class="wrapper">

        <?php $this->load->view('zila_head/include/header'); ?>
        <?php $this->load->view('zila_head/include/left'); ?>

        <div class="content-wrapper">

            <section class="content mt-3">
                <div class="container-fluid">

                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">Sewa Entered Data (Zila Wise)</h3>
                        </div>

                        <div class="card-body table-responsive">

                            <table id="reviewTable" class="table table-bordered table-striped">

                                <thead class="bg-light">
                                    <tr>
                                        <th>Service</th>
                                        <th>Till Last</th>
                                        <th>Growth</th>
                                        <th>Current Total</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php
                                    $totalTill = 0;
                                    $totalGrowth = 0;
                                    $totalCurrent = 0;
                                    ?>

                                    <?php if (!empty($entries)) : ?>

                                        <?php foreach ($entries as $row):

                                            // ✅ ARRAY ACCESS (IMPORTANT FIX)
                                            $totalTill += $row['till_last'];
                                            $totalGrowth += $row['growth'];
                                            $totalCurrent += $row['current_total'];
                                        ?>

                                            <tr>
                                                <td><?= $row['service_name'] ?></td>
                                                <td><?= $row['till_last'] ?></td>
                                                <td><?= $row['growth'] ?></td>
                                                <td><?= $row['current_total'] ?></td>
                                            </tr>

                                        <?php endforeach; ?>

                                    <?php else: ?>

                                        <tr>
                                            <td colspan="4" class="text-center text-danger">
                                                No data found
                                            </td>
                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                                <tfoot class="bg-light font-weight-bold">

                                    <tr>
                                        <th>Grand Total</th>
                                        <th><?= $totalTill ?></th>
                                        <th><?= $totalGrowth ?></th>
                                        <th><?= $totalCurrent ?></th>
                                    </tr>

                                </tfoot>

                            </table>

                        </div>

                    </div>

                </div>
            </section>

        </div>

    </div>

    <?php $this->load->view('zila_head/include/js'); ?>

    <script src="https://cdn.jsdelivr.net/npm/datatables.net/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {

            $('#reviewTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true
            });

        });
    </script>

</body>

</html>