<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Courses;
class Students extends Model
{
    protected $fillable =[
        'name','email','course_id','dob','start_date','phone_number','aadhar_number','fees','image','status'
      ];

    public function courses(){
        return $this->belongsTo(Courses::class,'course_id');
    }
}
