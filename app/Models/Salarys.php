<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Staffs;
class Salarys extends Model
{
   protected $fillable=[
    'date','staff_id','amount','payment_mode','notes','is_paid'
     ];

  public function staffs()
  {
    return $this->belongsTo(Staffs::class,'staff_id');
  }

  protected $casts = [
    'is_paid' => 'boolean',
];
}
