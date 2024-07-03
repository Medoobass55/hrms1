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
     
      <button data-id="{{ $info->id }}" data-main_salary_employee_id= "{{ $info->main_salary_employee_id }}" class="btn delete_this_row btn-danger btn-sm">حذف</button>
      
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