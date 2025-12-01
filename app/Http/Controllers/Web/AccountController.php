<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Account;
use Illuminate\Http\Request;

use App\Models\DepositoType;
use App\Models\User;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = Account::with(['user', 'depositoType'])->latest()->get();
        return view('accounts.index', compact('accounts'));
    }

    public function create()
    {
        $users = User::role('Customer')->get();
        $depositoTypes = DepositoType::all();
        return view('accounts.create', compact('users', 'depositoTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'deposito_type_id' => 'required|exists:deposito_types,id',
            'balance' => 'required|numeric|min:0',
        ]);

        Account::create([
            'user_id' => $validated['user_id'],
            'deposito_type_id' => $validated['deposito_type_id'],
            'balance' => $validated['balance'],
            'open_date' => now(),
            'status' => 'active',
        ]);

        return redirect()->route('accounts.index')->with('success', 'Account created successfully.');
    }

    public function edit(Account $account)
    {
        return view('accounts.edit', compact('account'));
    }

    public function update(Request $request, Account $account)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['active', 'closed'])],
        ]);

        $account->update(['status' => $validated['status']]);

        return redirect()->route('accounts.index')->with('success', 'Account status updated successfully.');
    }

    public function destroy(Account $account)
    {
        $account->delete();
        return redirect()->route('accounts.index')->with('success', 'Account deleted successfully.');
    }
}
