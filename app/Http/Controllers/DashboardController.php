<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::role('Customer')->count(),
            'total_accounts' => Account::count(),
            'active_accounts' => Account::where('status', 'active')->count(),
            'total_balance' => Account::where('status', 'active')->sum('balance'),
            'total_deposits' => Transaction::where('type', 'deposit')->sum('amount'),
            'total_withdrawals' => Transaction::where('type', 'withdraw')->sum('amount'),
            'recent_transactions' => Transaction::with('account.user')
                ->latest('transaction_date')
                ->limit(10)
                ->get(),
        ];

        return view('dashboard', compact('stats'));
    }
}
