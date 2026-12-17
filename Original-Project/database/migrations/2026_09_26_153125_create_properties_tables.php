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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('district_id')->constrained()->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('created_via', 20)->default('admin')->index();
            $table->string('status', 20)->default('pending')->index();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->string('deal_type', 30)->index();
            $table->string('deed_type', 30)->nullable();
            $table->string('title', 255);
            $table->string('property_category', 50)->index();
            $table->decimal('area', 12, 2);
            $table->unsignedSmallInteger('floors')->nullable();
            $table->unsignedSmallInteger('rooms')->nullable();
            $table->unsignedSmallInteger('floor_number')->nullable();
            $table->unsignedSmallInteger('bathrooms')->nullable();
            $table->unsignedSmallInteger('toilets')->nullable();
            $table->decimal('price', 18, 2);
            $table->char('currency', 3)->default('AFN');
            $table->string('price_words', 255)->nullable();
            $table->boolean('price_negotiable')->default(false);
            $table->decimal('mortgage_rent', 18, 2)->nullable();
            $table->string('station', 255)->nullable();
            $table->text('address');
            $table->text('details')->nullable();
            $table->string('owner_name', 255)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('whatsapp', 50)->nullable();
            $table->boolean('contact_is_public')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'deal_type', 'property_category'], 'properties_filter_idx');
            $table->index(['district_id', 'status'], 'properties_district_status_idx');
        });

        Schema::create('property_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('disk', 50)->default('public');
            $table->string('path', 1024);
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size_bytes')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->unique(['property_id', 'sort_order']);
            $table->index(['property_id', 'is_primary']);
        });

        Schema::create('feature_property', function (Blueprint $table) {
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->foreignId('feature_id')->constrained()->cascadeOnDelete();
            $table->primary(['property_id', 'feature_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feature_property');
        Schema::dropIfExists('property_images');
        Schema::dropIfExists('properties');
    }
};
