<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->timestamp('suspicious_reviewed_at')->nullable()->after('suspicious_reason');
            $table->text('suspicious_review_note')->nullable()->after('suspicious_reviewed_at');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['suspicious_reviewed_at', 'suspicious_review_note']);
        });
    }
};
