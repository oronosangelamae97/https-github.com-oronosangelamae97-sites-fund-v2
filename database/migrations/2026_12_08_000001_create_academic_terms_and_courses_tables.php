<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'last_name')) {
                $table->string('last_name')->nullable()->after('school_id');
            }
            if (!Schema::hasColumn('students', 'first_name')) {
                $table->string('first_name')->nullable()->after('last_name');
            }
            if (!Schema::hasColumn('students', 'middle_name')) {
                $table->string('middle_name')->nullable()->after('first_name');
            }
            if (!Schema::hasColumn('students', 'extension')) {
                $table->string('extension')->nullable()->after('middle_name');
            }
            if (!Schema::hasColumn('students', 'course')) {
                $table->string('course')->nullable()->after('extension');
            }
            if (!Schema::hasColumn('students', 'year_level')) {
                $table->string('year_level')->nullable()->after('course');
            }
            if (!Schema::hasColumn('students', 'section')) {
                $table->string('section')->nullable()->after('year_level');
            }
            if (!Schema::hasColumn('students', 'email')) {
                $table->string('email')->nullable()->after('section');
            }
            if (!Schema::hasColumn('students', 'password')) {
                $table->string('password')->nullable()->after('email');
            }
            if (!Schema::hasColumn('students', 'academic_year_id')) {
                $table->unsignedBigInteger('academic_year_id')->nullable()->after('password');
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['last_name','first_name','middle_name','extension','course','year_level','section']);
        });
    }
};