<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payments extends Model
{
    protected $fillable = ['date','student_id','amount','payment_mode','pending_amount','advance_amount','description'];


    public function students()
    {
        return $this->belongsTo(Students::class,'student_id');
    }
}


