<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transactions extends Model
{
    protected $table = 'transactions';
    protected $fillable = [
        'title',
        'amount',
        'owner_id',
        'store_id',
    ];
   // Transaction belongs to an Owner
    public function owner()
    {
        return $this->belongsTo(Owners::class, 'owner_id', 'name');
    }
    // Transaction belongs to a Store
    public function store()
    {
        return $this->belongsTo(Stores::class, 'store_id',);
    }
}
