@extends('layouts.admin')
@section('title')
الجزاءات
@endsection
@section('contentheader')
قائمة الاجور
@endsection
@section("css")
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endsection
@section('contentheaderactivelink')
<a href="{{ route('MainSalaryEmployeeSanctions.index') }}">  الجزاءت </a>
@endsection
@section('contentheaderactive')
عرض
@endsection
@section('content')

<style>
.modal-xl{
max-width: 100%;
margin:0 auto;
padding: 0px !important;
}

</style>
<div class="col-12">
   <div class="card">
      <div class="card-header">
         <h3 class="card-title card_title_center">  بيانات جزاءت الايام بالروتب للشهر المالى ({{ $finance_cln_periods_data['month']->name }} لسنة {{ $finance_cln_periods_data['FINANCE_YR'] }})
          
         </h3>
         
         @if($finance_cln_periods_data['is_open']==1)
         <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#AddModal">اضافة جديد</button>
         @endif

      </div>
      <form  action="{{ route('MainSalaryEmployeeSanctions.print_search') }}" target="_blank"  method="post" enctype="multipart/form-data">
         @csrf
         <input type="hidden" name="the_finance_cln_periods_id" id="the_finance_cln_periods_id" value="{{ $finance_cln_periods_data['id'] }}">
      <div class="row" style="padding-bottom: 1px;">
      <div class="col-md-3">
         <div class="form-group">
            <label>  بحث بالموظفين</label>
            <select name="employees_code_search" id="employees_code_search" class="form-control select2">
               <option value="all">  بحث بالكل </option>
               @if (@isset($employee_for_search) && !@empty($employee_for_search))
               @foreach ($employee_for_search as $info )
               <option value="{{ $info->employees_code }}"> {{ $info->emp_name }} ({{ $info->employees_code }})</option>
               @endforeach
               @endif
            </select>
         </div>
      </div>

      <div class="col-md-3">
         <div class="form-group">
            <label>  بحث بنوع الجزاء </label>
            <select  name="sanctions_type_search" id="sanctions_type_search" class="form-control">
               <option value="all">بحث بالكل </option>
            <option   value="1">جزاء أيام </option>
            <option     value="2"> جزاء بصمة </option>
            <option  value="3"> جزاء تحقيق</option>
         </select>
         </div>
      </div>

      <div class="col-md-3">
         <div class="form-group">
            <button type="post" class="btn btn-sm btn-info custom_button">طباعة البحث</button>     
         </div>
      </div>
         
      </div>
      </form>
      <div class="card-body" id="ajax_responce_serachDiv" style="padding: 0px 5px">
         @if(@isset($data) and !@empty($data) and count($data)>0 )
         <table id="example2" class="table table-bordered table-hover" style="margin-top:1px">
            <thead class="custom_thead">
               <th>  كود الموظف</th>
               <th>  الاسم الموظف</th>
               <th>  نوع الجزاء </th>
               <th>  عدد الايام</th>
               <th>   الاجمالى</th>
               <th>   تاريخ الاضافة</th>
               <th>    تاريخ التحديث </th>
               <th>    الحالة</th>
               <th>    </th>
         
            </thead>
            <tbody>
               @foreach ( $data as $info )
               <tr>
         
                  <td> {{ $info->employees_code }} </td>
                  <td> {{ $info->emp_name }}
                     @if(!empty($info->notes))
                     <br> <span style="color: brown">ملاحظة : </span> {{ $info->notes }} 
                     @endif
                  </td>
                  <td> @if($info->sanctions_type==1) جزاء ايام @elseif($info->sanctions_type==2) جزاء بصمة @elseif($info->sanctions_type==3) جزاء تحقيق @else لم يحدد @endif</td>
                  <td> {{ $info->value*1 }} </td>
                  <td> {{ $info->total*1 }} </td>
                  <td>
                     @php
                     $dt=new DateTime($info->created_at);
                     $date=$dt->format("Y-m-d");
                     $time=$dt->format("h:i");
                     $newDateTime=date("a",strtotime($info->created_at));
                     $newDateTimeType= (($newDateTime=='AM')?'صباحا ':'مساء'); 
                     @endphp
                     {{ $date }} <br>
                     {{ $time }}
                     {{ $newDateTimeType }}  <br>
                     {{ $info->added->name }} 
                  </td>
                  <td>
                     @if($info->updated_by>0)
                     @php
                     $dt=new DateTime($info->updated_at);
                     $date=$dt->format("Y-m-d");
                     $time=$dt->format("h:i");
                     $newDateTime=date("a",strtotime($info->updated_at));
                     $newDateTimeType= (($newDateTime=='AM')?'صباحا ':'مساء'); 
                     @endphp
                     {{ $date }}  <br>
                     {{ $time }}
                     {{ $newDateTimeType }}  <br>
                     {{ $info->updatedby->name }} 
                     @else
                     لايوجد
                     @endif
                  </td>
             <td> @if ($info->is_archived==1) مؤارشف @else مفتوح @endif</td>
             <td>
               <button data-id="{{ $info->id }}" data-main_salary_employee_id= "{{ $info->main_salary_employee_id }}" class="btn load_edit_row btn-primary btn-sm">تعديل</button>
               <button data-id="{{ $info->id }}" data-main_salary_employee_id= "{{ $info->main_salary_employee_id }}" class="btn delete_this_row btn-danger btn-sm">حذف</button>
            </td>
                
               </tr>
               @endforeach
            </tbody>
         </table>
         <br>
         <div class="col-md-12 text-center" id = "ajax_pagination_in_search">
            {{ $data->links('pagination::bootstrap-5') }}
         </div>
         @else
         <p class="bg-danger text-center"> عفوا لاتوجد بيانات لعرضها</p>
         @endif
      </div>
   </div>
</div>

<div class="modal fade" id="AddModal" >
   <div class="modal-dialog modal-xl">
     <div class="modal-content bg-info">
       <div class="modal-header">
         <h4 class="modal-title">  أضافة جزاءات للموظفين للشهر المالى </h4>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
           <span aria-hidden="true">&times;</span></button>
       </div>
       <div class="modal-body" id="AddModalBody" style="background-color: white;color: black">

      <div class="row">
         <div class="col-md-3">
            <div class="form-group">
               <label>  بيانات الموظفين</label>
               <select name="employees_code_Add" id="employees_code_Add" class="form-control select2">
                  <option value="">اختر  الموظف </option>
                  @if (@isset($employee_for_search) && !@empty($employee_for_search))
                  @foreach ($employee_for_search as $info )
                  <option value="{{ $info->employees_code }}" data-s="{{ $info->emp_sal }}" data-dp="{{ $info->day_price }}"> {{ $info->emp_name }} ({{ $info->employees_code }})</option>
                  @endforeach
                  @endif
               </select>
            </div>
         </div>
         <div class="col-md-3 related_employees_Add" style="display: none;" >
            <div class="form-group">
               <label>راتب الموظف الشهري</label>
               <input readonly type="text" name="emp_sal_add" id="emp_sal_add"  class="form-control" value="0" >
            </div>
         </div>
         <div class="col-md-3 related_employees_Add" style="display: none;" >
            <div class="form-group">
               <label>  أجر اليوم الواحد</label>
               <input readonly type="text" name="day_price_add" id="day_price_add" class="form-control" value="0" >
            </div>
         </div>

         <div class="col-md-3">
            <div class="form-group">
               <label>  نوع الجزاء</label>
               <select  name="sanctions_type_add" id="sanctions_type_add" class="form-control select2">
                  <option value="all">اختر الحالة</option>
               <option   value="1">جزاء أيام </option>
               <option     value="2"> جزاء بصمة </option>
               <option  value="3"> جزاء تحقيق</option>
            </select>
            </div>
         </div>

         <div class="col-md-3" >
            <div class="form-group">
               <label>  عدد أيام الجزاء</label>
               <input type="text" name="value_add" id="value_add"  oninput="this.value=this.value.replace(/[^0-9.]/g,'');" class="form-control" value="" >
            </div>
         </div>
         <div class="col-md-3 " >
            <div class="form-group">
               <label>  أجمالى أيام الجزاء</label>
               <input readonly type="text" name="total_add" id="total_add"  oninput="this.value=this.value.replace(/[^0-9.]/g,'');" class="form-control" value="0" >
            </div>
         </div>
         <div class="col-md-3 " >
            <div class="form-group">
               <label> ملاحظات</label>
               <input  type="text" name="notes_add" id="notes_add"   class="form-control" value="" >
            </div>
         </div>

         <div class="col-md-3">
            <div class="form-group text-left">
               <button style="margin-top: 33px" class="btn btn-sm btn-danger" id="do_add_now" type="submit" name="submit">اضافة الجزاء</button>
               
            </div>
         </div>

      </div>

       </div>
       <div class="modal-footer justify-content-between">
         <button type="button" class="btn btn-outline-light" data-dismiss="modal">Close</button>
         
       </div>
     </div>
     <!-- /.modal-content --> //تعديل جزاءات للموظفين للشهر المالى 
   </div>
   <!-- /.modal-dialog -->
 </div>


 <div class="modal fade" id="EditModal" >
   <div class="modal-dialog modal-xl">
     <div class="modal-content bg-info">
       <div class="modal-header">
         <h4 class="modal-title">  تعديل جزاءات للموظفين للشهر المالى   </h4>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
           <span aria-hidden="true">&times;</span></button>
       </div>
       <div class="modal-body" id="EditModalBody" style="background-color: white;color: black">


       </div>
       <div class="modal-footer justify-content-between">
         <button type="button" class="btn btn-outline-light" data-dismiss="modal">Close</button>
         
       </div>
     </div>
     <!-- /.modal-content --> //تعديل جزاءات للموظفين للشهر المالى 
   </div>
   <!-- /.modal-dialog -->
 </div>
 @endsection
@section('script')
<script src="{{ asset('assets/admin/plugins/select2/js/select2.full.min.js') }}"> </script>
<script>

   $(document).ready(function(){
       //Initialize Select2 Elements
   $('.select2').select2({
     theme: 'bootstrap4'
   });
   
      $(document).on('change','#employees_code_Add',function(e){
         if($(this).val()==""){
            $(".related_employees_add").hide();
            $("#emp_sal_add").val(0);
            $("#day_price_add").val(0);
         }else{
           var salary = $("#employees_code_Add option:selected").data('s');
           var day_pirs = $("#employees_code_Add option:selected").data('dp');
           $("#emp_sal_add").val(salary*1);
            $("#day_price_add").val(day_pirs*1);
            $(".related_employees_Add").show();
         }
         
      });

      $(document).on('change','#employees_code_Edit',function(e){
         if($(this).val()==""){
            $(".related_employees_Edit").hide();
            $("#emp_sal_Edit").val(0);
            $("#day_price_Edit").val(0);
         }else{
           var salary = $("#employees_code_Edit option:selected").data('s');
           var day_pirs = $("#employees_code_Edit option:selected").data('dp');
           $("#emp_sal_Edit").val(salary*1);
            $("#day_price_Edit").val(day_pirs*1);
            $(".related_employees_Edit").show();
         }
         
      });


      function cealer(){
   $("#employees_code_Add").val("");
  $("#sanctions_type_add").val("");
   $("#value_add").val("");
   $(".related_employees_add").hide();

}

      $(document).on('click','#do_add_now',function(e){
         var employees_code =$('#employees_code_Add').val();
         if(employees_code==""){
            alert("من فضلك اختر الموظف");
            $('#employees_code_Add').focus();
            return false;
          }

          var sanctions_type =$('#sanctions_type_add').val();
         if(sanctions_type==""){
            alert("من فضلك اختر نوع الجزاء");
            $('#sanctions_type_add').focus();
            return false;
          }
          var value =$('#value_add').val();
         if(value==""){
            alert("من فضلك ادخل عدد ايام الجزاء ");
            $('#value_add').focus();
            return false;
          }
          var total =$('#total_add').val();
         if(total==""){
            alert("من فضلك ادخل اجمالى  الجزاءات ");
            $('#total_add').focus();
            return false;
          }
          var notes =$('#notes_add').val();
         var emp_day_price=$('#day_price_add').val();

          var the_finance_cln_periods_id=$("#the_finance_cln_periods_id").val();

          jQuery.ajax({
   url:'{{ route('MainSalaryEmployeeSanctions.checkExsistsBefor') }}',
   type:'post',
   'dataType':'json',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',employees_code:employees_code,the_finance_cln_periods_id:the_finance_cln_periods_id},
   success: function(data){
  if(data=='exsists_befor'){
   var res=confirm("يوجد سجل جزاءت سابق مسجل للموظف هل تريد االاستمرار ؟");
   if(res==true){
      var flagRes= true;
   }else{
      var flagRes= false;
   }
   }else{
      var flagRes= true;
   }
   if(flagRes==true){
     
      jQuery.ajax({
   url:'{{ route('MainSalaryEmployeeSanctions.store') }}',
   type:'post',
   'dataType':'json',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',employees_code:employees_code,finance_cln_periods_id:the_finance_cln_periods_id,sanctions_type:sanctions_type,value:value,total:total,notes:notes,emp_day_price:emp_day_price},
   success: function(data){
      cealer();
      $("#AddModal").modal('hide');
      ajax_search();
    
   },
   error:function(){

      $("#backup_freeze_modal").modal('hide');
   alert("عفوا لقد حدث خطأ ");
   }
   
   });
   }

   },
   error:function(){
   alert("عفوا لقد حدث خطأ ");
   }
   
   });
      });



      
      $(document).on('click','#do_edit_now',function(e){
       
          var main_salary_employee_id=$(this).data("main_salary_employee_id");
         var id= $(this).data("id"); 
         var employees_code =$('#employees_code_Edit').val();
         if(employees_code==""){
            alert("من فضلك اختر الموظف");
            $('#employees_code_Edit').focus();
            return false;
          }

          var sanctions_type =$('#sanctions_type_Edit').val();
         if(sanctions_type==""){
            alert("من فضلك اختر نوع الجزاء");
            $('#sanctions_type_Edit').focus();
            return false;
          }
          var value =$('#value_Edit').val();
         if(value==""){
            alert("من فضلك ادخل عدد ايام الجزاء ");
            $('#value_Edit').focus();
            return false;
          }
          var notes =$('#notes_Edit').val();
         var emp_day_price=$('#day_price_Edit').val();
         var total =$('#total_Edit').val(); 

          var the_finance_cln_periods_id=$("#the_finance_cln_periods_id").val();

          jQuery.ajax({
   url:'{{ route('MainSalaryEmployeeSanctions.do_edit_row') }}',
   type:'post',
   'dataType':'html',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',id:id,employees_code:employees_code,finance_cln_periods_id:the_finance_cln_periods_id,sanctions_type:sanctions_type,value:value,total:total,notes:notes,emp_day_price:emp_day_price,main_salary_employee_id:main_salary_employee_id},
   success: function(data){
      ajax_search();
      $("#EditModal").modal('hide');
   },
   error:function(){  
   alert("عفوا لقد حدث خطأ ");
   }
   
   });
      });


   
   
      $(document).on('input','#value_add',function(e){
         var value_add= $(this).val();
         if(value_add==""){value_add=0;}
         var day_price_add=$("#day_price_add").val();
         $("#total_add").val(value_add*day_price_add);
      });

      $(document).on('input','#value_Edit',function(e){
         var value_Edit= $(this).val();
         if(value_Edit==""){value_Edit=0;}
         var day_price_Edit=$("#day_price_Edit").val();
         $("#total_Edit").val(value_Edit*day_price_Edit);
      });




      $(document).on('change','#employees_code_search',function(e){

         ajax_search();
      });
      $(document).on('change','#sanctions_type_search',function(e){

       ajax_search();
      });

   function ajax_search(){
   var employees_code=$("#employees_code_search").val();
   var sanctions_type=$("#sanctions_type_search").val();
   var finance_cln_periods_id=$("#the_finance_cln_periods_id").val();
   jQuery.ajax({
   url:'{{ route('MainSalaryEmployeeSanctions.ajax_search') }}',
   type:'post',
   'dataType':'html',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',employees_code:employees_code,sanctions_type:sanctions_type,finance_cln_periods_id:finance_cln_periods_id},
   success: function(data){
      
   $("#ajax_responce_serachDiv").html(data);
   },
   error:function(){
   alert("عفوا لقد حدث خطأ ");
   }
   
   });
}


   $(document).on('click','#ajax_pagination_in_search a',function(e){
   e.preventDefault();
   var employees_code=$("#employees_code_search").val();
   var sanctions_type=$("#sanctions_type_search").val();
   var finance_cln_periods_id=$("#the_finance_cln_periods_id").val();
   var linkurl=$(this).attr("href");
   jQuery.ajax({
   url:linkurl,
   type:'post',
   'dataType':'html',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',employees_code:employees_code,sanctions_type:sanctions_type,finance_cln_periods_id:finance_cln_periods_id},
   success: function(data){
   $("#ajax_responce_serachDiv").html(data);
   },
   error:function(){
   alert("عفوا لقد حدث خطأ ");
   }
   
   });
   
   });
   
   
   $(document).on('click','.delete_this_row',function(e){
      var res=confirm("هل انت متاكد من الحزف ؟");
      if(!res){
         return false;
      }
      var finance_cln_periods_id=$("#the_finance_cln_periods_id").val();
      var main_salary_employee_id=$(this).data("main_salary_employee_id");
      var id= $(this).data("id");
     // $("#backup_freeze_modal").modal('show');
      jQuery.ajax({
   url:'{{ route('MainSalaryEmployeeSanctions.delete_row') }}',
   type:'post',
   'dataType':'json',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',id:id,main_salary_employee_id:main_salary_employee_id,finance_cln_periods_id:finance_cln_periods_id},
   success: function(data){
      ajax_search();
      alert("Done");
   
   },
   error:function(){
   alert("عفوا لقد حدث خطأ ");
   }
});
   });


   $(document).on('click','.load_edit_row',function(e){
      
      var finance_cln_periods_id=$("#the_finance_cln_periods_id").val();
      var main_salary_employee_id=$(this).data("main_salary_employee_id");
      var id= $(this).data("id");

      jQuery.ajax({
   url:'{{ route('MainSalaryEmployeeSanctions.load_edit_row') }}',
   type:'post',
   'dataType':'html',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',id:id,finance_cln_periods_id:finance_cln_periods_id,main_salary_employee_id:main_salary_employee_id},
   success: function(data){
   $("#EditModalBody").html(data);
   $("#EditModal").modal("show");
   $('.select2').select2();
   },
   error:function(){
   alert("عفوا لقد حدث خطأ ");
   }
});
   });




   });  
</script>
@endsection
