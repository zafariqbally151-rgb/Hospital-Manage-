<?php

namespace App\Models;
use App\Models\Department;
use App\Models\Patient;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'doctor_name',
        'department_id',
        'doctor_image',
        'specialization',
        'phone_number',
        'doctor_room',
        'fee',
        'status',

    ];
    public function departments()
    {
        return $this->hasMany(Department::class);
    }
    public function patients()
    {
        return $this->hasMany(Patient::class);
    }
}
