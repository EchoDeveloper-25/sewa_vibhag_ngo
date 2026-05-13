<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Upkram Vrutt Form</title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 14px;
            margin: 25px;
        }

        .center {
            text-align: center;
        }

        .red-text {
            color: #c00000;
            font-size: 13px;
            margin-top: 8px;
        }

        .note {
            margin-top: 6px;
        }

        .highlight {
            background: yellow;
            padding: 2px 4px;
        }

        .prant-line {
            margin-top: 15px;
            font-weight: bold;
        }

        .dotted {
            display: inline-block;
            border-bottom: 2px dotted #000;
            width: 100px;
            height: 16px;
            vertical-align: middle;
        }

        .quote-line {
            text-align: center;
            margin: 15px 0;
            font-style: italic;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            text-align: center;
            font-weight: bold;
        }

        .section {
            font-weight: bold;
        }

        .total {
            font-weight: bold;
        }

        @media print {
            body {
                margin: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- OM -->
    <h3 class="center">ॐ</h3>

    <!-- Main Heading -->
    <h2 class="center">Vishwa Hindu Parishad – Sewa Vibhag</h2>

    <h3 class="center">
        <?= date('F', strtotime($quarter->start_date)) ?> –
        <?= date('Y', strtotime($quarter->start_date)) ?> –
        Upakram Vrutt Form
    </h3>

    <!-- Red Instruction Line -->
    <div class="red-text center">
        In addition to the given upakramas, if any special work has been done, then you can write separately the name and the number of people served.
    </div>

    <!-- Note Line -->
    <div class="note center">
        <b>Note:</b> Please send the Upkram Vrutt Form by 25<sup>th</sup>
        <?= date('F Y', strtotime($quarter->start_date)) ?>
        through email at <span class="highlight">sewa76@gmail.com</span>.
    </div>

    <!-- Prant Line -->
    <div style="width:100%; overflow:hidden; margin-bottom:15px;">

        <div style="float:left;">
            <b>Prant :</b>
            <span class="dotted">
                <?= $prant->prant_name ?>
            </span>
        </div>

        <div style="float:right;">
            <b>Zila :</b>
            <span class="dotted">
                <?= $zila->zila_name ?>
            </span>
        </div>

    </div>
    <!-- Quoted Line -->
    <div class="quote-line">
        "Service Activities Performed at Intervals Greater Than Weekly"
    </div>

    <!-- TABLE START -->
    <table>

        <tr>
            <th width="20%">Aayam</th>
            <th width="40%">Service (Prakar)</th>
            <th width="15%">No. of Upkram</th>
            <th width="25%">Mahanagar/District (Beneficiaries)</th>
        </tr>

        <?php
        $grand_total_upkram = 0;
        $grand_total_benef  = 0; ?>

        <?php foreach ($grouped_data as $services):

    $section_upkram = 0;
    $section_benef = 0;
    $rowspan = count($services) + 1;
?>

<tr>
    <td rowspan="<?= $rowspan ?>" class="section">
        <?= $services[0]->aayam ?>
    </td>
</tr>

<?php foreach ($services as $row):

    $section_upkram += $row->total_upkram;
    $section_benef  += $row->beneficiaries;
?>

<tr>
    <td><?= $row->service_name ?></td>
    <td align="center"><?= $row->total_upkram ?></td>
    <td align="center"><?= $row->beneficiaries ?></td>
</tr>

<?php endforeach; ?>

            <tr class="total">
                <td colspan="2">Total</td>
                <td align="center"><?= $section_upkram ?></td>
                <td align="center"><?= $section_benef ?></td>
            </tr>

        <?php
            $grand_total_upkram += $section_upkram;
            $grand_total_benef  += $section_benef;

        endforeach;
        ?>

        <tr class="total">
            <td colspan="2">Grand Total</td>
            <td align="center"><?= $grand_total_upkram ?></td>
            <td align="center"><?= $grand_total_benef ?></td>
        </tr>

    </table>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>

</body>

</html>