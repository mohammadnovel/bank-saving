<!DOCTYPE html>
<html>

<head>
    <title>Annual Report</title>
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

        h1,
        h2 {
            color: #333;
        }
    </style>
</head>

<body>
    <h1>Annual Report - {{ $year }}</h1>
    <h2>Customer: {{ $user->name }}</h2>
    <p>Email: {{ $user->email }} | Identity: {{ $user->identity_number }}</p>

    <h3>Account Summary</h3>
    <table>
        <thead>
            <tr>
                <th>Account Number</th>
                <th>Type</th>
                <th>Balance</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($accounts as $account)
                <tr>
                    <td>{{ $account->account_number }}</td>
                    <td>{{ $account->depositoType->name }}</td>
                    <td>Rp {{ number_format($account->balance, 2) }}</td>
                    <td>{{ ucfirst($account->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Transaction History</h3>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Account</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Balance After</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->transaction_date }}</td>
                    <td>{{ $transaction->account->account_number }}</td>
                    <td>{{ ucfirst($transaction->type) }}</td>
                    <td>Rp {{ number_format($transaction->amount, 2) }}</td>
                    <td>Rp {{ number_format($transaction->balance_after, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>