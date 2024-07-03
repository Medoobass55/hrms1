<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Employee;
use App\Models\Finance_calender;
use App\Models\Finance_cln_periods;
use App\Models\Main_salary_employee;
//use App\Traits\GeneralTrait;
use Illuminate\Support\Facades\DB;

class MainSalaryRecord extends Controller
{
    //use GeneralTrait;
    public function index()
    {
        $com_code = auth()->user()->com_code;
        $data = get_cols_where_p_order2(new Finance_cln_periods(), array("*"), array("com_code" => $com_code), 'FINANCE_YR', 'DESC', 'MONTH_ID', 'ASC', 12);
        if (!empty($data)) {
            foreach ($data as $info) {
                //check statusto open month
                $info->currnetYear = get_cols_where_row(new Finance_calender(), array('is_open'), array("com_code" => $com_code, 'FINANCE_YR' => $info->FINANCE_YR));
                $info->counterOpenMonth = get_count_where(new Finance_cln_periods(), array("com_code" => $com_code, 'is_open' => 1));
                $info->counterPreviiousMonth = Finance_cln_periods::where("com_code", '=', $com_code)
                    ->where('FINANCE_YR', '=', $info->FINANCE_YR)
                    ->where('MONTH_ID', '<', $info->MONTH_ID)
                    ->where('is_open', '=', 0)->count();
            }
        }
        //return $info->currnetYear['is_open'];
        return view('admin.MainSalaryRecord.index', ['data' => $data]);
    }

    public function do_open_month($id, Request $request)
    {
        try {
            $com_code = auth()->user()->com_code;
            $data = get_cols_where_row(new Finance_cln_periods(), array("*"), array('com_code' => $com_code, 'id' => $id));

            if (empty($data)) {
                return redirect()->route('MainSalaryRecord.index')->with(['error' => 'عفوا غير قادر للوصول الى البيانات المطلوبة']);
            }
            $currnetYear = get_cols_where_row(new Finance_calender(), array('is_open'), array("com_code" => $com_code, 'FINANCE_YR' => $data['FINANCE_YR']));
            if (empty($currnetYear)) {
                return redirect()->route('MainSalaryRecord.index')->with(['error' => 'عفوا غير قادر للوصول الى بيانات السنة المالية المطلوبة']);
            }
            if ($currnetYear['is_open'] != 1) {
                return redirect()->route('MainSalaryRecord.index')->with(['error' => 'عفوا السنة المالية التابع لها هذا الشهر غير مفتوح الان']);
            }
            if ($data['is_open'] == 1) {
                return redirect()->route('MainSalaryRecord.index')->with(['error' => 'عفوا هذا الشهر مفتوح حاليا ']);
            }
            if ($data['is_open'] == 2) {
                return redirect()->route('MainSalaryRecord.index')->with(['error' => 'عفوا هذا الشهر مؤرشف من قبل  ']);
            }
            $counterOpenMonth = get_count_where(new Finance_cln_periods(), array("com_code" => $com_code, 'is_open' => 1));
            if ($counterOpenMonth > 0) {
                return redirect()->route('MainSalaryRecord.index')->with(['error' => 'عفوالا يمكن فتح هذا الشهر الان لوجود شهر مالى اخر مفتوح حاليا ']);
            }
            $counterPreviiousMonth = Finance_cln_periods::where("com_code", '=', $com_code)
                ->where('FINANCE_YR', '=', $data['FINANCE_YR'])
                ->where('MONTH_ID', '<', $data['MONTH_ID'])
                ->where('is_open', '=', 0)->count();
            if ($counterPreviiousMonth > 0) {
                return redirect()->route('MainSalaryRecord.index')->with(['error' => 'عفوالا يمكن فتح هذا الشهر لوجود شهر اخر سابق له مستحق الفتح اولا ']);
            }
            DB::beginTransaction();
            $dataToUpdate['start_date_for_pasma'] = $request->start_date_for_pasma;
            $dataToUpdate['end_date_for_pasma'] = $request->end_date_for_pasma;
            $dataToUpdate['is_open'] = 1;
            $dataToUpdate['updated_by'] = auth()->user()->id;
            $dataToUpdate['updated_at'] = date("Y-m-d H:i:s");
            $falg = update(new Finance_cln_periods(), $dataToUpdate, array('com_code' => $com_code, 'id' => $id, 'is_open' => 0));
            if ($falg) {
                $alle_mployee = get_cols_where(new Employee(), array('*'), array('com_code' => $com_code, 'Functiona_status' => 1), 'employees_code', 'ASC');
                if (!empty($alle_mployee)) {
                    foreach ($alle_mployee as $info) {
                        $DataSalaryToInsert = array();
                        $DataSalaryToInsert['finance_cln_periods_id'] = $id;
                        $DataSalaryToInsert['employees_code'] = $info->employees_code;
                        $DataSalaryToInsert['com_code'] = $com_code;
                        $checkExsistcount = get_count_where(new Main_salary_employee(), $DataSalaryToInsert);
                        if ($checkExsistcount == 0) {
                            $DataSalaryToInsert['emp_name'] = $info->emp_name;
                            $DataSalaryToInsert['day_price'] = $info->day_price;
                            $DataSalaryToInsert['is_Sensitive_manager_data'] = $info->is_Sensitive_manager_data;
                            $DataSalaryToInsert['branch_id'] = $info->branch_id;
                            $DataSalaryToInsert['Functiona_status'] = $info->Functiona_status;
                            $DataSalaryToInsert['emp_Departments_code'] = $info->emp_Departments_code;
                            $DataSalaryToInsert['emp_jobs_id'] = $info->emp_jobs_id;
                            $DataSalaryToInsert['emp_sal'] = $info->emp_sal;
                            $lastSalrayData = get_cols_where_row_orderby(new Main_salary_employee(), array('final_the_net_after_close_trahil'), array('com_code' => $com_code, 'employees_code' => $info->employees_code, 'is_archived' => 1), 'id', 'DESC');
                            if (!empty($lastSalrayData)) {
                                $DataSalaryToInsert['last_salary_remain_blance'] = $lastSalrayData['final_the_net_after_close_trahil'];
                            } else {
                                $DataSalaryToInsert['last_salary_remain_blance'] = 0;
                            }
                            $DataSalaryToInsert['last_salary_remain_blance'] = 0;
                            $DataSalaryToInsert['year_and_month'] = $data['year_and_month'];
                            $DataSalaryToInsert['FINANCE_YR'] = $data['FINANCE_YR'];
                            $DataSalaryToInsert['sal_cach_ar_visa'] = $info->sal_cach_ar_visa;
                            $DataSalaryToInsert['added_by'] = auth()->user()->id;

                            $falg=insert(new Main_salary_employee(), $DataSalaryToInsert, true);
                           if(!empty( $falg)){
                            Recalculate_Main_salary_employee($falg['id']);
                            }
                        }
                    }
                }
            }
            DB::commit();
            return redirect()->route('MainSalaryRecord.index')->with(['success' => 'تم فتح الشهر المالى بنجاح']);
            //كود فتح المرتبات للموظفين
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with(['error' => 'عفوا حدث خطأ ما ' . $ex->getMessage()])->withInput();
        }
    }

    public function load_open_month(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $com_code = auth()->user()->com_code;
            $data = get_cols_where_row(new Finance_cln_periods(), array("*"), array('com_code' => $com_code, 'id' => $id));

            return view('admin.MainSalaryRecord.load_open_month', ['data' => $data]);
        }
    }
}
