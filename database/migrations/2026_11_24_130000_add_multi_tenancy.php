<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('phone')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->string('phone')->nullable()->after('email');
            $table->boolean('is_admin')->default(false)->after('role');
            $table->boolean('is_platform_admin')->default(false)->after('is_admin');
        });

        foreach ([
            'branches',
            'departments',
            'shifts',
            'attendances',
            'employees',
            'leave_requests',
            'overtime_requests',
            'payrolls',
            'announcements',
            'holidays',
            'payroll_settings',
        ] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('tenant_id')->nullable()->index()->constrained()->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach ([
            'payroll_settings',
            'holidays',
            'announcements',
            'payrolls',
            'overtime_requests',
            'leave_requests',
            'employees',
            'attendances',
            'shifts',
            'departments',
            'branches',
        ] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn('tenant_id');
            });
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['tenant_id', 'phone', 'is_admin', 'is_platform_admin']);
        });

        Schema::dropIfExists('tenants');
    }
};
