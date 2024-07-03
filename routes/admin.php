<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Admin_panel_settingController;
use App\Http\Controllers\Admin\Finance_calendersController;
use App\Http\Controllers\Admin\BranchesController;
use App\Http\Controllers\Admin\ShiftsTypesController;
use App\Http\Controllers\Admin\DepartementsController;
use App\Http\Controllers\Admin\Jobs_categoriesController;;

use App\Http\Controllers\Admin\QualificationsController;
use App\Http\Controllers\Admin\OccasionsController;
use App\Http\Controllers\Admin\ResignationsController;
use App\Http\Controllers\Admin\NationalitiesController;
use App\Http\Controllers\Admin\ReligionController;
use App\Http\Controllers\Admin\EmployeesController;
use App\Http\Controllers\Admin\AdditionalTypesController;
use App\Http\Controllers\Admin\DiscountTypesController;
use App\Http\Controllers\Admin\AllowancasController;
use App\Http\Controllers\Admin\EmployeeManControllel;
use App\Http\Controllers\Admin\MainSalaryRecord;
use App\Http\Controllers\Admin\Main_salary_employee_sanctionsController;
use App\Http\Controllers\Admin\Main_salary_employee_absenceController;
use App\Http\Controllers\Admin\Main_salary_employee_addtionController;
use App\Http\Controllers\Admin\Main_salary_employee_discountController;
use App\Http\Controllers\Admin\Main_salary_employee_rewardsController;
use App\Http\Controllers\Admin\Main_salary_employee_allowancasController;
use App\Http\Controllers\Admin\Main_salary_employee_loansController;
use App\Http\Controllers\Admin\Main_salary_employee_p_loansController;
use App\Http\Controllers\Admin\Main_salary_employee_Controller;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

define('PC', 11);
Route::group(['prefix' => 'admin', 'middleware' => 'auth:admin'], function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/logout', [LoginController::class, 'logout'])->name('admin.logout');
    /*  بداية الضبط العام */
    Route::get('/generalSettings', [Admin_panel_settingController::class, 'index'])->name('admin_panel_settings.index');
    Route::get('/generalSettingsEdit', [Admin_panel_settingController::class, 'edit'])->name('admin_panel_settings.edit');
    Route::post('/generalSettingsupdate', [Admin_panel_settingController::class, 'update'])->name('admin_panel_settings.update');
    /*  بداية  تكويد السنوات المالية */
    Route::get('/finance_calender/delete/{id}', [Finance_calendersController::class, 'destroy'])->name('finance_calender.delete');
    Route::post('/finance_calender/show_year_monthes', [Finance_calendersController::class, 'show_year_monthes'])->name('finance_calender.show_year_monthes');
    Route::get('/finance_calender/do_open/{id}', [Finance_calendersController::class, 'do_open'])->name('finance_calender.do_open');
    Route::resource('/finance_calender', Finance_calendersController::class);
    /* بداية الفروع */
    Route::get("/branches", [BranchesController::class, 'index'])->name('branches.index');
    Route::get("/branchesCreate", [BranchesController::class, 'create'])->name('branches.create');
    Route::post("/branchesStore", [BranchesController::class, 'store'])->name('branches.store');
    Route::get("/branchesEdit/{id}", [BranchesController::class, 'edit'])->name('branches.edit');
    Route::post("/branchesUpdate/{id}", [BranchesController::class, 'update'])->name('branches.update');
    Route::get("/branchesDelete/{id}", [BranchesController::class, 'destroy'])->name('branches.destroy');
    /* بداية انواع شفتات الموظفين */
    Route::get("/ShiftsTypes", [ShiftsTypesController::class, 'index'])->name('ShiftsTypes.index');
    Route::get("/ShiftsTypesCreate", [ShiftsTypesController::class, 'create'])->name('ShiftsTypes.create');
    Route::post("/ShiftsTypesStore", [ShiftsTypesController::class, 'store'])->name('ShiftsTypes.store');
    Route::get("/ShiftsTypesEdit/{id}", [ShiftsTypesController::class, 'edit'])->name('ShiftsTypes.edit');
    Route::post("/ShiftsTypesUpdate/{id}", [ShiftsTypesController::class, 'update'])->name('ShiftsTypes.update');
    Route::get("/ShiftsTypesDestroy/{id}", [ShiftsTypesController::class, 'destroy'])->name('ShiftsTypes.destroy');
    Route::post("/ShiftsTypesajaxSearch/", [ShiftsTypesController::class, 'ajax_search'])->name('ShiftsTypes.ajax_search');

    /*  بداية الادارات*/
    Route::get('/departements', [DepartementsController::class, 'index'])->name('departements.index');
    Route::get('/departementsCreate', [DepartementsController::class, 'create'])->name('departements.create');
    Route::post('/departementsStore', [DepartementsController::class, 'store'])->name('departements.store');
    Route::get('/departementsEdit/{id}', [DepartementsController::class, 'edit'])->name('departements.edit');
    Route::post('/departementsUpdate/{id}', [DepartementsController::class, 'update'])->name('departements.update');
    Route::get('/departementsDestroy/{id}', [DepartementsController::class, 'destroy'])->name('departements.destroy');
    /*  بداية فئات الوظائف*/
    Route::get('/jobs_categories', [Jobs_categoriesController::class, 'index'])->name('jobs_categories.index');
    Route::get('/jobs_categoriesCreate', [Jobs_categoriesController::class, 'create'])->name('jobs_categories.create');
    Route::post('/jobs_categoriesStore', [Jobs_categoriesController::class, 'store'])->name('jobs_categories.store');
    Route::get('/jobs_categoriesEdit/{id}', [Jobs_categoriesController::class, 'edit'])->name('jobs_categories.edit');
    Route::post('/jobs_categoriesUpdate/{id}', [Jobs_categoriesController::class, 'update'])->name('jobs_categories.update');
    Route::get('/jobs_categoriesDestroy/{id}', [Jobs_categoriesController::class, 'destroy'])->name('jobs_categories.destroy');
    /*  بداية مؤهلات الموظفين*/
    Route::get('/Qualifications', [QualificationsController::class, 'index'])->name('Qualifications.index');
    Route::get('/QualificationsCreate', [QualificationsController::class, 'create'])->name('Qualifications.create');
    Route::post('/QualificationsStore', [QualificationsController::class, 'store'])->name('Qualifications.store');
    Route::get('/QualificationsEdit/{id}', [QualificationsController::class, 'edit'])->name('Qualifications.edit');
    Route::post('/QualificationsUpdate/{id}', [QualificationsController::class, 'update'])->name('Qualifications.update');
    Route::get('/QualificationsDestroy/{id}', [QualificationsController::class, 'destroy'])->name('Qualifications.destroy');
    /*  بداية  المناسبات الرسمية*/
    Route::get('/occasions', [OccasionsController::class, 'index'])->name('occasions.index');
    Route::get('/occasionsCreate', [OccasionsController::class, 'create'])->name('occasions.create');
    Route::post('/occasionsStore', [OccasionsController::class, 'store'])->name('occasions.store');
    Route::get('/occasionsEdit/{id}', [OccasionsController::class, 'edit'])->name('occasions.edit');
    Route::post('/occasionsUpdate/{id}', [OccasionsController::class, 'update'])->name('occasions.update');
    Route::get('/occasionsDestroy/{id}', [OccasionsController::class, 'destroy'])->name('occasions.destroy');


    /*  بداية  انواع ترك العمل */
    Route::get('/Resignations', [ResignationsController::class, 'index'])->name('Resignations.index');
    Route::get('/ResignationsCreate', [ResignationsController::class, 'create'])->name('Resignations.create');
    Route::post('/ResignationsStore', [ResignationsController::class, 'store'])->name('Resignations.store');
    Route::get('/ResignationsEdit/{id}', [ResignationsController::class, 'edit'])->name('Resignations.edit');
    Route::post('/ResignationsUpdate/{id}', [ResignationsController::class, 'update'])->name('Resignations.update');
    Route::get('/ResignationsDestroy/{id}', [ResignationsController::class, 'destroy'])->name('Resignations.destroy');

    /*  بداية  انواع  الجنسيات */
    Route::get('/Nationalities', [NationalitiesController::class, 'index'])->name('Nationalities.index');
    Route::get('/NationalitiesCreate', [NationalitiesController::class, 'create'])->name('Nationalities.create');
    Route::post('/NationalitiesStore', [NationalitiesController::class, 'store'])->name('Nationalities.store');
    Route::get('/NationalitiesEdit/{id}', [NationalitiesController::class, 'edit'])->name('Nationalities.edit');
    Route::post('/NationalitiesUpdate/{id}', [NationalitiesController::class, 'update'])->name('Nationalities.update');
    Route::get('/NationalitiesDestroy/{id}', [NationalitiesController::class, 'destroy'])->name('Nationalities.destroy');

    /*  بداية  انواع  الديانات */
    Route::get('/Religions/index', [ReligionController::class, 'index'])->name('Religions.index');
    Route::get('/Religions/create', [ReligionController::class, 'create'])->name('Religions.create');
    Route::post('/Religions/store', [ReligionController::class, 'store'])->name('Religions.store');
    Route::get('/Religions/edit/{id}', [ReligionController::class, 'edit'])->name('Religions.edit');
    Route::post('/Religions/update/{id}', [ReligionController::class, 'update'])->name('Religions.update');
    Route::get('/Religions/destroy/{id}', [ReligionController::class, 'destroy'])->name('Religions.destroy');


    /*  بداية  الموظفين   */
    Route::get('/Employees/index', [EmployeesController::class, 'index'])->name('Employees.index');
    Route::get('/Employees/create', [EmployeesController::class, 'create'])->name('Employees.create');
    Route::post('/Employees/store', [EmployeesController::class, 'store'])->name('Employees.store');
    Route::get('/Employees/edit/{id}', [EmployeesController::class, 'edit'])->name('Employees.edit');
    Route::post('/Employees/update/{id}', [EmployeesController::class, 'update'])->name('Employees.update');
    Route::get('/Employees/destroy/{id}', [EmployeesController::class, 'destroy'])->name('Employees.destroy');
    Route::post("/Employees/get_governorates", [EmployeesController::class, 'get_governorates'])->name('Employees.get_governorates');
    Route::post("/Employees/get_centers", [EmployeesController::class, 'get_centers'])->name('Employees.get_centers');
    Route::post('/Employees/ajax_search/', [EmployeesController::class, 'ajax_search'])->name('Employees.ajax_search');
    Route::get('/Employees/show/{id}', [EmployeesController::class, 'show'])->name('Employees.show');
    Route::get('/Employees/download/{id}/{field_name}', [EmployeesController::class, 'download'])->name('Employees.download');
    Route::post('/Employees/add_files/{id}', [EmployeesController::class, 'add_files'])->name('Employees.add_files');
    Route::get('/Employees/download_files/{id}', [EmployeesController::class, 'download_files'])->name('Employees.download_files');
    Route::get('/Employees/destroy_files/{id}', [EmployeesController::class, 'destroy_files'])->name('Employees.destroy_files');
    Route::post('/Employees/add_allowances/{id}', [EmployeesController::class, 'add_allowances'])->name('Employees.add_allowances');
    Route::get('/Employees/destroy_allowances/{id}', [EmployeesController::class, 'destroy_allowances'])->name('Employees.destroy_allowances');
    Route::post('/Employees/load_edit_allowances/', [EmployeesController::class, 'load_edit_allowances'])->name('Employees.load_edit_allowances');
    Route::post('/Employees/do_edit_allowances/{id}', [EmployeesController::class, 'do_edit_allowances'])->name('Employees.do_edit_allowances');
    
    /*  بداية  انواع  الاضافى على الرتب */
    Route::get('/AdditionalTypes/index', [AdditionalTypesController::class, 'index'])->name('AdditionalTypes.index');
    Route::get('/AdditionalTypes/create', [AdditionalTypesController::class, 'create'])->name('AdditionalTypes.create');
    Route::post('/AdditionalTypes/store', [AdditionalTypesController::class, 'store'])->name('AdditionalTypes.store');
    Route::get('/AdditionalTypes/edit/{id}', [AdditionalTypesController::class, 'edit'])->name('AdditionalTypes.edit');
    Route::post('/AdditionalTypes/update/{id}', [AdditionalTypesController::class, 'update'])->name('AdditionalTypes.update');
    Route::get('/AdditionalTypes/destroy/{id}', [AdditionalTypesController::class, 'destroy'])->name('AdditionalTypes.destroy');


    /*  بداية  انواع  البدلات على الرتب */
    Route::get('/Allowancas/index', [AllowancasController::class, 'index'])->name('Allowancas.index');
    Route::get('/Allowancas/create', [AllowancasController::class, 'create'])->name('Allowancas.create');
    Route::post('/Allowancas/store', [AllowancasController::class, 'store'])->name('Allowancas.store');
    Route::get('/Allowancas/edit/{id}', [AllowancasController::class, 'edit'])->name('Allowancas.edit');
    Route::post('/Allowancas/update/{id}', [AllowancasController::class, 'update'])->name('Allowancas.update');
    Route::get('/Allowancas/destroy/{id}', [AllowancasController::class, 'destroy'])->name('Allowancas.destroy');


    /*  بداية  انواع الخصم  على الرتب */
    Route::get('/DiscountTypes/index', [DiscountTypesController::class, 'index'])->name('DiscountTypes.index');
    Route::get('/DiscountTypes/create', [DiscountTypesController::class, 'create'])->name('DiscountTypes.create');
    Route::post('/DiscountTypes/store', [DiscountTypesController::class, 'store'])->name('DiscountTypes.store');
    Route::get('/DiscountTypes/edit/{id}', [DiscountTypesController::class, 'edit'])->name('DiscountTypes.edit');
    Route::post('/DiscountTypes/update/{id}', [DiscountTypesController::class, 'update'])->name('DiscountTypes.update');
    Route::get('/DiscountTypes/destroy/{id}', [DiscountTypesController::class, 'destroy'])->name('DiscountTypes.destroy');

    /*  بداية السجلات الرئيسية للرواتب */
    Route::get('/MainSalaryRecord/index', [MainSalaryRecord::class, 'index'])->name('MainSalaryRecord.index');
    Route::post('/MainSalaryRecord/do_open_month/{id}', [MainSalaryRecord::class, 'do_open_month'])->name('MainSalaryRecord.do_open_month');
    Route::post('/MainSalaryRecord/store', [MainSalaryRecord::class, 'store'])->name('MainSalaryRecord.store');
    Route::get('/MainSalaryRecord/edit/{id}', [MainSalaryRecord::class, 'edit'])->name('MainSalaryRecord.edit');
    Route::post('/MainSalaryRecord/update/{id}', [MainSalaryRecord::class, 'update'])->name('MainSalaryRecord.update');
    Route::get('/MainSalaryRecord/destroy/{id}', [MainSalaryRecord::class, 'destroy'])->name('MainSalaryRecord.destroy');
    Route::post('/MainSalaryRecord/load_open_month', [MainSalaryRecord::class, 'load_open_month'])->name('MainSalaryRecord.load_open_month');

    /*  بداية  جزاءة الرواتب */
    Route::get('/MainSalaryEmployeeSanctions/index', [Main_salary_employee_sanctionsController::class, 'index'])->name('MainSalaryEmployeeSanctions.index');
    Route::get('/MainSalaryEmployeeSanctions/show/{id}', [Main_salary_employee_sanctionsController::class, 'show'])->name('MainSalaryEmployeeSanctions.show');
    Route::post('/MainSalaryEmployeeSanctions/checkExsistsBefor', [Main_salary_employee_sanctionsController::class, 'checkExsistsBefor'])->name('MainSalaryEmployeeSanctions.checkExsistsBefor');
    Route::post('/MainSalaryEmployeeSanctions/store', [Main_salary_employee_sanctionsController::class, 'store'])->name('MainSalaryEmployeeSanctions.store');
    Route::post('/MainSalaryEmployeeSanctions/ajax_search', [Main_salary_employee_sanctionsController::class, 'ajax_search'])->name('MainSalaryEmployeeSanctions.ajax_search');
    Route::post('/MainSalaryEmployeeSanctions/delete_row', [Main_salary_employee_sanctionsController::class, 'delete_row'])->name('MainSalaryEmployeeSanctions.delete_row');
    Route::post('/MainSalaryEmployeeSanctions/load_edit_row', [Main_salary_employee_sanctionsController::class, 'load_edit_row'])->name('MainSalaryEmployeeSanctions.load_edit_row');
    Route::post('/MainSalaryEmployeeSanctions/do_edit_row', [Main_salary_employee_sanctionsController::class, 'do_edit_row'])->name('MainSalaryEmployeeSanctions.do_edit_row');
    Route::post('/MainSalaryEmployeeSanctions/print_search', [Main_salary_employee_sanctionsController::class, 'print_search'])->name('MainSalaryEmployeeSanctions.print_search');


    /*  بداية  غيابات الرواتب */
    Route::get('/MainSalaryEmployeeAbsence/index', [Main_salary_employee_absenceController::class, 'index'])->name('MainSalaryEmployeeAbsence.index');
    Route::get('/MainSalaryEmployeeAbsence/show/{id}', [Main_salary_employee_absenceController::class, 'show'])->name('MainSalaryEmployeeAbsence.show');
    Route::post('/MainSalaryEmployeeAbsence/checkExsistsBefor', [Main_salary_employee_absenceController::class, 'checkExsistsBefor'])->name('MainSalaryEmployeeAbsence.checkExsistsBefor');
    Route::post('/MainSalaryEmployeeAbsence/store', [Main_salary_employee_absenceController::class, 'store'])->name('MainSalaryEmployeeAbsence.store');
    Route::post('/MainSalaryEmployeeAbsence/ajax_search', [Main_salary_employee_absenceController::class, 'ajax_search'])->name('MainSalaryEmployeeAbsence.ajax_search');
    Route::post('/MainSalaryEmployeeAbsence/delete_row', [Main_salary_employee_absenceController::class, 'delete_row'])->name('MainSalaryEmployeeAbsence.delete_row');
    Route::post('/MainSalaryEmployeeAbsence/load_edit_row', [Main_salary_employee_absenceController::class, 'load_edit_row'])->name('MainSalaryEmployeeAbsence.load_edit_row');
    Route::post('/MainSalaryEmployeeAbsence/do_edit_row', [Main_salary_employee_absenceController::class, 'do_edit_row'])->name('MainSalaryEmployeeAbsence.do_edit_row');
    Route::post('/MainSalaryEmployeeAbsence/print_search', [Main_salary_employee_absenceController::class, 'print_search'])->name('MainSalaryEmployeeAbsence.print_search');


    /*  بداية  الاضافى الرواتب */
    Route::get('/MainSalaryEmployeeAddtion/index', [Main_salary_employee_addtionController::class, 'index'])->name('MainSalaryEmployeeAddtion.index');
    Route::get('/MainSalaryEmployeeAddtion/show/{id}', [Main_salary_employee_addtionController::class, 'show'])->name('MainSalaryEmployeeAddtion.show');
    Route::post('/MainSalaryEmployeeAddtion/checkExsistsBefor', [Main_salary_employee_addtionController::class, 'checkExsistsBefor'])->name('MainSalaryEmployeeAddtion.checkExsistsBefor');
    Route::post('/MainSalaryEmployeeAddtion/store', [Main_salary_employee_addtionController::class, 'store'])->name('MainSalaryEmployeeAddtion.store');
    Route::post('/MainSalaryEmployeeAddtion/ajax_search', [Main_salary_employee_addtionController::class, 'ajax_search'])->name('MainSalaryEmployeeAddtion.ajax_search');
    Route::post('/MainSalaryEmployeeAddtion/delete_row', [Main_salary_employee_addtionController::class, 'delete_row'])->name('MainSalaryEmployeeAddtion.delete_row');
    Route::post('/MainSalaryEmployeeAddtion/load_edit_row', [Main_salary_employee_addtionController::class, 'load_edit_row'])->name('MainSalaryEmployeeAddtion.load_edit_row');
    Route::post('/MainSalaryEmployeeAddtion/do_edit_row', [Main_salary_employee_addtionController::class, 'do_edit_row'])->name('MainSalaryEmployeeAddtion.do_edit_row');
    Route::post('/MainSalaryEmployeeAddtion/print_search', [Main_salary_employee_addtionController::class, 'print_search'])->name('MainSalaryEmployeeAddtion.print_search');


    /*  بداية  الخصم الرواتب */
    Route::get('/MainSalaryEmployeeDiscount/index', [Main_salary_employee_discountController::class, 'index'])->name('MainSalaryEmployeeDiscount.index');
    Route::get('/MainSalaryEmployeeDiscount/show/{id}', [Main_salary_employee_discountController::class, 'show'])->name('MainSalaryEmployeeDiscount.show');
    Route::post('/MainSalaryEmployeeDiscount/checkExsistsBefor', [Main_salary_employee_discountController::class, 'checkExsistsBefor'])->name('MainSalaryEmployeeDiscount.checkExsistsBefor');
    Route::post('/MainSalaryEmployeeDiscount/store', [Main_salary_employee_discountController::class, 'store'])->name('MainSalaryEmployeeDiscount.store');
    Route::post('/MainSalaryEmployeeDiscount/ajax_search', [Main_salary_employee_discountController::class, 'ajax_search'])->name('MainSalaryEmployeeDiscount.ajax_search');
    Route::post('/MainSalaryEmployeeDiscount/delete_row', [Main_salary_employee_discountController::class, 'delete_row'])->name('MainSalaryEmployeeDiscount.delete_row');
    Route::post('/MainSalaryEmployeeDiscount/load_edit_row', [Main_salary_employee_discountController::class, 'load_edit_row'])->name('MainSalaryEmployeeDiscount.load_edit_row');
    Route::post('/MainSalaryEmployeeDiscount/do_edit_row', [Main_salary_employee_discountController::class, 'do_edit_row'])->name('MainSalaryEmployeeDiscount.do_edit_row');
    Route::post('/MainSalaryEmployeeDiscount/print_search', [Main_salary_employee_discountController::class, 'print_search'])->name('MainSalaryEmployeeDiscount.print_search');


    /*  بداية  المكافئات بالرواتب */
    Route::get('/MainSalaryEmployeeRewards/index', [Main_salary_employee_rewardsController::class, 'index'])->name('MainSalaryEmployeeRewards.index');
    Route::get('/MainSalaryEmployeeRewards/show/{id}', [Main_salary_employee_rewardsController::class, 'show'])->name('MainSalaryEmployeeRewards.show');
    Route::post('/MainSalaryEmployeeRewards/checkExsistsBefor', [Main_salary_employee_rewardsController::class, 'checkExsistsBefor'])->name('MainSalaryEmployeeRewards.checkExsistsBefor');
    Route::post('/MainSalaryEmployeeRewards/store', [Main_salary_employee_rewardsController::class, 'store'])->name('MainSalaryEmployeeRewards.store');
    Route::post('/MainSalaryEmployeeRewards/ajax_search', [Main_salary_employee_rewardsController::class, 'ajax_search'])->name('MainSalaryEmployeeRewards.ajax_search');
    Route::post('/MainSalaryEmployeeRewards/delete_row', [Main_salary_employee_rewardsController::class, 'delete_row'])->name('MainSalaryEmployeeRewards.delete_row');
    Route::post('/MainSalaryEmployeeRewards/load_edit_row', [Main_salary_employee_rewardsController::class, 'load_edit_row'])->name('MainSalaryEmployeeRewards.load_edit_row');
    Route::post('/MainSalaryEmployeeRewards/do_edit_row', [Main_salary_employee_rewardsController::class, 'do_edit_row'])->name('MainSalaryEmployeeRewards.do_edit_row');
    Route::post('/MainSalaryEmployeeRewards/print_search', [Main_salary_employee_rewardsController::class, 'print_search'])->name('MainSalaryEmployeeRewards.print_search');

    /*  بداية  البدلات  بالرواتب */
    Route::get('/MainSalaryEmployeeAllowancas/index', [Main_salary_employee_allowancasController::class, 'index'])->name('MainSalaryEmployeeAllowancas.index');
    Route::get('/MainSalaryEmployeeAllowancas/show/{id}', [Main_salary_employee_allowancasController::class, 'show'])->name('MainSalaryEmployeeAllowancas.show');
    Route::post('/MainSalaryEmployeeAllowancas/checkExsistsBefor', [Main_salary_employee_allowancasController::class, 'checkExsistsBefor'])->name('MainSalaryEmployeeAllowancas.checkExsistsBefor');
    Route::post('/MainSalaryEmployeeAllowancas/store', [Main_salary_employee_allowancasController::class, 'store'])->name('MainSalaryEmployeeAllowancas.store');
    Route::post('/MainSalaryEmployeeAllowancas/ajax_search', [Main_salary_employee_allowancasController::class, 'ajax_search'])->name('MainSalaryEmployeeAllowancas.ajax_search');
    Route::post('/MainSalaryEmployeeAllowancas/delete_row', [Main_salary_employee_allowancasController::class, 'delete_row'])->name('MainSalaryEmployeeAllowancas.delete_row');
    Route::post('/MainSalaryEmployeeAllowancas/load_edit_row', [Main_salary_employee_allowancasController::class, 'load_edit_row'])->name('MainSalaryEmployeeAllowancas.load_edit_row');
    Route::post('/MainSalaryEmployeeAllowancas/do_edit_row', [Main_salary_employee_allowancasController::class, 'do_edit_row'])->name('MainSalaryEmployeeAllowancas.do_edit_row');
    Route::post('/MainSalaryEmployeeAllowancas/print_search', [Main_salary_employee_allowancasController::class, 'print_search'])->name('MainSalaryEmployeeAllowancas.print_search');


    /*  بداية  السلفة الشهرية  بالرواتب */
    Route::get('/MainSalaryEmployeeLoans/index', [Main_salary_employee_loansController::class, 'index'])->name('MainSalaryEmployeeLoans.index');
    Route::get('/MainSalaryEmployeeLoans/show/{id}', [Main_salary_employee_loansController::class, 'show'])->name('MainSalaryEmployeeLoans.show');
    Route::post('/MainSalaryEmployeeLoans/checkExsistsBefor', [Main_salary_employee_loansController::class, 'checkExsistsBefor'])->name('MainSalaryEmployeeLoans.checkExsistsBefor');
    Route::post('/MainSalaryEmployeeLoans/store', [Main_salary_employee_loansController::class, 'store'])->name('MainSalaryEmployeeLoans.store');
    Route::post('/MainSalaryEmployeeLoans/ajax_search', [Main_salary_employee_loansController::class, 'ajax_search'])->name('MainSalaryEmployeeLoans.ajax_search');
    Route::post('/MainSalaryEmployeeLoans/delete_row', [Main_salary_employee_loansController::class, 'delete_row'])->name('MainSalaryEmployeeLoans.delete_row');
    Route::post('/MainSalaryEmployeeLoans/load_edit_row', [Main_salary_employee_loansController::class, 'load_edit_row'])->name('MainSalaryEmployeeLoans.load_edit_row');
    Route::post('/MainSalaryEmployeeLoans/do_edit_row', [Main_salary_employee_loansController::class, 'do_edit_row'])->name('MainSalaryEmployeeLoans.do_edit_row');
    Route::post('/MainSalaryEmployeeLoans/print_search', [Main_salary_employee_loansController::class, 'print_search'])->name('MainSalaryEmployeeLoans.print_search');
      
    
    /*  بداية  السلفة المستديمة  بالرواتب */
    Route::get('/MainSalaryEmployee_p_Loans/index', [Main_salary_employee_p_loansController::class, 'index'])->name('MainSalaryEmployee_p_Loans.index');
    Route::post('/MainSalaryEmployee_p_Loans/load_edit_row', [Main_salary_employee_p_loansController::class, 'load_edit_row'])->name('MainSalaryEmployee_p_Loans.load_edit_row');
    Route::post('/MainSalaryEmployee_p_Loans/checkExsistsBefor', [Main_salary_employee_p_loansController::class, 'checkExsistsBefor'])->name('MainSalaryEmployee_p_Loans.checkExsistsBefor');
    Route::post('/MainSalaryEmployee_p_Loans/store', [Main_salary_employee_p_loansController::class, 'store'])->name('MainSalaryEmployee_p_Loans.store');
    Route::post('/MainSalaryEmployee_p_Loans/ajax_search', [Main_salary_employee_p_loansController::class, 'ajax_search'])->name('MainSalaryEmployee_p_Loans.ajax_search');
    Route::get('/MainSalaryEmployee_p_Loans/delete/{id}', [Main_salary_employee_p_loansController::class, 'delete'])->name('MainSalaryEmployee_p_Loans.delete');
    Route::post('/MainSalaryEmployee_p_Loans/load_akasat_details', [Main_salary_employee_p_loansController::class, 'load_akasat_details'])->name('MainSalaryEmployee_p_Loans.load_akasat_details');
    Route::post('/MainSalaryEmployee_p_Loans/do_edit_row', [Main_salary_employee_p_loansController::class, 'do_edit_row'])->name('MainSalaryEmployee_p_Loans.do_edit_row');
    Route::post('/MainSalaryEmployee_p_Loans/print_search', [Main_salary_employee_p_loansController::class, 'print_search'])->name('MainSalaryEmployee_p_Loans.print_search');
    Route::get('/MainSalaryEmployee_p_Loans/delete_now/{id}', [Main_salary_employee_p_loansController::class, 'delete_now'])->name('MainSalaryEmployee_p_Loans.delete_now');

       /*  بداية   الرواتب النهاية مفصلة */
       Route::get('/Main_Salary_Employee/index', [Main_salary_employee_Controller::class, 'index'])->name('Main_Salary_Employee.index');
       Route::get('/Main_Salary_Employee/show/{id}', [Main_salary_employee_Controller::class, 'show'])->name('Main_Salary_Employee.show');
       Route::post('/Main_Salary_Employee/AddMinuelSalary/', [Main_salary_employee_Controller::class, 'AddMinuelSalary'])->name('Main_Salary_Employee.AddMinuelSalary');
       Route::get('/Main_Salary_Employee/showSalaryDetils/{id}', [Main_salary_employee_Controller::class, 'showSalaryDetils'])->name('Main_Salary_Employee.showSalaryDetils'); 
       Route::post('/Main_Salary_Employee/ajax_search', [Main_salary_employee_Controller::class, 'ajax_search'])->name('Main_Salary_Employee.ajax_search');
       Route::post('/Main_Salary_Employee/print_search', [Main_salary_employee_Controller::class, 'print_search'])->name('Main_Salary_Employee.print_search');
       Route::post('/Main_Salary_Employee/delete_Salary', [Main_salary_employee_Controller::class, 'delete_Salary'])->name('Main_Salary_Employee.delete_Salary');

       
       
   // Route::get('Medoo/index', [EmployeeManControllel::class, 'index'])->name('Medo.index');
   // Route::get('Medoo/create', [EmployeeManControllel::class, 'create'])->name('Medo.create');
    //Route::post('Medoo/store', [EmployeeManControllel::class, 'store'])->name('Medo.store');
   // Route::get('Medoo/edit/{id}', [EmployeeManControllel::class, 'edit'])->name('Medo.edit');
   // Route::post('Medoo/update/{id}', [EmployeeManControllel::class, 'update'])->name('Medo.update');
  //  Route::get('Medoo/destroy/{id}', [EmployeeManControllel::class, 'destroy'])->name('Medo.destroy');
});




Route::group(['namespace' => 'Admin', 'prefix' => 'admin', 'middleware' => 'guest:admin'], function () {
    Route::get('login', [LoginController::class, 'show_login_view'])->name('admin.showlogin');
    Route::post('login', [LoginController::class, 'login'])->name('admin.login');
});
Route::fallback(function () {
    return redirect()->route('admin.showlogin');
});
