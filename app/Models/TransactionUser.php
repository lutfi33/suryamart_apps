<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransactionUser extends Model
{
    use SoftDeletes; 
    protected $fillable = [
        'id_user',
        'total_amount',
        'dateTime',
        'cashier',
    ];

    public function user(){
        return $this->belongsTo(User::class, 'id_user','id' );
    }
    //
}
