@if(@isset($data) and !@empty($data) and count($data)>0 )
<table id="example2" class="table table-bordered table-hover" style="margin-top:1px">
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
            <td> @if ($info->is_dismissail_done==1) نعم @else لا @endif</td>
            <td> @if ($info->is_archived==1) نعم @else لا @endif</td>
            
            
           

          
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