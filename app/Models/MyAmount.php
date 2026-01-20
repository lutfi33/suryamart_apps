<?php

namespace App\Models;

use App\Models\User;
use PhpParser\Node\Expr\FuncCall;
use Illuminate\Database\Eloquent\Model;

class MyAmount extends Model
{
    //
    protected $fillable = [
        'user_id',
        'amount',
        'id_card'
    ];

    public function myAmoutToUser(){
        return $this->belongsTo(User::class);
    }
}
