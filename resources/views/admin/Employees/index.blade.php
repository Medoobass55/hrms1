@extends('layouts.admin')
@section('title')
بيانات الموظفين
@endsection
@section('contentheader')
قائمة الضبط
@endsection
@section("css")
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endsection
@section('contentheaderactivelink')
<a href="{{ route('Employees.index') }}">     الموظفين</a>
@endsection
@section('contentheaderactive')
عرض
@endsection
@section('content')
<div class="col-12">
   <div class="card">
      <div class="card-header">
         <h3 class="card-title card_title_center">  بيانات  الموظفين 
            <a href="{{ route('Employees.create') }}" class="btn btn-sm btn-success">اضافة جديد</a>
         </h3>
      </div>

      <div class="row" style="padding: 5px;">
         <div class="col-md-3">
            <div class="form-group">
               <label>  
                  <!--input checked type="radio" name="checdCode" value="employee_code"> كود الموظف
                  <input type="radio" name="checdCode" value="zketo_code"--> كود البصمة
               </label>
               <input autofocus type="text" name="zketo_code_search" id="zketo_code_search" class="form-control" value="" >
              
            </div>
         </div>
         <div class="col-md-3">
            <div class="form-group">
               <label>    اسم الموظف  </label>
               <input type="text" name="emp_name_search" id="emp_name_search" class="form-control" value="" >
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
                     <label> بحث نوع الجنس  </label>
                     <select  name="emp_gender_search" id="emp_gender_search" class="form-control">
                     <option value="all" > اختار النوع </option>
                     <option  value="1">ذكر</option>
                     <option  value="2">انثي</option>
                     </select>           
                  </div>
               </div>
      </div>

      <div class="card-body" id="ajax_responce_serachDiv">
         @if(@isset($data) and !@empty($data) and count($data)>0 )
         <table id="example2" class="table table-bordered table-hover">
            <thead class="custom_thead">
               <th>    كود الموظف</th>
               <th>    الاسم </th>
               <th>    الفرع </th>
               <th>    الادارة </th>
               <th>    الوظيفة </th>
               <th>    الحالة الوظيفة </th>     
               <th>  صورة الموظف</th>
               
               <th></th>
            </thead>
            <tbody>
               @foreach ( $data as $info )
               <tr>
                  <td>{{ $info->zketo_code }}</td>
                  <td>{{ $info->emp_name }}</td>
                  <td>
                     @if(!empty($info->Branch))
                     {{ $info->Branch->name }}@endif</td>
                  <td>
                     @if(!empty($info->Departements))
                     {{ $info->Departements->name }}@endif</td>
                     <td>
                        @if(!empty($info->Jobs))
                        {{ $info->Jobs->name }}@endif</td>
                        <td>
            @if($info->Functiona_status == 1 )  بالخدمة @else خارج الخدمة@endif </td>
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

                  <!--td هذا البند واقف لحين البت فيه>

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
                  </td-->
                  <td>
                     <a  href="{{ route('Employees.edit',$info->id) }}" class="btn btn-success btn-sm">تعديل</a>
                     <a  href="{{ route('Employees.destroy',$info->id) }}" class="btn are_you_shur  btn-danger btn-sm">حذف</a>
                     <a  href="{{ route('Employees.show',$info->id) }}"  class="btn btn-info btn-sm">المزيد</a>
                     
                     
                  </td>
               </tr>
               @endforeach
            </tbody>
         </table>
         <br>
         <div class="col-md-12 text-center">
            {{ $data->links('pagination::bootstrap-5') }}
         </div>
         @else
         <p class="bg-danger text-center"> عفوا لاتوجد بيانات لعرضها</p>
         @endif
      </div>
   </div>
</div>

@endsection
@section("script")
<script>
   $(document).ready(function(){
      $(document).on('input','#zketo_code_search',function(e){ 
      ajax_search();
   });
      
      $(document).on('input','#emp_name_search',function(e){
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
   $(document).on('change','#emp_gender_search',function(e){
     
      ajax_search();
      
   });
     
   function ajax_search(){
      var zketo_code=$("#zketo_code_search").val();
   var emp_name=$("#emp_name_search").val();
   var branch_id=$("#branch_id_search").val();
   var emp_Departments_code=$("#emp_Departments_code_search").val();  
   var emp_jobs_id=$("#emp_jobs_id_search").val();
   var Functiona_status=$("#Functiona_status_search").val();
   var sal_cach_or_visa=$("#sal_cach_or_visa_search").val();
   var emp_gender=$("#emp_gender_search").val();

   //var hour_to_range=$("#hour_to_range").val();
   jQuery.ajax({
   url:"{{ route('Employees.ajax_search') }}",
   type:'post',
   'dataType':'html',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',zketo_code:zketo_code,branch_id:branch_id,emp_name:emp_name,emp_Departments_code:emp_Departments_code,emp_jobs_id:emp_jobs_id,Functiona_status:Functiona_status,sal_cach_or_visa:sal_cach_or_visa,emp_gender:emp_gender},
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
   data:{"_token":'{{ csrf_token() }}',zketo_code:zketo_code,branch_id:branch_id,emp_name:emp_name,emp_Departments_code:emp_Departments_code,emp_jobs_id:emp_jobs_id,Functiona_status:Functiona_status,sal_cach_or_visa:sal_cach_or_visa,emp_gender:emp_gender},
   success: function(data){
   $("#ajax_responce_serachDiv").html(data);
   },
   error:function(){
   alert("عفوا لقد حدث خطأ ");
   }
   
   });
   
   });
   
   
   
   
   
   });
   
   
</script>

   <script src="{{ asset('assets/admin/plugins/select2/js/select2.full.min.js') }}">  //Initialize Select2 Elements
      $('.select2').select2({
        theme: 'bootstrap4'
      });</script>
   @endsection

