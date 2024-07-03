@extends('layouts.admin')
@section('title')
السلف المستديمة
@endsection
@section('contentheader')
قائمة الاجور
@endsection
@section("css")
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endsection
@section('contentheaderactivelink')
<a href="{{ route('MainSalaryEmployee_p_Loans.index') }}">  السلف المستديمة</a>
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
         <h3 class="card-title card_title_center">  بيانات السلف المستديمة  للموظفين    
         </h3>
         
         <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#AddModal">اضافة جديد</button>


      </div>
      <form  action="{{ route('MainSalaryEmployee_p_Loans.print_search') }}" target="_blank"  method="post" enctype="multipart/form-data">
         @csrf
         
      <div class="row" style="padding-bottom: 1px;">
      <div class="col-md-3">
         <div class="form-group">
            <label>  بحث بالموظفين</label>
            <select name="employees_code_search" id="employees_code_search" class="form-control select2">
               <option value="all">  بحث بالكل </option>
               @if (@isset($other['employees']) && !@empty($other['employees']))
               @foreach ($other['employees'] as $info )
               <option value="{{ $info->employees_code }}"> {{ $info->emp_name }} ({{ $info->employees_code }})</option>
               @endforeach
               @endif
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

               <th>  الاسم الموظف</th>
               <th>   قيمة السلفة</th>
               <th>   عدد الشهور </th>
               <th>   قيمة القسط الشهري</th>
               <th>   هل صرفت </th>
               <th>   هل انتهت </th>           
               <th>    </th>
         
            </thead>
            <tbody>
               @foreach ( $data as $info )
               <tr>

                  <td> {{ $info->emp_name }}
                     @if(!empty($info->notes))
                     <br> <span style="color: brown">ملاحظة : </span> {{ $info->notes }} 
                     @endif
                  </td>
                  <td> {{ $info->total }} </td>
                  <td> {{ $info->month_number }} </td>
                  <td> {{ $info->month_kast_value }} </td>
                  <td> @if ($info->is_dismissail_done==1) نعم @else لا @endif
                     @if ($info->is_dismissail_done==0 and $info->is_archived==0)
                     <a href="{{ route('MainSalaryEmployee_p_Loans.delete_now',$info->id) }}"   class="btn are_you_shur btn-danger btn-sm"> صرف الان</a>
                     @endif
                  
                  </td>
                  <td> @if ($info->is_archived==1) نعم @else لا @endif</td>
                  
                  
                 
             <td>
               @if($info->is_archived==0 and $info->is_dismissail_done==0)
               <button data-id="{{ $info->id }}"  class="btn load_edit_row btn-primary btn-sm">تعديل</button>
               <a href="{{ route('MainSalaryEmployee_p_Loans.delete',$info->id) }}"   class="btn are_you_shur btn-danger btn-sm">حذف</a>
               
               @endif
               <button data-id="{{ $info->id }}"  class="btn load_akasat_details_Mod btn-dark btn-sm">عرض الاقساط  </button>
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
<input type="hidden" value="@php echo date("Y-m-d"); @endphp" id="the_today_date" >

<div class="modal fade" id="AddModal" >
   <div class="modal-dialog modal-xl">
     <div class="modal-content bg-info">
       <div class="modal-header">
         <h4 class="modal-title">  أضافة السلف المستديمة للموظفين  </h4>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
           <span aria-hidden="true">&times;</span></button>
       </div>
       <div class="modal-body" id="AddModalBody" style="background-color: white;color: black">

      <div class="row">
         <div class="col-md-4">
            <div class="form-group">
               <label>  بيانات الموظفين</label>
               <select name="employees_code_Add" id="employees_code_Add" class="form-control select2">
                  <option value="">اختر  الموظف </option>
                  @if (@isset($other['employees']) && !@empty($other['employees']))
                  @foreach ($other['employees'] as $info )
                  <option value="{{ $info->employees_code }}" data-s="{{ $info->emp_sal }}" data-dp="{{ $info->day_price }}"> {{ $info->emp_name }} ({{ $info->employees_code }})</option>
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
   
         <div class="col-md-4 related_employees_Add"  >
            <div class="form-group">
               <label>  أجر اليوم الواحد</label>
               <input readonly type="text" name="day_price_add" id="day_price_add" class="form-control" value="0" >
            </div>
         </div>


         <div class="col-md-4 " >
            <div class="form-group">
               <label>  أجمالى  قيمة السلفة المستديمة</label>
               <input  type="text" name="total_add" id="total_add"  oninput="this.value=this.value.replace(/[^0-9.]/g,'');" class="form-control" value="0" >
            </div>
         </div>

         <div class="col-md-4 " >
            <div class="form-group">
               <label>  عدد الشهور للاقساط</label>
               <input  type="text" name="month_number_add" id="month_number_add"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" class="form-control" value="0" >
            </div>
         </div>
         <div class="col-md-4 " >
            <div class="form-group">
               <label>  قيمة القسط الشهرى</label>
               <input  readonly type="text" name="month_kast_value_add" id="month_kast_value_add"  oninput="this.value=this.value.replace(/[^0-9.]/g,'');" class="form-control" value="0" >
            </div>
         </div>

         <div class="col-md-4 " >
            <div class="form-group">
               <label>  يبدأ اول قسط بتاريخ</label>
               <input  type="date" name="year_and_month_start_date_add" id="year_and_month_start_date_add" value="{{ old('year_and_month_start_add') }}"  class="form-control" >
            </div>
         </div>

         <div class="col-md-8 " >
            <div class="form-group">
               <label> ملاحظات</label>
               <input  type="text" name="notes_add" id="notes_add"   class="form-control" value="" >
            </div>
         </div>
       
         <div class="col-md-12">
            <div class="form-group text-center">
               <hr>
               <button  class="btn btn-sm btn-danger" id="do_add_now" type="submit" name="submit">أضافة السلفة المستديمة</button>
               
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


 <div class="modal fade" id="AksatDeteilsModal" >
   <div class="modal-dialog modal-xl">
     <div class="modal-content bg-info">
       <div class="modal-header">
         <h4 class="modal-title">  عرض تفاصيل اقساط سلفة مستديمة للموظفين </h4>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
           <span aria-hidden="true">&times;</span></button>
       </div>
       <div class="modal-body" id="AksatDeteilsModalBody" style="background-color: white;color: black">


       </div>
       <div class="modal-footer justify-content-between">
         <button type="button" class="btn btn-outline-light" data-dismiss="modal">Close</button>
         
       </div>
     </div>
     <!-- /.modal-content --> 
   </div>
   <!-- /.modal-dialog -->
 </div>



 <div class="modal fade" id="EditModal" >
   <div class="modal-dialog modal-xl">
     <div class="modal-content bg-info">
       <div class="modal-header">
         <h4 class="modal-title"> تعديل السلف المستديمة للموظفين </h4>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
           <span aria-hidden="true">&times;</span></button>
       </div>
       <div class="modal-body" id="EditModalBody" style="background-color: white;color: black">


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
  $("#allowancas_types_add").val("");
   $("#value_add").val("");
   $(".related_employees_add").hide();
}

function recalulate_add_p_row(){
   var total_add =$('#total_add').val();
   if(total_add==""){total_add=0;}
   var month_number_add =$('#month_number_add').val();
   if(month_number_add==""){month_number_add=0;}
   if(total_add !=0 && month_number_add !=0){
      var month_kast_value_Add = parseFloat(total_add)/parseFloat(month_number_add);
      $("#month_kast_value_add").val(month_kast_value_Add.toFixed(2)*1);
   }else{
      $('#month_kast_value_add').val(0);
   }
}
$(document).on('input','#total_add',function(e){
   recalulate_add_p_row();

});

$(document).on('input','#month_number_add',function(e){
   recalulate_add_p_row();

});


      $(document).on('click','#do_add_now',function(e){
         var employees_code =$('#employees_code_Add').val();
         if(employees_code==""){
            alert("من فضلك اختر الموظف");
            $('#employees_code_Add').focus();
            return false;
          }
          
        
          var total_add =$('#total_add').val();
         if(total_add==""){
            alert("من فضلك ادخل اجمالى  السلف المستديمة");
            $('#total_add').focus();
            return false;
          }
          var month_number_add =$('#month_number_add').val();
         if(month_number_add==""){
            alert("من فضلك ادخل عدد شهور اللاقساط  ");
            $('#month_number_add').focus();
            return false;
          }

          var month_kast_value_add =$('#month_kast_value_add').val();
         if(month_kast_value_add==""){
            alert("من فضلك ادخل قيمة القسط الشهرى   ");
            $('#month_kast_value_add').focus();
            return false;
          }

          var year_and_month_start_date_add =$('#year_and_month_start_date_add').val();
         if(year_and_month_start_date_add=="" ||  year_and_month_start_date_add==0){
            alert("من فضلك ادخل تاريخ سداد اول قسط  ");
            $('#year_and_month_start_date_add').focus();
            return false;
          }


          var the_today_date = $('#the_today_date').val();
          var year_and_month_start_date_add =$('#year_and_month_start_date_add').val();
         if(year_and_month_start_date_add < the_today_date){
            alert("من فضلك ادخل تاريخ سداد صحيح يكون مساوى او اكبر من تاريخ اليوم  ");
            $('#year_and_month_start_date_add').focus();
            return false;
          }

          var notes =$('#notes_add').val();
         var emp_day_price=$('#day_price_add').val();
         var emp_sal=$('#emp_sal_add').val();

          jQuery.ajax({
   url:'{{ route('MainSalaryEmployee_p_Loans.checkExsistsBefor') }}',
   type:'post',
   'dataType':'json',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',employees_code:employees_code},
   success: function(data){
  if(data=='exsists_befor'){
   var res=confirm("يوجد سجل سلفة مستديمة سابق مسجل للموظف هل تريد االاستمرار ؟");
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
   url:'{{ route('MainSalaryEmployee_p_Loans.store') }}',
   type:'post',
   'dataType':'json',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',employees_code:employees_code,
   month_number:month_number_add,month_kast_value:month_kast_value_add,
   year_and_month_start_date:year_and_month_start_date_add,emp_sal:emp_sal,
   total:total_add,emp_day_price:emp_day_price,notes:notes},
   success: function(data){
     // ajax_search();
      //cealer();
      $("#AddModal").modal('hide');
      
    
   },
   error:function(){

      //$("#backup_freeze_modal").modal('hide');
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



      function recalulate_add_p_row_E(){
   var total_edit =$('#total_edit').val();
   if(total_edit==""){total_edit=0;}
   var month_number_edit =$('#month_number_edit').val();
   if(month_number_edit==""){month_number_edit=0;}
   if(total_edit !=0 && month_number_edit !=0){
      var month_kast_value_edit = parseFloat(total_edit)/parseFloat(month_number_edit);
      $("#month_kast_value_edit").val(month_kast_value_edit.toFixed(2)*1);
   }else{
      $('#month_kast_value_edit').val(0);
   }
}
$(document).on('input','#total_edit',function(e){
   recalulate_add_p_row_E();
 
});

$(document).on('input','#month_number_edit',function(e){
   recalulate_add_p_row_E();

});


      $(document).on('click','#do_edit_now',function(e){
         var employees_code =$('#employees_code_edit').val();
         if(employees_code==""){
            alert("من فضلك اختر الموظف");
            $('#employees_code_edit').focus();
            return false;
          }
          
        
          var total_edit =$('#total_edit').val();
         if(total_edit==""){
            alert("من فضلك ادخل اجمالى  السلف المستديمة");
            $('#total_edit').focus();
            return false;
          }
          var month_number_edit =$('#month_number_edit').val();
         if(month_number_edit==""){
            alert("من فضلك ادخل عدد شهور اللاقساط  ");
            $('#month_number_edit').focus();
            return false;
          }

          var month_kast_value_edit =$('#month_kast_value_edit').val();
         if(month_kast_value_edit==""){
            alert("من فضلك ادخل قيمة القسط الشهرى   ");
            $('#month_kast_value_edit').focus();
            return false;
          }

          var year_and_month_start_date_edit =$('#year_and_month_start_date_edit').val();
         if(year_and_month_start_date_edit=="" ||  year_and_month_start_date_edit==0){
            alert("من فضلك ادخل تاريخ سداد اول قسط  ");
            $('#year_and_month_start_date_edit').focus();
            return false;
          }


          var the_today_date = $('#the_today_date').val();
          var year_and_month_start_date_edit =$('#year_and_month_start_date_edit').val();
         if(year_and_month_start_date_edit < the_today_date){
            alert("من فضلك ادخل تاريخ سداد صحيح يكون مساوى او اكبر من تاريخ اليوم  ");
            $('#year_and_month_start_date_edit').focus();
            return false;
          }
          var id= $(this).data("id"); 
          var notes =$('#notes_edit').val();
         var emp_day_price=$('#day_price_edit').val();
         var emp_sal=$('#emp_sal_edit').val();

         jQuery.ajax({
   url:'{{ route('MainSalaryEmployee_p_Loans.do_edit_row') }}',
   type:'post',
   'dataType':'json',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',id:id,employees_code:employees_code,
   month_number:month_number_edit,month_kast_value:month_kast_value_edit,
   year_and_month_start_date:year_and_month_start_date_edit,emp_sal:emp_sal,
   total:total_edit,emp_day_price:emp_day_price,notes:notes},
   success: function(data){
     // ajax_search();
      //cealer();
      alert('تم التعديل');
      $("#EditModal").modal('hide');
      
    
   },
   error:function(){

      //$("#backup_freeze_modal").modal('hide');
   alert("عفوا لقد حدث خطأ ");
   }
   
   });
      });
 
    
      $(document).on('change','#employees_code_search',function(e){
         ajax_search();
      });



      function ajax_search(){
   var employees_code=$("#employees_code_search").val();
   
   jQuery.ajax({
   url:'{{ route('MainSalaryEmployee_p_Loans.ajax_search') }}',
   type:'post',
   'dataType':'html',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',employees_code:employees_code},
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
   var linkurl=$(this).attr("href");
   jQuery.ajax({
   url:linkurl,
   type:'post',
   'dataType':'html',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',employees_code:employees_code},
   success: function(data){
   $("#ajax_responce_serachDiv").html(data);
   },
   error:function(){
   alert("عفوا لقد حدث خطأ ");
   }
   
   });
   
   });
   
   
   $(document).on('click','.load_edit_row',function(e){
      
      var id= $(this).data("id");
     // $("#backup_freeze_modal").modal('show');
      jQuery.ajax({
   url:'{{ route('MainSalaryEmployee_p_Loans.load_edit_row') }}',
   type:'post',
   'dataType':'html',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',id:id},
   success: function(data){
      $("#EditModalBody").html(data);
   $("#EditModal").modal("show");
   
   },
   error:function(){
   alert("عفوا لقد حدث خطأ ");
   }
});
   });


   $(document).on('click','.load_akasat_details_Mod',function(e){
      
      var id= $(this).data("id");

      jQuery.ajax({ 
   url:"{{ route('MainSalaryEmployee_p_Loans.load_akasat_details') }}",
   type:'post',
   'dataType':'html',
   cache:false,
   data:{"_token":'{{ csrf_token() }}',id:id},
   success: function(data){ 
   $("#AksatDeteilsModalBody").html(data);
   $("#AksatDeteilsModal").modal("show");
   //$('.select2').select2();
   },
   error:function(){
   alert("عفوا لقد حدث خطأ ");
   }
});
   });
   load_dismissail_now



   });  
</script>
@endsection
