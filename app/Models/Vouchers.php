<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vouchers extends Model
{
    //
    use SoftDeletes;
    protected $fillable = [
        'name_voucher',
        'categories',
        'nominal',
        'tenggat_voucher',
        'total_users',
        'totalVoucher',
    ];

    // protected $guarded = ['id'];

    // public function toUser(){
    //     return $this->belongsToMany(User::class, 'voucher_id', 'user_id', 'id_voucher');
    // }
    public function toUser()
    {
        return $this->belongsToMany(User::class, 'pivot_voucher', 'voucher_id', 'user_id')
                    ->withPivot('saldo') // Kolom tambahan di pivot
                    ->withTimestamps();
    }
}
