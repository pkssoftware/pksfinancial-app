<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Expense extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'account_id', 'description', 'amount', 'expense_date', 'reference'
    ];


}
