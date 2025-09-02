<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stores extends Model
{
    protected $table = 'stores';
    protected $fillable = [
        'store_name', 
        'address',
        'owner', 
    ];
     public function owner()
        {
               return $this->belongsTo(Owners::class, 'owner', 'id');
        }
    public function transactions()
    {
        
    return $this->hasMany(Transactions::class, 'store_id'); 
    }
}

