<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AnnualReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        // Combine accounts and transactions for a single sheet, or just export transactions
        // For simplicity, let's export transactions
        return $this->data['transactions'];
    }

    public function headings(): array
    {
        return [
            'Date',
            'Account Number',
            'Type',
            'Amount',
            'Balance After',
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->transaction_date,
            $transaction->account->account_number,
            ucfirst($transaction->type),
            $transaction->amount,
            $transaction->balance_after,
        ];
    }
}
