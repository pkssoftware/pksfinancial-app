<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\SalaryPaymentRequest;
use App\Models\SalaryPayment;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class SalaryPaymentController extends Controller
{
    //
    public function store(SalaryPaymentRequest $request): JsonResponse {
        // Calculate net salary
        $allowances = $request->input('allowances', 0);
        $deductions = $request->input('deductions', 0);
        $net_salary = $request->basic_salary + $allowances - $deductions;

        try {
            DB::beginTransaction();

            // Create the salary paid entry
            $payment = SalaryPayment::create([
                'employee_id' => $request->employee_id,
                'basic_salary' => $request->basic_salary,
                'allowances' => $allowances,
                'deductions' => $deductions,
                'net_salary' => $net_salary,
                'payment_month' => $request->payment_month,
                'transaction_id' => $request->transaction_id,
                'status' => $request->input('status', 'paid')
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Salary payment recorded successfully.',
                'data' => $payment
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to record salary payment.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
