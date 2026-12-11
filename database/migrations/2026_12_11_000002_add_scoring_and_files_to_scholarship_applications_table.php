<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasOldMotivation = Schema::hasColumn('scholarship_applications', 'motivation_file');
        $hasNewMotivation = Schema::hasColumn('scholarship_applications', 'motivation_letter_file');

        if ($hasOldMotivation && ! $hasNewMotivation) {
            Schema::table('scholarship_applications', function (Blueprint $table) {
                $table->renameColumn('motivation_file', 'motivation_letter_file');
            });
        }

        Schema::table('scholarship_applications', function (Blueprint $table) use ($hasOldMotivation, $hasNewMotivation) {
            if (! $hasOldMotivation && ! $hasNewMotivation) {
                $table->string('motivation_letter_file')->nullable();
            }

            if (! Schema::hasColumn('scholarship_applications', 'achievement_file')) {
                $table->string('achievement_file')->nullable();
            }

            if (! Schema::hasColumn('scholarship_applications', 'academic_score')) {
                $table->decimal('academic_score', 5, 2)->nullable();
            }

            if (! Schema::hasColumn('scholarship_applications', 'achievement_score')) {
                $table->decimal('achievement_score', 5, 2)->nullable();
            }

            if (! Schema::hasColumn('scholarship_applications', 'motivation_score')) {
                $table->decimal('motivation_score', 5, 2)->nullable();
            }

            if (! Schema::hasColumn('scholarship_applications', 'final_score')) {
                $table->decimal('final_score', 5, 2)->nullable();
            }

            if (! Schema::hasColumn('scholarship_applications', 'reviewer_notes')) {
                $table->text('reviewer_notes')->nullable();
            }

            if (! Schema::hasColumn('scholarship_applications', 'reviewed_by')) {
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            }

            if (! Schema::hasColumn('scholarship_applications', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable();
            }

            if (! Schema::hasColumn('scholarship_applications', 'rank')) {
                $table->unsignedInteger('rank')->nullable();
            }
        });

        $driver = DB::getDriverName();
        $statuses = "'pending', 'verified_by_dosen', 'rejected_by_dosen', 'assessed_by_reviewer', 'approved_by_admin', 'rejected_by_admin', 'loa_submitted', 'awardee_confirmed'";

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE scholarship_applications DROP CONSTRAINT IF EXISTS scholarship_applications_status_check');
            DB::statement("ALTER TABLE scholarship_applications ADD CONSTRAINT scholarship_applications_status_check CHECK (status IN ({$statuses}))");
        } elseif (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE scholarship_applications MODIFY COLUMN status ENUM({$statuses}) NOT NULL DEFAULT 'pending'");
        } else {
            Schema::table('scholarship_applications', function (Blueprint $table) {
                $table->string('status', 40)->default('pending')->change();
            });
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();
        $oldStatuses = "'pending', 'verified_by_dosen', 'rejected_by_dosen', 'approved_by_admin', 'rejected_by_admin', 'loa_submitted', 'awardee_confirmed'";

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE scholarship_applications DROP CONSTRAINT IF EXISTS scholarship_applications_status_check');
            DB::statement("ALTER TABLE scholarship_applications ADD CONSTRAINT scholarship_applications_status_check CHECK (status IN ({$oldStatuses}))");
        } elseif (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE scholarship_applications MODIFY COLUMN status ENUM({$oldStatuses}) NOT NULL DEFAULT 'pending'");
        }

        Schema::table('scholarship_applications', function (Blueprint $table) {
            if (Schema::hasColumn('scholarship_applications', 'reviewed_by')) {
                $table->dropConstrainedForeignId('reviewed_by');
            }

            $columns = array_filter([
                'achievement_file',
                'academic_score',
                'achievement_score',
                'motivation_score',
                'final_score',
                'reviewer_notes',
                'reviewed_at',
                'rank',
            ], fn (string $col) => Schema::hasColumn('scholarship_applications', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        if (
            Schema::hasColumn('scholarship_applications', 'motivation_letter_file')
            && ! Schema::hasColumn('scholarship_applications', 'motivation_file')
        ) {
            Schema::table('scholarship_applications', function (Blueprint $table) {
                $table->renameColumn('motivation_letter_file', 'motivation_file');
            });
        }
    }
};
