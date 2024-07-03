<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'emp_name'=>'required',
           'emp_gender'=>'required'
           //'branch'=>'required',
          // 'emp_home_tel'=>'required',
         //  'emp_start_date'=>'required',
          // 'Functiona_status'=>'required',
          // 'emp_jobs_id'=>'required',
         //  'emp_email'=>'required'

        ];
    }
    public function messages()
    {
        return [
            'emp_name.required'=>'اسم الموظف مطلوب !!',
            'emp_gender.required'=>'نوع الجنس مطلوب !!'
           // 'branch.required'=>'اسم الفرع التابع له الموظف مطلوب',
            //'emp_home_tel.required'=>'رقم هاتف المنزل مطلوب ',
            //'emp_start_date.required'=>'تاريخ التعيين مطلوب ',
           // 'Functiona_status.required'=>'الحالة الوظفية مطلوبة ',
           // 'emp_jobs_id.required'=>'وظيفة الموظف مطلوبة ',
           // 'emp_email.required'=>'اميل الموظف مطلوب'
 
         ];
    }
}
