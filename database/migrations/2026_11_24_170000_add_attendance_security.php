<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('device_id')->nullable()->after('phone');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->decimal('gps_accuracy_m', 10, 2)->nullable()->after('check_in_lng');
            $table->decimal('gps_speed_mps', 10, 2)->nullable()->after('gps_accuracy_m');
            $table->timestamp('gps_recorded_at')->nullable()->after('gps_speed_mps');
            $table->string('device_id')->nullable()->after('gps_recorded_at');
            $table->boolean('suspicious')->default(false)->after('device_id');
            $table->text('suspicious_reason')->nullable()->after('suspicious');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn([
                'gps_accuracy_m',
                'gps_speed_mps',
                'gps_recorded_at',
                'device_id',
                'suspicious',
                'suspicious_reason',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('device_id');
        });
    }
};
