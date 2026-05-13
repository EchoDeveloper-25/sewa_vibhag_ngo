<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">

    <title>Sewa Report</title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12px;
            margin: 20px;
        }

        .center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        .red-text {
            text-align: center;
            margin-top: 5px;
        }

        .note {
            text-align: center;
            margin-top: 5px;
        }

        .highlight {
            background: yellow;
            padding: 2px 4px;
        }

        .top-info {
            width: 100%;
            margin-top: 15px;
            margin-bottom: 15px;
        }

        .left-box {
            float: left;
            width: 50%;
        }

        .right-box {
            float: right;
            width: 50%;
            text-align: right;
        }

        .clearfix {
            clear: both;
        }

        .dotted {
            border-bottom: 2px dotted #000;
            display: inline-block;
            min-width: 180px;
            height: 14px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 4px;
        }

        .section-title {
            background: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }

        .footer-line {
            margin-top: 10px;
        }

        .summary-box {
            border: 3px solid #7d5ba6;
            border-radius: 12px;
            padding: 12px;
            margin-top: 15px;
        }

        @media print {
            body {
                margin: 15px;
            }
        }
    </style>
</head>

<body>

    <h3 class="center">ॐ</h3>

    <h3 class="center bold">
        Vishwa Hindu Parishad – Sewa Vibhag
    </h3>

    <h3 class="center">
        <?= date('F, Y', strtotime($quarter->start_date)) ?> – Vrutt Prapatra
    </h3>

    <div class="red-text">
        In this circular, only the service projects/service works run by the
        Sewa Vibhag are to be mentioned.
    </div>

    <div class="note">
        <b>Note:</b>
        Please send the Vrutt Form by
        25<sup>th</sup>
        <?= date('F Y', strtotime($quarter->start_date)) ?>
        through email at
        <span class="highlight">sewa76@gmail.com</span>
    </div>

    <!-- TOP DETAILS -->
    <div class="top-info">

        <div class="left-box">

    <?php if (!empty($prant)) : ?>

        <b>Prant :</b>

        <span class="dotted">
            <?= $prant->prant_name ?>
        </span>

    <?php elseif (!empty($zila)) : ?>

        <b>Zila :</b>

        <span class="dotted">
            <?= $zila->zila_name ?>
        </span>

    <?php else : ?>

        <b>National Report</b>

    <?php endif; ?>

</div>

        <div class="clearfix"></div>

    </div>

    <?php

    $edu           = $grouped_data[1] ?? [];
    $health        = $grouped_data[2] ?? [];
    $social        = $grouped_data[4] ?? [];
    $swavalamban   = $grouped_data[5] ?? [];

    ?>

    <!-- EDUCATION + HEALTH -->

    <table>

        <tr>
            <th colspan="5" class="section-title">EDUCATION</th>
            <th colspan="5" class="section-title">HEALTH</th>
        </tr>

        <tr>

            <th>S.No</th>
            <th>Service</th>
            <th>Till Last</th>
            <th>Growth</th>
            <th>Total</th>

            <th>S.No</th>
            <th>Service</th>
            <th>Till Last</th>
            <th>Growth</th>
            <th>Total</th>

        </tr>

        <?php

        $max = max(count($edu), count($health));

        for ($i = 0; $i < $max; $i++) :

        ?>

            <tr>

                <td><?= isset($edu[$i]) ? $i + 1 : '' ?></td>
                <td><?= $edu[$i]->service_name ?? '' ?></td>
                <td><?= $edu[$i]->till_last ?? '' ?></td>
                <td><?= $edu[$i]->growth ?? '' ?></td>
                <td><?= $edu[$i]->current_total ?? '' ?></td>

                <td><?= isset($health[$i]) ? $i + 1 : '' ?></td>
                <td><?= $health[$i]->service_name ?? '' ?></td>
                <td><?= $health[$i]->till_last ?? '' ?></td>
                <td><?= $health[$i]->growth ?? '' ?></td>
                <td><?= $health[$i]->current_total ?? '' ?></td>

            </tr>

        <?php endfor; ?>

    </table>

    <br>

    <!-- SOCIAL + SWAVALAMBAN -->

    <table>

        <tr>
            <th colspan="5" class="section-title">SOCIAL</th>
            <th colspan="5" class="section-title">SWAVALAMBAN</th>
        </tr>

        <tr>

            <th>S.No</th>
            <th>Service</th>
            <th>Till Last</th>
            <th>Growth</th>
            <th>Total</th>

            <th>S.No</th>
            <th>Service</th>
            <th>Till Last</th>
            <th>Growth</th>
            <th>Total</th>

        </tr>

        <?php

        $max2 = max(count($social), count($swavalamban));

        for ($i = 0; $i < $max2; $i++) :

        ?>

            <tr>

                <td><?= isset($social[$i]) ? $i + 1 : '' ?></td>
                <td><?= $social[$i]->service_name ?? '' ?></td>
                <td><?= $social[$i]->till_last ?? '' ?></td>
                <td><?= $social[$i]->growth ?? '' ?></td>
                <td><?= $social[$i]->current_total ?? '' ?></td>

                <td><?= isset($swavalamban[$i]) ? $i + 1 : '' ?></td>
                <td><?= $swavalamban[$i]->service_name ?? '' ?></td>
                <td><?= $swavalamban[$i]->till_last ?? '' ?></td>
                <td><?= $swavalamban[$i]->growth ?? '' ?></td>
                <td><?= $swavalamban[$i]->current_total ?? '' ?></td>

            </tr>

        <?php endfor; ?>

    </table>

    <div class="summary-box">

        Number of New Sewa Karya :
        .............................................

        <br><br>

        Total Sewa Karya :
        .............................................

    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>

</body>

</html>