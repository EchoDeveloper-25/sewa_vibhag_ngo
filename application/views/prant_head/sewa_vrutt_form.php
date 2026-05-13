<!DOCTYPE html>
<html>

<head>
    <title>Sewa Vrutt Form</title>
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
                            <h4>Sewa Vrutt - <?= $current_quarter->quarter ?></h4>
                        </div>
                    </div>

                    <form id="sewaVruttForm">

                        <input type="hidden" name="quarter_id" value="<?= $current_quarter->quarter_id ?>">

                        <div class="card">

                            <div class="card-header">
                                <h3 class="card-title">Service Wise Sewa Details</h3>
                            </div>

                            <div class="card-body table-responsive">

                                <table class="table table-bordered table-striped">

                                    <thead class="bg-light">
                                        <tr>
                                            <th>Service</th>
                                            <th width="150">Till Last</th>
                                            <th width="150">Growth</th>
                                            <th width="150">Current Total</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php foreach ($services as $service): ?>

                                            <tr>

                                                <td>
                                                    <?= $service->service_name ?>
                                                    <input type="hidden" name="service_id[]" value="<?= $service->service_id ?>">
                                                </td>

                                                <td>
                                                    <input type="number" name="till_last[]"
                                                        class="form-control till_last"
                                                        min="0" value="0">
                                                </td>

                                                <td>
                                                    <input type="number" name="growth[]"
                                                        class="form-control growth"
                                                        min="0" value="0">
                                                </td>

                                                <td>
                                                    <input type="number" name="current_total[]"
                                                        class="form-control current_total"
                                                        readonly>
                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    </tbody>

                                    <tfoot class="bg-light font-weight-bold">
                                        <tr>
                                            <th>Grand Total</th>
                                            <th id="totalTillLast">0</th>
                                            <th id="totalGrowth">0</th>
                                            <th id="totalCurrent">0</th>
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

            let totalTill = 0;
            let totalGrowth = 0;
            let totalCurrent = 0;

            document.querySelectorAll('tbody tr').forEach(function(row) {

                let till = parseInt(row.querySelector('.till_last').value) || 0;
                let growth = parseInt(row.querySelector('.growth').value) || 0;

                let current = till + growth;

                row.querySelector('.current_total').value = current;

                totalTill += till;
                totalGrowth += growth;
                totalCurrent += current;

            });

            document.getElementById('totalTillLast').innerText = totalTill;
            document.getElementById('totalGrowth').innerText = totalGrowth;
            document.getElementById('totalCurrent').innerText = totalCurrent;

        }

        document.addEventListener('input', function(e) {

            if (e.target.classList.contains('till_last') ||
                e.target.classList.contains('growth')) {

                calculateTotals();

            }

        });

        calculateTotals();

        document.getElementById('saveDraft').addEventListener('click', function() {

            fetch("<?= base_url('prant_head/Sewa_vrutt/save_draft') ?>", {

                    method: "POST",
                    body: new FormData(document.getElementById('sewaVruttForm'))

                })
                .then(res => res.json())
                .then(data => {

                    Swal.fire({

                        icon: 'success',
                        title: 'Saved',
                        text: data.message

                    }).then(() => {

                        location.reload();

                    });

                });

        });

        document.getElementById('nextBtn').addEventListener('click', function() {

            window.location.href = "<?= base_url('prant_head/Sewa_vrutt/preview') ?>";

        });
    </script>

</body>

</html>