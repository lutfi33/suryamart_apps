<?php

namespace App\Models;

use App\Models\User;
use PhpParser\Node\Expr\FuncCall;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MyAmount extends Model
{
    use SoftDeletes;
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
