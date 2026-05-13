```html
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Prant Head Management</title>

    <?php $this->load->view('admin/include/css') ?>

</head>


<body class="hold-transition sidebar-mini layout-fixed">

    <div class="wrapper">

        <?php $this->load->view('admin/include/header') ?>
        <?php $this->load->view('admin/include/left') ?>


        <div class="content-wrapper">
            <div class="content-header">

                <div class="container-fluid">

                    <h3>Prant Head Management</h3>

                </div>

            </div>


            <section class="content mt-3">

                <div class="container-fluid">

                    <div class="card">

                        <div class="card-header">

                            <h3 class="card-title">Prant Head List</h3>

                            <button class="btn btn-primary btn-sm float-right"
                                data-toggle="modal"
                                data-target="#createModal">

                                + Create Prant Head

                            </button>

                        </div>


                        <div class="card-body">

                            <table id="prantHeadTable" class="table table-bordered table-striped">

                                <thead>

                                    <tr>

                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>Prant</th>
                                        <th>Status</th>
                                        <th>Action</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php foreach ($prant_heads as $row): ?>

                                        <tr>

                                            <td><?= $row->id ?></td>
                                            <td><?= $row->name ?></td>
                                            <td><?= $row->email ?></td>
                                            <td><?= $row->mobile ?></td>
                                            <td><?= $row->prant_name ?></td>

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
                                                    data-prant="<?= $row->prant_id ?>">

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

                            <h4>Create Prant Head</h4>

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


                            <div class="form-group">

                                <label>Prant</label>

                                <select name="prant_id" class="form-control" required>

                                    <option value="">Select Prant</option>

                                    <?php foreach ($prants as $p): ?>

                                        <option value="<?= $p->id ?>"><?= $p->prant_name ?></option>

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

                            <h4>Edit Prant Head</h4>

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

                                <label>Prant</label>

                                <select name="prant_id" id="edit_prant" class="form-control">

                                    <?php foreach ($prants as $p): ?>

                                        <option value="<?= $p->id ?>"><?= $p->prant_name ?></option>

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
            $('#prantHeadTable').DataTable();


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


            // CREATE

            $('#createForm').submit(function(e) {

                e.preventDefault();

                $.post(base_url + 'admin/User_management/store_prant_head',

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

                $('#edit_prant').val($(this).data('prant'));

                $('#editModal').modal('show');

            });


            // UPDATE

            $('#editForm').submit(function(e) {

                e.preventDefault();

                $.post(base_url + 'admin/User_management/update_prant_head',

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

                        $.post(base_url + 'admin/User_management/change_status_prant_head',

                            {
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