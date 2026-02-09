<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\MyAmount;
use App\Livewire\Voucher;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use SoftDeletes;
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'contact',
        'categories',
        'id_voucher',
        'verified_at',
    ];

    public function TransactionUser(){
        return $this->hasMany(TransactionUser::class);
    }
    public function vouchers()
    {
        // Pastikan panggil Voucher::class (Singular) sesuai perbaikan di atas
        return $this->belongsToMany(Vouchers::class, 'pivot_voucher', 'user_id', 'voucher_id')
                    ->withPivot('saldo')
                    ->withTimestamps();
    }

    public function userToMyAmount(){
        return $this->hasOne(MyAmount::class);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
