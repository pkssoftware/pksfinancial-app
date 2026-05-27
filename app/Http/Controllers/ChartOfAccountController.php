<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChartOfAccount;

class ChartOfAccountController extends Controller
{
    //
    public function index()
    {
        // Fetches top-level parent accounts and their nested children
        // Fetch all accounts and group hierarchically
        $accounts = ChartOfAccount::whereNull('parent_id')->with('children')->get();
        return view('coa.index', compact('accounts'));
    }
    public function create()
    {
            // Fetch all accounts to populate the "Parent Account" dropdown
        $allAccounts = ChartOfAccount::all();
        return view('coa.create', compact('allAccounts'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:chart_of_accounts,code',
            'name' => 'required|string|max:255',
            'type' => 'required|in:Asset,Liability,Equity,Revenue,Expense',
            'parent_id' => 'nullable|exists:chart_of_accounts,id',
             
        ]);

        ChartOfAccount::create($validated);
        return redirect()->route('coa.index')->with('success', 'Account created successfully.');
    }
    public function edit(ChartOfAccount $account)
    {
        $allAccounts = ChartOfAccount::where('id', '!=', $account->id)->get();
        return view('coa.edit', compact('account', 'allAccounts'));
    }
    public function update(Request $request, ChartOfAccount $account)
    {
        $validated = $request->validate([
            'code' => 'required|unique:chart_of_accounts,code,' . $account->id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:Asset,Liability,Equity,Revenue,Expense',
            'parent_id' => 'nullable|exists:chart_of_accounts,id',
             
        ]);

        $account->update($validated);
        return redirect()->route('coa.index')->with('success', 'Account updated successfully.');
    }
    public function destroy(ChartOfAccount $account)
    {
        if ($account->children()->exists()) {
            return back()->with('error', 'Cannot delete account with sub-accounts.');
        }

        $account->delete();
        return redirect()->route('coa.index')->with('success', 'Account deleted.');
    }
}
