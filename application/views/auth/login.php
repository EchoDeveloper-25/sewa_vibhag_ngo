<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        <?php echo $this->session->userdata('company_name') ?>
        | Login
    </title>

    <?php $this->load->view('admin/include/css') ?>

    <style>

        #back{
            background-image: url('<?= base_url() ?>media/images/bak_img.jpg');
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }

        .toggle-password{
            cursor:pointer;
        }

    </style>

</head>

<body class="hold-transition login-page" id="back">

<div class="login-box">

    <div class="card card-outline card-primary">

        <div class="card-header text-center">

            <a href="#" class="h3">
                <b>
                    <?php echo $this->session->userdata('company_name') ?>
                </b>
            </a>

        </div>

        <div class="card-body">

            <?php if ($_REQUEST['msg'] == 'invalid') { ?>

                <div class="alert alert-danger">
                    Invalid Login Details !!
                </div>

            <?php } ?>

            <?php if ($_REQUEST['msg'] == 'emailerror') { ?>

                <div class="alert alert-danger">
                    OTP Email Sending Failed !!
                </div>

            <?php } ?>

            <p class="login-box-msg">
                Sign in to start your session
            </p>

            <form action="<?= base_url() ?>login/auth"
                  method="post">

                <!-- EMAIL -->

                <div class="input-group mb-3">

                    <input type="email"
                           class="form-control"
                           name="email_id"
                           value="<?= set_value('email_id') ?>"
                           placeholder="Enter Email">

                    <div class="input-group-append">

                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>

                    </div>

                </div>

                <span style="color:red">
                    <?= form_error('email_id') ?>
                </span>

                <!-- PASSWORD -->

                <div class="input-group mb-3">

                    <input type="password"
                           class="form-control"
                           name="password"
                           id="password"
                           placeholder="Password">

                    <div class="input-group-append">

                        <div class="input-group-text toggle-password"
                             onclick="togglePassword()">

                            <span class="fas fa-eye"
                                  id="eyeIcon"></span>

                        </div>

                    </div>

                </div>

                <span style="color:red">
                    <?= form_error('password') ?>
                </span>

                <div class="row">

                    <div class="col-12">

                        <button type="submit"
                                class="btn btn-primary btn-block">

                            Sign In & Send OTP

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

<?php $this->load->view('admin/include/js') ?>

<script>

function togglePassword()
{
    var password = document.getElementById("password");

    var eyeIcon = document.getElementById("eyeIcon");

    if(password.type === "password")
    {
        password.type = "text";

        eyeIcon.classList.remove("fa-eye");

        eyeIcon.classList.add("fa-eye-slash");
    }
    else
    {
        password.type = "password";

        eyeIcon.classList.remove("fa-eye-slash");

        eyeIcon.classList.add("fa-eye");
    }
}

</script>

</body>
</html>