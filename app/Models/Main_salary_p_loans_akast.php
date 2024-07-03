<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Main_salary_employee_p_loans;

class Main_salary_p_loans_akast extends Model
{
    use HasFactory;
    protected $table="main_salary_p_loans_akast";
    protected $guarded=[];
    public function added(){
        return $this->belongsTo('\App\Models\Admin','added_by');
     }
     public function ParentLoan(){
        return $this->belongsTo(Main_salary_employee_p_loans::class,'main_salary_p_loans_id');
     }
}
