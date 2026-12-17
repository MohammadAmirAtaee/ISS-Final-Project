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
        Schema::table('document_contract_details', function (Blueprint $table) {
            $table->decimal('half_amount', 18, 2)->nullable()->after('contract_amount');
            $table->decimal('commission_amount', 18, 2)->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_contract_details', function (Blueprint $table) {
            $table->decimal('commission_amount', 18, 2)->default(0)->nullable(false)->change();
            $table->dropColumn('half_amount');
        });
    }
};
