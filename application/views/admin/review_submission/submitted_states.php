<!DOCTYPE html>
<html>

<head>
    <title>Submitted States</title>
    <?php $this->load->view('admin/include/css'); ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

<?php $this->load->view('admin/include/header'); ?>
<?php $this->load->view('admin/include/left'); ?>

<div class="content-wrapper">

<section class="content mt-3">
<div class="container-fluid">

<div class="card">
    <div class="card-header bg-success text-white">
        <h3 class="card-title">Submitted States</h3>
    </div>

    <div class="card-body">

        <table id="submittedTable" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>prant</th>
                    <th>Quarter</th>
                    <th>Submit Time</th>
                    <th width="120">PDF</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($submitted_states as $key => $row): ?>
                <tr>
                    <td><?= $key+1 ?></td>
                    <td><?= $row->prant_name ?></td>
                    <td><?= $row->quarter ?></td>
                    <td><?= date('d-m-Y h:i A', strtotime($row->submitted_at)) ?></td>
                    <td>
                        <a href="<?= base_url('admin/Review_submission/download_pdf/'.$row->submission_id) ?>"
                           target="_blank"
                           class="btn btn-danger btn-sm">
                           <i class="fas fa-file-pdf"></i> PDF
                        </a>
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
</div>

<?php $this->load->view('admin/include/js'); ?>

<script>
$(document).ready(function(){
    $('#submittedTable').DataTable({
        responsive: true
    });
});
</script>

</body>
</html>
