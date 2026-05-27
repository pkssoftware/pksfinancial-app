<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AccountController extends Controller
{
    //
    public function index() : View
    {
        // Fetch only parent accounts (top-level) and eager load children recursively
       
        return view('accounts.index', [
            'accounts' => Account::latest()->paginate(10)
        ]);
    }
    public function create() : View
    {
            // Fetch all accounts to populate the "Parent Account" dropdown
        $allAccounts = Account::all();
        return view('accounts.create', compact('allAccounts'));
    }
    public function store(Request $request) : RedirectResponse
    {
        $validated = $request->validate([
            'account_code' => 'required|unique:accounts',
            'account_name' => 'required',
            'type' => 'required|in:Asset,Liability,Equity,Revenue,Expense',
            'parent_id' => 'nullable|exists:accounts,id',
            'opening_balance' => 'nullable|numeric|min:0'
        ]);

        Account::create($validated);

        return redirect()->route('accounts.index')->with('success', 'Account created successfully.');
    }
    public function edit(Account $account) : View
    {
        $allAccounts = Account::where('id', '!=', $account->id)->get();
        return view('accounts.edit', compact('account', 'allAccounts'));
    }
    public function update(Request $request, Account $account) : RedirectResponse
    {
        $validated = $request->validate([
            'account_code' => 'required|string|unique:accounts,account_code,' . $account->id,
            'account_name' => 'required|string|max:255',
            'type' => 'required|in:Asset,Liability,Equity,Revenue,Expense',
            'parent_id' => 'nullable|exists:accounts,id',
            'opening_balance' => 'nullable|numeric|min:0'
        ]);

        $account->update($validated);

        return redirect()->route('accounts.index')->with('success', 'Account updated successfully.');
    }
    
    public function destroy(Account $account) : RedirectResponse
    {
        $account->delete();
        return redirect()->route('accounts.index')->with('success', 'Account deleted successfully.');
    }
}
