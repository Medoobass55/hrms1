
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
                {{$info->Branch->name }}
               
               @endif</td>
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
               @if($info->emp_gender != 1)
               <img src="{{ asset('assets/admin/imgs/5.jpg')  }}" style="border-radius:50%; width: 80px; height: 80px;" class="rounded-circle" alt=" الصورة الشخصية للموظف  ">
               @else
               <img src="{{ asset('assets/admin/imgs/11.jpg') }}" style="border-radius:50%; width: 80px; height: 80px;" class="rounded-circle" alt=" الصورة الشخصية للموظف  ">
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
               <a  href="{{ route('Employees.index') }}"  class="btn btn-info btn-sm">المزيد</a>
               
               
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
