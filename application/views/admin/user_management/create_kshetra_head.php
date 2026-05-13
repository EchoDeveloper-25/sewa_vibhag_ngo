<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Kshetra Head Management</title>

    <?php $this->load->view('admin/include/css'); ?>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <div class="wrapper">

        <?php $this->load->view('admin/include/header'); ?>
        <?php $this->load->view('admin/include/left'); ?>


        <div class="content-wrapper">


            <div class="content-header">

                <div class="container-fluid">

                    <h3>Kshetra Head Management</h3>

                </div>

            </div>


            <section class="content">

                <div class="container-fluid">


                    <div class="card">

                        <div class="card-header">

                            <h3 class="card-title">Kshetra Head List</h3>

                            <button class="btn btn-primary btn-sm float-right"
                                data-toggle="modal"
                                data-target="#createModal">

                                + Create Kshetra Head

                            </button>

                        </div>


                        <div class="card-body">


                            <table class="table table-bordered table-striped" id="kshetraTable">

                                <thead>

                                    <tr>

                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>Kshetra</th>
                                        <th>Status</th>
                                        <th>Action</th>

                                    </tr>

                                </thead>


                                <tbody>

                                    <?php foreach ($kshetra_heads as $row): ?>

                                        <tr>

                                            <td><?= $row->id ?></td>
                                            <td><?= $row->name ?></td>
                                            <td><?= $row->email ?></td>
                                            <td><?= $row->mobile ?></td>
                                            <td><?= $row->kshetra_name ?></td>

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
                                                    data-kshetra="<?= $row->kshetra_id ?>">

                                                    Edit

                                                </button>


                                                <button class="btn btn-warning btn-sm statusBtn"

                                                    data-id="<?= $row->id ?>"
                                                    data-status="<?= $row->status ?>">

                                                    Active / Deactive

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


        <?php $this->load->view('admin/include/footer'); ?>

    </div>

    <?php $this->load->view('admin/include/js'); ?>



    <!-- CREATE MODAL -->

    <div class="modal fade" id="createModal">

        <div class="modal-dialog">

            <div class="modal-content">

                <form id="createForm">

                    <div class="modal-header">

                        <h4>Create Kshetra Head</h4>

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

                            <label>Kshetra</label>

                            <select name="kshetra_id" class="form-control" required>

                                <option value="">Select Kshetra</option>

                                <?php foreach ($kshetras as $k): ?>

                                    <option value="<?= $k->id ?>">

                                        <?= $k->kshetra_name ?>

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

                        <button class="btn btn-success">Save</button>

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

                        <h4>Edit Kshetra Head</h4>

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

                            <label>Kshetra</label>

                            <select name="kshetra_id" id="edit_kshetra" class="form-control">

                                <?php foreach ($kshetras as $k): ?>

                                    <option value="<?= $k->id ?>">

                                        <?= $k->kshetra_name ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                    </div>


                    <div class="modal-footer">

                        <button class="btn btn-success">Update</button>

                    </div>

                </form>

            </div>

        </div>

    </div>




    <script>
        $(document).ready(function() {


            // DataTable

            $('#kshetraTable').DataTable();


            // Password generator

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

                $.ajax({

                    url: "<?= base_url('admin/User_management/store_kshetra_head') ?>",

                    type: "POST",

                    data: $(this).serialize(),

                    dataType: "json",

                    success: function(res) {

                        if (res.status) {

                            Swal.fire({

                                icon: 'success',
                                title: 'Success',
                                text: res.message

                            }).then(() => location.reload());

                        } else {

                            Swal.fire({

                                icon: 'error',
                                title: 'Error',
                                text: res.message

                            });

                        }

                    }

                });

            });




            // OPEN EDIT MODAL

            $('.editBtn').click(function() {

                $('#editModal').modal('show');

                $('#edit_id').val($(this).data('id'));
                $('#edit_name').val($(this).data('name'));
                $('#edit_email').val($(this).data('email'));
                $('#edit_mobile').val($(this).data('mobile'));
                $('#edit_kshetra').val($(this).data('kshetra'));

            });




            // UPDATE

            $('#editForm').submit(function(e) {

                e.preventDefault();

                $.ajax({

                    url: "<?= base_url('admin/User_management/update_kshetra_head') ?>",

                    type: "POST",

                    data: $(this).serialize(),

                    dataType: "json",

                    success: function(res) {

                        if (res.status) {

                            Swal.fire({

                                icon: 'success',
                                title: 'Updated',
                                text: res.message

                            }).then(() => location.reload());

                        } else {

                            Swal.fire('Error', res.message, 'error');

                        }

                    }

                });

            });




            // ACTIVE / DEACTIVE

            $('.statusBtn').click(function() {

                var id = $(this).data('id');
                var status = $(this).data('status');

                Swal.fire({

                    title: 'Change Status?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes'

                }).then((result) => {

                    if (result.isConfirmed) {

                        $.post("<?= base_url('admin/User_management/change_status_kshetra_head') ?>",

                            {
                                id: id,
                                status: status
                            },

                            function(res) {

                                if (res.status) {

                                    Swal.fire('Success', res.message, 'success')
                                        .then(() => location.reload());

                                }

                            }, "json");

                    }

                });

            });


        });
    </script>


</body>

</html>