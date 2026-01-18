<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransactionUser extends Model
{
    use SoftDeletes; 
    protected $fillable = [
        'id_user',
        'id_voucher',
        'total_amount',
        'dateTime',
    ];
    //
}
