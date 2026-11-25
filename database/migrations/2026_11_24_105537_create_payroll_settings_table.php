<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('late_deduction_per_minute')->default(1000);
            $table->unsignedInteger('overtime_rate_divisor')->default(173);
            $table->boolean('bpjs_enabled')->default(false);
            $table->decimal('bpjs_health_percent', 5, 2)->default(0);
            $table->decimal('bpjs_employment_percent', 5, 2)->default(0);
            $table->boolean('pph21_enabled')->default(false);
            $table->boolean('auto_checkout_enabled')->default(false);
            $table->time('auto_checkout_time')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_settings');
    }
};
