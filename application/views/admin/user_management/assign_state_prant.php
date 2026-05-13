<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $this->session->userdata('company_name') ?> | Assign State</title>

    <?php $this->load->view('admin/include/css'); ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

<?php $this->load->view('admin/include/header'); ?>
<?php $this->load->view('admin/include/left'); ?>

<div class="content-wrapper">

    <!-- Page Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Assign State / Prant</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active">Assign State</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">State Assignment List</h3>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table id="assignTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>User Name</th>
                                    <th>Current State</th>
                                    <th>New State</th>
                                    <th width="180">Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php foreach($users as $user): ?>
                                <tr>

                                    <td><?= $user->name ?></td>

                                    <td>
                                        <?php if($user->state_name): ?>
                                            <span class="badge bg-success">
                                                <?= $user->state_name ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">
                                                Not Assigned
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <select class="form-select new_state"
                                                data-id="<?= $user->id ?>">
                                            <option value="">-- Select State --</option>
                                            <?php foreach($states as $state): ?>
                                                <option value="<?= $state->state_id ?>">
                                                    <?= $state->state_name ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>

                                    <td>
                                        <button class="btn btn-success btn-sm updateBtn"
                                                data-id="<?= $user->id ?>">
                                            <i class="fas fa-sync"></i> Update
                                        </button>

                                        <button class="btn btn-danger btn-sm removeBtn"
                                                data-id="<?= $user->id ?>">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </td>

                                </tr>
                                <?php endforeach; ?>

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </section>

</div>

<?php $this->load->view('admin/include/footer'); ?>
</div>

<?php $this->load->view('admin/include/js'); ?>

<script>

$(document).ready(function(){

    $('#assignTable').DataTable();

    // UPDATE STATE
    $('.updateBtn').click(function(){

        var user_id  = $(this).data('id');
        var state_id = $('.new_state[data-id="'+user_id+'"]').val();

        if(state_id == ''){
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Please select new state!'
            });
            return;
        }

        $.ajax({
            url: base_url + 'admin/User_management/update_state_prant',
            type: "POST",
            data: {user_id:user_id, state_id:state_id},
            dataType: "json",
            success: function(response){

                if(response.status){

                    Swal.fire({
                        icon: 'success',
                        title: 'Updated',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });

                    setTimeout(function(){
                        location.reload();
                    },2000);

                } else {

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message
                    });

                }
            }
        });

    });

    // REMOVE STATE
    $('.removeBtn').click(function(){

        var user_id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "State will be removed!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, Remove'
        }).then((result) => {

            if(result.isConfirmed){

                $.ajax({
                    url: base_url + 'admin/User_management/remove_state_prant',
                    type: "POST",
                    data: {user_id:user_id},
                    dataType: "json",
                    success: function(response){

                        if(response.status){

                            Swal.fire({
                                icon: 'success',
                                title: 'Removed',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });

                            setTimeout(function(){
                                location.reload();
                            },2000);

                        } else {

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message
                            });

                        }

                    }
                });

            }

        });

    });

});
</script>

</body>
</html>
