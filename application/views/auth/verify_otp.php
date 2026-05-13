<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>OTP Verification</title>

    <?php $this->load->view('admin/include/css') ?>

</head>

<body class="hold-transition login-page">

<div class="login-box">

    <div class="card card-outline card-success">

        <div class="card-header text-center">

            <h3>
                OTP Verification
            </h3>

        </div>

        <div class="card-body">

            <?php if ($_REQUEST['msg'] == 'invalidotp') { ?>

                <div class="alert alert-danger">
                    Invalid OTP !!
                </div>

            <?php } ?>

            <p class="login-box-msg">
                Enter OTP sent to your email
            </p>

            <form action="<?= base_url() ?>login/otp_verify"
                  method="post">

                <div class="input-group mb-3">

                    <input type="text"
                           class="form-control"
                           name="otp"
                           maxlength="6"
                           placeholder="Enter OTP"
                           required>

                    <div class="input-group-append">

                        <div class="input-group-text">

                            <span class="fas fa-key"></span>

                        </div>

                    </div>

                </div>

                <button type="submit"
                        class="btn btn-success btn-block">

                    Verify OTP

                </button>

            </form>

        </div>

    </div>

</div>

<?php $this->load->view('admin/include/js') ?>

</body>
</html>