<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\JournalEntry;
use App\Models\JournalItem;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() : View
    {
        //
        return view('invoices.index', [
            'invoices' => Invoice::latest()->paginate(5)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() : View
    {
        //
        return view('invoices.create');
       
    }
    public function store(StoreInvoiceRequest $request) : RedirectResponse
    {
       
        $invoice = new Invoice($request->validated());
        DB::transaction(function () use ($request, $invoice) {
            

            $journalEntry = JournalEntry::create([
                'account_id' => 1100, // Assuming 1100 is the Cash/Bank account ID
                'account_name' => 'Accounts Receivable', // Assuming a default name for the Cash/Bank account
                'type' => 'income',
                'amount' => $invoice->total_amount,
                'transaction_date' => $invoice->invoice_date,
                'reference' => $invoice->invoice_number,
            ]);
            // 2. Debit the Expense Account (Increases Expense)
            $entry = JournalItem::create([
            'journal_entry_id' => $journalEntry->id,
            'account_id' => 1100, // Assuming 1100 is the Expense account ID
            'account_name' => 'Accounts Receivable', // Assuming a default name for the Expense account
            
            'transaction_date' => $invoice->invoice_date,
            'reference' => $invoice->invoice_number,
            'debit' => $request->total_amount,
            'credit' => 0,
        ]);
        // 3. Credit the Cash/Bank Account (Decreases Asset)
        $entry = JournalItem::create([
            'journal_entry_id' => $journalEntry->id,
            'account_id' => 1010, // Assuming 1010 is the Cash/Bank account ID
            'account_name' => 'Bank Account', // Assuming a default name for the Cash/Bank account
            
            'transaction_date' => $invoice->invoice_date,
            'reference' => $invoice->invoice_number,
            'debit' => 0,
            'credit' => $request->total_amount,
        ]);

        });
       Invoice::create($request->validated());
        return redirect()->route('invoices.index')
                ->withSuccess('New invoice is added successfully.');
    }
    
    /**
     * Store a newly created resource in storage.
     */
    

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice) : View
    {
        //
        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice) : View
    {
        //
        return view('invoices.edit', compact('invoice'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInvoiceRequest $request, Invoice $invoice) : RedirectResponse
    {
        //
       
        $invoice->update($request->validated());
        return redirect()->back()
                ->withSuccess('Invoice is updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice) : RedirectResponse
    {
        //
        $invoice->delete();

        return redirect()->route('invoices.index')
                ->withSuccess('Invoice is deleted successfully.');
    }
}
