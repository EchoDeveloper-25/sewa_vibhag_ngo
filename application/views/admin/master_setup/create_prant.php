```html
<!DOCTYPE html>
<html>

<head>
    <title>Prant Management</title>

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


                    <!-- ADD Prant -->

                    <div class="card card-primary">

                        <div class="card-header">
                            <h3 class="card-title">Add Prant</h3>
                        </div>

                        <form id="prantForm">

                            <div class="card-body">

                                <div class="row">

                                    <div class="col-md-3">

                                        <label>Kshetra *</label>

                                        <select name="kshetra_id" class="form-control" required>

                                            <option value="">Select Kshetra</option>

                                            <?php foreach ($kshetra as $k) { ?>

                                                <option value="<?= $k->id ?>">
                                                    <?= $k->kshetra_name ?>
                                                </option>

                                            <?php } ?>

                                        </select>

                                    </div>

                                    <div class="col-md-3">
                                        <label>Prant Name *</label>
                                        <input type="text" name="prant_name" class="form-control" required>
                                    </div>

                                    <div class="col-md-3">
                                        <label>Description</label>
                                        <input type="text" name="description" class="form-control">
                                    </div>

                                    <div class="col-md-3 d-flex align-items-end">
                                        <button type="submit" class="btn btn-success w-100">
                                            Save
                                        </button>
                                    </div>

                                </div>

                            </div>

                        </form>

                    </div>



                    <!-- LIST -->

                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">Prant List</h3>
                        </div>

                        <div class="card-body">

                            <table id="prantTable" class="table table-bordered table-striped">

                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Kshetra</th>
                                        <th>Prant Name</th>
                                        <th>Description</th>
                                        <!-- <th width="150">Action</th> -->
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($prant as $key => $row): ?>

                                        <tr>

                                            <td><?= $key + 1 ?></td>

                                            <td><?= $row->kshetra_name ?></td>
                                            <td><?= $row->prant_name ?></td>

                                            <td><?= $row->description ?></td>

                                            <!-- <td>

                                                <button class="btn btn-info btn-sm editBtn"
                                                    data-id="<?= $row->id ?>"
                                                    data-name="<?= $row->prant_name ?>"
                                                    data-desc="<?= $row->description ?>">
                                                    Edit
                                                </button>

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

            $('#prantTable').DataTable();


            // SAVE

            $('#prantForm').submit(function(e) {

                e.preventDefault();

                $.ajax({

                    url: "<?= base_url('admin/Master_setup/store_prant') ?>",
                    type: "POST",
                    data: $(this).serialize(),
                    dataType: "json",

                    success: function(response) {

                        if (response.status) {

                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message
                            }).then(() => {

                                location.reload();

                            });

                        } else {

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message
                            });

                        }

                    },

                    error: function() {

                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: 'Something went wrong'
                        });

                    }

                });

            });

            // EDIT

            // $('.editBtn').click(function() {

            //     var id = $(this).data('id');
            //     var name = $(this).data('name');
            //     var desc = $(this).data('desc');

            //     Swal.fire({

            //         title: 'Edit Kshetra',

            //         html: '<input type="text" id="edit_name" class="swal2-input" value="' + name + '" placeholder="Kshetra Name">' +
            //             '<input type="text" id="edit_desc" class="swal2-input" value="' + desc + '" placeholder="Description">',

            //         showCancelButton: true,

            //         preConfirm: () => {

            //             return {

            //                 name: $('#edit_name').val(),
            //                 desc: $('#edit_desc').val()

            //             }

            //         }

            //     }).then((result) => {

            //         if (result.isConfirmed) {

            //             $.post("<?= base_url('admin/Master_setup/update_kshetra') ?>", {

            //                 id: id,
            //                 kshetra_name: result.value.name,
            //                 description: result.value.desc

            //             }, function(response) {

            //                 if (response.status) {

            //                     Swal.fire('Updated', response.message, 'success')
            //                         .then(() => location.reload());

            //                 } else {

            //                     Swal.fire('Error', response.message, 'error');

            //                 }

            //             }, 'json');

            //         }

            //     });

            // });

        });
    </script>

</body>

</html>
```