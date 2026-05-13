<!DOCTYPE html>
<html>
<head>
    <title>State Submission Report</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 40px;
            color: #000;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
        }

        .header p {
            margin: 5px 0;
            font-size: 13px;
        }

        hr {
            margin: 20px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }

        table th {
            background-color: #f2f2f2;
            width: 30%;
        }

        .footer {
            margin-top: 50px;
            text-align: right;
        }

        .signature {
            margin-top: 60px;
        }

        @media print {
            button {
                display: none;
            }
        }
    </style>

</head>

<body>

    <div class="header">
        <h2>Prant Submission Report</h2>
        <p>Generated on: <?= date('d-m-Y h:i A') ?></p>
    </div>

    <hr>

    <table>
        <tr>
            <th>Prant Name</th>
            <td><?= $submission->prant_name ?></td>
        </tr>

        <tr>
            <th>Quarter</th>
            <td><?= $submission->quarter ?></td>
        </tr>

        <tr>
            <th>Submitted At</th>
            <td><?= date('d-m-Y h:i A', strtotime($submission->submitted_at)) ?></td>
        </tr>
    </table>

    <div class="signature">
        <p>______________________________</p>
        <p>Authorized Signature</p>
    </div>

    <div class="footer">
        <button onclick="window.print()">Print</button>
    </div>

</body>
</html>
