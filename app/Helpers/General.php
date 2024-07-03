<?php 

use App\Models\Employee;
use App\Models\Finance_cln_periods;
use App\Models\Main_salary_employee;
use App\Models\Main_salary_employee_absence;
use App\Models\Main_salary_employee_addtion;
use App\Models\Main_salary_employee_allowancas;
use App\Models\Main_salary_employee_discount;
use App\Models\Main_salary_employee_loans;
use App\Models\Main_salary_employee_p_loans;
use App\Models\Main_salary_employee_rewards;
use App\Models\Main_salary_employee_sanction;
use App\Models\Main_salary_p_loans_akast;
use App\Models\Employee_fixed_suits;



function Recalculate_Main_salary_employee($main_salary_employee_id)
{
    $com_code = auth()->user()->id;
    $main_salary_employee_data = get_cols_where_row(new Main_salary_employee(), array("*"), array('com_code' => $com_code, 'id' => $main_salary_employee_id, 'is_archived' => 0));
    if (!empty($main_salary_employee_data)) {
        $employee_data = get_cols_where_row(new Employee(), array("Motivation", "Socialnsurancecutmonthely", "medicalinsurancecutmonthely", "emp_sal", "day_price","id"), array('com_code' => $com_code, 'employees_code' => $main_salary_employee_data['employees_code']));
        $finance_cln_periods_data = get_cols_where_row(new Finance_cln_periods(), array("year_and_month"), array('com_code' => $com_code, 'is_open' => 1, 'id' => $main_salary_employee_data['finance_cln_periods_id']));
        if (!empty($employee_data and !empty($finance_cln_periods_data))) {
            // المستحق للموظف الاستحقاقات
            $dataToUpdata['day_price'] = $employee_data['day_price'];
            $dataToUpdata['emp_sal'] = $employee_data['emp_sal'];
            $dataToUpdata['Motivation'] = $employee_data['Motivation'];
            $dataToUpdata['fixed_suits'] = get_sum_where(new Employee_fixed_suits(), "value", array('com_code' => $com_code, 'employees_id' => $employee_data['id']));
            $dataToUpdata['changable_suits'] = get_sum_where(new Main_salary_employee_allowancas(), "total", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
            $dataToUpdata['additions'] = get_sum_where(new Main_salary_employee_rewards(), "total", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
            $dataToUpdata['additions_days_countr'] = get_sum_where(new Main_salary_employee_addtion(), "value", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
            $dataToUpdata['additions_days'] = get_sum_where(new Main_salary_employee_addtion(), "total", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
            $dataToUpdata['total_benefits'] = $dataToUpdata['emp_sal'] + $dataToUpdata['Motivation'] + $dataToUpdata['fixed_suits'] +
            $dataToUpdata['changable_suits'] + $dataToUpdata['additions'] + $dataToUpdata['additions_days'];
            //ثانيا المستحق على الموظف الاستقطاعات
            $dataToUpdata['socialnsurancacutmonthely'] = $employee_data['Socialnsurancecutmonthely'];
            $dataToUpdata['medicalinsurancacutmonthely'] = $employee_data['medicalinsurancecutmonthely'];
            $dataToUpdata['Sanctions_days_counter'] = get_sum_where(new Main_salary_employee_sanction(), "value", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
            $dataToUpdata['Sanctions_days_total'] = get_sum_where(new Main_salary_employee_sanction(), "total", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
            $dataToUpdata['absence_days_countr'] = get_sum_where(new Main_salary_employee_absence(), "value", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
            $dataToUpdata['absence_days'] = get_sum_where(new Main_salary_employee_absence(), "total", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
            $dataToUpdata['discount'] = get_sum_where(new Main_salary_employee_discount(), "total", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
            $dataToUpdata['monthly_loan'] = get_sum_where(new Main_salary_employee_loans(), "total", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
            $dataToUpdata['permanent_loan'] = Main_salary_p_loans_akast::where('com_code', '=', $com_code)->
            where('year_and_month', '=', $finance_cln_periods_data['year_and_month'])->
            where('is_archived', '=', 0)->where('state', '!=', 2)->sum('month_kast_value');

            $dataToUpdataAksat['state'] = 1;
            $dataToUpdataAksat['main_salary_employee_id'] = $main_salary_employee_id;
            Main_salary_p_loans_akast::where('com_code', '=', $com_code)->
            where('year_and_month', '=', $finance_cln_periods_data['year_and_month'])
            ->where('is_archived', '=', 0)->where('state', '!=', 2)->update($dataToUpdataAksat);

            $dataToUpdata['total_deducions'] = $dataToUpdata['socialnsurancacutmonthely'] +
             $dataToUpdata['medicalinsurancacutmonthely'] +
                $dataToUpdata['Sanctions_days_total'] + $dataToUpdata['absence_days'] + 
                $dataToUpdata['discount'] +
                $dataToUpdata['monthly_loan'] + $dataToUpdata['permanent_loan'];
            //صافى المرتب
            $dataToUpdata['final_the_net'] = $main_salary_employee_data['last_salary_remain_blance'] + ($dataToUpdata['total_benefits'] - $dataToUpdata['total_deducions']);
            update(new Main_salary_employee(), $dataToUpdata, array('com_code' => $com_code, 'id' => $main_salary_employee_id, 'is_archived' => 0));
        }
    }  
}

////////////////////////////////////////////////////////////
function uploadImage($folder, $image)
{
$extension = strtolower($image->extension());
$filename =  rand(100, 999) . '.' . $extension;
$image->getClientOriginalName = $filename;
$image->move($folder, $filename);
return $filename;
} 
/*get some cols by pagination table */
function get_cols_where_p($model=null, $columns_names = array(), $where = array(), $order_field="id",$order_type="DESC",$pagination_counter=13)
{
$data = $model::select($columns_names)->where($where)->orderby($order_field, $order_type)->paginate($pagination_counter);
return $data;
}

function get_cols_where_p_order2($model=null, $columns_names = array(), $where = array(), $order_field1="id",$order_type1="DESC",$order_field2="id",$order_type2="DESC",$pagination_counter=13)
{
$data = $model::select($columns_names)->where($where)->orderby($order_field1, $order_type1)->orderby($order_field2, $order_type2)->paginate($pagination_counter);
return $data;
}
/*get some cols by pagination table where 2 */
function get_cols_where2_p($model=null, $columns_names = array(), $where = array(),$where2field=null,$where2operator=null,$where2value=null, $order_field="id",$order_type="DESC",$pagination_counter=13)
{
$data = $model::select($columns_names)->where($where)->where($where2field,$where2operator,$where2value)->
orderby($order_field, $order_type)->paginate($pagination_counter);
return $data;
}
/*get some cols  table */
function get_cols_where($model=null, $columns_names = array(), $where = array(), $order_field="id",$order_type="DESC")
{
$data = $model::select($columns_names)->where($where)->orderby($order_field, $order_type)->get();
return $data;
}
/*get some cols  table */
function get_cols_where_limit($model=null, $columns_names = array(), $where = array(), $order_field="id",$order_type="DESC",$limit=1)
{
$data = $model::select($columns_names)->where($where)->orderby($order_field, $order_type)->limit($limit)->get();
return $data;
}
/*get some cols  table 2 */
function get_cols_where_order2($model=null, $columns_names = array(), $where = array(), $order_field="id",$order_type="DESC",$order_field2="id",$order_type2="DESC")
{
$data = $model::select($columns_names)->where($where)->orderby($order_field, $order_type)->orderby($order_field2, $order_type2)->get();
return $data;
}
/*get some cols  table */
function get_cols($model=null, $columns_names = array(), $order_field="id",$order_type="DESC")
{
$data = $model::select($columns_names)->orderby($order_field, $order_type)->get();
return $data;
}
/*get some cols for one row on table */
function get_cols_where_row($model=null, $columns_names = array(), $where = array())
{
$data = $model::select($columns_names)->where($where)->first();
return $data;
}
/*get some cols row table */
function get_cols_where2_row($model=null, $columns_names = array(), $where = array(),$where2 = "")
{
$data = $model::select($columns_names)->where($where)->where($where2)->first();
return $data;
}

function get_count_where($model=null, $where = array())
{
$data = $model::where($where)->count();
return $data;
}
/*get some cols row table order by */
function get_cols_where_row_orderby($model, $columns_names = array(), $where = array(), $order_field="id",$order_type="DESC")
{
$data = $model::select($columns_names)->where($where)->orderby($order_field, $order_type)->first();
return $data;
}
/*get some cols table */
function insert($model=null, $arrayToInsert=array(),$returnData=false)
{
$flag = $model::create($arrayToInsert);
if($returnData==true){
$data=get_cols_where_row($model,array("*"),$arrayToInsert);
return $data;
}else{
return $flag;
}
}
function get_field_value($model=null, $field_name=null , $where = array())
{
$data = $model::where($where)->value($field_name);
return $data;
}
function update($model=null,$data_to_update=array(),$where=array()){
$flag=$model::where($where)->update($data_to_update);
return $flag;
}
function destroy($model=null,$where=array()){
$flag=$model::where($where)->delete();
return $flag;
}
function get_sum_where($model=null,$field_name=null,$where=array()){
$sum=$model::where($where)->sum($field_name);
return $sum;
}
