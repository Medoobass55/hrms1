@if(@isset($data ) and !@empty($data ) )

@if(@isset($data['aksatDetails'] ) and !@empty($data['aksatDetails'] ) )

<p class="text-center"> تفاصيل الاقساط على السلفة المستديمة لهذا الموظف</p>

<table id="example2" class="table table-bordered table-hover">
   <tr>
      <td class="width30">تاريخ الاضافة</td>
      <td>
         @php
         $dt=new DateTime($data['created_at']);
         $date=$dt->format("Y-m-d");
         $time=$dt->format("h:i");
         $newDateTime=date("a",strtotime($data['created_at']));
         $newDateTimeType= (($newDateTime=='AM')?'صباحا ':'مساء'); 
         @endphp
        ({{ $date }} ) 
        ({{ $time }} {{ $newDateTimeType }} ) 
        
         {{ $data->added->name }} 
      </td>
      @if($data->dismissail_by>0)
      <td class="width30">تاريخ الصرف</td>
      <td>
         
         @php
         $dt=new DateTime($data->dismissail_at);
         $date=$dt->format("Y-m-d");
         $time=$dt->format("h:i");
         $newDateTime=date("a",strtotime($data->dismissail_at));
         $newDateTimeType= (($newDateTime=='AM')?'صباحا ':'مساء'); 
         @endphp
         ({{ $date }})  
         ({{ $time }})
         ({{ $newDateTimeType }}) 
         {{ $data->dismissailby->name }} 
        
         @endif
      </td>

   </tr>
   @if($data->updated_by<0)
   <tr>
      
      <td class="width50">تاريخ التحديث</td>
      <td>
         
         @php
         $dt=new DateTime($data->updated_at);
         $date=$dt->format("Y-m-d");
         $time=$dt->format("h:i");
         $newDateTime=date("a",strtotime($data->updated_at));
         $newDateTimeType= (($newDateTime=='AM')?'صباحا ':'مساء'); 
         @endphp
         {{ $date }}  
         {{ $time }}
         {{ $newDateTimeType }} 
         {{ $data->updatedby->name }} 
        
         @endif
      </td>
   </tr>
 
</table>


<table id="example2" class="table table-bordered table-hover">
   <thead class="custom_thead">
      <th>   شهر الاستحقاق  </th>
      <th>  قيمة القسط</th>
      <th>  حالة الدفع</th>
      <th>  حالة الارشفة</th>
      <th>    ملاحظات</th>
   </thead>
   <tbody>
      @foreach ( $data['aksatDetails']  as $info )
      <tr>
         <td> {{ $info->year_and_month }} </td>
         <td> {{ $info->month_kast_value }} </td>
         <td> @if ($info->state==1) تم الدفع على المرتب @elseif($info->state==2) تم الدفع كاش @else بأنتظار الدفع @endif</td>
         <td> @if ($info->is_archived==1) نعم @else لا @endif</td>
         <td> {{ $info->notes }} </td>
 
      </tr>
      @endforeach
   </tbody>
</table>
@else
<p class="bg-danger text-center"> عفوا لاتوجد بيانات لعرضها</p>
@endif

@else
<p class="bg-danger text-center"> عفوا لاتوجد بيانات لعرضها</p>
@endif