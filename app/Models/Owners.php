<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Owners extends Model
{
    protected $table = 'owners';
    protected $fillable = [
        'name',
        'email',
        'password',
        'Role',
        'email_varification',
        'phone',
    ];
    public function stores()
    {
        return $this->hasMany(Stores::class, 'owner', 'id'); 
    }

    public function transactions()
    {
        return $this->hasMany(Transactions::class, 'owner_id', 'name'); 

}
}