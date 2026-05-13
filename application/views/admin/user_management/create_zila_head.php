```html
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Zila Head Management</title>

    <?php $this->load->view('admin/include/css') ?>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <div class="wrapper">

        <?php $this->load->view('admin/include/header') ?>
        <?php $this->load->view('admin/include/left') ?>

        <div class="content-wrapper">
            <div class="content-header">

                <div class="container-fluid">

                    <h3>Zila Head Management</h3>

                </div>

            </div>

            <section class="content mt-3">

                <div class="container-fluid">

                    <div class="card">

                        <div class="card-header">

                            <h3 class="card-title">Zila Head List</h3>

                            <button class="btn btn-primary btn-sm float-right"
                                data-toggle="modal"
                                data-target="#createModal">

                                + Create Zila Head

                            </button>

                        </div>

                        <div class="card-body">

                            <table id="zilaHeadTable" class="table table-bordered table-striped">

                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>Kshetra</th>
                                        <th>Prant</th>
                                        <th>Zila</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($zila_heads as $row): ?>

                                        <tr>
                                            <td><?= $row->id ?></td>
                                            <td><?= $row->name ?></td>
                                            <td><?= $row->email ?></td>
                                            <td><?= $row->mobile ?></td>
                                            <td><?= $row->kshetra_id ?></td>
                                            <td><?= $row->prant_name ?></td>
                                            <td><?= $row->zila_name ?></td>

                                            <td>
                                                <?php if ($row->status == 'active'): ?>
                                                    <span class="badge badge-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger">Inactive</span>
                                                <?php endif; ?>
                                            </td>

                                            <td>

                                                <button class="btn btn-info btn-sm editBtn"
                                                    data-id="<?= $row->id ?>"
                                                    data-name="<?= $row->name ?>"
                                                    data-email="<?= $row->email ?>"
                                                    data-mobile="<?= $row->mobile ?>"
                                                    data-zila="<?= $row->zila_id ?>">
                                                    Edit
                                                </button>

                                                <button class="btn btn-warning btn-sm statusBtn"
                                                    data-id="<?= $row->id ?>"
                                                    data-status="<?= $row->status ?>">
                                                    Active/Deactive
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


        <!-- CREATE MODAL -->
        <div class="modal fade" id="createModal">

            <div class="modal-dialog">
                <div class="modal-content">

                    <form id="createForm">

                        <div class="modal-header">
                            <h4>Create Zila Head</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>

                        <div class="modal-body">

                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Mobile</label>
                                <input type="number" name="mobile" class="form-control" required>
                            </div>

                            <!-- Kshetra -->
                            <div class="form-group">
                                <label>Kshetra</label>
                                <select id="kshetra" class="form-control">
                                    <option value="">Select Kshetra</option>
                                    <?php foreach ($kshetra as $k): ?>
                                        <option value="<?= $k->id ?>"><?= $k->kshetra_name ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Prant -->
                            <div class="form-group">
                                <label>Prant</label>
                                <select id="prant" class="form-control">
                                    <option value="">Select Prant</option>
                                    <?php foreach ($prants as $p): ?>
                                        <option value="<?= $p->id ?>" data-kshetra="<?= $p->kshetra_id ?>">
                                            <?= $p->prant_name ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Zila -->
                            <div class="form-group">
                                <label>Zila</label>
                                <select name="zila_id" id="zila" class="form-control" required>
                                    <option value="">Select Zila</option>
                                    <?php foreach ($zilas as $z): ?>
                                        <option value="<?= $z->id ?>" data-prant="<?= $z->prant_id ?>">
                                            <?= $z->zila_name ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input type="text" name="password" id="password" class="form-control" readonly>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Save</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>


        <!-- EDIT MODAL -->
        <div class="modal fade" id="editModal">

            <div class="modal-dialog">
                <div class="modal-content">

                    <form id="editForm">

                        <input type="hidden" name="id" id="edit_id">

                        <div class="modal-header">
                            <h4>Edit Zila Head</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>

                        <div class="modal-body">

                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" id="edit_name" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" id="edit_email" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Mobile</label>
                                <input type="number" name="mobile" id="edit_mobile" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Zila</label>
                                <select name="zila_id" id="edit_zila" class="form-control">
                                    <?php foreach ($zilas as $z): ?>
                                        <option value="<?= $z->id ?>">
                                            <?= $z->zila_name ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>


        <?php $this->load->view('admin/include/js') ?>

        <script>
            $('#zilaHeadTable').DataTable();

            // PASSWORD GENERATE
            function generatePassword() {
                var chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
                var pass = "";
                for (var i = 0; i < 8; i++) {
                    pass += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                $('#password').val(pass);
            }
            generatePassword();


            // Kshetra → Prant
            $('#kshetra').change(function() {
                var k = $(this).val();

                $('#prant option').each(function() {
                    $(this).toggle(!k || $(this).data('kshetra') == k);
                });

                $('#prant').val('');
                $('#zila').val('');
            });

            // Prant → Zila
            $('#prant').change(function() {
                var p = $(this).val();

                $('#zila option').each(function() {
                    $(this).toggle(!p || $(this).data('prant') == p);
                });

                $('#zila').val('');
            });


            // CREATE
            $('#createForm').submit(function(e) {
                e.preventDefault();

                $.post(base_url + 'admin/User_management/store_zila_head',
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


            // EDIT OPEN
            $('.editBtn').click(function() {
                $('#edit_id').val($(this).data('id'));
                $('#edit_name').val($(this).data('name'));
                $('#edit_email').val($(this).data('email'));
                $('#edit_mobile').val($(this).data('mobile'));
                $('#edit_zila').val($(this).data('zila'));
                $('#editModal').modal('show');
            });


            // UPDATE
            $('#editForm').submit(function(e) {
                e.preventDefault();

                $.post(base_url + 'admin/User_management/update_zila_head',
                    $(this).serialize(),
                    function(res) {
                        if (res.status) {
                            Swal.fire('Updated', res.message, 'success')
                                .then(() => location.reload());
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    }, 'json');
            });


            // STATUS CHANGE
            $('.statusBtn').click(function() {

                var id = $(this).data('id');
                var status = $(this).data('status');

                Swal.fire({
                    title: 'Change Status?',
                    icon: 'warning',
                    showCancelButton: true
                }).then((result) => {

                    if (result.isConfirmed) {

                        $.post(base_url + 'admin/User_management/change_status_zila_head', {
                                id: id,
                                status: status
                            },
                            function(res) {
                                if (res.status) {
                                    Swal.fire('Success', res.message, 'success')
                                        .then(() => location.reload());
                                } else {
                                    Swal.fire('Error', res.message, 'error');
                                }
                            }, 'json');
                    }
                });
            });
        </script>

</body>

</html>
```