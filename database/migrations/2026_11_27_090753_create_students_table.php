<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->string('school_id');
            $table->string('full_name');
            $table->string('course_year_section');
            $table->string('email')->nullable();
            $table->boolean('is_retained')->default(false);
            $table->timestamps();

            $table->unique(['academic_year_id', 'school_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};