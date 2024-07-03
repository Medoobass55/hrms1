<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Allowancas;
use App\Models\Admin;
use App\Models\Admin_panel_setting;
use App\Models\Employee;
use App\Models\Finance_calender;
use App\Models\Finance_cln_periods;
use App\Models\Main_salary_employee;
use App\Models\Main_salary_employee_allowancas;
use Illuminate\Support\Facades\DB;

class Main_salary_employee_allowancasController extends Controller
{
    public function index()
    {
    $com_code = auth()->user()->com_code;
    $data = get_cols_where_p_order2(new Finance_cln_periods(), array("*"), array("com_code" => $com_code), 'FINANCE_YR', 'DESC','MONTH_ID','ASC', 12);
    if(!empty($data)){
        foreach($data as $info){
            //check statusto open month
            $info->currnetYear=get_cols_where_row(new Finance_calender(),array('is_open'),array("com_code"=>$com_code,'FINANCE_YR'=>$info->FINANCE_YR));
            $info->counterOpenMonth=get_count_where(new Finance_cln_periods(),array("com_code"=>$com_code,'is_open'=>1));
            $info->counterPreviiousMonth=Finance_cln_periods::where("com_code",'=',$com_code)
            ->where('FINANCE_YR','=',$info->FINANCE_YR)
            ->where('MONTH_ID','<',$info->MONTH_ID)
            ->where('is_open','=',0)->count();
            
        }
    }
    //return $info->currnetYear['is_open'];
    return view('admin.Main_salary_employee_allowancas.index', ['data' => $data]);
    }

    
    
    
    public function show ($finance_cln_periods_id){
        $com_code = auth()->user()->com_code;
        $finance_cln_periods_data=get_cols_where_row(new Finance_cln_periods(),array("*"),array('com_code'=> $com_code,'id'=>$finance_cln_periods_id));

        if(empty($finance_cln_periods_data)){
            return redirect()->route('MainSalaryEmployeeAllowancas.index')->with(['error'=> 'عفوا غير قادر للوصول الى البيانات المطلوبة']);
        }
        $data=get_cols_where_p(new Main_salary_employee_allowancas(),array("*"),array('com_code'=> $com_code,'finance_cln_periods_id'=>$finance_cln_periods_id),'id','DESC',PC);
        if(!empty($data)){
            foreach($data as $info){
                $info->emp_name=get_field_value(new Employee(),"emp_name",array('com_code'=>$com_code,"employees_code"=>$info->employees_code));
                $info->allowanca_name=get_field_value(new Allowancas(),"name",array('com_code'=>$com_code,"id"=>$info->allowancas_types_id  ));
            }
        }

        $employee= Main_salary_employee::where('com_code','=',$com_code)->where('finance_cln_periods_id','=',$finance_cln_periods_id)->distinct()->get('employees_code');
        if(!empty($employee)){
            foreach($employee as $info){
                $info->EmployeeData= get_cols_where_row(new Employee(),array('emp_name','emp_sal','day_price'),array('com_code'=>$com_code,'employees_code'=>$info->employees_code));

            }
        }
        $allowanca_types = get_cols_where(new Allowancas(),array('*'),array('com_code'=>$com_code));
        $employee_for_search= get_cols_where(new Employee(),array('employees_code','emp_name','emp_sal','day_price'),array('com_code'=>$com_code),'employees_code','ASC');
        
        return view('admin.Main_salary_employee_allowancas.show', ['data' => $data,'finance_cln_periods_data'=>$finance_cln_periods_data,'employee'=>$employee,'employee_for_search'=>$employee_for_search,'allowanca_types'=>$allowanca_types]);
    }



    public function checkExsistsBefor(Request $request){
        if($request->ajax()){
            $com_code = auth()->user()->com_code;
            $checkExsistsBeforData=get_count_where(new Main_salary_employee_allowancas(),array("com_code"=>$com_code,"finance_cln_periods_id"=>$request->the_finance_cln_periods_id,'employees_code'=>$request->employees_code));
            if($checkExsistsBeforData> 0){
                return json_encode("exsists_befor");
            }else{
                return json_encode("no_exsists_befor");
            }
        }
    }



    public function store(Request $request){
        if($request->ajax()){
            $com_code = auth()->user()->com_code;
            $finance_cln_periods_data=get_cols_where_row(new Finance_cln_periods(),array("id"),array('com_code'=> $com_code,'id'=>$request->finance_cln_periods_id,'is_open'=>1));
            $main_salary_employee_data=get_cols_where_row(new Main_salary_employee(),array("*"),array('com_code'=> $com_code,'finance_cln_periods_id'=>$request->finance_cln_periods_id,'employees_code'=>$request->employees_code,'is_archived'=>0));
            if(!empty($finance_cln_periods_data) and !empty($main_salary_employee_data)){
                DB::beginTransaction();
                $dataToInsert['main_salary_employee_id'] = $main_salary_employee_data['id'];
                $dataToInsert['finance_cln_periods_id'] = $request->finance_cln_periods_id;
                $dataToInsert['is_auto'] = 1;
                $dataToInsert['employees_code'] = $request->employees_code;
                $dataToInsert['emp_day_price'] = $request->emp_day_price;
                $dataToInsert['allowancas_types_id'] = $request->allowancas_types_add;
                //$dataToInsert['value'] = $request->value;
                $dataToInsert['total'] = $request->total;
                $dataToInsert['notes'] = $request->notes;           
                $dataToInsert['added_by'] = auth()->user()->id;
                $dataToInsert['com_code'] = $com_code;
                $falg=insert(new Main_salary_employee_allowancas(), $dataToInsert,true);
                if(!empty( $falg)){
                    Recalculate_Main_salary_employee( $main_salary_employee_data['id']);
                }
                DB::commit();
                return json_encode("done");

            }  
        }
    }

    public function ajax_search(Request $request)
    {
        if ($request->ajax()) {
           
            $employees_code = $request->employees_code;
            $allowanca_types_search = $request->allowanca_types_search;
            $finance_cln_periods_id = $request->finance_cln_periods_id;
            if ($employees_code == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field1 = "id";
                $operator1 = ">";
                $value1 = 0;
            } else {
                $field1 = "employees_code";
                $operator1 = "=";
                $value1 = $employees_code;
            }
            if ($allowanca_types_search == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field2 = "id";
                $operator2 = ">";
                $value2 = 0;
            } else {
                $field2 = "allowancas_types_id";
                $operator2 = "=";
                $value2 = $allowanca_types_search;
            }
            $com_code = auth()->user()->com_code;
            $data = Main_salary_employee_allowancas::select("*")->where($field1, $operator1, $value1)->where($field2, $operator2, $value2)
                ->where('finance_cln_periods_id', '=', $finance_cln_periods_id)->where('com_code', '=', $com_code)->orderby('id', 'DESC')->paginate(PC);
            if (!empty($data)) {
                foreach ($data as $info) {
                    $info->emp_name = get_field_value(new Employee(), "emp_name", array('com_code' => $com_code, "employees_code" => $info->employees_code));
                    $info->allowanca_name=get_field_value(new Allowancas(),"name",array('com_code'=>$com_code,"id"=>$info->Allowancas_id ));
                }
            }
            return view('admin.Main_salary_employee_allowancas.ajax_search', ['data' => $data]);
        }
    }

    public function delete_row(Request $request)
    {
        if ($request->ajax()) {

            $com_code = auth()->user()->com_code;
            $finance_cln_periods_data = get_cols_where_row(new Finance_cln_periods(), array("id"), array('com_code' => $com_code, 'id' => $request->finance_cln_periods_id, 'is_open' => 1));
            $main_salary_employee_data = get_cols_where_row(new Main_salary_employee(), array("id"), array('com_code' => $com_code, 'finance_cln_periods_id' => $request->finance_cln_periods_id, 'id' => $request->main_salary_employee_id, 'is_archived' => 0));
            $data_row = get_cols_where_row(new Main_salary_employee_allowancas(), array("id"), array('com_code' => $com_code, 'id' => $request->id, 'is_archived' => 0, 'finance_cln_periods_id' => $request->finance_cln_periods_id, 'main_salary_employee_id' => $request->main_salary_employee_id));
            //return $finance_cln_periods_data;

            if (!empty($finance_cln_periods_data) and !empty($data_row) and !empty($main_salary_employee_data)) {

                $falg=destroy(new Main_salary_employee_allowancas(), array('com_code' => $com_code, 'id' => $request->id, 'is_archived' => 0, 'finance_cln_periods_id' => $request->finance_cln_periods_id, 'main_salary_employee_id' => $request->main_salary_employee_id));
                if(!empty( $falg)){
                    Recalculate_Main_salary_employee( $request->main_salary_employee_id);
                }
                //return view('admin.Main_salary_employee_allowancas.index');
                return json_encode("done");
            }
        }
    }

    public function load_edit_row(Request $request)
    {
        if ($request->ajax()) {
            $com_code = auth()->user()->com_code;
            $finance_cln_periods_data = get_cols_where_row(new Finance_cln_periods(), array("id"), array('com_code' => $com_code, 'id' => $request->finance_cln_periods_id, 'is_open' => 1));
            $main_salary_employee_data = get_cols_where_row(new Main_salary_employee(), array("id"), array('com_code' => $com_code, 'finance_cln_periods_id' => $request->finance_cln_periods_id, 'id' => $request->main_salary_employee_id, 'is_archived' => 0));
            $data_row = get_cols_where_row(new Main_salary_employee_allowancas(), array("*"), array('com_code' => $com_code, 'id' => $request->id, 'is_archived' => 0, 'finance_cln_periods_id' => $request->finance_cln_periods_id, 'main_salary_employee_id' => $request->main_salary_employee_id));
           // $employee = get_cols_where(new Employee(),array('employees_code','emp_name','emp_sal','day_price'),array('com_code'=>$com_code),'employees_code','ASC');
           $employee= Main_salary_employee::where('com_code','=',$com_code)->where('finance_cln_periods_id','=',$request->finance_cln_periods_id)->distinct()->get('employees_code');
           if(!empty($employee)){
               foreach($employee as $info){
                   $info->EmployeeData= get_cols_where_row(new Employee(),array('emp_name','emp_sal','day_price'),array('com_code'=>$com_code,'employees_code'=>$info->employees_code));
   
               }
           }
           $allowancas_types = get_cols_where(new Allowancas(),array('*'),array('com_code'=>$com_code));
            return view('admin.Main_salary_employee_allowancas.load_edit_row',['finance_cln_periods_data'=>$finance_cln_periods_data,'main_salary_employee_data'=>$main_salary_employee_data,'data_row'=>$data_row,'employee'=>$employee,'allowancas_types'=>$allowancas_types]);

        }
    }

    public function do_edit_row(Request $request)
    {
        if($request->ajax()){

            $com_code = auth()->user()->com_code;           
            $finance_cln_periods_data=get_cols_where_row(new Finance_cln_periods(),array("id"),array('com_code'=> $com_code,'id'=>$request->finance_cln_periods_id,'is_open'=>1));
            $main_salary_employee_data=get_cols_where_row(new Main_salary_employee(),array("*"),array('com_code'=> $com_code,'finance_cln_periods_id'=>$request->finance_cln_periods_id,'id'=>$request->main_salary_employee_id,'employees_code'=>$request->employees_code,'is_archived'=>0));
            $data_row = get_cols_where_row(new Main_salary_employee_allowancas(), array("*"), array('com_code' => $com_code, 'id' => $request->id, 'is_archived' => 0, 'finance_cln_periods_id' => $request->finance_cln_periods_id, 'main_salary_employee_id' => $request->main_salary_employee_id));
            if(!empty($finance_cln_periods_data) and !empty($main_salary_employee_data) and !empty($data_row)){
                DB::beginTransaction();
                $dataToUpdate['employees_code'] = $request->employees_code;
                $dataToUpdate['emp_day_price'] = $request->emp_day_price;
                $dataToUpdate['allowancas_types_id'] = $request->allowancas_types_Edit;
               //$dataToUpdate['value'] = $request->value;
                $dataToUpdate['total'] = $request->total;
                $dataToUpdate['notes'] = $request->notes;           
                $dataToUpdate['updated_by'] = auth()->user()->id;
                $falg=update(new Main_salary_employee_allowancas(), $dataToUpdate, array('com_code' => $com_code, 'id' => $request->id, 'is_archived' => 0, 'finance_cln_periods_id' => $request->finance_cln_periods_id, 'main_salary_employee_id' => $request->main_salary_employee_id));
                if(!empty( $falg)){
                    Recalculate_Main_salary_employee( $request->main_salary_employee_id);
                }
                DB::commit();
                return json_encode("done");

            } 
        }
    }

    public function print_search(Request $request)
    {
        
        
        $employees_code = $request->employees_code_search;
        $sanctions_type = $request->allowanca_types_search;
        $the_finance_cln_periods_id = $request->the_finance_cln_periods_id;
        if ($employees_code == 'all') {
            //هنا نعمل شرط دائم التحقق
            $field1 = "id";
            $operator1 = ">";
            $value1 = 0;
        } else {
            $field1 = "employees_code";
            $operator1 = "=";
            $value1 = $employees_code;
        }
        if ($sanctions_type == 'all') {
            //هنا نعمل شرط دائم التحقق
            $field2 = "id";
            $operator2 = ">";
            $value2 = 0;
        } else {
            $field2 = "allowancas_types_id";
            $operator2 = "=";
            $value2 = $sanctions_type;
        }
        $com_code = auth()->user()->com_code;
        $other['value_sum'] = 0;
        $other['total_sum'] = 0;
        $finance_cln_periods_data=get_cols_where_row(new Finance_cln_periods(),array("*"),array('com_code'=> $com_code,'id'=>$the_finance_cln_periods_id));
        $data = Main_salary_employee_allowancas::select("*")->where($field1, $operator1, $value1)->where($field2, $operator2, $value2)
            ->where('finance_cln_periods_id', '=', $the_finance_cln_periods_id)->where('com_code', '=', $com_code)->orderby('id', 'DESC')->get();
        if (!empty($data)) {
            foreach ($data as $info) {
                $info->emp_name = get_field_value(new Employee(), "emp_name", array('com_code' => $com_code, "employees_code" => $info->employees_code));
                $info->allowanca_name=get_field_value(new Allowancas(),"name",array('com_code'=>$com_code,"id"=>$info->allowancas_types_id ));
                $other['value_sum'] += $info->value;
                $other['total_sum'] += $info->total;
            }
        }
        $systemData = get_cols_where_row(new Admin_panel_setting(), array('company_name', 'image', 'phones', 'address'), array('com_code' => $com_code));
        return view('admin.Main_salary_employee_allowancas.print_search', ['data' => $data ,'systemData'=>$systemData,'finance_cln_periods_data'=>$finance_cln_periods_data ,'other'=>$other]);
    }
}
