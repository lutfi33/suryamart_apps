<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendances extends Model
{
    //
    protected $fillable = [
        'id_employee',
        'date',
        'check_in',
        'check_out',
        'status',
        'late_minutes',
        'note',
    ];

    public function Employee(){
        return $this->belongsTo(Employee::class,  'id_employee', 'id_card');
    }
}
