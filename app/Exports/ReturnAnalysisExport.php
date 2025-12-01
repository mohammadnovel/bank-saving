<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReturnAnalysisExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data['analysis'];
    }

    public function headings(): array
    {
        return [
            'Deposito Type',
            'Yearly Return Rate',
            'Total Accounts',
            'Total Balance Managed',
            'Estimated Annual Return',
        ];
    }

    public function map($row): array
    {
        return [
            $row->type,
            $row->yearly_return,
            $row->total_accounts,
            $row->total_balance,
            $row->total_balance * $row->yearly_return,
        ];
    }
}
