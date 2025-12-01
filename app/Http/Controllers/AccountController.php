<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    /**
     * Get all accounts
     * 
     * Retrieve all accounts. Admin can see all accounts, customers can only see their own.
     * 
     * @group Account Management
     * @authenticated
     * 
     * @response 200 scenario="Success" [
     *   {
     *     "id": 1,
     *     "user_id": 2,
     *     "deposito_type_id": 1,
     *     "balance": "10000000.00",
     *     "open_date": "2023-06-01",
     *     "status": "active",
     *     "user": {
     *       "id": 2,
     *       "name": "Budi Santoso",
     *       "email": "budi@example.com"
     *     },
     *     "deposito_type": {
     *       "id": 1,
     *       "name": "Gold Saver",
     *       "yearly_return": "0.0600"
     *     }
     *   }
     * ]
     */
    public function index()
    {
        $user = Auth::user();
        if ($user->hasRole('Admin')) {
            return Account::with(['user', 'depositoType'])->get();
        }
        return $user->accounts()->with('depositoType')->get();
    }

    /**
     * Open a new account
     * 
     * Create a new deposito account. Customers can create accounts for themselves, 
     * Admins can create accounts for any user.
     * 
     * @group Account Management
     * @authenticated
     * 
     * @bodyParam deposito_type_id integer required The ID of the deposito type. Example: 1
     * @bodyParam balance number required The initial deposit amount. Example: 10000000
     * @bodyParam user_id integer The user ID (Admin only). Example: 2
     * 
     * @response 201 scenario="Success" {
     *   "message": "Account created",
     *   "data": {
     *     "id": 1,
     *     "user_id": 2,
     *     "deposito_type_id": 1,
     *     "balance": "10000000.00",
     *     "open_date": "2023-12-01",
     *     "status": "active"
     *   }
     * }
     */
    public function store(Request $request)
    {
        // Admin opens account for customer, or customer opens for self?
        // Assuming Admin does it or Customer does it.
        $request->validate([
            'deposito_type_id' => 'required|exists:deposito_types,id',
            'balance' => 'required|numeric|min:0',
            'user_id' => 'nullable|exists:users,id', // Required if Admin
        ]);

        $userId = Auth::id();
        if (Auth::user()->hasRole('Admin') && $request->user_id) {
            $userId = $request->user_id;
        }

        $account = Account::create([
            'user_id' => $userId,
            'deposito_type_id' => $request->deposito_type_id,
            'balance' => $request->balance,
            'open_date' => Carbon::now(),
            'status' => 'active',
        ]);

        return response()->json(['message' => 'Account created', 'data' => $account], 201);
    }

    /**
     * Withdraw from account
     * 
     * Process withdrawal and close the account. Calculates the ending balance using the formula:
     * **Ending Balance = Starting Balance × Duration (months) × (Yearly Return / 12)**
     * 
     * This is a non-standard formula where ending_balance represents the interest earned,
     * and total_payout is the sum of principal + interest.
     * 
     * @group Account Management
     * @authenticated
     * 
     * @bodyParam account_id integer required The ID of the account to withdraw from. Example: 1
     * @bodyParam withdraw_date date Optional withdrawal date (defaults to today). Example: 2023-12-01
     * 
     * @response 200 scenario="Success - 6 months, 6% return" {
     *   "status": "success",
     *   "data": {
     *     "account_id": 1,
     *     "start_balance": 10000000,
     *     "duration_months": 6,
     *     "yearly_return_rate": 0.06,
     *     "ending_balance": 300000.00,
     *     "total_payout": 10300000.00
     *   }
     * }
     * 
     * @response 422 scenario="Account already closed" {
     *   "message": "Account already closed"
     * }
     * 
     * @response 403 scenario="Unauthorized" {
     *   "message": "Unauthorized"
     * }
     */
    public function withdraw(Request $request)
    {
        $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'withdraw_date' => 'nullable|date', // Removed after_or_equal:today for flexibility in testing
        ]);

        $account = Account::with('depositoType')->findOrFail($request->account_id);

        // Permission check
        if (!Auth::user()->hasRole('Admin') && $account->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($account->status === 'closed') {
            return response()->json(['message' => 'Account already closed'], 422);
        }

        $withdrawDate = $request->withdraw_date ? Carbon::parse($request->withdraw_date) : Carbon::now();
        $openDate = Carbon::parse($account->open_date);

        // Calculate full months difference
        $months = $openDate->diffInMonths($withdrawDate);

        // Rumus Wajib (Non-Standar): 
        // Ending Balance = Starting Balance * Jumlah Bulan * (Yearly Return / 12)
        $yearlyReturn = $account->depositoType->yearly_return;
        $startingBalance = $account->balance;

        // If months is 0, ending balance is 0? Or just return principal?
        // The formula implies interest only? "Ending Balance = ..." usually means the final amount the user gets.
        // But "Starting Balance * ..." looks like Interest calculation.
        // If Ending Balance = Interest, then Principal is lost? 
        // The prompt says: "Withdrawal harus menghitung Ending Balance. Rumus Wajib: Ending Balance = Starting Balance * Jumlah Bulan * (Yearly Return / 12)"
        // This formula calculates INTEREST. 
        // If "Ending Balance" literally means the final money in hand, then it should be Principal + Interest.
        // However, the prompt explicitly says "Ending Balance = [Formula]".
        // If I follow it strictly, Ending Balance is just the interest.
        // BUT, usually "Ending Balance" means the total money in the account.
        // Let's look at the example in the spec I wrote:
        // "Ending Balance: 300,000" (from 10jt). This is clearly just the interest.
        // "Total Payout: 10,300,000".
        // I will return "ending_balance" as the result of the formula, and maybe "total_payout" as principal + ending_balance.
        // I will follow the formula strictly for "ending_balance".

        $endingBalance = $startingBalance * $months * ($yearlyReturn / 12);

        // Update account status
        $account->status = 'closed';
        $account->save();

        return response()->json([
            'status' => 'success',
            'data' => [
                'account_id' => $account->id,
                'start_balance' => $startingBalance,
                'duration_months' => $months,
                'yearly_return_rate' => $yearlyReturn,
                'ending_balance' => round($endingBalance, 2), // The result of the formula
                'total_payout' => round($startingBalance + $endingBalance, 2),
            ]
        ]);
    }
}
