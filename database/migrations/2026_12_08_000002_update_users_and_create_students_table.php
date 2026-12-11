<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 20)->default('student')->after('email');
            });
        }

        if (Schema::hasTable('students')) {
            Schema::table('students', function (Blueprint $table) {
                if (!Schema::hasColumn('students', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
                }
                if (!Schema::hasColumn('students', 'last_name')) {
                    $table->string('last_name', 100)->nullable()->after('school_id');
                }
                if (!Schema::hasColumn('students', 'first_name')) {
                    $table->string('first_name', 100)->nullable()->after('last_name');
                }
                if (!Schema::hasColumn('students', 'middle_name')) {
                    $table->string('middle_name', 100)->nullable()->after('first_name');
                }
                if (!Schema::hasColumn('students', 'extension')) {
                    $table->string('extension', 20)->nullable()->after('middle_name');
                }
                if (!Schema::hasColumn('students', 'course_id')) {
                    $table->foreignId('course_id')->nullable()->after('extension')->constrained('courses')->nullOnDelete();
                }
                if (!Schema::hasColumn('students', 'year_level')) {
                    $table->unsignedTinyInteger('year_level')->default(1)->after('course_id');
                }
                if (!Schema::hasColumn('students', 'section')) {
                    $table->string('section', 30)->nullable()->after('year_level');
                }
                if (!Schema::hasColumn('students', 'status')) {
                    $table->string('status', 20)->default('active')->after('email');
                }
            });
        }
    }

    public function down(): void
    {
        // Safe rollback
    }
};