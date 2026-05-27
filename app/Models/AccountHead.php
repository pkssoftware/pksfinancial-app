<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class AccountHead extends Model
{
    //
    protected function casts(): array
    {
        return [
            'name' => 'string',
            'code' => 'string',
             'parent_id' => 'integer',
            'type' => 'string',
           
        ];
    }
    public function children() {
    return $this->hasMany(AccountHead::class, 'parent_id');
    }
    public function parent() {
    return $this->belongsTo(AccountHead::class, 'parent_id');
    }
}
