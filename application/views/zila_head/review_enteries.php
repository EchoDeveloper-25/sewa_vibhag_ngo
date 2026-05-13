<!DOCTYPE html>
<html>

<head>
    <title>Review Totals (Zila Wise)</title>
    <?php $this->load->view('zila_head/include/css'); ?>

    <style>
        .mismatch {
            background-color: #ffcccc !important;
            font-weight: bold;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <?php $this->load->view('zila_head/include/header'); ?>
    <?php $this->load->view('zila_head/include/left'); ?>

    <div class="content-wrapper">

        <section class="content mt-3">
            <div class="container-fluid">

                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title">Review Quarter Entries (Zila Wise)</h4>
                    </div>

                    <div class="card-body table-responsive">

                        <?php if(empty($quarter_id)): ?>
                            <div class="alert alert-danger">
                                No active quarter data found. Please fill entries first.
                            </div>
                        <?php endif; ?>


                        <!-- ================= UPKRAM ================= -->

                        <h5 class="mb-2">Upkram Summary</h5>

                        <table class="table table-bordered table-striped">

                            <thead class="bg-light">
                                <tr>
                                    <th>Service</th>
                                    <th>No. of Upkram</th>
                                    <th>Beneficiaries</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php
                            $total_upkram = 0;
                            $total_beneficiaries = 0;
                            ?>

                            <?php if (!empty($upkram)): ?>

                                <?php foreach ($upkram as $row):

                                    $total_upkram += $row->total_upkram;
                                    $total_beneficiaries += $row->total_beneficiaries;
                                ?>

                                    <tr>
                                        <td><?= $row->service_name ?></td>
                                        <td><?= $row->total_upkram ?></td>
                                        <td><?= $row->total_beneficiaries ?></td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="3" class="text-center text-danger">
                                        No Upkram Data Found
                                    </td>
                                </tr>

                            <?php endif; ?>

                            </tbody>

                            <tfoot class="bg-light font-weight-bold">
                                <tr>
                                    <th>Total</th>
                                    <th><?= $total_upkram ?></th>
                                    <th><?= $total_beneficiaries ?></th>
                                </tr>
                            </tfoot>

                        </table>


                        <!-- ================= SEWA ================= -->

                        <h5 class="mt-4 mb-2">Sewa Vrutt Summary</h5>

                        <table class="table table-bordered table-striped">

                            <thead class="bg-light">
                                <tr>
                                    <th>Service</th>
                                    <th>Till Last</th>
                                    <th>Growth</th>
                                    <th>Current Total</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php
                            $total_till = 0;
                            $total_growth = 0;
                            $total_current = 0;
                            ?>

                            <?php if (!empty($sewa)): ?>

                                <?php foreach ($sewa as $row):

                                    $total_till += $row->till_last;
                                    $total_growth += $row->growth;
                                    $total_current += $row->current_total;
                                ?>

                                    <tr>
                                        <td><?= $row->service_name ?></td>
                                        <td><?= $row->till_last ?></td>
                                        <td><?= $row->growth ?></td>
                                        <td><?= $row->current_total ?></td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="4" class="text-center text-danger">
                                        No Sewa Data Found
                                    </td>
                                </tr>

                            <?php endif; ?>

                            </tbody>

                            <tfoot class="bg-light font-weight-bold">
                                <tr>
                                    <th>Total</th>
                                    <th><?= $total_till ?></th>
                                    <th><?= $total_growth ?></th>
                                    <th><?= $total_current ?></th>
                                </tr>
                            </tfoot>

                        </table>

                    </div>


                    <!-- ================= FOOTER ================= -->

                    <div class="card-footer d-flex justify-content-end align-items-center">

                        <?php if (!empty($quarter_id)): ?>

                            <?php if (empty($submission) || $submission->status == 'draft'): ?>

                                <a href="<?= base_url('zila_head/upkram_vrutt') ?>"
                                   class="btn btn-warning">

                                    Back to Edit

                                </a>

                                &nbsp;&nbsp;

                                <form id="finalSubmitForm"
                                      action="<?= base_url('zila_head/review_enteries/final_submit/' . $quarter_id) ?>"
                                      method="post"
                                      class="mb-0">

                                    <button type="button"
                                            id="finalSubmitBtn"
                                            class="btn btn-success">

                                        Final Submit

                                    </button>

                                </form>

                            <?php else: ?>

                                <button class="btn btn-success" disabled>
                                    Already Submitted
                                </button>

                            <?php endif; ?>

                        <?php endif; ?>

                    </div>

                </div>
            </div>
        </section>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const submitBtn = document.getElementById("finalSubmitBtn");

    if (submitBtn) {
        submitBtn.addEventListener("click", function () {

            Swal.fire({
                title: "Submit Quarter?",
                text: "After submitting, you cannot edit this quarter data.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Confirm Submit",
                cancelButtonText: "Cancel",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#d33"
            }).then((result) => {

                if (result.isConfirmed) {
                    document.getElementById("finalSubmitForm").submit();
                }

            });

        });
    }
</script>

</body>
</html>