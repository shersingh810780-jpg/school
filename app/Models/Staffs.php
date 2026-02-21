<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staffs extends Model
{
   protected $fillable = ['name','start_date','salary','address','phone_number','email','designation','document'];
}
