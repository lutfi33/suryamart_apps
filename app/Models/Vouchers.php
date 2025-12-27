<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vouchers extends Model
{
    //
    protected $fillable = [
        'name_voucher',
        'categories',
        'nominal',
        'tenggat_voucher',
        'total_users',
    ];

    public function toUser(){
        return $this->belongsToMany(User::class, 'voucher_id', 'user_id', 'id_voucher');
    }
}
