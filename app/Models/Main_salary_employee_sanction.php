<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Main_salary_employee_sanction extends Model
{
    use HasFactory;
    protected $table="main_salary_employee_sanctions";
    protected $guarded=[];
    public function added(){
        return $this->belongsTo('\App\Models\Admin','added_by');
     }
     public function updatedby(){
        return $this->belongsTo('\App\Models\Admin','updated_by');
     }

     public function employee(){
      return $this->belongsTo('\App\Models\Employee','employees_code');
   }
     }
