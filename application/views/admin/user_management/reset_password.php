<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo $this->session->userdata('company_name') ?> | Reset Password</title>
    <?php $this->load->view('admin/include/css'); ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

<?php $this->load->view('admin/include/header'); ?>
<?php $this->load->view('admin/include/left'); ?>

<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Reset Password</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <!-- Reset Form Card -->
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Reset User Password</h3>
                </div>

                <form id="resetForm">
                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-4">
                                <label>Select User *</label>
                                <select name="user_id" class="form-control" required>
                                    <option value="">-- Select User --</option>
                                    <?php foreach($users as $user): ?>
                                        <option value="<?php echo $user->id ?>">
                                            <?php echo $user->name ?> (<?php echo $user->email ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label>New Password *</label>
                                <input type="text" name="new_password"
                                       class="form-control" required>
                            </div>

                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-key"></i> Reset
                                </button>
                            </div>

                        </div>

                    </div>
                </form>
            </div>

            <!-- DataTable Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">User List</h3>
                </div>

                <div class="card-body">
                    <table id="userTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Last Updated</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td><?php echo $user->name ?></td>
                                <td><?php echo $user->email ?></td>
                                <td><?php echo $user->updated_at ?></td>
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

<script>
$(document).ready(function(){

    $('#userTable').DataTable();

    $('#resetForm').submit(function(e){
        e.preventDefault();

        $.ajax({
            url: "<?php echo base_url('admin/User_management/reset') ?>",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(response){

                if(response.status){

                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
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
                        html: response.message
                    });

                }
            }
        });

    });

});
</script>

</body>
</html>
