<!DOCTYPE html>
<html>

<head>
    <title>Quarters</title>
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

                    <!-- ================= ADD QUARTER ================= -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Create Quarter</h3>
                        </div>

                        <form id="quarterForm">
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-md-3">
                                        <label>Financial Year *</label>
                                        <select name="fy_id" class="form-control" required>
                                            <option value="">Select Financial Year</option>
                                            <?php foreach ($financial_years as $fy): ?>
                                                <option value="<?= $fy->fy_id ?>">
                                                    <?= $fy->fy_name ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label>Quarter *</label>
                                        <select name="quarter" class="form-control" required>
                                            <option value="">-- Select --</option>
                                            <option value="Q1">Q1</option>
                                            <option value="Q2">Q2</option>
                                            <option value="Q3">Q3</option>
                                            <option value="Q4">Q4</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label>From Date *</label>
                                        <input type="date" name="start_date" class="form-control" required>
                                    </div>

                                    <div class="col-md-2">
                                        <label>To Date *</label>
                                        <input type="date" name="end_date" class="form-control" required>
                                    </div>

                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="submit" class="btn btn-success w-100">
                                            Save
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>


                    <!-- ================= QUARTER LIST ================= -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Quarter List (Open / Close)</h3>
                        </div>

                        <div class="card-body">

                            <table id="quarterTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Financial Year</th>
                                        <th>Quarter</th>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>Status</th>
                                        <th width="220">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($quarters as $key => $q): ?>
                                        <tr>
                                            <td><?= $key + 1 ?></td>
                                            <td><?= $q->fy_name ?></td>
                                            <td><?= $q->quarter ?></td>
                                            <td><?= date('d-m-Y', strtotime($q->start_date)) ?></td>
                                            <td><?= date('d-m-Y', strtotime($q->end_date)) ?></td>
                                            <td>
                                                <?php if ($q->status == 'open'): ?>
                                                    <span class="badge bg-success">Open</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Closed</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>

                                                <!-- EDIT -->
                                                <!-- <button class="btn btn-info btn-sm editBtn"
                                                    data-id="<?= $q->quarter_id ?>"
                                                    data-name="<?= $q->quarter ?>"
                                                    data-from="<?= $q->start_date ?>"
                                                    data-to="<?= $q->end_date ?>">
                                                    Edit
                                                </button> -->

                                                <!-- OPEN -->
                                                <?php if ($q->status == 'closed'): ?>
                                                    <button class="btn btn-success btn-sm openBtn"
                                                        data-id="<?= $q->quarter_id ?>">
                                                        Open
                                                    </button>
                                                <?php else: ?>
                                                    <button class="btn btn-danger btn-sm closeBtn"
                                                        data-id="<?= $q->quarter_id ?>">
                                                        Close
                                                    </button>
                                                <?php endif; ?>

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

            $('#quarterTable').DataTable();

            // ================= ADD =================
            $('#quarterForm').submit(function(e) {
                e.preventDefault();

                $.post("<?= base_url('admin/Master_setup/create_quarter') ?>",
                    $(this).serialize(),
                    function(res) {

                        if (res.status) {
                            Swal.fire('Success', res.message, 'success')
                                .then(() => location.reload());
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }

                    }, 'json');
            });


            // ================= EDIT =================
            // $('.editBtn').click(function() {

            //     var id = $(this).data('id');
            //     var name = $(this).data('name');
            //     var from = $(this).data('from');
            //     var to = $(this).data('to');

            //     Swal.fire({
            //         title: 'Edit Quarter',
            //         html: '<select id="edit_name" class="swal2-input">' +
            //             '<option value="Q1">Q1</option>' +
            //             '<option value="Q2">Q2</option>' +
            //             '<option value="Q3">Q3</option>' +
            //             '<option value="Q4">Q4</option>' +
            //             '</select>' +
            //             '<input type="date" id="edit_from" class="swal2-input" value="' + from + '">' +
            //             '<input type="date" id="edit_to" class="swal2-input" value="' + to + '">',
            //         didOpen: () => {
            //             $('#edit_name').val(name);
            //         },
            //         preConfirm: () => {
            //             return {
            //                 quarter: $('#edit_name').val(),
            //                 start_date: $('#edit_from').val(),
            //                 end_date: $('#edit_to').val()
            //             }
            //         }
            //     }).then((result) => {

            //         if (result.isConfirmed) {

            //             $.post("<?= base_url('admin/Master_setup/update_quarter') ?>", {
            //                     id: id,
            //                     ...result.value
            //                 },
            //                 function(res) {

            //                     if (res.status) {
            //                         Swal.fire('Updated', res.message, 'success')
            //                             .then(() => location.reload());
            //                     } else {
            //                         Swal.fire('Error', res.message, 'error');
            //                     }

            //                 }, 'json');

            //         }

            //     });

            // });


            // ================= OPEN =================
            $('.openBtn').click(function() {

                var id = $(this).data('id');

                Swal.fire({
                    title: 'Open this quarter?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745'
                }).then((result) => {

                    if (result.isConfirmed) {

                        $.get("<?= base_url('admin/Master_setup/open_quarter/') ?>" + id,
                            function(res) {
                                Swal.fire('Opened', res.message, 'success')
                                    .then(() => location.reload());
                            }, 'json');

                    }
                });
            });


            // ================= CLOSE =================
            $('.closeBtn').click(function() {

                var id = $(this).data('id');

                Swal.fire({
                    title: 'Close this quarter?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545'
                }).then((result) => {

                    if (result.isConfirmed) {

                        $.get("<?= base_url('admin/Master_setup/close_quarter/') ?>" + id,
                            function(res) {
                                Swal.fire('Closed', res.message, 'success')
                                    .then(() => location.reload());
                            }, 'json');

                    }
                });
            });

        });
    </script>

</body>

</html>