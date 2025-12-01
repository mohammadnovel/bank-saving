<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Transaction;
use App\Models\Account;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransactionsExport; // We'll need to create this
use App\Exports\ReturnAnalysisExport; // And this
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $users = User::role('Customer')->get();
        return view('reports.index', compact('users'));
    }

    public function generateAnnualReport(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'year' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'format' => 'required|in:pdf,excel',
        ]);

        $user = User::findOrFail($request->user_id);
        $year = $request->year;

        // Fetch user's accounts and transactions for the year
        $accounts = $user->accounts;
        $transactions = Transaction::whereHas('account', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->whereYear('transaction_date', $year)->get();

        $data = [
            'user' => $user,
            'year' => $year,
            'accounts' => $accounts,
            'transactions' => $transactions,
        ];

        if ($request->format === 'pdf') {
            $pdf = Pdf::loadView('reports.annual_pdf', $data);
            return $pdf->download("annual_report_{$user->id}_{$year}.pdf");
        } else {
            // Simple Excel export logic (using a dedicated Export class is better, but inline for simplicity if possible, or create class)
            // Let's create a simple Export class on the fly or use a generic one.
            // For now, let's assume we'll create App\Exports\AnnualReportExport
            return Excel::download(new \App\Exports\AnnualReportExport($data), "annual_report_{$user->id}_{$year}.xlsx");
        }
    }

    public function generateReturnAnalysis(Request $request)
    {
        $request->validate([
            'period' => 'required|in:monthly,quarterly,yearly',
            'format' => 'required|in:pdf,excel',
        ]);

        // Logic to calculate returns (simplified for demo)
        // Group accounts by deposito type and sum balances/returns
        $analysis = DB::table('accounts')
            ->join('deposito_types', 'accounts.deposito_type_id', '=', 'deposito_types.id')
            ->select(
                'deposito_types.name as type',
                'deposito_types.yearly_return',
                DB::raw('COUNT(accounts.id) as total_accounts'),
                DB::raw('SUM(accounts.balance) as total_balance')
            )
            ->groupBy('deposito_types.id', 'deposito_types.name', 'deposito_types.yearly_return')
            ->get();

        $data = [
            'period' => $request->period,
            'analysis' => $analysis,
        ];

        if ($request->format === 'pdf') {
            $pdf = Pdf::loadView('reports.return_analysis_pdf', $data);
            return $pdf->download("return_analysis_{$request->period}.pdf");
        } else {
            return Excel::download(new \App\Exports\ReturnAnalysisExport($data), "return_analysis_{$request->period}.xlsx");
        }
    }
}
