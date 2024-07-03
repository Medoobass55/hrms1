@if(!@empty($data_Edit) )

<div class="row">
   <div class="col-md-4">
      <div class="form-group">
         <label>  بيانات الموظفين</label>
         <select name="employees_code_edit" id="employees_code_edit" class="form-control select2">
            <option value="">اختر  الموظف </option>
            @if (@isset($employees_edit) && !@empty($employees_edit))
            @foreach ($employees_edit as $info )
            <option @if($info->employees_code==$data_Edit['employees_code']) selected @endif value="{{ $info->employees_code }}" data-s="{{ $info->emp_sal }}" data-dp="{{ $info->day_price }}"> {{ $info->emp_name }} ({{ $info->employees_code }})</option>
            @endforeach
            @endif
         </select>
      </div>
   </div>
   <div class="col-md-4 related_employees_edit" style="display: none;" >
      <div class="form-group">
         <label>راتب الموظف الشهري</label>
         <input readonly type="text" name="emp_sal_edit" id="emp_sal_edit"  class="form-control" value="{{ $data_Edit['emp_sal']*1 }}" >
      </div>
   </div>


   <div class="col-md-4 " >
      <div class="form-group">
         <label>  أجمالى  قيمة السلفة المستديمة</label>
         <input  type="text" name="total_edit" id="total_edit"  oninput="this.value=this.value.replace(/[^0-9.]/g,'');" class="form-control" value="{{ $data_Edit['total'] }}" >
      </div>
   </div>

   <div class="col-md-4 " >
      <div class="form-group">
         <label>  عدد الشهور للاقساط</label>
         <input  type="text" name="month_number_edit" id="month_number_edit"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" class="form-control" value="{{ $data_Edit['month_number'] }}" >
      </div>
   </div>
   <div class="col-md-4 " >
      <div class="form-group">
         <label>  قيمة القسط الشهرى</label>
         <input  readonly type="text" name="month_kast_value_edit" id="month_kast_value_edit"  oninput="this.value=this.value.replace(/[^0-9.]/g,'');" class="form-control" value="{{ $data_Edit['month_kast_value'] }}" >
      </div>
   </div>

   <div class="col-md-4 " >
      <div class="form-group">
         <label>  يبدأ اول قسط بتاريخ</label>
         <input  type="date" name="year_and_month_start_date_edit" id="year_and_month_start_date_edit" value="{{ $data_Edit['year_and_month_start_date'] }}"  class="form-control" >
      </div>
   </div>
    <div class="col-md-8 " >
       <div class="form-group">
          <label> ملاحظات</label>
          <input  type="text" name="notes_edit" id="notes_edit"   class="form-control" value="{{ $data_Edit['notes'] }}" >
       </div>
    </div>
<hr>
    <div class="col-md-12" style="text-align: center !improten">
       <<div class="form-group text-center">
        <button id="do_edit_now" data-id="{{ $data_Edit['id']}}"  style="margin-top:33px"  class="btn btn-sm btn-primary" type="submit" name="submit">تعديل السلفة المستديمة</button>
       </div>
    </div>

 </div>

   
     @else
     <p class="bg-danger text-center"> عفوا لاتوجد بيانات لعرضها</p>
     @endif