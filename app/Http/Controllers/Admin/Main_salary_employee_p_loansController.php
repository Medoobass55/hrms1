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
use App\Models\Main_salary_employee_p_loans;
use App\Models\Main_salary_p_loans_akast;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\alert;

class Main_salary_employee_p_loansController extends Controller
{
    public function index()
    {
        $com_code = auth()->user()->com_code;
        $data = get_cols_where_p(new Main_salary_employee_p_loans(), array("*"), array("com_code" => $com_code), 'id', 'DESC', PC);
        if (!empty($data)) {
            foreach ($data as $info) {
                $info->emp_name = get_field_value(new Employee(), "emp_name", array('com_code' => $com_code, "employees_code" => $info->employees_code));
            }
        }
        $other['employees'] = get_cols_where(new Employee(), array("emp_name", 'employees_code', 'emp_sal', 'day_price'), array('com_code' => $com_code, 'Functiona_status' => 1));
        return view('admin.Main_salary_employee_p_loan.index', ['data' => $data, 'other' => $other]);
    }



    public function checkExsistsBefor(Request $request)
    {
        if ($request->ajax()) {
            $com_code = auth()->user()->com_code;
            $checkExsistsBeforData = get_count_where(new Main_salary_employee_p_loans(), array("com_code" => $com_code, 'employees_code' => $request->employees_code, 'is_archived' => 0));
            if ($checkExsistsBeforData > 0) {
                return json_encode("exsists_befor");
            } else {
                return json_encode("no_exsists_befor");
            }
        }
    }



    public function store(Request $request)
    {
        if ($request->ajax()) {
            $com_code = auth()->user()->com_code;
            $checkExsistsBeforData = get_cols_where_row(new Employee(), array('id'), array("com_code" => $com_code, 'employees_code' => $request->employees_code, 'Functiona_status' => 1));
            if (!empty($checkExsistsBeforData)) {
                DB::beginTransaction();
                $dataToInsert['employees_code'] = $request->employees_code;
                $dataToInsert['month_number'] = $request->month_number;
                $dataToInsert['month_kast_value'] = $request->month_kast_value;
                $dataToInsert['year_and_month_start_date'] = $request->year_and_month_start_date;
                $dataToInsert['year_and_month_start'] = date('Y-m', strtotime($request->year_and_month_start_date));
                $dataToInsert['emp_sal'] = $request->emp_sal;

                $dataToInsert['total'] = $request->total;
                $dataToInsert['notes'] = $request->notes;
                $dataToInsert['added_by'] = auth()->user()->id;
                $dataToInsert['com_code'] = $com_code;
                $FlagParent = insert(new Main_salary_employee_p_loans(), $dataToInsert, true);
                if ($FlagParent) {
                    //تقسيم الاقساط الشهرية تلقائيا
                    $i = 1;
                    $effectiveDate = $dataToInsert['year_and_month_start'];
                    while ($i <= $dataToInsert['month_number']) {
                        $dataToInsertkast['main_salary_p_loans_id'] = $FlagParent['id'];
                        $dataToInsertkast['month_kast_value'] = $dataToInsert['month_kast_value'];
                        $dataToInsertkast['year_and_month'] = $effectiveDate;
                        $dataToInsertkast['state'] = 0;
                        $dataToInsertkast['added_by'] = auth()->user()->id;
                        $dataToInsertkast['com_code'] = $com_code;
                        insert(new Main_salary_p_loans_akast(), $dataToInsertkast);
                        $i++;
                        $effectiveDate = date('Y-m', strtotime("+1 months", strtotime($effectiveDate)));
                    }
                }
                DB::commit();
                return json_encode("done");
            }
        }
    }

    public function load_edit_row(Request $request)
    {
        if ($request->ajax()) {
            $com_code = auth()->user()->com_code;

            $data_Edit = get_cols_where_row(new Main_salary_employee_p_loans(), array("*"), array('com_code' => $com_code, 'id' => $request->id, 'is_archived' => 0));
            $employees_edit = get_cols_where(new Employee(), array('employees_code', 'emp_name', 'emp_sal', 'day_price'), array('com_code' => $com_code, 'Functiona_status' => 1), 'employees_code', 'ASC');
        }
        //return $employees_edit;
        return view('admin.Main_salary_employee_p_loan.load_edit_row', ['data_Edit' => $data_Edit, 'employees_edit' => $employees_edit]);
    }




    public function load_akasat_details(Request $request)
    {
        if ($request->ajax()) {
            $com_code = auth()->user()->com_code;
            $data = get_cols_where_row(new Main_salary_employee_p_loans(), array("*"), array('com_code' => $com_code, 'id' => $request->id));
            if (!empty($data)) {
                $data['aksatDetails'] = get_cols_where(new Main_salary_p_loans_akast(), array("*"), array('com_code' => $com_code, 'main_salary_p_loans_id' => $request->id), 'id', 'ASC');
            }

            return view('admin.Main_salary_employee_p_loan.load_akasat_detail', ['data' => $data]);
        }
    }


    public function delete($id)
    {
        try {
            $com_code = auth()->user()->com_code;
            $dataPerant = get_cols_where_row(new Main_salary_employee_p_loans(), array("*"), array('com_code' => $com_code, 'id' => $id));
            if (empty($dataPerant)) {
                return redirect()->route('MainSalaryEmployee_p_Loans.index')->with(['error' => 'غير قادر  للوصول الى البيانات المطلوبة']);
            }

            if ($dataPerant['is_dismissail_done'] == 1) {
                return redirect()->route('MainSalaryEmployee_p_Loans.index')->with(['error' => ' عفوا لا يمكن حذف سلفة تم صرفه بالفعل']);
            }
            if ($dataPerant['is_archived'] == 1) {
                return redirect()->route('MainSalaryEmployee_p_Loans.index')->with(['error' => ' عفوا لا يمكن حذف سلفة تم صرفه وارشفتها  بالفعل']);
            }
            DB::beginTransaction();
            $FlagParent = destroy(new Main_salary_employee_p_loans(), array('com_code' => $com_code, 'id' => $id, 'is_dismissail_done' => 0));
            if ($FlagParent) {
                destroy(new Main_salary_p_loans_akast(), array('com_code' => $com_code, 'id' => $id, 'state' => 0));
                DB::commit();
            }

            return redirect()->route('MainSalaryEmployee_p_Loans.index')->with(['success' => ' تم حذف البيانات  بنجاح ']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with(['error' => 'عفوا  حدث خطأ  ' . $ex->getMessage()])->withInput();
        }
    }



    public function delete_now($id)
    {
        try {
            $com_code = auth()->user()->com_code;
            $dataPerant = get_cols_where_row(new Main_salary_employee_p_loans(), array("*"), array('com_code' => $com_code, 'id' => $id));
            if (empty($dataPerant)) {
                return redirect()->route('MainSalaryEmployee_p_Loans.index')->with(['error' => 'غير قادر  للوصول الى البيانات المطلوبة']);
            }

            if ($dataPerant['is_dismissail_done'] == 1) {
                return redirect()->route('MainSalaryEmployee_p_Loans.index')->with(['error' => ' عفوا لا يمكن صرف سلفة تم صرفه بالفعل']);
            }
            if ($dataPerant['is_archived'] == 1) {
                return redirect()->route('MainSalaryEmployee_p_Loans.index')->with(['error' => ' عفوا لا يمكن صرف سلفة تم صرفه وارشفتها  بالفعل']);
            }
            DB::beginTransaction();
            $dataToUpdata['is_dismissail_done'] = 1;
            $dataToUpdata['dismissail_by'] = auth()->user()->id;
            $dataToUpdata['dismissail_at'] = date("Y-m-d H:i:s");
            $FlagParent=update(new Main_salary_employee_p_loans(), $dataToUpdata, array('com_code' => $com_code, 'id' => $id, 'is_archived' => 0));
            if($FlagParent){
                $DataToUpdateAksat['is_parent_dismissail_done']=1;
                update(new Main_salary_p_loans_akast(),$DataToUpdateAksat,array('com_code'=>$com_code,'main_salary_p_loans_id'=>$id));
            }
                DB::commit();
           

            return redirect()->route('MainSalaryEmployee_p_Loans.index')->with(['success' => ' تم صرف السلفة  بنجاح ']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with(['error' => 'عفوا  حدث خطأ  ' . $ex->getMessage()])->withInput();
        }
    }

    public function do_edit_row(Request $request)
    {
        if ($request->ajax()) {
            $com_code = auth()->user()->com_code;
            $checkExsistsBeforData = get_cols_where_row(new Employee(), array('id'), array("com_code" => $com_code, 'employees_code' => $request->employees_code, 'Functiona_status' => 1));
            if (!empty($checkExsistsBeforData)) {
                $data_Edit = get_cols_where_row(new Main_salary_employee_p_loans(), array("*"), array('com_code' => $com_code, 'id' => $request->id, 'is_archived' => 0));
                if (!empty($data_Edit)) {
                    DB::beginTransaction();
                    $dataToUpdata['employees_code'] = $request->employees_code;
                    $dataToUpdata['month_number'] = $request->month_number;
                    $dataToUpdata['month_kast_value'] = $request->month_kast_value;
                    $dataToUpdata['year_and_month_start_date'] = $request->year_and_month_start_date;
                    $dataToUpdata['year_and_month_start'] = date('Y-m', strtotime($request->year_and_month_start_date));
                    $dataToUpdata['emp_sal'] = $request->emp_sal;

                    $dataToUpdata['total'] = $request->total;
                    $dataToUpdata['notes'] = $request->notes;
                    $dataToUpdata['updated_by'] = auth()->user()->id;
                    $dataToUpdata['com_code'] = $com_code;
                    $FlagParent = update(new Main_salary_employee_p_loans(), $dataToUpdata, array('com_code' => $com_code, 'id' => $request->id, 'is_archived' => 0));
                    if ($FlagParent) {
                        if ($data_Edit['total'] != $dataToUpdata['total'] or $data_Edit['month_number'] != $dataToUpdata['month_number'] or $data_Edit['month_kast_value'] != $dataToUpdata['month_kast_value'] or $data_Edit['year_and_month_start_date'] != $dataToUpdata['year_and_month_start_date'] or $data_Edit['notes'] != $dataToUpdata['notes']) {
                            $FlaGdelete = destroy(new Main_salary_p_loans_akast(), array('com_code' => $com_code, 'main_salary_p_loans_id' => $request->id));
                            if ($FlaGdelete) {
                                $i = 1;
                                $effectiveDate = $dataToUpdata['year_and_month_start'];
                                while ($i <= $dataToUpdata['month_number']) {
                                    $dataToInsertkast['main_salary_p_loans_id'] = $request['id'];
                                    $dataToInsertkast['month_kast_value'] = $dataToUpdata['month_kast_value'];
                                    $dataToInsertkast['year_and_month'] = $effectiveDate;
                                    $dataToInsertkast['state'] = 0;
                                    $dataToInsertkast['added_by'] = auth()->user()->id;
                                    $dataToInsertkast['com_code'] = $com_code;
                                    insert(new Main_salary_p_loans_akast(), $dataToInsertkast, array('com_code' => $com_code, 'id' => $request->id, 'is_archived' => 0));
                                    $i++;
                                    $effectiveDate = date('Y-m', strtotime("+1 months", strtotime($effectiveDate)));
                                }
                            }
                        }
                        DB::commit();
                        return json_encode("done");
                    }
                }
            }
        }
    }

    public function ajax_search(Request $request)
    {
        if ($request->ajax()) {

            $employees_code = $request->employees_code;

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

            $com_code = auth()->user()->com_code;
            $data = Main_salary_employee_p_loans::select("*")->where($field1, $operator1, $value1)
                ->where('com_code', '=', $com_code)->orderby('id', 'DESC')->paginate(PC);
            if (!empty($data)) {
                foreach ($data as $info) {
                    $info->emp_name = get_field_value(new Employee(), "emp_name", array('com_code' => $com_code, "employees_code" => $info->employees_code));
                }
            }
            return view('admin.Main_salary_employee_p_loan.ajax_search', ['data' => $data]);
        }
    }

    public function print_search(Request $request)
    {


        $employees_code = $request->employees_code_search;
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

        $com_code = auth()->user()->com_code;
        $other['value_sum'] = 0;
        $other['total_sum'] = 0;

        $data = Main_salary_employee_p_loans::select("*")->where($field1, $operator1, $value1)
            ->where('com_code', '=', $com_code)->orderby('id', 'DESC')->get();
        if (!empty($data)) {
            foreach ($data as $info) {
                $info->emp_name = get_field_value(new Employee(), "emp_name", array('com_code' => $com_code, "employees_code" => $info->employees_code));

                $other['value_sum'] += $info->value;
                $other['total_sum'] += $info->total;
            }
        }
        $systemData = get_cols_where_row(new Admin_panel_setting(), array('company_name', 'image', 'phones', 'address'), array('com_code' => $com_code));
        return view('admin.Main_salary_employee_p_loan.print_search', ['data' => $data, 'systemData' => $systemData, 'other' => $other]);
    }
}
