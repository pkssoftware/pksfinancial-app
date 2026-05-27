<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 

class Invoice extends Model
{
    //
    use HasFactory;

    protected $fillable = ['invoice_number', 'invoice_date',  'customer_id', 'customer_name', 'project_cost', 'gst_rate','gst_amount', 'total_amount', 'advance_payment', 'balance_amount',  'status'];

     // Relationship to Account
     
}
