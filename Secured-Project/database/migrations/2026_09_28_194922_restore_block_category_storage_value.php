<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->replaceCategory('واحد', 'بلاک');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->replaceCategory('بلاک', 'واحد');
    }

    private function replaceCategory(string $from, string $to): void
    {
        foreach ([
            ['properties', 'property_category'],
            ['transaction_property_snapshots', 'property_category'],
            ['document_property_details', 'property_type'],
            ['property_search_events', 'property_category'],
        ] as [$table, $column]) {
            DB::table($table)->where($column, $from)->update([$column => $to]);
        }
    }
};
