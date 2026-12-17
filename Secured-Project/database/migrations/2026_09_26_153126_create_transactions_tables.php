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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('transaction_number', 50)->unique();
            $table->string('deal_type', 30)->index();
            $table->string('deed_type', 30)->nullable();
            $table->date('transaction_date')->index();
            $table->decimal('price_amount', 18, 2);
            $table->char('currency', 3)->default('AFN');
            $table->string('price_words', 255)->nullable();
            $table->decimal('mortgage_amount', 18, 2)->nullable();
            $table->decimal('commission_amount', 18, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('transaction_property_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('title', 255);
            $table->string('property_category', 50);
            $table->decimal('area', 12, 2);
            $table->unsignedSmallInteger('floors')->nullable();
            $table->unsignedSmallInteger('rooms')->nullable();
            $table->unsignedSmallInteger('floor_number')->nullable();
            $table->unsignedSmallInteger('bathrooms')->nullable();
            $table->unsignedSmallInteger('toilets')->nullable();
            $table->string('province_name', 100);
            $table->string('district_name', 100);
            $table->string('station', 255)->nullable();
            $table->text('address');
            $table->text('details')->nullable();
            $table->timestamps();
        });

        Schema::create('transaction_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $table->string('role', 30);
            $table->string('name', 255);
            $table->string('phone', 50)->nullable();
            $table->timestamps();

            $table->index(['transaction_id', 'role']);
        });

        Schema::create('transaction_contract_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('duration', 100)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('rent_amount', 18, 2)->nullable();
            $table->decimal('deposit_amount', 18, 2)->nullable();
            $table->char('currency', 3)->default('AFN');
            $table->timestamps();
        });

        Schema::create('transaction_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->restrictOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('paid_on')->index();
            $table->decimal('amount', 18, 2);
            $table->char('currency', 3)->default('AFN');
            $table->string('payment_method', 30)->nullable();
            $table->string('reference', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['transaction_id', 'paid_on']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_payments');
        Schema::dropIfExists('transaction_contract_details');
        Schema::dropIfExists('transaction_participants');
        Schema::dropIfExists('transaction_property_snapshots');
        Schema::dropIfExists('transactions');
    }
};
