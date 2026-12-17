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
        foreach (['transaction_participants', 'document_participants'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->string('identity_front_disk', 50)->nullable();
                $table->string('identity_front_path', 1024)->nullable();
                $table->string('identity_back_disk', 50)->nullable();
                $table->string('identity_back_path', 1024)->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['document_participants', 'transaction_participants'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropColumn([
                    'identity_front_disk',
                    'identity_front_path',
                    'identity_back_disk',
                    'identity_back_path',
                ]);
            });
        }
    }
};
