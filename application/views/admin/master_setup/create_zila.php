```html
<!DOCTYPE html>
<html>

<head>
    <title>Zila Management</title>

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

                <!-- ADD ZILA -->

                <div class="card card-primary">

                    <div class="card-header">
                        <h3 class="card-title">Add Zila</h3>
                    </div>

                    <form id="zilaForm">

                        <div class="card-body">

                            <div class="row">

                                <!-- Kshetra -->
                                <div class="col-md-3">
                                    <label>Kshetra *</label>
                                    <select name="kshetra_id" id="kshetra" class="form-control" required>
                                        <option value="">Select Kshetra</option>
                                        <?php foreach ($kshetra as $k) { ?>
                                            <option value="<?= $k->id ?>">
                                                <?= $k->kshetra_name ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <!-- Prant -->
                                <div class="col-md-3">
                                    <label>Prant *</label>
                                    <select name="prant_id" id="prant" class="form-control" required>
                                        <option value="">Select Prant</option>
                                        <?php foreach ($prant as $p) { ?>
                                            <option value="<?= $p->id ?>" data-kshetra="<?= $p->kshetra_id ?>">
                                                <?= $p->prant_name ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <!-- Zila Name -->
                                <div class="col-md-3">
                                    <label>Zila Name *</label>
                                    <input type="text" name="zila_name" class="form-control" required>
                                </div>

                                <!-- Description -->
                                <div class="col-md-3">
                                    <label>Description</label>
                                    <input type="text" name="description" class="form-control">
                                </div>

                                <!-- Button -->
                                <div class="col-md-3 mt-3 d-flex align-items-end">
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
                        <h3 class="card-title">Zila List</h3>
                    </div>

                    <div class="card-body">

                        <table id="zilaTable" class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Kshetra</th>
                                    <th>Prant</th>
                                    <th>Zila Name</th>
                                    <th>Description</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($zila as $key => $row): ?>

                                    <tr>
                                        <td><?= $key + 1 ?></td>
                                        <td><?= $row->kshetra_name ?></td>
                                        <td><?= $row->prant_name ?></td>
                                        <td><?= $row->zila_name ?></td>
                                        <td><?= $row->description ?></td>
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

    $('#zilaTable').DataTable();

    // ✅ Dependent Prant Filter (Kshetra Wise)
    $('#kshetra').change(function() {
        var kshetra_id = $(this).val();

        $('#prant option').each(function() {
            var p_kshetra = $(this).data('kshetra');

            if (!kshetra_id || p_kshetra == kshetra_id) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });

        $('#prant').val('');
    });


    // ✅ SAVE ZILA
    $('#zilaForm').submit(function(e) {

        e.preventDefault();

        $.ajax({
            url: "<?= base_url('admin/Master_setup/store_zila') ?>",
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

});
</script>

</body>
</html>
```
