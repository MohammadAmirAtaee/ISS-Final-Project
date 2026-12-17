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
        $this->changeColumns(function (Blueprint $table): void {
            $table->decimal('area', 12, 2)->nullable()->change();
            $table->decimal('area_sqm', 18, 4)->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['properties', 'transaction_property_snapshots'] as $tableName) {
            if (DB::table($tableName)->whereNull('area')->exists() || DB::table($tableName)->whereNull('area_sqm')->exists()) {
                throw new RuntimeException("Cannot make {$tableName}.area required while records have no area.");
            }

        }

        $this->changeColumns(function (Blueprint $table): void {
            $table->decimal('area', 12, 2)->nullable(false)->change();
            $table->decimal('area_sqm', 18, 4)->nullable(false)->default(0)->change();
        });
    }

    private function changeColumns(Closure $change): void
    {
        $connection = DB::connection();
        $views = [];

        if ($connection->getDriverName() === 'sqlite') {
            $views = $connection->select("SELECT name, sql FROM sqlite_master WHERE type = 'view' AND (sql LIKE '%properties%' OR sql LIKE '%transaction_property_snapshots%')");

            foreach ($views as $view) {
                $connection->statement('DROP VIEW '.$connection->getQueryGrammar()->wrapTable($view->name));
            }
        }

        foreach (['properties', 'transaction_property_snapshots'] as $tableName) {
            Schema::table($tableName, $change);
        }

        foreach ($views as $view) {
            $connection->statement($view->sql);
        }
    }
};
