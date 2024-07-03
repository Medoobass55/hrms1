<!DOCTYPE html>
<html>

<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <title> بحث  جزاءات الروتب</title>
   <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
   <link rel="stylesheet" href="{{ asset('assets/admin/css/bootstrap_rtl-v4.2.1/bootstrap.min.css')}}">
   <style>
      @media print {
         .hidden-print {
            display: none;
         }
      }

      @media print {
         #printButton {
            display: none;
         }
      }

      td {
         font-size: 15px !important;
         text-align: center;
      }
      th{
         text-align: center;
      }
   </style>

<body style="padding-top: 10px;font-family: tahoma;">


   <table style="width: 60%;float: right;  margin-right: 5px;" dir="rtl">

      <tr>
         <td style="text-align: center;padding: 5px;font-weight: bold;"> <span style=" display: inline-block;
               width: 500px;
               height: 30px;
               text-align: center;
               color: red;
               border: 1px solid bl بأضافى أيام الاضافى  بالروتبack;  border-radius: 10px !important ">
               بحث أضافى أيام رواتب  الشهر المالى  بالشهر المالى ({{ $finance_cln_periods_data['month']->name }} لسنة {{ $finance_cln_periods_data['FINANCE_YR'] }})
            </span>
         </td>
      </tr>
      <tr>
         <td style="text-align: center;padding: 5px;font-weight: bold;">
            <span style=" display: inline-block;
                  width: 400px;
                  height: 30px;
                  text-align: center;
                  color: blue;
                  border: 1px solid black; border-radius: 10px !important">
               طبع بتاريخ @php echo date('Y-m-d'); @endphp
            </span>
         </td>
      </tr>
      <tr>
         <td style="text-align: center;padding: 5px;font-weight: bold;">
            <span style=" display: inline-block;
                  width: 400px;
                  height: 30px;
                  text-align: center;
                  color: blue;
                  border: 1px solid black;  border-radius: 10px !important">
               طبع بواسطة {{ auth()->user()->name }}
            </span>
         </td>
      </tr>
   </table>
   <table style="width: 35%;float: right; margin-left: 5px; " dir="rtl">
      <tr>
         <td style="text-align:left !important;padding: 5px;">
            <img style="width: 150px; height: 110px; border-radius: 10px;"
               src="{{ asset('assets/admin/uploads').'/'.$systemData['image'] }}">
            <p>{{ $systemData['company_name'] }}</p>
         </td>
      </tr>
   </table>

   <br>

   <table dir="rtl" id="example2" class="table table-bordered table-hover" style="width: 99%;margin: 0 auto;">
      <thead style="background-color: yellow">
         <th style="width: 1%">  م</th>
         <th style="width: 10%">  كود الموظف</th>
         <th style="width: 37%">  الاسم الموظف</th>
         <th style="width: 6%">  أيام الاضافى </th>
         <th style="width: 5%">   الاجمالى</th>
         <th style="width: 23%">   اضافة بواسطة</th>
         <th style="width: 10%">    تاريخ التحديث </th>
         <th style="width: 8%">    الحالة</th>
         </thead>


      </thead>
      <tbody>@php $i=1; @endphp

         @foreach ($data as $info )
         <tr>
            <td> {{ $i }}</td>
            <td> {{ $info->employees_code }} </td>
            <td> {{ $info->emp_name }}
               @if(!empty($info->notes))
               <br> <span style="color: brown">ملاحظة : </span> {{ $info->notes }} 
               @endif
            </td>

            <td> {{ $info->value*1 }} </td>
            <td> {{ $info->total }} </td>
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
         </tr>

   </tr>
   @php $i++; @endphp
   @endforeach
   <tr>
<td style="background-color:lightsalmon;" colspan="3"> الاجمالي 

</td>
<td style="background-color: lightgreen;text-align: right" > 
{{ $other['value_sum']*1 }} يوم
</td>
<td style="background-color: lightgreen;text-align: right; " colspan="4" > 
{{ $other['total_sum']*1 }} جنيه
</td>

   </tr>
</tbody>
</table>





   <br>
   <p style="
         padding: 10px 10px 0px 10px;
         bottom: 0;
         width: 100%;
         /* Height of the footer*/ 
         text-align: center;font-size: 16px; font-weight: bold;
         "> {{ $systemData['address'] }} - {{ $systemData['phones'] }} </p>
   <div class="clearfix"></div> <br>
   <p class="text-center">
      <button onclick="window.print()" class="btn btn-success btn-sm" id="printButton">طباعة</button>
   </p>
</body>

</html>