<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scholarships', function (Blueprint $table) {
            $table->unsignedSmallInteger('duration_months')->nullable();
        });

        Schema::table('scholarship_applications', function (Blueprint $table) {
            $table->date('award_start_date')->nullable();
            $table->unsignedSmallInteger('award_duration_months')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('scholarship_applications', function (Blueprint $table) {
            $table->dropColumn(['award_start_date', 'award_duration_months']);
        });

        Schema::table('scholarships', function (Blueprint $table) {
            $table->dropColumn('duration_months');
        });
    }
};
