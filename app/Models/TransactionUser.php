<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionUser extends Model
{
    protected $fillable = [
        'id_user',
        'id_voucher',
        'total_amount',
        'dateTime',
    ];
    //
}
