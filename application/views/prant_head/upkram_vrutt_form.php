<!DOCTYPE html>
<html>

<head>
    <title>Upkram Vrutt Form</title>

    <?php $this->load->view('prant_head/include/css'); ?>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <div class="wrapper">

        <?php $this->load->view('prant_head/include/header'); ?>
        <?php $this->load->view('prant_head/include/left'); ?>

        <div class="content-wrapper">

            <section class="content mt-3">
                <div class="container-fluid">

                    <div class="row mb-3">
                        <div class="col-12">
                            <h4>
                                Upkram Vrutt -
                                <?= ($quarter) ? $quarter->quarter : '' ?>
                            </h4>
                        </div>
                    </div>

                    <form id="upkramForm">

                        <input type="hidden" name="quarter_id" value="<?= $quarter->quarter_id ?>">

                        <div class="card">

                            <div class="card-header">
                                <h3 class="card-title">Service Wise Upkram Details</h3>
                            </div>

                            <div class="card-body table-responsive">

                                <table class="table table-bordered table-striped">

                                    <thead class="bg-light">
                                        <tr>
                                            <th>Service</th>
                                            <th width="200">No of Upkram</th>
                                            <th width="200">Beneficiaries</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php foreach ($services as $service): ?>

                                            <tr>

                                                <td>
                                                    <?= $service->service_name ?>
                                                    <input type="hidden"
                                                        name="service_id[]"
                                                        value="<?= $service->service_id ?>">
                                                </td>

                                                <td>
                                                    <input type="number"
                                                        name="no_of_upkram[]"
                                                        class="form-control upkram"
                                                        min="0"
                                                        value="0">
                                                </td>

                                                <td>
                                                    <input type="number"
                                                        name="beneficiaries[]"
                                                        class="form-control beneficiaries"
                                                        min="0"
                                                        value="0">
                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    </tbody>

                                    <tfoot class="bg-light font-weight-bold">
                                        <tr>
                                            <th>Grand Total</th>
                                            <th id="totalUpkram">0</th>
                                            <th id="totalBeneficiaries">0</th>
                                        </tr>
                                    </tfoot>

                                </table>

                            </div>

                            <div class="card-footer text-right">

                                <button type="button"
                                    id="saveDraft"
                                    class="btn btn-primary">

                                    <i class="fas fa-save"></i> Save Draft

                                </button>

                                <button type="button"
                                    id="nextBtn"
                                    class="btn btn-success">

                                    Next <i class="fas fa-arrow-right"></i>

                                </button>

                            </div>

                        </div>

                    </form>

                </div>
            </section>

        </div>

    </div>

    <?php $this->load->view('prant_head/include/js'); ?>

    <script>
        function calculateTotals() {

            let totalUpkram = 0;
            let totalBeneficiaries = 0;

            document.querySelectorAll('.upkram').forEach(function(el) {
                totalUpkram += parseInt(el.value) || 0;
            });

            document.querySelectorAll('.beneficiaries').forEach(function(el) {
                totalBeneficiaries += parseInt(el.value) || 0;
            });

            document.getElementById('totalUpkram').innerText = totalUpkram;
            document.getElementById('totalBeneficiaries').innerText = totalBeneficiaries;

        }

        document.addEventListener('input', function(e) {

            if (
                e.target.classList.contains('upkram') ||
                e.target.classList.contains('beneficiaries')
            ) {
                calculateTotals();
            }

        });


        document.getElementById('saveDraft').addEventListener('click', function() {

            fetch("<?= base_url('prant_head/Upkram_vrutt/save_draft') ?>", {

                    method: "POST",
                    body: new FormData(document.getElementById('upkramForm'))

                })
                .then(res => res.json())
                .then(data => {

                    if (data.status) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Saved',
                            text: data.message
                        }).then(() => {
                            location.reload();
                        });

                    } else {

                        Swal.fire(
                            'Error',
                            data.message,
                            'error'
                        );

                    }

                });

        });


        document.getElementById('nextBtn').addEventListener('click', function() {

            window.location.href =
                "<?= base_url('prant_head/Upkram_vrutt/preview') ?>";

        });


        calculateTotals();
    </script>

</body>

</html>