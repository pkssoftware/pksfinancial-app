<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    use HasFactory;

    protected $fillable = ['account_code', 'account_name', 'type', 'parent_id','opening_balance'];

    // Parent relationship
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

    // Children relationship
    public function children(): HasMany
    {
        return $this->hasMany(Account::class, 'parent_id');
    }

    // Recursive relationship for deep hierarchies
    public function descendants()
    {
        return $this->children()->with('descendants');
    }
}