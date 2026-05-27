<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalItem;

class ExpenseController extends Controller
{
    // Display a listing of the resource.     
    
        
    public function index()
    {
        $expenses = Expense::all();
        return view('expenses.index', compact('expenses'));
    }
    public function create()
    {
        $allAccounts = Account::all();
        return view('expenses.create', compact( 'allAccounts'));
    }
    
    public function store(Request $request)
    {    
        $request->validate([
        'account_id' => 'required|integer',
        'description' => 'required|string|max:255',
        'amount' => 'required|numeric',
        'expense_date' => 'required|date',
        'reference' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($request) {
            $expense = Expense::create($request->all());

            $journalEntry = JournalEntry::create([
                'account_id' => $expense->account_id,
                 'description' => $expense->description,
                 'amount' => $expense->amount,
                'expense_date' => $expense->expense_date,
                'reference' => $expense->reference,
            ]);

            // 2. Debit the Expense Account (Increases Expense)
        $entry = JournalItem::create([
            'journal_entry_id' => $journalEntry->id,
            'account_id' => $request->account_id,
            'description' => $expense->description,
            'expense_date' => $expense->expense_date,
            'reference' => $expense->reference,
            'debit' => $request->amount,
            'credit' => 0,
        ]);


        // 3. Credit the Cash/Bank Account (Decreases Asset)
        $entry = JournalItem::create([
            'journal_entry_id' => $journalEntry->id,
            'account_id' => 1010, // Assuming 1010 is the Cash/Bank account ID
            'description' => $expense->description,
             'expense_date' => $expense->expense_date,
             'reference' => $expense->reference,
            'debit' => 0,
            'credit' => $request->amount,
        ]);
         
        });
        return redirect()->route('expenses.index')->with('success', 'Expense created successfully.');

      

    
       


    }
    
    public function edit(Expense $expense)
    {
        $allAccounts = Account::all();
        return view('expenses.edit', compact('expense', 'allAccounts'));
    }
    public function update(Request $request, Expense $expense)
    {
    $request->validate([
        'account_id' => 'required|integer',
        'description' => 'required|string|max:255',
        'amount' => 'required|numeric',
        'expense_date' => 'required|date',
        'reference' => 'required|string|max:255',
    ]);

    $expense->update($request->all());
    return redirect()->route('expenses.index')->with('success', 'Expense updated successfully.');
    }
    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')
                         ->with('success', 'Expense deleted successfully.');
    }
}
