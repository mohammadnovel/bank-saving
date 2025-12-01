<!DOCTYPE html>
<html>

<head>
    <title>Return Analysis</title>
    <style>
        body {
            font-family: sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            bg-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <h1>Return Analysis Report</h1>
    <p>Period: {{ ucfirst($period) }}</p>

    <table>
        <thead>
            <tr>
                <th>Deposito Type</th>
                <th>Yearly Return Rate</th>
                <th>Total Accounts</th>
                <th>Total Balance Managed</th>
                <th>Estimated Annual Return</th>
            </tr>
        </thead>
        <tbody>
            @foreach($analysis as $row)
                <tr>
                    <td>{{ $row->type }}</td>
                    <td>{{ number_format($row->yearly_return * 100, 2) }}%</td>
                    <td>{{ $row->total_accounts }}</td>
                    <td>Rp {{ number_format($row->total_balance, 2) }}</td>
                    <td>Rp {{ number_format($row->total_balance * $row->yearly_return, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>