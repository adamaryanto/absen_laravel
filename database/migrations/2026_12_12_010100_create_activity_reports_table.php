<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->date('activity_date');
            $table->string('title');
            $table->text('description');
            $table->unsignedInteger('minutes')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'activity_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_reports');
    }
};
