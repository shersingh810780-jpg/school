<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projects extends Model
{
  public $table='project';
    protected $fillable=[
      'project_name','start_date','domain','advance_payment','total_amount','due_payment','technology','description','status','client_name','client_contact_number','client_email','client_address','agreement','license_key','valid_upto',
          ];
}
