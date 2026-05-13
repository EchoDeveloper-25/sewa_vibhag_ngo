<!DOCTYPE html>
<html>

<head>
    <title>Services</title>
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
                            <h3 class="card-title">Add Service</h3>
                        </div>

                        <form id="serviceForm">
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-md-3">
                                        <label>Category *</label>
                                        <select name="category_id" class="form-control" required>
                                            <option value="">-- Select Category --</option>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?= $cat->category_id ?>"><?= $cat->category_name ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label>Service Name *</label>
                                        <input type="text" name="service_name" class="form-control" required>
                                    </div>

                                    <div class="col-md-3">
                                        <label>Unit Type *</label>
                                        <select name="unit_type" class="form-control" required>
                                            <option value="">-- Select --</option>
                                            <option value="number">Number</option>
                                            <option value="person">Person</option>
                                            <option value="event">Event</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label>Module *</label>
                                        <select name="module" class="form-control" required>
                                            <option value="">-- Select --</option>
                                            <option value="upkram">Upkram</option>
                                            <option value="sewa">Sewa</option>
                                        </select>
                                    </div>

                                    <div class="col-md-1 d-flex align-items-end">
                                        <button type="submit" class="btn btn-success w-100">Save</button>
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Service List</h3>
                        </div>

                        <div class="card-body">
                            <table id="serviceTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Category</th>
                                        <th>Aayam</th>
                                        <th>Unit</th>
                                        <th>Module</th>
                                        <th>Status</th>
                                        <th width="150">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($services as $key => $srv): ?>
                                        <tr>
                                            <td><?= $key + 1 ?></td>
                                            <td><?= $srv->category_name ?></td>
                                            <td><?= $srv->service_name ?></td>
                                            <td><?= ucfirst($srv->unit_type) ?></td>
                                            <td><?= ucfirst($srv->module) ?></td>
                                            <td>
                                                <?php if ($srv->status == 'active'): ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Disabled</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <button class="btn btn-info btn-sm editBtn"
                                                    data-id="<?= $srv->service_id  ?>"
                                                    data-cat="<?= $srv->category_id ?>"
                                                    data-name="<?= $srv->service_name ?>"
                                                    data-unit="<?= $srv->unit_type ?>"
                                                    data-module="<?= $srv->module ?>">
                                                    Edit
                                                </button>

                                                <?php if ($srv->status == 'active'): ?>
                                                    <button class="btn btn-warning btn-sm disableBtn"
                                                        data-id="<?= $srv->service_id  ?>">
                                                        Disable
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

            $('#serviceTable').DataTable();

            $('#serviceForm').submit(function(e) {
                e.preventDefault();

                $.post("<?= base_url('admin/Master_setup/store_services') ?>",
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

            // DISABLE
            $('.disableBtn').click(function() {

                var id = $(this).data('id');

                Swal.fire({
                    title: 'Disable this service?',
                    icon: 'warning',
                    showCancelButton: true
                }).then((result) => {

                    if (result.isConfirmed) {

                        $.post("<?= base_url('admin/Master_setup/disable') ?>", {
                                id: id
                            },
                            function(response) {

                                if (response.status) {
                                    Swal.fire('Disabled', response.message, 'success')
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
                var cat = $(this).data('cat');
                var name = $(this).data('name');
                var unit = $(this).data('unit');
                var modules = $(this).data('module');

                Swal.fire({
                    title: 'Edit Service',
                    html: '<select id="edit_cat" class="swal2-input"><?php foreach ($categories as $cat): ?><option value="<?= $cat->category_id ?>"><?= $cat->category_name ?></option><?php endforeach; ?></select>' +
                        '<input type="text" id="edit_name" class="swal2-input" value="' + name + '">' +
                        '<select id="edit_unit" class="swal2-input">' +
                        '<option value="number">Number</option>' +
                        '<option value="person">Person</option>' +
                        '<option value="event">Event</option>' +
                        '</select>' +
                        '<select id="edit_module" class="swal2-input">' +
                        '<option value="upkram">Upkram</option>' +
                        '<option value="sewa">Sewa</option>' +
                        '</select>',
                    didOpen: () => {
                        $('#edit_cat').val(cat);
                        $('#edit_unit').val(unit);
                        $('#edit_module').val(modules);
                    },
                    preConfirm: () => {
                        return {
                            category_id: $('#edit_cat').val(),
                            service_name: $('#edit_name').val(),
                            unit_type: $('#edit_unit').val(),
                            module: $('#edit_module').val()
                        }
                    }
                }).then((result) => {

                    if (result.isConfirmed) {

                        $.post("<?= base_url('admin/Master_setup/update_services') ?>", {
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