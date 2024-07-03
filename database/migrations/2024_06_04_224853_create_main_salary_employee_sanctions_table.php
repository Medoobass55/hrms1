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
        Schema::create('main_salary_employee_sanctions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger("employees_code");
            $table->foreignId('finance_cln_periods_id')->references('id')->on('finance_cln_periods')->onUpdate('cascade')->comment('كود الشهر المالى');
            $table->foreignId('main_salary_employee_id')->references('id')->on('main_salary_employee')->onUpdate('cascade')->onDelete('cascade');
            $table->integer("is_auto")->default(0)->comment('هل تلقائى من النظام ام بشكل يدوى');
            $table->decimal("emp_day_price",10,2)->comment("اجر يوم الموظف");
            $table->integer("sanctions_type")->comment('واحد جزاء ايام ,اثنين جزء بصمة');
            $table->decimal("value",10,2)->comment("كم يوم جزاء");
            $table->decimal("total",10,2)->comment("اجمالى الجزاء");
            $table->integer("is_archived")->default(0)->comment('حالة الارشفة');
            $table->foreignId('archived"_by')->nullable()->references('id')->on('admins')->onUpdate('cascade');
            $table->dateTime('archived"_at')->nullable();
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
        Schema::dropIfExists('main_salary_employee_sanctions');
    }
};
