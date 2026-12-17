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
        Schema::create('transaction_property_snapshot_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('snapshot_id')->constrained('transaction_property_snapshots')->cascadeOnDelete();
            $table->string('feature_name', 100);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['snapshot_id', 'feature_name'], 'tx_snapshot_feature_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_property_snapshot_features');
    }
};
