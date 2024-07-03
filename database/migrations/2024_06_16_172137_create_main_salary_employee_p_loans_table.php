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
        Schema::create('main_salary_employee_p_loans', function (Blueprint $table) {
            $table->id();
            $table->bigInteger("employees_code");
            $table->decimal("emp_sal",10,2)->comment("اجر يوم الموظف");
            $table->decimal("total",10,2)->comment("اجمالى السلفة الشهرية ");
            $table->integer("month_number")->comment(' عدد الشهور للاقساط');
            $table->decimal("month_kast_value",10,2)->comment("قيمة القسط الشهرى ");
            $table->date('year_and_month_start_date')->comment(" يبدأ السدد من الشهر المالى");
            $table->string('year_and_month_start')->comment(" ينتهى السدد في الشهر المالى");  
            $table->decimal("what_paid",10,2)->default(0)->comment("اجمالى المدفوع");
            $table->decimal("what_remain",10,2)->default(0)->comment("اجمالى المتبقى");
            $table->integer("is_dismissail_done")->default(0)->comment('حالة الصرف');
            $table->foreignId('dismissail_by')->nullable()->references('id')->on('admins')->onUpdate('cascade');
            $table->dateTime('dismissail_at')->nullable();
            $table->integer("is_archived")->default(0)->comment('حالة الارشفة');
            $table->foreignId('archived_by')->nullable()->references('id')->on('admins')->onUpdate('cascade');
            $table->dateTime('archived_at')->nullable();
            $table->string('notes',100)->nullable();
            $table->foreignId('added_by')->references('id')->on('admins')->onUpdate('cascade');
            $table->foreignId('updated_by')->nullable()->references('id')->on('admins')->onUpdate('cascade');
            $table->integer('active')->default(1);
            $table->integer('com_code');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('main_salary_employee_p_loans');
    }
};
