<!DOCTYPE html>
<html>

<head>
    <title>Unlock Submissions</title>
    <?php $this->load->view('admin/include/css'); ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php $this->load->view('admin/include/header'); ?>
        <?php $this->load->view('admin/include/left'); ?>

        <div class="content-wrapper">
            <section class="content mt-3">
                <div class="container-fluid">

                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title">Unlock Submissions</h3>
                        </div>

                        <div class="card-body">

                            <table id="unlockTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Prant</th>
                                        <th>Quarter</th>
                                        <th>Reason</th>
                                        <th width="120">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($list as $key => $row): ?>
                                        <tr>
                                            <td><?= $key + 1 ?></td>
                                            <td><?= $row->prant_name ?></td>
                                            <td><?= $row->quarter ?></td>
                                            <td><?= $row->reason ?? '-' ?></td>
                                            <td>
                                                <button class="btn btn-warning btn-sm unlockBtn"
                                                    data-state="<?= $row->state_id ?>"
                                                    data-quarter="<?= $row->quarter_id ?>">
                                                    Unlock
                                                </button>
                                            </td>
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

            $('#unlockTable').DataTable();

            $('.unlockBtn').click(function() {

                var state_id = $(this).data('state');
                var quarter_id = $(this).data('quarter');

                Swal.fire({
                    title: 'Unlock Submission',
                    input: 'textarea',
                    inputLabel: 'Reason',
                    inputPlaceholder: 'Enter reason for unlocking...',
                    showCancelButton: true,
                    confirmButtonText: 'Unlock',
                    confirmButtonColor: '#f39c12',
                    inputValidator: (value) => {
                        if (!value) {
                            return 'Reason is required!'
                        }
                    }
                }).then((result) => {

                    if (result.isConfirmed) {

                        $.post("<?= base_url('admin/master_setup/unlock') ?>", {
                                state_id: state_id,
                                quarter_id: quarter_id,
                                reason: result.value
                            },
                            function(res) {

                                if (res.status) {
                                    Swal.fire('Unlocked', res.message, 'success')
                                        .then(() => location.reload());
                                } else {
                                    Swal.fire('Error', res.message, 'error');
                                }

                            }, 'json');

                    }

                });

            });

        });
    </script>

</body>

</html>