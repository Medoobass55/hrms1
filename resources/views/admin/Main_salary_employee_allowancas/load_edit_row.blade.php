@if(!@empty($finance_cln_periods_data) and !@empty($main_salary_employee_data) and !@empty($data_row) and !@empty($employee))

<div class="row">
    <div class="col-md-3">
       <div class="form-group">
          <label>  بيانات الموظفين</label>
          <select name="employees_code_Edit" id="employees_code_Edit" class="form-control select2">
             <option value="">اختر  الموظف </option>
             @if (@isset($employee) && !@empty($employee))
             @foreach ($employee as $info )
             <option @if($info->employees_code==$data_row['employees_code']) selected  @endif value="{{ $info->employees_code }}" data-s="{{ $info->EmployeeData['emp_sal'] }}" data-dp="{{ $info->EmployeeData['day_price'] }}"> {{ $info->EmployeeData['emp_name'] }} ({{ $info->employees_code }})</option>
             @endforeach
             @endif
          </select>
       </div>
    </div>
  
    <div class="col-md-3 related_employees_Edit"  >
       <div class="form-group">
          <label>  أجر اليوم الواحد</label>
          <input readonly type="text" name="day_price_Edit" id="day_price_Edit" class="form-control" value="{{ $data_row['emp_day_price']*1 }}" >
       </div>
    </div>

    <div class="col-md-3">
      <div class="form-group">
         <label>  نوع الأضافى</label>
         <select  name="allowancas_types_Edit" id="allowancas_types_Edit" class="form-control select2">
            <option value="all">بحث بالكل </option>
            @if (@isset($allowancas_types) && !@empty($allowancas_types))
            @foreach ($allowancas_types as $info )
            <option @if($data_row['allowancas_types_id']==$info->id) selected @endif value="{{ $info->id }}"> {{ $info->name }} </option>
            @endforeach
            @endif
      </select>
      </div>
   </div>


    <div class="col-md-3" >
       <div class="form-group">
          <label>  أجمالى أيام البدل</label>
          <input  type="text" name="total_Edit" id="total_Edit"  oninput="this.value=this.value.replace(/[^0-9.]/g,'');" class="form-control" value="{{ $data_row['total']*1 }}" >
       </div>
    </div>
    <div class="col-md-3 " >
       <div class="form-group">
          <label> ملاحظات</label>
          <input  type="text" name="notes_Edit" id="notes_Edit"   class="form-control" value="{{ $data_row['notes'] }}" >
       </div>
    </div>

    <div class="col-md-3">
       <div class="form-group text-left">
        <button id="do_edit_now" data-id="{{ $data_row['id']}}" data-main_salary_employee_id= "{{ $data_row['main_salary_employee_id'] }}" style="margin-top:33px"  class="btn btn-sm btn-primary" type="submit" name="submit">تعديل البدل</button>
       </div>
    </div>

 </div>

   
     @else
     <p class="bg-danger text-center"> عفوا لاتوجد بيانات لعرضها</p>
     @endif