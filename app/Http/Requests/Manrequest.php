<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Manrequest extends FormRequest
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
            'name'=>'required',
            'addrees'=>'required',
            'salrey'=>'required'
        ];
    }

    public function messages(): array
    {
        return [
          'name.required'=>'اسم الموظف مطلوب',
          'addrees.required'=>'عنوان الموظف مطلوب',
          'salrey.required'=>'مرتب الموظف مطلوب'
        ];
    }
}
