<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Support\Facades\View;

class BalanceSheetController extends Controller
{
    //
    public function generate() {
        // Calculate net balances based on natural accounting rules
        $accounts = Account::select('id', 'name', 'type', 'balance', 
            DB::raw("CASE 
                WHEN type IN ('asset', 'expense') THEN balance 
                ELSE balance * -1 
            END as net_balance")
        )->get();

        // Group into primary accounting buckets
        $assets = $accounts->where('type', 'asset');
        $liabilities = $accounts->where('type', 'liability');
        $equity = $accounts->where('type', 'equity');

        // Calculate totals
        $totalAssets = $assets->sum('net_balance');
        $totalLiabilities = $liabilities->sum('net_balance');
        $totalEquity = $equity->sum('net_balance');

        // Verify equation: Assets = Liabilities + Equity
        $liabilitiesAndEquity = $totalLiabilities + $totalEquity;

        return view('reports.balance-sheet', compact(
            'assets', 'liabilities', 'equity', 
            'totalAssets', 'totalLiabilities', 'totalEquity', 'liabilitiesAndEquity'
        ));
    }
}
