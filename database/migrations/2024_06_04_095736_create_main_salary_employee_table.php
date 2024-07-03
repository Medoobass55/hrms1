<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('main_salary_employee', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finance_cln_periods_id')->references('id')->on('finance_cln_periods')->onUpdate('cascade')->comment('كود الشهر المالى');
            $table->integer('employees_code')->comment('كود الموظف')->nullable()->default(0);
            $table->string('emp_name',300)->comment('اسم الموظف لحظة فتح الرتب');
            $table->decimal('day_price',10,2)->comment('قيمة يوم الموظف لهذا المرتب')->nullable()->default(0);
            $table->integer('is_Sensitive_manager_data')->comment('هل موظف ادارة عليا بيانات حساس')->nullable()->default(0);
            $table->integer('branch_id')->comment('كود الفرع لحظة الرتب')->nullable()->default(0);
            $table->integer('Functiona_status')->comment('حالة الموظف  لحظة الرتب')->nullable()->default(0);
            $table->integer('emp_Departments_code')->comment('ادارة الموظف  لحظة الرتب')->nullable()->default(0);
            $table->integer('emp_jobs_id')->comment('وظيفة الموظف  لحظة الرتب')->nullable()->default(0);
            $table->integer('com_code')->comment('كود الشركة اليابع له الموظف')->nullable()->default(0); 
            $table->decimal('additions',10,2)->comment('اجمالى الاضافى للمرتب')->nullable()->default(0);
            $table->decimal('motivation',10,2)->comment('اجمالى الحافز مع العلم ان يكون ثابت او متغير ')->nullable()->default(0);
            $table->decimal('additions_days_countr',10,2)->comment('اجمالى ايام الاضافى للمرتب')->nullable()->default(0);
            $table->decimal('additions_days',10,2)->comment('اجمالى قيمة ايام الاضافى  للمرتب')->nullable()->default(0);
            $table->decimal('absence_days_countr',10,2)->comment(' عدد ايام الغياب  للمرتب')->nullable()->default(0);
            $table->decimal('absence_days',10,2)->comment('اجمالى قيمة ايام الغياب للمرتب ')->nullable()->default(0);
            $table->decimal('monthly_loan',10,2)->comment('اجمالى قيمة المستقطع سلف شهرية للمرتب ')->nullable()->default(0);
            $table->decimal('permanent_loan',10,2)->comment('اجمالى قيمة المستقطع سلف مستديمة للمرتب')->nullable()->default(0);
            $table->decimal('discount',10,2)->comment('اجمالى قيمة الخصومات للمرتب')->nullable()->default(0);
            $table->decimal('phones',10,2)->comment('اجمالى قيمة خصومات الهاتف للمرتب')->nullable()->default(0);
            $table->decimal('medicalinsurancacutmonthely',10,2)->comment('اجمالى قيمة خصم التأمين الطبى للمرتب')->nullable()->default(0);
            $table->decimal('socialnsurancacutmonthely',10,2)->comment('اجمالى قيمة خصم التأمين الاجتماعى للمرتب')->nullable()->default(0);
            $table->decimal('fixed_suits',10,2)->comment('قيمة البدلات الثابته للمرتب')->nullable()->default(0);
            $table->decimal('changable_suits',10,2)->comment('قيمة البدلات المتغيره للمرتب')->nullable()->default(0);
            $table->decimal('total_benefits',10,2)->comment('اجمالى الستحقاقات للموظف')->nullable()->default(0);
            $table->decimal('total_deducions',10,2)->comment('اجمالى المستقطع للموظف')->nullable()->default(0);
            $table->decimal('Sanctions_days_counter',10,2)->comment('عدد ايام الجزاء')->nullable()->default(0);
            $table->decimal('Sanctions_days_total',10,2)->comment('اجمالى ايام الجزاءت ')->nullable()->default(0);
            $table->integer('is_take_action_diss_collec')->comment('هل تم أخذ اجراء لصرف أو تحصيل المرتب خلال الشهر')->nullable()->default(0);
            $table->decimal('final_the_net_after_close_trahil',10,2)->comment('صافى قيمة المرتب بعد أخذ اجراء ويعتبر الرصيد المرحل للشهر الجديد فقط')->nullable()->default(0);
            //$table->decimal('Sanctions_days_counter_type3',10,2)->comment( 'عدد ايام جزاء الغياب')->nullable()->default(0);
            //$table->decimal('Sanctions_days_total_type2_typel',10,2)->comment( 'اجمالى ايام الجزاءت')->nullable()->default(0);
            $table->decimal('emp_sal',10,2)->comment('قيمة مرتب الموظف')->nullable()->default(0);
            $table->decimal('last_salary_remain_blance',10,2)->comment('قيمة المرتب المرحل من الشهر السابق')->nullable()->default(0);
            $table->decimal('last_main_salary_record_id',10,2)->comment('رقم المرتب للشهر السابق')->nullable()->default(0);
            $table->decimal('final_the_net',10,2)->comment('صافى قيمة المرتب')->nullable()->default(0);  
            $table->string('year_and_month',10)->comment('السنة والشهر');
            $table->integer('FINANCE_YR')->comment('السنة المالية')->nullable()->default(0);
            $table->integer('sal_cach_ar_visa')->comment('نوع صرف المرتب فيزاء او كاش')->nullable()->default(0);
            $table->integer('is_stoped')->comment('هل هذا المرتب موقوف')->nullable()->default(0);
            $table->integer('is_archived')->comment('هل تم ارشفت المرتب')->nullable()->default(0);
            $table->dateTime('archived_date')->comment('تاريخ ارشفت الراتب')->nullable();  
            
            
            $table->foreignId('archived_by')->nullable()->references('id')->on('admins')->onUpdate('cascade');
            $table->foreignId('added_by')->references('id')->on('admins')->onUpdate('cascade');
            $table->foreignId('updated_by')->nullable()->references('id')->on('admins')->onUpdate('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('main_salary_employee');
    }
};
