<!DOCTYPE html>
<html>

<head>
    <title>Financial Years</title>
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

                    <!-- ================= ADD FORM ================= -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Add Financial Year</h3>
                        </div>

                        <form id="financialYearForm">
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-md-3">
                                        <label>Year Name *</label>
                                        <input type="text" name="fy_name"
                                            class="form-control"
                                            placeholder="2025-26" required>
                                    </div>

                                    <div class="col-md-3">
                                        <label>Start Date *</label>
                                        <input type="date" name="start_date"
                                            class="form-control" required>
                                    </div>

                                    <div class="col-md-3">
                                        <label>End Date *</label>
                                        <input type="date" name="end_date"
                                            class="form-control" required>
                                    </div>

                                    <div class="col-md-3 d-flex align-items-end">
                                        <button type="submit"
                                            class="btn btn-success w-100">
                                            Save
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>


                    <!-- ================= LIST ================= -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Financial Year List</h3>
                        </div>

                        <div class="card-body">
                            <table id="financialYearTable"
                                class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Year</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th width="150">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($years as $key => $fy): ?>
                                        <tr>
                                            <td><?= $key + 1 ?></td>
                                            <td><?= $fy->fy_name  ?></td>
                                            <td><?= date('d-m-Y', strtotime($fy->start_date)) ?></td>
                                            <td><?= date('d-m-Y', strtotime($fy->end_date)) ?></td>
                                            <td>

                                                <button class="btn btn-info btn-sm editBtn"
                                                    data-id="<?= $fy->fy_id ?>"
                                                    data-name="<?= $fy->fy_name  ?>"
                                                    data-start="<?= $fy->start_date ?>"
                                                    data-end="<?= $fy->end_date ?>">
                                                    Edit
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

            $('#financialYearTable').DataTable();

            // ================= ADD =================
            $('#financialYearForm').submit(function(e) {
                e.preventDefault();

                $.post("<?= base_url('admin/Master_setup/store_financial_yr') ?>",
                    $(this).serialize(),
                    function(response) {

                        if (response.status) {
                            Swal.fire('Success', response.message, 'success')
                                .then(() => location.reload());
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }

                    }, 'json');
            });


            // ================= EDIT =================
            $('.editBtn').click(function() {

                var id = $(this).data('id');
                var name = $(this).data('name');
                var start = $(this).data('start');
                var end = $(this).data('end');

                Swal.fire({
                    title: 'Edit Financial Year',
                    html: '<input type="text" id="edit_name" class="swal2-input" value="' + name + '">' +
                        '<input type="date" id="edit_start" class="swal2-input" value="' + start + '">' +
                        '<input type="date" id="edit_end" class="swal2-input" value="' + end + '">',
                    preConfirm: () => {
                        return {
                            fy_name: $('#edit_name').val(),
                            start_date: $('#edit_start').val(),
                            end_date: $('#edit_end').val()
                        }
                    }
                }).then((result) => {

                    if (result.isConfirmed) {

                        $.post("<?= base_url('admin/master_setup/update_financial_yr') ?>", {
                                id: id,
                                ...result.value
                            },
                            function(response) {

                                if (response.status) {
                                    Swal.fire('Updated', response.message, 'success')
                                        .then(() => location.reload());
                                } else {
                                    Swal.fire('Error', response.message, 'error');
                                }

                            }, 'json');
                    }

                });

            });

        });
    </script>

</body>

</html>