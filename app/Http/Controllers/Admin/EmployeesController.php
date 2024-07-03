<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Employee_files;
use App\Models\Branche;
use App\Models\Departement;
use App\Models\jobs_categorie;
use App\Models\Qualification;
use App\Models\Religion;
use App\Models\Countries;
use App\Models\Nationalitie;
use App\Models\governorates;
use App\Models\centers;
use App\Models\blood_groups;
use App\Models\Military_status;
use App\Models\driving_license_type;
use App\Models\Language;
use App\Models\Shifts_type;
use App\Http\Requests\EmployeeRequest;
use App\Models\Allowancas;
use App\Models\Employee_fixed_suits;
use App\Models\Main_salary_employee;
use Illuminate\Console\View\Components\Alert;

use function Laravel\Prompts\alert;

class EmployeesController extends Controller
{
    public function index()
    {
        $com_code = auth()->user()->com_code;
        $data = get_cols_where_p(new Employee(), array("*"), array("com_code" => $com_code), "id", "DESC", PC);
        $other['branches'] = get_cols_where(new Branche(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['departements'] = get_cols_where(new Departement(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['jobs'] = get_cols_where(new jobs_categorie(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['qualifications'] = get_cols_where(new Qualification(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['religions'] = get_cols_where(new Religion(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['nationalities'] = get_cols_where(new Nationalitie(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['countires'] = get_cols_where(new Countries(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['governorates'] = get_cols_where(new governorates(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['centers'] = get_cols_where(new centers(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['blood_groups'] = get_cols_where(new blood_groups(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['military_status'] = get_cols_where(new Military_status(), array("id", "name"), array("active" => 1), 'id', 'ASC');
        $other['driving_license_types'] = get_cols_where(new driving_license_type(), array("id", "name"), array("active" => 1, "com_code" => $com_code), 'id', 'ASC');
        $other['shifts_types'] = get_cols_where(new Shifts_type(), array("id", "type", "from_time", "to_time", "total_hour"), array("active" => 1, "com_code" => $com_code), 'id', 'ASC');
        $other['languages'] = get_cols_where(new Language(), array("id", "name"), array("active" => 1, "com_code" => $com_code), 'id', 'ASC');
        

        //return $data1;
        return view("admin.Employees.index", ['data' => $data, 'other' => $other ]);
    }
    public function create()
    {
        $com_code = auth()->user()->com_code;
        $other['branches'] = get_cols_where(new Branche(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['departements'] = get_cols_where(new Departement(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['jobs'] = get_cols_where(new jobs_categorie(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['qualifications'] = get_cols_where(new Qualification(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['religions'] = get_cols_where(new Religion(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['nationalities'] = get_cols_where(new Nationalitie(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['countires'] = get_cols_where(new Countries(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['governorates'] = get_cols_where(new governorates(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['centers'] = get_cols_where(new centers(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['blood_groups'] = get_cols_where(new blood_groups(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['military_status'] = get_cols_where(new Military_status(), array("id", "name"), array("active" => 1), 'id', 'ASC');
        $other['driving_license_types'] = get_cols_where(new driving_license_type(), array("id", "name"), array("active" => 1, "com_code" => $com_code), 'id', 'ASC');
        $other['shifts_types'] = get_cols_where(new Shifts_type(), array("id", "type", "from_time", "to_time", "total_hour"), array("active" => 1, "com_code" => $com_code), 'id', 'ASC');
        $other['languages'] = get_cols_where(new Language(), array("id", "name"), array("active" => 1, "com_code" => $com_code), 'id', 'ASC');

        return view("admin.Employees.create", ['other' => $other]);
    }

    public function store(EmployeeRequest $request)
    {

        try {
            $com_code = auth()->user()->com_code;
            $CheckExsists = get_cols_where_row(new Employee(), array('id'), array("com_code" => $com_code, 'emp_name' => $request->emp_name));
            if (!empty($CheckExsists)) {
                return redirect()->back()->with(['error' => 'عفوا اسم الموظف مسجل من قبل !'])->withInput();
            }

       
            DB::beginTransaction();
            $last_employee = get_cols_where_row_orderby(new Employee(), array("employees_code"), array("com_code" => $com_code));
            if (!empty($last_employee)) {
              $dataToInsert["employees_code"] = $last_employee['employees_code'] + 1;
            } else {
           $dataToInsert['employees_code'] = 1;
              }

            $dataToInsert['zketo_code'] = $request->zketo_code;
            $dataToInsert['emp_name'] = $request->emp_name;
            $dataToInsert['emp_gender'] = $request->emp_gender;
            $dataToInsert['branch_id'] = $request->branch_id;
            $dataToInsert['Qualifications_id'] = $request->Qualifications_id;
            $dataToInsert['Qualifications_year'] = $request->Qualifications_year;
            $dataToInsert['graduation_estimate'] = $request->graduation_estimate;
            $dataToInsert['Graduation_specialization'] = $request->Graduation_specialization;
            $dataToInsert['brith_date'] = $request->brith_date;

            $dataToInsert['emp_national_idenity'] = $request->emp_national_idenity;
            $dataToInsert['emp_end_identityIDate'] = $request->emp_end_identityIDate;
            $dataToInsert['emp_identityPlace'] = $request->emp_identityPlace;
            $dataToInsert['blood_group_id'] = $request->blood_group_id;
            $dataToInsert['religion_id'] = $request->religion_id;
            $dataToInsert['emp_lang_id'] = $request->emp_lang_id;
            $dataToInsert['emp_email'] = $request->emp_email;
            $dataToInsert['country_id'] = $request->country_id;
            $dataToInsert['governorate_id'] = $request->governorate_id;
            $dataToInsert['city_id'] = $request->city_id;
            $dataToInsert['emp_home_tel'] = $request->emp_home_tel;
            $dataToInsert['emp_work_tel'] = $request->emp_work_tel;
            $dataToInsert['emp_military_id'] = $request->emp_military_id;
            $dataToInsert['emp_military_date_from'] = $request->emp_military_date_from;
            $dataToInsert['emp_military_date_to'] = $request->emp_military_date_to;
            $dataToInsert['emp_military_wepon'] = $request->emp_military_wepon;
            $dataToInsert['exemption_date'] = $request->exemption_date;
            $dataToInsert['exemption_reason'] = $request->exemption_reason;
            $dataToInsert['postponement_reason'] = $request->postponement_reason;
            $dataToInsert['Date_resignation'] = $request->Date_resignation;
            $dataToInsert['resignation_cause'] = $request->resignation_cause;
            $dataToInsert['does_has_Driving_License'] = $request->does_has_Driving_License;
            $dataToInsert['driving_License_degree'] = $request->driving_License_degree;
            $dataToInsert['driving_license_types_id'] = $request->driving_license_types_id;
            $dataToInsert['has_Relatives'] = $request->has_Relatives;
            $dataToInsert['Relatives_details'] = $request->Relatives_details;
            $dataToInsert['notes'] = $request->notes;
            $dataToInsert['emp_start_date'] = $request->emp_start_date;
            $dataToInsert['Functiona_status'] = $request->Functiona_status;
            $dataToInsert['emp_Departments_code'] = $request->emp_Departments_code;
            $dataToInsert['emp_jobs_id'] = $request->emp_jobs_id;
            $dataToInsert['does_has_ateendance'] = $request->does_has_ateendance;
            $dataToInsert['is_has_fixced_shift'] = $request->is_has_fixced_shift;
            $dataToInsert['shift_type_id'] = $request->shift_type_id;
            $dataToInsert['daily_work_hour'] = $request->daily_work_hour;
            $dataToInsert['emp_sal'] = $request->emp_sal;
            $dataToInsert['MotivationType'] = $request->MotivationType;
            $dataToInsert['Motivation'] = $request->Motivation;
            $dataToInsert['isSocialnsurance'] = $request->isSocialnsurance;
            $dataToInsert['Socialnsurancecutmonthely'] = $request->Socialnsurancecutmonthely;
            $dataToInsert['SocialnsuranceNumber'] = $request->SocialnsuranceNumber;
            $dataToInsert['ismedicalinsurance'] = $request->ismedicalinsurance;
            $dataToInsert['medicalinsurancecutmonthely'] = $request->medicalinsurancecutmonthely;
            $dataToInsert['medicalinsuranceNumber'] = $request->medicalinsuranceNumber;
            $dataToInsert['sal_cach_or_visa'] = $request->sal_cach_or_visa;
            $dataToInsert['is_active_for_Vaccation'] = $request->is_active_for_Vaccation;
            $dataToInsert['urgent_person_details'] = $request->urgent_person_details;
            $dataToInsert['staies_address'] = $request->staies_address;
            $dataToInsert['children_number'] = $request->children_number;
            $dataToInsert['emp_social_status_id'] = $request->emp_social_status_id;
            $dataToInsert['Resignations_id'] = $request->Resignations_id;
            $dataToInsert['bank_number_account'] = $request->bank_number_account;
            $dataToInsert['is_Disabilities_processes'] = $request->is_Disabilities_processes;
            $dataToInsert['Disabilities_processes'] = $request->Disabilities_processes;
            $dataToInsert['emp_nationality_id'] = $request->emp_nationality_id;
            $dataToInsert['emp_cafel'] = $request->emp_cafel;
            $dataToInsert['emp_pasport_no'] = $request->emp_pasport_no;
            $dataToInsert['emp_pasport_from'] = $request->emp_pasport_from;
            $dataToInsert['emp_pasport_exp'] = $request->emp_pasport_exp;
            $dataToInsert['emp_photo'] = $request->emp_photo;
            $dataToInsert['emp_CV'] = $request->emp_CV;
            $dataToInsert['emp_Basic_stay_com'] = $request->emp_Basic_stay_com;
            $dataToInsert['Does_have_fixed_allowances'] = $request->Does_have_fixed_allowances;
            $dataToInsert['day_price'] = $request->day_price;
            $dataToInsert['is_done_Vaccation_formula'] = $request->is_done_Vaccation_formula;
            $dataToInsert['is_Sensitive_manager_data'] = $request->is_Sensitive_manager_data;
            //if (!empty($request->emp_sal)) {
            //$dataToInsert['day_price'] = $request->day_price;      
            // }
            $dataToInsert['added_by'] = auth()->user()->id;
            $dataToInsert['com_code'] = $com_code;

            if ($request->has('emp_photo')) {
                $request->validate([
                    'emp_photo' => 'required|mimes:png,jpg,jpeg,doc,docx,pdf|max:2000',
                ]);
                $the_file_path = uploadImage('assets/admin/uploads', $request->emp_photo);
                $dataToInsert['emp_photo'] = $the_file_path;
            }


            if ($request->has('emp_CV')) {
                $request->validate([
                    'emp_CV' => 'required|mimes:png,jpg,jpeg,doc,docx,pdf|max:2000',
                ]);
                $the_file_path = uploadImage('assets/admin/uploads', $request->emp_CV);
                $dataToInsert['emp_CV'] = $the_file_path;
            }

            insert(new Employee(),  $dataToInsert);
            DB::commit();
            return redirect()->route('Employees.index')->with(['success' => 'تم ادخال البيانات بنجاح']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with(['error' => 'عفوا حدث خطأ ما ' . $ex->getMessage()])->withInput();
        }
    }


    public function download($id, $field_name)
    {
        $com_code = auth()->user()->com_code;
        $data = get_cols_where_row(new Employee(), array($field_name), array("com_code" => $com_code, 'id' => $id));
       // echo $data;
        if (empty($data)) {
            return redirect()->route('Employees.index')->with(['error' => 'عفوا غير قادر على الوصوا الى  البيانات  !'])->withInput();
        }
     $file_path = 'assets/admin/uploads/'. $data[$field_name];
        //return  $file_path ;
     return response()->download($file_path);
    }

    public function edit($id)
    {
        $com_code = auth()->user()->com_code;
        $dataToEdit = get_cols_where_row(new Employee(), array('*'), array("com_code" => $com_code, 'id' => $id));
        if (empty($dataToEdit)) {
            return redirect()->back()->with(['error' => 'عفوا بيانات الموظف غير مسجله من  قبل !'])->withInput();
        }
        $other['branches'] = get_cols_where(new Branche(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['departements'] = get_cols_where(new Departement(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['jobs'] = get_cols_where(new jobs_categorie(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['qualifications'] = get_cols_where(new Qualification(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['religions'] = get_cols_where(new Religion(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['nationalities'] = get_cols_where(new Nationalitie(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['countires'] = get_cols_where(new Countries(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['governorates'] = get_cols_where(new governorates(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['centers'] = get_cols_where(new centers(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['blood_groups'] = get_cols_where(new blood_groups(), array("id", "name"), array("com_code" => $com_code, "active" => 1));
        $other['military_status'] = get_cols_where(new Military_status(), array("id", "name"), array("active" => 1), 'id', 'ASC');
        $other['driving_license_types'] = get_cols_where(new driving_license_type(), array("id", "name"), array("active" => 1, "com_code" => $com_code), 'id', 'ASC');
        $other['shifts_types'] = get_cols_where(new Shifts_type(), array("id", "type", "from_time", "to_time", "total_hour"), array("active" => 1, "com_code" => $com_code), 'id', 'ASC');
        $other['languages'] = get_cols_where(new Language(), array("id", "name"), array("active" => 1, "com_code" => $com_code), 'id', 'ASC');
        //return $dataToEdit['emp_photo'];
        return view("admin.Employees.edit", ['data' => $dataToEdit, 'other' => $other]);
    }

    public function update($id, EmployeeRequest $request)
    {
        try {
            $com_code = auth()->user()->com_code;
            $CheckExsist = get_cols_where_row(new Employee(), array('id'), array("com_code" => $com_code, 'id' => $id));
            if (empty($CheckExsist)) {
                return redirect()->back()->with(['error' => 'عفوا هذى البيانات غير  مسجل من قبل !'])->withInput();
            }
            $data = get_cols_where_row(new Employee(), array('*'), array('id' => $id, "com_code" => $com_code, 'zketo_code' => $request->zketo_code));
            if (empty($data)) {
                return redirect()->back()->with(['error' => 'عفوا هذى البيانات غير  مسجل من قبل !'])->withInput();
            }

            // return $request->emp_photo;
            DB::beginTransaction();
            $dataToupdate['zketo_code'] = $request->zketo_code;
            $dataToupdate['emp_name'] = $request->emp_name;
            $dataToupdate['emp_gender'] = $request->emp_gender;
            $dataToupdate['branch_id'] = $request->branch_id;
            $dataToupdate['Qualifications_id'] = $request->Qualifications_id;
            $dataToupdate['Qualifications_year'] = $request->Qualifications_year;
            $dataToupdate['graduation_estimate'] = $request->graduation_estimate;
            $dataToupdate['Graduation_specialization'] = $request->Graduation_specialization;
            $dataToupdate['brith_date'] = $request->brith_date;

            $dataToupdate['emp_national_idenity'] = $request->emp_national_idenity;
            $dataToupdate['emp_end_identityIDate'] = $request->emp_end_identityIDate;
            $dataToupdate['emp_identityPlace'] = $request->emp_identityPlace;
            $dataToupdate['blood_group_id'] = $request->blood_group_id;
            $dataToupdate['religion_id'] = $request->religion_id;
            $dataToupdate['emp_lang_id'] = $request->emp_lang_id;
            $dataToupdate['emp_email'] = $request->emp_email;
            $dataToupdate['country_id'] = $request->country_id;
            $dataToupdate['governorate_id'] = $request->governorate_id;
            $dataToupdate['city_id'] = $request->city_id;
            $dataToupdate['emp_home_tel'] = $request->emp_home_tel;
            $dataToupdate['emp_work_tel'] = $request->emp_work_tel;
            $dataToupdate['emp_military_id'] = $request->emp_military_id;
            $dataToupdate['emp_military_date_from'] = $request->emp_military_date_from;
            $dataToupdate['emp_military_date_to'] = $request->emp_military_date_to;
            $dataToupdate['emp_military_wepon'] = $request->emp_military_wepon;
            $dataToupdate['exemption_date'] = $request->exemption_date;
            $dataToupdate['exemption_reason'] = $request->exemption_reason;
            $dataToupdate['postponement_reason'] = $request->postponement_reason;
            $dataToupdate['Date_resignation'] = $request->Date_resignation;
            $dataToupdate['resignation_cause'] = $request->resignation_cause;
            $dataToupdate['does_has_Driving_License'] = $request->does_has_Driving_License;
            $dataToupdate['driving_License_degree'] = $request->driving_License_degree;
            $dataToupdate['driving_license_types_id'] = $request->driving_license_types_id;
            $dataToupdate['has_Relatives'] = $request->has_Relatives;
            $dataToupdate['Relatives_details'] = $request->Relatives_details;
            $dataToupdate['notes'] = $request->notes;
            $dataToupdate['emp_start_date'] = $request->emp_start_date;
            $dataToupdate['Functiona_status'] = $request->Functiona_status;
            $dataToupdate['emp_Departments_code'] = $request->emp_Departments_code;
            $dataToupdate['emp_jobs_id'] = $request->emp_jobs_id;
            $dataToupdate['does_has_ateendance'] = $request->does_has_ateendance;
            $dataToupdate['is_has_fixced_shift'] = $request->is_has_fixced_shift;
            $dataToupdate['shift_type_id'] = $request->shift_type_id;
            $dataToupdate['daily_work_hour'] = $request->daily_work_hour;

            $dataToupdate['emp_sal'] = $request->emp_sal;

            $dataToupdate['MotivationType'] = $request->MotivationType;
            $dataToupdate['Motivation'] = $request->Motivation;
            $dataToupdate['isSocialnsurance'] = $request->isSocialnsurance;
            $dataToupdate['Socialnsurancecutmonthely'] = $request->Socialnsurancecutmonthely;
            $dataToupdate['SocialnsuranceNumber'] = $request->SocialnsuranceNumber;
            $dataToupdate['ismedicalinsurance'] = $request->ismedicalinsurance;
            $dataToupdate['medicalinsurancecutmonthely'] = $request->medicalinsurancecutmonthely;
            $dataToupdate['medicalinsuranceNumber'] = $request->medicalinsuranceNumber;
            $dataToupdate['sal_cach_or_visa'] = $request->sal_cach_or_visa;
            $dataToupdate['is_active_for_Vaccation'] = $request->is_active_for_Vaccation;
            $dataToupdate['urgent_person_details'] = $request->urgent_person_details;
            $dataToupdate['staies_address'] = $request->staies_address;
            $dataToupdate['children_number'] = $request->children_number;
            $dataToupdate['emp_social_status_id'] = $request->emp_social_status_id;
            $dataToupdate['Resignations_id'] = $request->Resignations_id;
            $dataToupdate['bank_number_account'] = $request->bank_number_account;
            $dataToupdate['is_Disabilities_processes'] = $request->is_Disabilities_processes;
            $dataToupdate['Disabilities_processes'] = $request->Disabilities_processes;
            $dataToupdate['emp_nationality_id'] = $request->emp_nationality_id;
            $dataToupdate['emp_cafel'] = $request->emp_cafel;
            $dataToupdate['emp_pasport_no'] = $request->emp_pasport_no;
            $dataToupdate['emp_pasport_from'] = $request->emp_pasport_from;
            $dataToupdate['emp_pasport_exp'] = $request->emp_pasport_exp;
            $dataToupdate['emp_photo'] = $request->emp_photo;
            $dataToupdate['emp_CV'] = $request->emp_CV;
            $dataToupdate['emp_Basic_stay_com'] = $request->emp_Basic_stay_com;
            $dataToupdate['day_price'] = $request->day_price;
            $dataToupdate['Does_have_fixed_allowances'] = $request->Does_have_fixed_allowances;
            $dataToupdate['is_done_Vaccation_formula'] = $request->is_done_Vaccation_formula;
            $dataToupdate['is_Sensitive_manager_data'] = $request->is_Sensitive_manager_data;
            // if (!empty($request->emp_sal)) {
            //$dataToupdate['day_price'] = $request->day_price;

            //}
            $dataToupdate['updated_by'] = auth()->user()->id;
            $dataToupdate['com_code'] = $com_code;
            $dataToupdate['updated_at'] = date("Y-m-d H:i:s");


            if ($request->has('emp_photo')) {
                $request->validate([
                    'emp_photo' => 'required|mimes:png,jpg,jpeg,doc,docx,pdf|max:2000',
                ]);
                $the_file_path = uploadImage('assets/admin/uploads', $request->emp_photo);
                $dataToupdate['emp_photo'] = $the_file_path;
                //////////// كود حزف الصوره القديمة//////////////
                if (file_exists('assets/admin/uploads/' . $data['emp_photo']) and !empty($data['emp_photo'])) {
                    unlink('assets/admin/uploads/' . $data['emp_photo']);
                }
            }
            if ($request->has('emp_CV')) {
                $request->validate([
                    'emp_CV' => 'required|mimes:png,jpg,jpeg,doc,docx,pdf|max:2000',
                ]);
                $the_file_path_CV = uploadImage('assets/admin/uploads', $request->emp_CV);
                $dataToupdate['emp_CV'] = $the_file_path_CV;
                //////////// كود حزف الصوره القديمة//////////////
                if (file_exists('assets/admin/uploads/' . $data['emp_CV']) and !empty($data['emp_CV'])) {
                    unlink('assets/admin/uploads/' . $data['emp_CV']);
                }
            }
            $falg=update(new Employee(), $dataToupdate, array("com_code" => $com_code, 'id' => $id));
            if($falg){
                if($dataToupdate['Does_have_fixed_allowances']== 0){
                    //يتم هنا حزف البدلات الثابته ان وجدت وتحديث المرتب الحالى المفتوح
                    destroy(new Employee_fixed_suits(),array('com_code'=> $com_code,'employees_id'=>$id));
                }
                $carentSalaryData= get_cols_where_row(new Main_salary_employee(),array('id'),array('com_code'=> $com_code,'employees_code'=>$data['employees_code'],'is_archived'=>0));
                if(!empty($carentSalaryData)){
                    Recalculate_Main_salary_employee($carentSalaryData['id']);
                }
            }
            DB::commit();

            return redirect()->route('Employees.index')->with(['success' => 'تم تعديل البيانات بنجاح']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with(['error' => 'عفوا حدث خطأ ما ' . $ex->getMessage()])->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $com_code = auth()->user()->com_code;
            $dataToEdit = get_cols_where_row(new Employee(), array('id'), array("com_code" => $com_code, 'id' => $id));
            if (empty($dataToEdit)) {
                return redirect()->back()->with(['error' => 'عفوا بيانات الموظف غير مسجله من  قبل !'])->withInput();
            }
            DB::beginTransaction();
            destroy(new Employee(), array("com_code" => $com_code, 'id' => $id));
            DB::commit();
            return redirect()->route('Employees.index')->with(['success' => 'تم الحذف بنجاح']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with(['error' => 'عفوا حدث خطأ ما ' . $ex->getMessage()])->withInput();
        }
    }

    public function add_files($id ,Request $request)
    {
        try {
            $com_code = auth()->user()->com_code;          
            $data = get_cols_where_row(new Employee(), array('id'), array('id' => $id, "com_code" => $com_code));
            if (empty($data)) {
                return redirect()->back()->with(['error' => 'عفواغير قادر للوصول الى البيانات المطلوبة !']);
            }
            $CheckExsist =  Employee_files::select('id')->where("com_code", '=', $com_code)->where('name'  ,"=" ,$request->name)->where('employees_id', "=", $id)->first();
            if (!empty($CheckExsist)) {
                return redirect()->back()->with(['error' => 'عفوااسم الملف  مسجل من قبل !'])->withInput();
            }
            DB::beginTransaction();
            $dataToInsert['name']=$request->name;
            $dataToInsert['employees_id']=$id;
            if ($request->has('file_path')) {
                $request->validate([
                    'file_path' => 'required|mimes:png,jpg,jpeg,doc,docx,pdf|max:2000',
                ]);
                $the_file_path = uploadImage('assets/admin/uploads', $request->file_path);
                $dataToInsert['file_path'] = $the_file_path;
            }
            $dataToInsert['added_by'] = auth()->user()->id;
            $dataToInsert['com_code'] = $com_code;
            insert(new Employee_files(),$dataToInsert);
            DB::commit();
            return redirect()->back()->with(['success' => 'تم ادخال البيانات بنجاح','tabfiles'=>'files']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with(['error' => 'عفوا حدث خطأ ما ' . $ex->getMessage()])->withInput();
      
        }
    }

    public function get_governorates(Request $request)
    {
        if ($request->ajax()) {
            $country_id = $request->country_id;
            $other['governorates'] = get_cols_where(new governorates(), array("id", "name"), array("com_code" => auth()->user()->com_code, 'countires_id' => $country_id));
            return view('admin.Employees.get_governorates', ['other' => $other]);
        }
    }

    public function get_centers(Request $request)
    {
        if ($request->ajax()) {
            $governorates_id = $request->governorates_id;
            $other['centers'] = get_cols_where(new centers(), array("id", "name"), array("com_code" => auth()->user()->com_code, 'governorates_id' => $governorates_id));
            return view('admin.Employees.get_centers', ['other' => $other]);
        }
    }



    public function ajax_search(Request $request)
    {
        if ($request->ajax()) {
            $zketo_code = $request->zketo_code;
            $emp_name = $request->emp_name;
            $branch_id = $request->branch_id;
            $emp_Departments_code = $request->emp_Departments_code;
            $emp_jobs_id = $request->emp_jobs_id;
            $Functiona_status = $request->Functiona_status;
            $sal_cach_or_visa = $request->sal_cach_or_visa;
            $emp_gender = $request->emp_gender;
            //$checdCode = $request->checdCode;

            if ($zketo_code == '') {
                //هنا نعمل شرط دائم التحقق

                $field1 = "id";
                $operator1 = ">";
                $value1 = 0;
            } else {
                $field1 = "zketo_code";
                $operator1 = "=";
                $value1 = $zketo_code;
            }
            if ($emp_name == '') {
                //هنا نعمل شرط دائم التحقق
                $field2 = "id";
                $operator2 = ">";
                $value2 = 0;
            } else {
                $field2 = "emp_name";
                $operator2 = "like";
                $value2 = "%($emp_name)%";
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
            if ($sal_cach_or_visa == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field7 = "id";
                $operator7 = ">";
                $value7 = 0;
            } else {
                $field7 = "sal_cach_or_visa";
                $operator7 = "=";
                $value7 = $sal_cach_or_visa;
            }
            if ($emp_gender == 'all') {
                //هنا نعمل شرط دائم التحقق
                $field8 = "id";
                $operator8 = ">";
                $value8 = 0;
            } else {
                $field8 = "emp_gender";
                $operator8 = "=";
                $value8 = $emp_gender;
            }


            $data = Employee::select("*")->where($field1, $operator1, $value1)->where($field2, $operator2, $value2)
                ->where($field3, $operator3, $value3)->where($field4, $operator4, $value4)
                ->where($field5, $operator5, $value5)->where($field6, $operator6, $value6)
                ->where($field7, $operator7, $value7)->where($field8, $operator8, $value8)
                ->orderby('id', 'DESC')->paginate(PC);
            return view('admin.Employees.ajax_search', ['data' => $data]);
        }
    }


    public function show($id)
    {
        $com_code = auth()->user()->com_code;
        $data = get_cols_where_row(new Employee(), array('*'), array("com_code" => $com_code, 'id' => $id));
        if (empty($data)) {
            return redirect()->back()->with(['error' => 'عفوا بيانات الموظف غير مسجله من  قبل !'])->withInput();
        }
        $other['branches'] = get_cols_where(new Branche(), array("id", "name"), array("com_code" => $com_code, 'id' => $data['branch_id']));
        $other['departements'] = get_cols_where(new Departement(), array("id", "name"), array("com_code" => $com_code, 'id' => $data['emp_Departments_code']));
        $other['jobs'] = get_cols_where(new jobs_categorie(), array("id", "name"), array("com_code" => $com_code, 'id' => $data['emp_jobs_id']));
        $other['qualifications'] = get_cols_where(new Qualification(), array("id", "name"), array("com_code" => $com_code, 'id' => $data['Qualifications_id']));
        $other['religions'] = get_cols_where(new Religion(), array("id", "name"), array("com_code" => $com_code, 'id' => $data['religion_id']));
        $other['nationalities'] = get_cols_where(new Nationalitie(), array("id", "name"), array("com_code" => $com_code, 'id' => $data['emp_nationality_id']));
        $other['countires'] = get_cols_where(new Countries(), array("id", "name"), array("com_code" => $com_code, 'id' => $data['country_id']));
        $other['governorates'] = get_cols_where(new governorates(), array("id", "name"), array("com_code" => $com_code, 'id' => $data['governorate_id']));
        $other['centers'] = get_cols_where(new centers(), array("id", "name"), array("com_code" => $com_code, 'id' => $data['city_id']));
        $other['blood_groups'] = get_cols_where(new blood_groups(), array("id", "name"), array("com_code" => $com_code, 'id' => $data['blood_group_id']));
        $other['military_status'] = get_cols_where(new Military_status(), array("id", "name"), array('id' => $data['emp_military_id']), 'id', 'ASC');
        $other['driving_license_types'] = get_cols_where(new driving_license_type(), array("id", "name"), array("com_code" => $com_code, 'id' => $data['driving_license_types_id']), 'id', 'ASC');
        $other['shifts_types'] = get_cols_where(new Shifts_type(), array("id", "type", "from_time", "to_time", "total_hour"), array("com_code" => $com_code, 'id' => $data['emp_lang_id']), 'id', 'ASC');
        $other['languages'] = get_cols_where(new Language(), array("id", "name"), array("active" => 1, "com_code" => $com_code), 'id', 'ASC');
        $other['employees_files'] = get_cols_where(new Employee_files(),array('*'),array("com_code" => $com_code ,'employees_id'=>$id), 'id', 'ASC');
        if($data['Does_have_fixed_allowances']==1){
            $data['employee_fixed_suits'] = get_cols_where(new Employee_fixed_suits(),array('*'),array("com_code" => $com_code ,'employees_id'=>$id));
            $other['allowancas'] = get_cols_where(new Allowancas(), array("id", "name"), array( "com_code" => $com_code), 'id', 'ASC');
        }
        //return $dataToEdit['emp_photo'];
        return view("admin.Employees.show", ['data' => $data, 'other' => $other]);
    }

    public function download_files($id)
    {
        $com_code = auth()->user()->com_code;
        $data = get_cols_where_row(new Employee_files(), array('file_path'), array("com_code" => $com_code, 'id' => $id));
        if (empty($data)) {
            return redirect()->back()->with(['error' => 'عفوا غير قادر على الوصوا الى  البيانات  !','tabfiles'=>'files'])->withInput();
        }
        $file_path = 'assets/admin/uploads/'. $data['file_path'];
        return response()->download($file_path);
    }

    public function destroy_files($id)
    {
        try {
            $com_code = auth()->user()->com_code;
            $dataToEdit = get_cols_where_row(new Employee_files(), array('id'), array("com_code" => $com_code, 'id' => $id));
            if (empty($dataToEdit)) {
                return redirect()->back()->with(['error' => 'عفوا بيانات الموظف غير مسجله من  قبل !','tabfiles'=>'files'])->withInput();
            }
            DB::beginTransaction();
            destroy(new Employee_files(), array("com_code" => $com_code, 'id' => $id));
            DB::commit();
            return redirect()->back()->with(['success' => 'تم الحذف بنجاح','tabfiles'=>'files']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with(['error' => 'عفوا حدث خطأ ما ' . $ex->getMessage()])->withInput();
        }
    }



    public function add_allowances($id ,Request $request)
    {
        try {
            $com_code = auth()->user()->com_code;          
            $data = get_cols_where_row(new Employee(), array('id','employees_code'), array('id' => $id, "com_code" => $com_code));
            if (empty($data)) {
                return redirect()->back()->with(['error' => 'عفواغير قادر للوصول الى البيانات المطلوبة !','jobs_data'=>'jobs_data']);
            }
            $CheckExsist =  Employee_fixed_suits::select('id')->where("com_code", '=', $com_code)->where('allowancas_id',"=",$request->allowancas_id)->where('employees_id', "=", $id)->first();
            if (!empty($CheckExsist)) {
                return redirect()->back()->with(['error' => 'عفوا هذا البدل   مسجل من قبل !','jobs_data'=>'jobs_data'])->withInput();
            }
            DB::beginTransaction();
            $dataToInsert['employees_id']=$id;
            $dataToInsert['allowancas_id']=$request->allowancas_id;
            $dataToInsert['value']=$request->value_allowancas;
            $dataToInsert['added_by'] = auth()->user()->id;
            $dataToInsert['com_code'] = $com_code;
            $flag=insert(new Employee_fixed_suits(),$dataToInsert);
            if($flag){
                $carentSalaryData= get_cols_where_row(new Main_salary_employee(),array('id'),array('com_code'=> $com_code,'employees_code'=>$data['employees_code'],'is_archived'=>0));
                if(!empty($carentSalaryData)){
                    Recalculate_Main_salary_employee($carentSalaryData['id']);
                }
            }
            DB::commit();
            return redirect()->back()->with(['success' => 'تم أضافة البدلات  بنجاح','jobs_data'=>'jobs_data']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with(['error' => 'عفوا حدث خطأ ما ' . $ex->getMessage()])->withInput();
      
        }
    }

    public function destroy_allowances($id)
    {
        try {
            $com_code = auth()->user()->com_code;
            $dataToEdit = get_cols_where_row(new Employee_fixed_suits(), array('id','employees_id'), array("com_code" => $com_code, 'id' => $id));
            if (empty($dataToEdit)) {
                return redirect()->back()->with(['error' => 'عفوا بيانات الموظف غير مسجله من  قبل !','jobs_data'=>'jobs_data' ])->withInput();
            }
            $data = get_cols_where_row(new Employee(), array('employees_code','id'), array('id' => $dataToEdit['employees_id'], "com_code" => $com_code));
            if (empty($data)) {
                return redirect()->back()->with(['error' => 'عفواغير قادر للوصول الى البيانات المطلوبة !','jobs_data'=>'jobs_data']);
            }
            DB::beginTransaction();
            $falg=destroy(new Employee_fixed_suits(), array("com_code" => $com_code, 'id' => $id));
            if($falg){
                //يتم احتساب مرة اخرى 
                    $carentSalaryData= get_cols_where_row(new Main_salary_employee(),array('id'),array('com_code'=> $com_code,'employees_code'=>$data['employees_code'],'is_archived'=>0));
                    if(!empty($carentSalaryData)){
                        Recalculate_Main_salary_employee($carentSalaryData['id']);
                    }
                }
                DB::commit();
                return redirect()->back()->with(['success' => 'تم الحذف بنجاح','jobs_data'=>'jobs_data']);
      
           
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with(['error' => 'عفوا حدث خطأ ما ' . $ex->getMessage()])->withInput();
        }
    }

        public function load_edit_allowances(Request $request){
            if ($request->ajax()) {
                $com_code = auth()->user()->com_code;
            $dataToEdit = get_cols_where_row(new Employee_fixed_suits(), array('*'), array("com_code" => $com_code, 'id' => $request->id));
            if (empty($dataToEdit)) {
                return redirect()->back()->with(['error' => 'عفوا بيانات الموظف غير مسجله من  قبل !','jobs_data'=>'jobs_data' ])->withInput();
            }

            return view("admin.Employees.load_edit_row", ['dataToEdit' => $dataToEdit]);
            }
        }

        public function do_edit_allowances($id,Request $request)
        {
            try {
                $com_code = auth()->user()->com_code;
                $data = get_cols_where_row(new Employee_fixed_suits(), array('*'), array('id' => $id, "com_code" => $com_code));
            if (empty($data)) {
                return redirect()->back()->with(['error' => 'عفوا هذى البيانات غير  مسجل من قبل !'])->withInput();
            }
            $dataEmploee = get_cols_where_row(new Employee(), array('id','employees_code'), array('id' => $data['employees_id'], "com_code" => $com_code));
            if (empty($dataEmploee)) {
                return redirect()->back()->with(['error' => 'عفواغير قادر للوصول الى البيانات المطلوبة !','jobs_data'=>'jobs_data']);
            }

            DB::beginTransaction();
            $dataToupdate['value'] = $request->value_Edit;
            $dataToupdate['updated_by'] = auth()->user()->id;
            $dataToupdate['com_code'] = $com_code;
            $dataToupdate['updated_at'] = date("Y-m-d H:i:s");
           DB::commit();
           $falg=update(new Employee_fixed_suits(), $dataToupdate, array("com_code" => $com_code, 'id' => $id));
           if($falg){
              $carentSalaryData= get_cols_where_row(new Main_salary_employee(),array('id'),array('com_code'=> $com_code,'employees_code'=>$dataEmploee['employees_code'],'is_archived'=>0));
                if(!empty($carentSalaryData)){
                    Recalculate_Main_salary_employee($carentSalaryData['id']);
                }
            }
                   //يتم هنا حزف البدلات الثابته ان وجدت وتحديث المرتب الحالى المفتوح
                   return redirect()->back()->with(['success' => 'تم تحديث البيانات بنجاح','jobs_data'=>'jobs_data']);
             
           
            } catch (\Exception $ex) {
                DB::rollBack();
                return redirect()->back()->with(['error' => 'عفوا حدث خطأ ما ' . $ex->getMessage()])->withInput();
            }
        
        }

}
