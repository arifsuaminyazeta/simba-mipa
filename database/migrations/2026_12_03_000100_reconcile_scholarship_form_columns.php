<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasDescription = Schema::hasColumn('scholarships', 'description');
        $hasRegistrationUrl = Schema::hasColumn('scholarships', 'registration_url');
        $hasRemainingQuota = Schema::hasColumn('scholarships', 'remaining_quota');

        Schema::table('scholarships', function (Blueprint $table) use ($hasDescription, $hasRegistrationUrl, $hasRemainingQuota): void {
            if (! $hasDescription) {
                $table->text('description')->nullable();
            }

            if ($hasRegistrationUrl) {
                $table->string('registration_url')->nullable()->change();
            } else {
                $table->string('registration_url')->nullable();
            }

            $table->integer('quota')->nullable()->change();

            if ($hasRemainingQuota) {
                $table->integer('remaining_quota')->nullable()->change();
            }
        });
    }

    public function down(): void {}
};
