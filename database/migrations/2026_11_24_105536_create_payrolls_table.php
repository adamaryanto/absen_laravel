<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('period');
            $table->unsignedInteger('present_days')->default(0);
            $table->unsignedInteger('late_minutes')->default(0);
            $table->decimal('overtime_hours', 8, 2)->default(0);
            $table->unsignedBigInteger('basic_salary')->default(0);
            $table->unsignedBigInteger('allowances')->default(0);
            $table->unsignedBigInteger('overtime_pay')->default(0);
            $table->unsignedBigInteger('late_deduction')->default(0);
            $table->unsignedBigInteger('other_deduction')->default(0);
            $table->unsignedBigInteger('bpjs_health')->default(0);
            $table->unsignedBigInteger('bpjs_employment')->default(0);
            $table->unsignedBigInteger('pph21')->default(0);
            $table->unsignedBigInteger('total_pay')->default(0);
            $table->string('status')->default('draft');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->unique(['employee_id', 'period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
