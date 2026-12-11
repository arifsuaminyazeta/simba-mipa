<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scholarship_applications', function (Blueprint $table) {
            if (! Schema::hasColumn('scholarship_applications', 'academic_weight')) {
                $table->unsignedTinyInteger('academic_weight')->default(40);
            }

            if (! Schema::hasColumn('scholarship_applications', 'achievement_weight')) {
                $table->unsignedTinyInteger('achievement_weight')->default(30);
            }

            if (! Schema::hasColumn('scholarship_applications', 'motivation_weight')) {
                $table->unsignedTinyInteger('motivation_weight')->default(30);
            }
        });
    }

    public function down(): void
    {
        Schema::table('scholarship_applications', function (Blueprint $table) {
            $columns = array_filter([
                'academic_weight',
                'achievement_weight',
                'motivation_weight',
            ], fn (string $col) => Schema::hasColumn('scholarship_applications', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
