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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('document_serial_number', 80)->unique();
            $table->string('document_type', 50);
            $table->date('transaction_date');
            $table->decimal('document_price', 18, 2)->nullable();
            $table->char('currency', 3)->default('AFN');
            $table->string('office_name', 255)->nullable();
            $table->string('office_phone', 50)->nullable();
            $table->string('register_book_number', 80)->nullable();
            $table->string('register_page_number', 80)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('document_property_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('property_document_type', 30);
            $table->string('property_document_number', 100)->nullable();
            $table->date('property_document_date')->nullable();
            $table->decimal('area', 12, 2);
            $table->string('province_name', 100);
            $table->string('district_name', 100);
            $table->string('area_details', 255)->nullable();
            $table->string('property_type', 50);
            $table->unsignedSmallInteger('room_count')->nullable();
            $table->unsignedSmallInteger('kitchen_count')->nullable();
            $table->unsignedSmallInteger('bathroom_count')->nullable();
            $table->string('boundary_east', 500)->nullable();
            $table->string('boundary_west', 500)->nullable();
            $table->string('boundary_south', 500)->nullable();
            $table->string('boundary_north', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('document_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->string('role', 30);
            $table->string('name', 255);
            $table->string('father_name', 255)->nullable();
            $table->text('id_details')->nullable();
            $table->string('main_address_province', 100)->nullable();
            $table->string('main_address_district', 100)->nullable();
            $table->string('main_address_street', 255)->nullable();
            $table->string('current_address_province', 100)->nullable();
            $table->string('current_address_district', 100)->nullable();
            $table->string('current_address_street', 255)->nullable();
            $table->string('photo_disk', 50)->nullable();
            $table->string('photo_path', 1024)->nullable();
            $table->timestamps();

            $table->index(['document_id', 'role']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_participants');
        Schema::dropIfExists('document_property_details');
        Schema::dropIfExists('documents');
    }
};
