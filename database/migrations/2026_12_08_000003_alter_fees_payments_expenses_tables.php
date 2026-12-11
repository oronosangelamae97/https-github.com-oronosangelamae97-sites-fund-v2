<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fees', function (Blueprint $table) {
            if (!Schema::hasColumn('fees', 'fee_type')) {
                $table->string('fee_type', 20)->default('constant')->after('amount');
            }
            if (!Schema::hasColumn('fees', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('fee_type');
            }
        });

        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'status')) {
                $table->string('status', 20)->default('active')->after('amount_paid');
            }
            if (!Schema::hasColumn('payments', 'void_reason')) {
                $table->text('void_reason')->nullable()->after('status');
            }
            if (!Schema::hasColumn('payments', 'processed_by')) {
                $table->foreignId('processed_by')->nullable()->after('void_reason')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('payments', 'voided_by')) {
                $table->foreignId('voided_by')->nullable()->after('processed_by')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('payments', 'voided_at')) {
                $table->timestamp('voided_at')->nullable()->after('voided_by');
            }
        });

        Schema::table('expenses', function (Blueprint $table) {
            if (!Schema::hasColumn('expenses', 'fee_id')) {
                $table->foreignId('fee_id')->nullable()->after('academic_year_id')->constrained('fees')->nullOnDelete();
            }
            if (!Schema::hasColumn('expenses', 'particulars')) {
                $table->json('particulars')->nullable()->after('category');
            }
            if (!Schema::hasColumn('expenses', 'status')) {
                $table->string('status', 20)->default('active')->after('remarks');
            }
            if (!Schema::hasColumn('expenses', 'recorded_by')) {
                $table->foreignId('recorded_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        // Safe rollback
    }
};