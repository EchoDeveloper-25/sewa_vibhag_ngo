<!DOCTYPE html>
<html>

<head>
    <title>Service Categories</title>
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

                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Add Service Category</h3>
                        </div>

                        <form id="categoryForm">
                            <div class="card-body">

                                <div class="row">
                                    <div class="col-md-5">
                                        <label>Category Name *</label>
                                        <input type="text" name="category_name" class="form-control" required>
                                    </div>

                                    <div class="col-md-3">
                                        <label>Order Number *</label>
                                        <input type="number" name="order_number" class="form-control" required>
                                    </div>

                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="submit" class="btn btn-success w-100">Save</button>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Category List</h3>
                        </div>

                        <div class="card-body">
                            <table id="categoryTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Order</th>
                                        <th width="150">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $key => $cat): ?>
                                        <tr>
                                            <td><?= $key + 1 ?></td>
                                            <td><?= $cat->category_name ?></td>
                                            <td><?= $cat->order_number ?></td>
                                            <td>
                                                <button class="btn btn-info btn-sm editBtn"
                                                    data-id="<?= $cat->category_id ?>"
                                                    data-name="<?= $cat->category_name ?>"
                                                    data-order="<?= $cat->order_number ?>">
                                                    Edit
                                                </button>

                                                <button class="btn btn-danger btn-sm deleteBtn"
                                                    data-id="<?= $cat->category_id ?>">
                                                    Delete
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

            $('#categoryTable').DataTable();

            $('#categoryForm').submit(function(e) {
                e.preventDefault();

                $.post("<?= base_url('admin/Master_setup/store') ?>",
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

            // DELETE
            $('.deleteBtn').click(function() {

                var id = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    icon: 'warning',
                    showCancelButton: true
                }).then((result) => {

                    if (result.isConfirmed) {

                        $.post("<?= base_url('admin/Master_setup/delete') ?>", {
                                id: id
                            },
                            function(response) {

                                if (response.status) {
                                    Swal.fire('Deleted', response.message, 'success')
                                        .then(() => location.reload());
                                } else {
                                    Swal.fire('Error', response.message, 'error');
                                }

                            }, 'json');

                    }

                });

            });

            // EDIT
            $('.editBtn').click(function() {

                var id = $(this).data('id');
                var name = $(this).data('name');
                var order = $(this).data('order');

                Swal.fire({
                    title: 'Edit Category',
                    html: '<input type="text" id="edit_name" class="swal2-input" value="' + name + '">' +
                        '<input type="number" id="edit_order" class="swal2-input" value="' + order + '">',
                    preConfirm: () => {

                        return {
                            name: $('#edit_name').val(),
                            order: $('#edit_order').val()
                        }

                    }
                }).then((result) => {

                    if (result.isConfirmed) {

                        $.post("<?= base_url('admin/Master_setup/update') ?>", {
                                id: id,
                                category_name: result.value.name,
                                order_number: result.value.order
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