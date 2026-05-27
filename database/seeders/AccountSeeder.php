<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Account;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $accounts = [
            ['account_code' => '1000', 'account_name' => 'Cash in Hand', 'type' => 'Asset'],
            ['account_code' => '1010', 'account_name' => 'Bank Account', 'type' => 'Asset'],
            ['account_code' => '1020', 'account_name' => 'Equipment', 'type' => 'Asset'],
            ['account_code' => '1030', 'account_name' => 'Furniture', 'type' => 'Asset'],
            ['account_code' => '1040', 'account_name' => 'Prepaid Expenses', 'type' => 'Asset'],
            ['account_code' => '1100', 'account_name' => 'Accounts Receivable', 'type' => 'Asset'],
            ['account_code' => '2000', 'account_name' => 'Accounts Payable', 'type' => 'Liability'],
            ['account_code' => '2010', 'account_name' => 'Accrued Expenses', 'type' => 'Liability'],
            ['account_code' => '2100', 'account_name' => 'Loan Payable', 'type' => 'Liability'],
            ['account_code' => '2400', 'account_name' => 'Income Tax Payable', 'type' => 'Liability'],
            ['account_code' => '3000', 'account_name' => 'Owner Equity', 'type' => 'Equity'],
            ['account_code' => '4000', 'account_name' => 'Sales Revenue', 'type' => 'Revenue'],
            ['account_code' => '4010', 'account_name' => 'Interest Revenue', 'type' => 'Revenue'],
            ['account_code' => '4020', 'account_name' => 'Rental Income', 'type' => 'Revenue'],
            ['account_code' => '4030', 'account_name' => 'Gain or Loss on Sale of Assets', 'type' => 'Revenue'],
            ['account_code' => '4040', 'account_name' => 'Commission Income', 'type' => 'Revenue'],
            ['account_code' => '4050', 'account_name' => 'Other Operating Income', 'type' => 'Revenue'],
            ['account_code' => '5000', 'account_name' => 'Bills Expense', 'type' => 'Expense'],
            ['account_code' => '5010', 'account_name' => 'Rent Expense', 'type' => 'Expense'],
            ['account_code' => '5090', 'account_name' => 'Bank Charges', 'type' => 'Expense'],
            ['account_code' => '5100', 'account_name' => 'Salaries & Wages Expense', 'type' => 'Expense'],
             ['account_code' => '5200', 'account_name' => 'GST/MCA Service Expense', 'type' => 'Expense'],
             ['account_code' => '5300', 'account_name' => 'Utilities Expense', 'type' => 'Expense'],
             ['account_code' => '5400', 'account_name' => 'Other Operating Expenses', 'type' => 'Expense'],
             ['account_code' => '5500', 'account_name' => 'Office Supplies Expense', 'type' => 'Expense'],
             ['account_code' => '5600', 'account_name' => 'Office Maintenance Expense', 'type' => 'Expense'],
             ['account_code' => '5700', 'account_name' => 'Advertising Expense', 'type' => 'Expense'],
             ['account_code' => '5800', 'account_name' => 'Travel Expense', 'type' => 'Expense'],
             ['account_code' => '5900', 'account_name' => 'Miscellaneous Expense', 'type' => 'Expense'],
        ];

        foreach ($accounts as $account) {
            Account::updateOrCreate(['account_code' => $account['account_code']], $account);
        }
    }
}
