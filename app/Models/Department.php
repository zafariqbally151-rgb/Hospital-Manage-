<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name','description','status','doctor_id'];
    
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
