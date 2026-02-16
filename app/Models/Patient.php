<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'doctor_id',
        'name',
        'phone',
        'gender',
        'status'
    ];
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
