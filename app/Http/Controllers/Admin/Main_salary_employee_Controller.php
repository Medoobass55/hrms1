<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Allowancas;
use App\Models\Admin;
use App\Models\Admin_panel_setting;
use App\Models\Branche;
use App\Models\Departement;
use App\Models\Employee;
use App\Models\Finance_calender;
use App\Models\Finance_cln_periods;
use App\Models\jobs_categorie;
use App\Models\Main_salary_employee;
use App\Models\Main_salary_employee_sanction;
use Illuminate\Support\Facades\DB;


class Main_salary_employee_Controller extends Controller
{
     //use GeneralTrait;
     public function index(){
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
        return view('admin.Main_salary_employee.index', ['data' => $data]);
        }
    
    
        public function show ($finance_cln_periods_id){
            $com_code = auth()->user()->com_code;
            $finance_cln_periods_data=get_cols_where_row(new Finance_cln_periods(),array("*"),array('com_code'=> $com_code,'id'=>$finance_cln_periods_id));
    
            if(empty($finance_cln_periods_data)){
                return redirect()->route('Main_salary_employee.index')->with(['error'=> 'عفوا غير قادر للوصول الى البيانات المطلوبة']);
            }
            $data=get_cols_where_p(new Main_salary_employee(),array("employees_code",'id',"total_benefits","total_deducions","final_the_net","is_take_action_diss_collec","is_stoped","branch_id","emp_Departments_code","emp_jobs_id"),array('com_code'=> $com_code,'finance_cln_periods_id'=>$finance_cln_periods_id),'id','DESC',PC);
            if(!empty($data)){
                foreach($data as $info){
                    $info->emp_name_now=get_field_value(new Employee(),"emp_name",array('com_code'=>$com_code,"employees_code" => $info->employees_code));
                    $info->emp_photo=get_field_value(new Employee(),"emp_photo",array('com_code'=>$com_code,"employees_code" => $info->employees_code));
                    $info->emp_gender=get_field_value(new Employee(),"emp_gender",array('com_code'=>$com_code,"employees_code" => $info->employees_code));
                    $info->branch_name=get_field_value(new Branche(),"name",array('com_code'=>$com_code,"id"=>$info->branch_id));
                    $info->Departments_name=get_field_value(new Departement(),"name",array('com_code'=>$com_code,"id"=>$info->emp_Departments_code));
                    $info->emp_jobs_name=get_field_value(new jobs_categorie(),"name",array('com_code'=>$com_code,"id"=>$info->emp_jobs_id));
                }
            }
    
            $other['branches'] = get_cols_where(new Branche(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
            $other['departements'] = get_cols_where(new Departement(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
            $other['jobs'] = get_cols_where(new jobs_categorie(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
            
            $other['employee']= get_cols_where(new Employee(),array('employees_code','emp_name','emp_sal','day_price'),array('com_code'=>$com_code),'employees_code','ASC');
            $other['nothave']=0;
            if($finance_cln_periods_data['is_open']==1){
                if(!empty($other['employee'])){
                    foreach($other['employee'] as $info){
                        $info->counter=get_count_where(new Main_salary_employee(),array('com_code'=>$com_code,'employees_code'=>$info->employees_code,'finance_cln_periods_id'=>$finance_cln_periods_id));
                        if($info->counter){
                        $other['nothave']++;
                        }
                    }
                }
            }
          
            return view('admin.Main_salary_employee.show', ['data' => $data,'finance_cln_periods_data'=>$finance_cln_periods_data,'other'=>$other]);
        }

        
    public function ajax_search(Request $request)
    {
        if ($request->ajax()) {
            $com_code = auth()->user()->com_code;
            $employees_code = $request->zketo_code;
            $emp_name = $request->emp_name;
            $branch_id = $request->branch_id;
            $emp_Departments_code = $request->emp_Departments_code;
            $emp_jobs_id = $request->emp_jobs_id;
            $Functiona_status = $request->Functiona_status;
            $sal_cach_ar_visa = $request->sal_cach_or_visa;
            $is_stoped = $request->is_stoped;
            //$checdCode = $request->checdCode;

            if ($employees_code == '') {
                //هنا نعمل شرط دائم التحقق

                $field1 = "id";
                $operator1 = ">";
                $value1 = 0;
            } else {
                $field1 = "employees_code";
                $operator1 = "=";
                $value1 = $employees_code;
            }
            if ($emp_name == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field2 = "id";
                $operator2 = ">";
                $value2 = 0;
            } else {
                $field2 = "employees_code";
                $operator2 = "=";
                $value2 = $emp_name;
            }
            if ($branch_id == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field3 = "id";
                $operator3 = ">";
                $value3 = 0;
            } else {
                $field3 = "branch_id";
                $operator3 = "=";
                $value3 = $branch_id;
            }
            if ($emp_Departments_code == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field4 = "id";
                $operator4 = ">";
                $value4 = 0;
            } else {
                $field4 = "emp_Departments_code";
                $operator4 = "=";
                $value4 = $emp_Departments_code;
            }

            if ($emp_jobs_id == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field5 = "id";
                $operator5 = ">";
                $value5 = 0;
            } else {
                $field5 = "emp_jobs_id";
                $operator5 = "=";
                $value5 = $emp_jobs_id;
            }
            if ($Functiona_status == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field6 = "id";
                $operator6 = ">";
                $value6 = 0;
            } else {
                $field6 = "Functiona_status";
                $operator6 = "=";
                $value6 = $Functiona_status;
            }
            if ($sal_cach_ar_visa == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field7 = "id";
                $operator7 = ">";
                $value7 = 0;
            } else {
                $field7 = "sal_cach_ar_visa";
                $operator7 = "=";
                $value7 = $sal_cach_ar_visa;
            }
          
            if ($is_stoped == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field8 = "id";
                $operator8 = ">";
                $value8 = 0;
            } else {
                $field8 = "is_stoped";
                $operator8 = "=";
                $value8 = $is_stoped;
            }


            $data = Main_salary_employee::select("*")->where($field1, $operator1, $value1)
                ->where($field2, $operator2, $value2)
                ->where($field3, $operator3, $value3)->where($field4, $operator4, $value4)
                ->where($field5, $operator5, $value5)->where($field6, $operator6, $value6)
                ->where($field7, $operator7, $value7)->where($field8, $operator8, $value8)
                ->orderby('id', 'DESC')->paginate(PC);

                if(!empty($data)){
                    foreach($data as $info){
                        $info->emp_name_now=get_field_value(new Employee(),"emp_name",array('com_code'=>$com_code,"employees_code" => $info->employees_code));
                        $info->branch_name=get_field_value(new Branche(),"name",array('com_code'=>$com_code,"id"=>$info->branch_id));
                        $info->Departments_name=get_field_value(new Departement(),"name",array('com_code'=>$com_code,"id"=>$info->emp_Departments_code));
                        $info->emp_jobs_name=get_field_value(new jobs_categorie(),"name",array('com_code'=>$com_code,"id"=>$info->emp_jobs_id));
                    }
                }
            return view('admin.Main_salary_employee.ajax_search', ['data' => $data]);
        }
    }


    public function print_search(Request $request)
    {    
        if ($request->ajax()) {
            $com_code = auth()->user()->com_code;
            $employees_code = $request->zketo_code;
            $emp_name = $request->emp_name;
            $branch_id = $request->branch_id;
            $emp_Departments_code = $request->emp_Departments_code;
            $emp_jobs_id = $request->emp_jobs_id;
            $Functiona_status = $request->Functiona_status;
            $sal_cach_ar_visa = $request->sal_cach_or_visa;
            $is_stoped = $request->is_stoped;
            //$checdCode = $request->checdCode;

            if ($employees_code == '') {
                //هنا نعمل شرط دائم التحقق

                $field1 = "id";
                $operator1 = ">";
                $value1 = 0;
            } else {
                $field1 = "employees_code";
                $operator1 = "=";
                $value1 = $employees_code;
            }
            if ($emp_name == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field2 = "id";
                $operator2 = ">";
                $value2 = 0;
            } else {
                $field2 = "employees_code";
                $operator2 = "=";
                $value2 = $emp_name;
            }
            if ($branch_id == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field3 = "id";
                $operator3 = ">";
                $value3 = 0;
            } else {
                $field3 = "branch_id";
                $operator3 = "=";
                $value3 = $branch_id;
            }
            if ($emp_Departments_code == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field4 = "id";
                $operator4 = ">";
                $value4 = 0;
            } else {
                $field4 = "emp_Departments_code";
                $operator4 = "=";
                $value4 = $emp_Departments_code;
            }

            if ($emp_jobs_id == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field5 = "id";
                $operator5 = ">";
                $value5 = 0;
            } else {
                $field5 = "emp_jobs_id";
                $operator5 = "=";
                $value5 = $emp_jobs_id;
            }
            if ($Functiona_status == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field6 = "id";
                $operator6 = ">";
                $value6 = 0;
            } else {
                $field6 = "Functiona_status";
                $operator6 = "=";
                $value6 = $Functiona_status;
            }
            if ($sal_cach_ar_visa == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field7 = "id";
                $operator7 = ">";
                $value7 = 0;
            } else {
                $field7 = "sal_cach_ar_visa";
                $operator7 = "=";
                $value7 = $sal_cach_ar_visa;
            }
          
            if ($is_stoped == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field8 = "id";
                $operator8 = ">";
                $value8 = 0;
            } else {
                $field8 = "is_stoped";
                $operator8 = "=";
                $value8 = $is_stoped;
            }


            $data = Main_salary_employee::select("*")->where($field1, $operator1, $value1)
                ->where($field2, $operator2, $value2)
                ->where($field3, $operator3, $value3)->where($field4, $operator4, $value4)
                ->where($field5, $operator5, $value5)->where($field6, $operator6, $value6)
                ->where($field7, $operator7, $value7)->where($field8, $operator8, $value8)
                ->orderby('id', 'DESC')->paginate(PC);

                if(!empty($data)){
                    foreach($data as $info){
                        $info->emp_name_now=get_field_value(new Employee(),"emp_name",array('com_code'=>$com_code,"employees_code" => $info->employees_code));
                        $info->branch_name=get_field_value(new Branche(),"name",array('com_code'=>$com_code,"id"=>$info->branch_id));
                        $info->Departments_name=get_field_value(new Departement(),"name",array('com_code'=>$com_code,"id"=>$info->emp_Departments_code));
                        $info->emp_jobs_name=get_field_value(new jobs_categorie(),"name",array('com_code'=>$com_code,"id"=>$info->emp_jobs_id));
                    }
                }

                $other['employee']= get_cols_where(new Employee(),array('employees_code','emp_name','emp_sal','day_price'),array('com_code'=>$com_code),'employees_code','ASC');
                
                    if(!empty($other['employee'])){
                        foreach($other['employee'] as $info){
                            $info->counter=get_count_where(new Main_salary_employee(),array('com_code'=>$com_code,'employees_code'=>$info->employees_code));
                        }
                    }
            
            return view('admin.Main_salary_employee.print_search', ['data' => $data,'other'=>$other]);
        }
    }


  public function AddMinuelSalary(Request $request ){

    if ($request->ajax()) {
    $com_code = auth()->user()->com_code;
    $finance_cln_periods_data=get_cols_where_row(new Finance_cln_periods(),array("*"),array('com_code'=> $com_code,'id'=>$request->the_finance_cln_periods_id));

    if(empty($finance_cln_periods_data)){
        return redirect()->route('Main_salary_employee.index')->with(['error'=> 'عفوا غير قادر للوصول الى البيانات المطلوبة']);
    }
    if($finance_cln_periods_data['is_open'] !=1){
        return redirect()->back()->with(['error'=> 'عفوا لا يمكن أضافة رواتب للشهر المالى الحالى فى هذى المرحلة  ']);
    }


    $Employee_Data = get_cols_where_row(new Employee(), array('*'), array('com_code' => $com_code, 'employees_code' => $request->employees_code));
    if(empty($Employee_Data)){
        return redirect()->back()->with(['error'=> 'عفوا غير قادر للوصول الى بيانات الموظف ']);
    }
            $DataSalaryToInsert = array();
            $DataSalaryToInsert['finance_cln_periods_id'] = $request->the_finance_cln_periods_id;
            $DataSalaryToInsert['employees_code'] = $Employee_Data['employees_code'];
            $DataSalaryToInsert['com_code'] = $com_code;


            $checkExsistcount = get_count_where(new Main_salary_employee(), $DataSalaryToInsert);
            if ($checkExsistcount > 0) {
                return redirect()->route('Main_salary_employee.index')->with(['error'=> 'عفوا هذا الموظف له سجل راتب   مضاف بالشهر المالى الحالى ']);
            }

                $DataSalaryToInsert['emp_name'] =$Employee_Data['emp_name'];
                $DataSalaryToInsert['day_price'] = $Employee_Data['day_price'];
                $DataSalaryToInsert['is_Sensitive_manager_data'] = $Employee_Data['is_Sensitive_manager_data'];
                $DataSalaryToInsert['branch_id'] = $Employee_Data['branch_id'];
                $DataSalaryToInsert['Functiona_status'] = $Employee_Data['Functiona_status'];
                $DataSalaryToInsert['emp_Departments_code'] = $Employee_Data['emp_Departments_code'];
                $DataSalaryToInsert['emp_jobs_id'] = $Employee_Data['emp_jobs_id'];
                
                $lastSalrayData = get_cols_where_row_orderby(new Main_salary_employee(), array('final_the_net_after_close_trahil'), array('com_code' => $com_code, 'employees_code' => $Employee_Data['employees_code'], 'is_archived' => 1), 'id', 'DESC');
                if (!empty($lastSalrayData)) {
                    $DataSalaryToInsert['last_salary_remain_blance'] = $lastSalrayData['final_the_net_after_close_trahil'];
                } else {
                    $DataSalaryToInsert['last_salary_remain_blance'] = 0;
                }
                $DataSalaryToInsert['emp_sal'] = $Employee_Data['emp_sal'];
                $DataSalaryToInsert['last_salary_remain_blance'] = 0;
                $DataSalaryToInsert['year_and_month'] = $finance_cln_periods_data['year_and_month'];
                $DataSalaryToInsert['FINANCE_YR'] = $finance_cln_periods_data['FINANCE_YR'];
                $DataSalaryToInsert['sal_cach_ar_visa'] = $Employee_Data['sal_cach_ar_visa'];
                $DataSalaryToInsert['is_stoped'] = 1;
                $DataSalaryToInsert['added_by'] = auth()->user()->id;

                $falg=insert(new Main_salary_employee(), $DataSalaryToInsert, true);
               if(!empty( $falg)){
                Recalculate_Main_salary_employee($falg['id']);
                }
           
                return json_encode("done");
        //return redirect()->back()->with(['success'=> 'لقد تم أضافة راتب الشهر المالى بنجاح ']); 
  }

}

  
  public function delete_Salary(Request $request ){

    if ($request->ajax()) {
    $com_code = auth()->user()->com_code;
    $finance_cln_periods_data=get_cols_where_row(new Finance_cln_periods(),array("*"),array('com_code'=> $com_code,'id'=>$request->the_finance_cln_periods_id,"is_open" =>1));

    if(empty($finance_cln_periods_data)){
        $main_salary_employee_data=get_cols_where_row(new Main_salary_employee(),array("*"),array('com_code'=>$com_code,'id'=>$request->id,'finance_cln_periods_id'=> $request->finance_cln_periods_id,'is_archived'=>0));
        if(!empty($main_salary_employee_data)){
            destroy(new Main_salary_employee(),array('com_code'=>$com_code,'id'=>$request->id,'finance_cln_periods_id'=> $request->finance_cln_periods_id,'is_archived'=>0));
            return json_encode("done");
        }
    }

}
  }

}
