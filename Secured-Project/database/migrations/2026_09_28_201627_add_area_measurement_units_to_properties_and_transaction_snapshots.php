<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (['properties', 'transaction_property_snapshots'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->string('area_unit', 20)->default('sqm');
                $table->decimal('area_sqm', 18, 4)->default(0);
            });

            DB::table($tableName)->update(['area_sqm' => DB::raw('area')]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['transaction_property_snapshots', 'properties'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropColumn(['area_unit', 'area_sqm']);
            });
        }
    }
};
