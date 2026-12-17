<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('expense_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('period_start')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('expense_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_report_id')->constrained()->cascadeOnDelete();
            $table->string('category', 50);
            $table->decimal('amount', 18, 2);
            $table->char('currency', 3)->default('AFN');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['expense_report_id', 'category']);
        });

        Schema::create('income_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('income_date')->index();
            $table->decimal('amount', 18, 2);
            $table->char('currency', 3)->default('AFN');
            $table->string('purpose', 100);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['transaction_id', 'income_date']);
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('key', 150)->unique();
            $table->json('value')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('income_entries');
        Schema::dropIfExists('expense_items');
        Schema::dropIfExists('expense_reports');
    }
};
