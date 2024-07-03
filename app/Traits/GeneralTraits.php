<?php

namespace App\Traits;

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

trait GeneralTrait
{
    function Recalculate_Main_salary_employee($main_salary_employee_id)
    {
        $com_code = auth()->user()->id;
        $main_salary_employee_data = get_cols_where_row(new Main_salary_employee(), array("*"), array('com_code' => $com_code, 'id' => $main_salary_employee_id, 'is_archived' => 0));
        if (!empty($main_salary_employee_data)) {
            $employee_data = get_cols_where_row(new Employee(), array("Motivation", "Socialnsurancecutmonthely", "medicalinsurancecutmonthely", "emp_sal", "day_price"), array('com_code' => $com_code, 'employees_code' => $main_salary_employee_data['employees_code']));
            $finance_cln_periods_data = get_cols_where_row(new Finance_cln_periods(), array("year_and_month"), array('com_code' => $com_code, 'is_open' => 1, 'id' => $main_salary_employee_data['finance_cln_periods_id']));
            if (!empty($employee_data and !empty($finance_cln_periods_data))) {
                // المستحق للموظف الاستحقاقات
                $dataToUpdata['day_price'] = $employee_data['day_price'];
                $dataToUpdata['emp_sal'] = $employee_data['emp_sal'];
                $dataToUpdata['Motivation'] = $employee_data['Motivation'];
                $dataToUpdata['fixed_suits'] = 0;
                $dataToUpdata['changable_suits'] = get_sum_where(new Main_salary_employee_allowancas(), "total", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
                $dataToUpdata['additions'] = get_sum_where(new Main_salary_employee_addtion(), "total", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
                $dataToUpdata['additions_days_countr'] = get_sum_where(new Main_salary_employee_addtion(), "value", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
                $dataToUpdata['additions_days'] = get_sum_where(new Main_salary_employee_addtion(), "total", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
                $dataToUpdata['total_benefits'] = $dataToUpdata['emp_sal'] + $dataToUpdata['Motivation'] + $dataToUpdata['fixed_suits'] +
                    $dataToUpdata['changable_suits'] + $dataToUpdata['additions'] + $dataToUpdata['additions_days'];
                //ثانيا المستحق على الموظف الاستقطاعات
                $dataToUpdata['Socialnsurancecutmonthely'] = $employee_data['Socialnsurancecutmonthely'];
                $dataToUpdata['medicalinsurancecutmonthely'] = $employee_data['medicalinsurancecutmonthely'];
                $dataToUpdata['Sanctions_days_counter'] = get_sum_where(new Main_salary_employee_sanction(), "value", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
                $dataToUpdata['Sanctions_days_total'] = get_sum_where(new Main_salary_employee_sanction(), "total", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
                $dataToUpdata['absence_days_countr'] = get_sum_where(new Main_salary_employee_absence(), "value", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
                $dataToUpdata['absence_days'] = get_sum_where(new Main_salary_employee_absence(), "total", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
                $dataToUpdata['discount'] = get_sum_where(new Main_salary_employee_discount(), "value", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
                $dataToUpdata['monthly_loan'] = get_sum_where(new Main_salary_employee_loans(), "total", array('com_code' => $com_code, 'main_salary_employee_id' => $main_salary_employee_id));
                $dataToUpdata['permanent_loan'] = Main_salary_p_loans_akast::where('com_code', '=', $com_code,)->where('year_and_month', '=', $finance_cln_periods_data['year_and_month'])->where('is_archived', '=', 0)->where('state', '!=', 2)->sum('month_kast_value');

                $dataToUpdataAksat['state'] = 1;
                Main_salary_p_loans_akast::where('com_code', '=', $com_code,)->where('year_and_month', '=', $finance_cln_periods_data['year_and_month'])->where('is_archived', '=', 0)->where('state', '!=', 2)->update($dataToUpdataAksat);

                $dataToUpdata['total_deducions'] = $dataToUpdata['Socialnsurancecutmonthely'] + $dataToUpdata['medicalinsurancecutmonthely'] +
                    $dataToUpdata['Sanctions_days_total'] + $dataToUpdata['absence_days'] + $dataToUpdata['discount'] +
                    $dataToUpdata['monthly_loan'] + $dataToUpdata['permanent_loan'];
                //صافى المرتب
                $dataToUpdata['final_the_net'] = $main_salary_employee_data['last_salary_remain_blance'] + ($dataToUpdata['total_benefits'] - $dataToUpdata['total_deducions']);
                update(new Main_salary_employee(), $dataToUpdata, array('com_code' => $com_code, 'id' => $main_salary_employee_id, 'is_archived' => 0));
            }
        }
    }
}
?>
