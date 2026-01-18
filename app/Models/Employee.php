<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    //
    protected $fillable = [
        'id_card',
        'name',
        'role',
    ];
    

    public function toAttendance(){
        return $this->hasMany(Employee::class,  'id_card', 'id_employee');
    }
}
