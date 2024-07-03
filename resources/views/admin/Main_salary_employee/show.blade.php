@extends('layouts.admin')
@section('title')
الرواتب مفصلة 
@endsection
@section('contentheader')
قائمة الاجور
@endsection
@section("css")
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endsection
@section('contentheaderactivelink')
<a href="{{ route('Main_Salary_Employee.index') }}">  الرواتب مفصلة </a>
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
         <h3 class="card-title card_title_center">  بيانات رواتب الموظفين مفصلة بالشهر المالى ({{ $finance_cln_periods_data['month']->name }} لسنة {{ $finance_cln_periods_data['FINANCE_YR'] }})
          
         </h3>
         
         @if($finance_cln_periods_data['is_open']==1)
         <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#AddModal">اضافة راتب يدويا </button>
         @endif

      </div>

      
      <form  action="{{ route('Main_Salary_Employee.print_search') }}" target="_blank"  method="post" enctype="multipart/form-data">
         @csrf
         <input type="hidden" name="the_finance_cln_periods_id" id="the_finance_cln_periods_id" value="{{ $finance_cln_periods_data['id'] }}">
      
         <div class="row" style="padding: 5px;">
         
            <div class="col-md-3">
               <div class="form-group">
                  <label>  كود البصمة </label>
                  <input autofocus type="text" name="zketo_code_search" id="zketo_code_search" class="form-control" value="" >
                 
               </div>
            </div>

            <div class="col-md-3">
               <div class="form-group">
                  <label>  بحث بالموظفين</label>
                  <select name="employees_code_search" id="employees_code_search" class="form-control select2">
                     <option value="all">  بحث بالكل </option>
                     @if (@isset($other['employee']) && !@empty($other['employee']))
                     @foreach ($other['employee'] as $info )
                     <option value="{{ $info->employees_code }}"> {{ $info->emp_name }} </option>
                     @endforeach
                     @endif
                  </select>
               </div>
            </div>
   
           <div class="col-md-3">
                     <div class="form-group">
                        <label>  بحث بالفروع </label>
                        <select name="branch_id_search" id="branch_id_search" class="form-control select2">
                           <option value="all">بحث بالكل  </option>
                           @if (@isset($other['branches']) && !@empty($other['branches']))
                           @foreach ($other['branches'] as $info )
                           <option  value="{{ $info->id }}"> {{ $info->name }} </option>
                           @endforeach
                           @endif
                        </select>
                     
                     </div>
                  </div>
   
                  <div class="col-md-3">
                     <div class="form-group">
                        <label>   بحث بالادارة</label>
                        <select name='emp_Departments_code_search' id="emp_Departments_code_search" class="form-control select2">
                           <option value="all"> بحث بالكل</option>
                           @if (@isset($other['departements']) && !@empty($other['departements']))
                           @foreach ($other['departements'] as $info )
                           <option  value="{{ $info->id }}"> {{ $info->name }} </option>
                           @endforeach
                           @endif
                        </select>    
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="form-group">
                        <label> بحث بالوظيفة </label>
                        <select name="emp_jobs_id_search" id="emp_jobs_id_search" class="form-control select2">
                           <option value="all">اختر الوظيفة</option>
                           @if (@isset($other['jobs']) && !@empty($other['jobs']))
                           @foreach ($other['jobs'] as $info )
                           <option  value="{{ $info->id }}"> {{ $info->name }} </option>
                           @endforeach
                           @endif
                        </select>     
                     </div>
                  </div>
   
                  <div class="col-md-3">
                     <div class="form-group">
                        <label>   بحث بالحالة الوظيفية</label>
                        <select  name="Functiona_status_search" id="Functiona_status_search" class="form-control">
                        <option value="all"> اختار الحالة</option>
                        <option   @if(old('Functiona_status')==1) selected @endif  value="1">بالخدمة</option>
                        <option  value="0">خارج الخدمة</option>
                 </select>                   
                     </div>
                  </div>
   
                  <div class="col-md-3">
                     <div class="form-group">
                        <label>بحث نوع صرف راتب </label>
                        <select  name="sal_cach_or_visa_search" id="sal_cach_or_visa_search" class="form-control">
                           <option value="all">اختر الحالة</option>
                        <option    value="1">فيزا</option>
                        <option    value="2">كاش</option>
                   
                     </select>             
                     </div>
                  </div>
                  
   
                  <div class="col-md-3">
                     <div class="form-group">
                        <label> بحث باحالة المرتب   </label>
                        <select  name="is_stoped_search" id="is_stoped_search" class="form-control">
                        <option value="all" > اختار النوع </option>
                        <option  value="0">غير موقوف </option>
                        <option  value="1"> موقوف</option>
                        </select>           
                     </div>
                  </div>

                  <div class="col-md-12">
                     <div class="form-group text-center">
                        <button type="post" style="margin-bottom: 2px;margin-top: 1px;" class="btn btn-sm btn-info custom_button">طباعة البحث</button>     
                     </div>
                  </div>
         
               </div>
      </form>
   
      <div class="card-body" id="ajax_responce_serachDiv" style="padding: 0px 5px">
         @if(@isset($data) and !@empty($data) and count($data)>0 )
         <table id="example2" class="table table-bordered table-hover" style="margin-top:0px">
            <thead class="custom_thead">
               <th>   كود  </th>
               <th>  الاسم الموظف</th>
               <th>  الفرع </th>
               <th> الادارة</th>
               <th> الوظيفة</th>
               <th> صافى المرتب</th>
               <th>حالة الارشفة</th>
               <th>  صورة الموظف</th>
               <th>    </th>
         
            </thead>
            <tbody>
               @foreach ( $data as $info )
               <tr>
         
                  <td> {{ $info->employees_code }} </td>
                  <td> {{ $info->emp_name_now }} </td>
                  
                  <td>{{ $info->branch_name}} </td>
                  <td> {{ $info->Departments_name}}</td>
                  <td>{{ $info->emp_jobs_name}} </td>
                  <td>{{ $info->final_the_net }} </td>
     
             <td> @if ($info->is_archived==1) مؤارشف @else مفتوح @endif</td>
             <td>
               @if(!empty($info->emp_photo))
               <img src="{{ asset('assets/admin/uploads').'/'.$info->emp_photo }}" style="border-radius:50%; width: 80px; height: 80px;" class="rounded-circle" alt=" الصورة الشخصية للموظف  ">
                     @else
                  @if($info->emp_gender == 1)
                  <img src="{{ asset('assets/admin/uploads/11.png')  }}" style="border-radius:50%; width: 80px; height: 80px;" class="rounded-circle" alt=" الصورة الشخصية للموظف  ">
                  @else
                  <img src="{{ asset('assets/admin/uploads/avatar2.png') }}" style="border-radius:50%; width: 80px; height: 80px;" class="rounded-circle" alt=" الصورة الشخصية للموظف  ">
                  @endif
               @endif
           </td>
             <td>
              
               <button data-id="{{ $info->id }}"  class="btn delete_this_row btn-danger btn-sm">حذف</button>
               
               @if($info->is_stoped ==1 )  
               <a href=""  class="btn btn-success btn-sm" > التفاصيل</a>
              
              @endif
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
         <h4 class="modal-title">  أضافة راتب جديد يدويا  بالشهر المالى </h4>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
           <span aria-hidden="true">&times;</span></button>
       </div>
       <div class="modal-body" id="AddModalBody" style="background-color: white;color: black">
        
      <div class="row">
         <div class="col-md-4">
            <div class="form-group">
      <label>  بيانات الموظفين الذين ليس لهم رواتب بالشهر الحالى (عدد {{ $other['nothave']*1 }})</label>
               <select name="employees_code_Add" id="employees_code_Add" class="form-control select2">
                  <option value="">اختر  الموظف </option>
                  @if (@isset( $other['employee']) && !@empty( $other['employee']))
                  @foreach ( $other['employee'] as $info )
                  @if($info->counter>0) @continue @endif
                  <option value="{{ $info->employees_code }}" data-s="{{ $info->emp_sal }}" > {{ $info->emp_name }} ({{ $info->employees_code }}) @if($info->counter>0)(له مرتب مضاف بالفعل ) @endif </option>
                  @endforeach
                  @endif
               </select>
            </div>
         </div>
         <div class="col-md-4 related_employees_Add" style="display: none;" >
            <div class="form-group">
               <label>راتب الموظف الشهري</label>
               <input readonly type="text" name="emp_sal_add" id="emp_sal_add"  class="form-control" value="0" >
            </div>
         </div>
      
         <div class="col-md-4">
            <div class="form-group text-left">
               <button style="margin-top: 33px" class="btn btn-sm btn-danger do_add_now" data-id="do_add_nowa" type="submit" name="submit">فتح سجل راتب لهذا الشهر </button>
               
            </div>
         </div>

      </div>
         
       </div>
       <div class="modal-footer justify-content-between">
         <button type="button" class="btn btn-outline-light" data-dismiss="modal">Close</button>
         
       </div>
     </div>
     <!-- /.modal-content --> 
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

      

      function cealer(){
   $("#employees_code_Add").val("");
   $(".related_employees_add").hide();

}

   
   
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



 
      $(document).on('input','#zketo_code_search',function(e){ 
      ajax_search();
   });
      
      $(document).on('change','#employees_code_search',function(e){
         ajax_search();
      });
      $(document).on('change','#branch_id_search',function(e){
         ajax_search();  
      });

      $(document).on('change','#emp_Departments_code_search',function(e){
      ajax_search();
   });
   $(document).on('change','#emp_jobs_id_search',function(e){
      ajax_search();
   });
   $(document).on('change','#Functiona_status_search',function(e){
      ajax_search();
   });
   $(document).on('change','#sal_cach_or_visa_search',function(e){
      ajax_search();
   });
   $(document).on('change','#is_stoped_search',function(e){
     
      ajax_search();
      
   });
     
   function ajax_search(){
      var zketo_code=$("#zketo_code_search").val();
   var emp_name=$("#employees_code_search").val();
   var branch_id=$("#branch_id_search").val();
   var emp_Departments_code=$("#emp_Departments_code_search").val();  
   var emp_jobs_id=$("#emp_jobs_id_search").val();
   var Functiona_status=$("#Functiona_status_search").val();
   var sal_cach_or_visa=$("#sal_cach_or_visa_search").val();
   var is_stoped=$("#is_stoped_search").val();

   //var hour_to_range=$("#hour_to_range").val();
   jQuery.ajax({
   url:"{{ route('Main_Salary_Employee.ajax_search') }}",
   type:'post',
   'dataType':'html',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',zketo_code:zketo_code,branch_id:branch_id,emp_name:emp_name,emp_Departments_code:emp_Departments_code,emp_jobs_id:emp_jobs_id,Functiona_status:Functiona_status,sal_cach_or_visa:sal_cach_or_visa,is_stoped:is_stoped},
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
   var branch_id=$("#branch_id_search").val();
   var emp_name=$("#emp_name_search").val();
   //var hour_to_range=$("#hour_to_range").val();
   var linkurl=$(this).attr("href");
   jQuery.ajax({
   url:linkurl,
   type:'post',
   'dataType':'html',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',zketo_code:zketo_code,branch_id:branch_id,emp_name:emp_name,emp_Departments_code:emp_Departments_code,emp_jobs_id:emp_jobs_id,Functiona_status:Functiona_status,sal_cach_or_visa:sal_cach_or_visa,is_stoped:is_stoped},
   success: function(data){
   $("#ajax_responce_serachDiv").html(data);
   },
   error:function(){
   alert("عفوا لقد حدث خطأ ");
   }
   
   });
   
   });
   
   
   
   
   

   
   
  
   
   $(document).on('click','.do_add_now',function(e){
         var employees_code =$('#employees_code_Add').val();
         if(employees_code==""){
            alert("من فضلك اختر الموظف");
            $('#employees_code_Add').focus();
            return false;
          }
          
          var the_finance_cln_periods_id=$("#the_finance_cln_periods_id").val();

          jQuery.ajax({
   url:"{{ route('Main_Salary_Employee.AddMinuelSalary') }}",
   type:'post',
   'dataType':'json',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',employees_code:employees_code,the_finance_cln_periods_id:the_finance_cln_periods_id},
   success: function(data){
      cealer();
      $("#AddModal").modal('hide');
      ajax_search();
   },
   error:function(){
   alert( 'عفوا هذا الموظف له سجل راتب   مضاف بالشهر المالى الحالى ');
   }
   
   });
      });



      $(document).on('click','.delete_this_row',function(e){
      var res=confirm("هل انت متاكد من الحزف ؟");
      if(!res){
         return false;
      }
      var finance_cln_periods_id=$("#the_finance_cln_periods_id").val();
    
      var id= $(this).data("id");
     // $("#backup_freeze_modal").modal('show');
      jQuery.ajax({
   url:'{{ route('Main_Salary_Employee.delete_Salary') }}',
   type:'post',
   'dataType':'json',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',id:id,finance_cln_periods_id:finance_cln_periods_id},
   success: function(data){
      ajax_search();
      alert("تم حزف الراتب بنجاح");
   
   },
   error:function(){
   alert("عفوا لقد حدث خطأ ");
   }
});
   })


   });  
</script>
@endsection



