<!DOCTYPE html>
<html>

<head>
    <title>Review Submissions</title>
    <?php $this->load->view('admin/include/css'); ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php $this->load->view('admin/include/header'); ?>
        <?php $this->load->view('admin/include/left'); ?>

        <div class="content-wrapper">

            <section class="content mt-3">
                <div class="container-fluid">

                    <div class="card">
                        <div class="card-header bg-warning text-dark">
                            <h3 class="card-title">Pending State Submissions</h3>
                        </div>

                        <div class="card-body">

                            <table id="reviewTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Prant</th>
                                        <th>Quarter</th>
                                        <th>Last Updated</th>
                                        <th>% Completed</th>
                                        <!-- <th width="120">Action</th> -->
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php foreach ($pending_states as $key => $row):

                                        $percentage = ($row->status == 'submitted') ? 100 : 50;
                                    ?>

                                        <tr>
                                            <td><?= $key + 1 ?></td>
                                            <td><?= $row->prant_name ?></td>
                                            <td><?= $row->quarter ?></td>
                                            <td><?= date('d-m-Y h:i A', strtotime($row->submitted_at)) ?></td>

                                            <td>
                                                <div class="progress">
                                                    <div class="progress-bar 
                                <?= ($percentage < 60) ? 'bg-danger' : 'bg-success' ?>"
                                                        role="progressbar"
                                                        style="width: <?= $percentage ?>%">
                                                        <?= $percentage ?>%
                                                    </div>
                                                </div>
                                            </td>

                                            <!-- <td>
                                                <a href="<?= base_url('admin/review_submission/view/' . $row->state_id) ?>"
                                                    class="btn btn-primary btn-sm">
                                                    View
                                                </a>
                                            </td> -->

                                        </tr>

                                    <?php endforeach; ?>
                                </tbody>

                            </table>

                        </div>
                    </div>

                </div>
            </section>
        </div>
    </div>

    <?php $this->load->view('admin/include/js'); ?>

    <script>
        $(document).ready(function() {
            $('#reviewTable').DataTable({
                responsive: true
            });
        });
    </script>

</body>

</html>