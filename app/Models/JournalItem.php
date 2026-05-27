<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JournalItem extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'journal_entry_id',
        'account_id','account_name','transaction_date','reference','debit','credit'
        
         
    ];


}