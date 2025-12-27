<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Audit extends Model
{
    protected $fillable = [
        'name_voucher',
        'id_voucher',
        'dateTime',
        'margin_voucher_cost',
        'total_voucher_cost',
    ];
    //
}
