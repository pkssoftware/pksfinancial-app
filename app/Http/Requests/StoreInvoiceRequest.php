<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'invoice_number' => 'required|string|max:255|unique:invoices,invoice_number',
            'invoice_date' => 'required|date',
            'customer_id' => 'required|numeric|min:0',
            'customer_name' => 'required|string|max:255',
            'project_cost' => 'required|numeric|min:0|decimal:0,2',
            'gst_rate' => 'required|numeric|min:0|decimal:0,2',
             'gst_amount' => 'required|numeric|min:0|decimal:0,2',
             'total_amount' => 'required|numeric|min:0|decimal:0,2',    
             'advance_payment' => 'required|numeric|min:0|decimal:0,2',
             'balance_amount' => 'required|numeric|min:0|decimal:0,2',
                      
            'status' => 'required|string|max:255'
        ];
    }
}
