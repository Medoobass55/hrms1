@if(!@empty($dataToEdit) )


<form action="{{ route('Employees.do_edit_allowances',$dataToEdit['id']) }}" method="post">
   @csrf
   <div class ="row">
     
    <div class="col-md-12" >
      <div class="form-group">
         <label>  قيمة البدلات الثابته</label>
         <input type="text" name="value_Edit" id="value_Edit"  oninput="this.value=this.value.replace(/[^0-9.]/g,'');" class="form-control" value="{{ $dataToEdit['value']*1 }}" >
      </div>
   </div>

    <div class="col-md-12">
       <div class="form-group text-center">
         <button id="do_Edit_allowancas" class="btn btn-sm btn-danger" style="margin-top: 50px"  type="submit" name="submit">تعديل  البدل الثابت</button>
       </div>
      </div>


</div>
</form>
     @else
     <p class="bg-danger text-center"> عفوا لاتوجد بيانات لعرضها</p>
     @endif