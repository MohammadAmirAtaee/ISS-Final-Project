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
        Schema::create('property_search_events', function (Blueprint $table) {
            $table->id();
            $table->uuid('event_uuid')->unique();
            $table->string('visitor_key', 64)->nullable()->index();
            $table->string('session_key', 64)->nullable()->index();
            $table->timestamp('searched_at')->index();
            $table->string('query_text', 255)->nullable();
            $table->foreignId('province_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('district_id')->nullable()->constrained()->nullOnDelete();
            $table->string('province_name_snapshot', 100)->nullable();
            $table->string('district_name_snapshot', 100)->nullable();
            $table->string('property_category', 50)->nullable();
            $table->string('deal_type', 30)->nullable();
            $table->unsignedSmallInteger('rooms_min')->nullable();
            $table->unsignedSmallInteger('rooms_max')->nullable();
            $table->decimal('price_min', 18, 2)->nullable();
            $table->decimal('price_max', 18, 2)->nullable();
            $table->decimal('area_min', 12, 2)->nullable();
            $table->decimal('area_max', 12, 2)->nullable();
            $table->char('currency', 3)->default('AFN');
            $table->string('sort_key', 30)->nullable();
            $table->unsignedInteger('result_count')->default(0);
            $table->json('additional_filters')->nullable();
            $table->timestamps();

            $table->index(['searched_at', 'province_id', 'property_category'], 'search_date_province_category_idx');
            $table->index(['searched_at', 'deal_type'], 'search_date_deal_type_idx');
        });

        Schema::create('property_search_impressions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('search_event_id')->constrained('property_search_events')->cascadeOnDelete();
            $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
            $table->string('property_reference_snapshot', 100)->nullable();
            $table->unsignedInteger('position');
            $table->timestamp('clicked_at')->nullable();
            $table->timestamps();

            $table->unique(['search_event_id', 'position']);
            $table->index(['property_id', 'clicked_at']);
        });

        Schema::create('property_status_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('property_reference_snapshot', 100)->nullable();
            $table->string('old_status', 20)->nullable();
            $table->string('new_status', 20);
            $table->timestamp('changed_at')->index();
            $table->text('reason')->nullable();
            $table->timestamps();

            $table->index(['property_id', 'changed_at']);
        });

        DB::statement(<<<'SQL'
            CREATE VIEW report_daily_property_registrations AS
            SELECT
                DATE(properties.created_at) AS registered_date_utc,
                districts.province_id AS province_id,
                properties.property_category AS property_category,
                properties.deal_type AS deal_type,
                properties.created_via AS created_via,
                COUNT(*) AS registration_count,
                SUM(CASE WHEN properties.status = 'published' THEN 1 ELSE 0 END) AS published_count,
                SUM(CASE WHEN properties.status = 'pending' THEN 1 ELSE 0 END) AS pending_count
            FROM properties
            INNER JOIN districts ON districts.id = properties.district_id
            WHERE properties.deleted_at IS NULL
            GROUP BY
                DATE(properties.created_at),
                districts.province_id,
                properties.property_category,
                properties.deal_type,
                properties.created_via
        SQL);

        DB::statement(<<<'SQL'
            CREATE VIEW report_daily_property_searches AS
            SELECT
                DATE(searched_at) AS searched_date_utc,
                province_id,
                province_name_snapshot,
                property_category,
                deal_type,
                price_min,
                price_max,
                currency,
                COUNT(*) AS search_count,
                AVG(result_count) AS average_result_count
            FROM property_search_events
            GROUP BY
                DATE(searched_at),
                province_id,
                province_name_snapshot,
                property_category,
                deal_type,
                price_min,
                price_max,
                currency
        SQL);

        DB::statement(<<<'SQL'
            CREATE VIEW report_ml_property_searches AS
            SELECT
                event_uuid,
                searched_at,
                visitor_key,
                session_key,
                query_text,
                province_id,
                district_id,
                province_name_snapshot,
                district_name_snapshot,
                property_category,
                deal_type,
                rooms_min,
                rooms_max,
                price_min,
                price_max,
                area_min,
                area_max,
                currency,
                sort_key,
                result_count,
                additional_filters
            FROM property_search_events
        SQL);

        DB::statement(<<<'SQL'
            CREATE VIEW report_ml_search_impressions AS
            SELECT
                property_search_events.event_uuid,
                property_search_events.searched_at,
                property_search_events.province_name_snapshot,
                property_search_events.property_category,
                property_search_events.deal_type,
                property_search_events.price_min,
                property_search_events.price_max,
                property_search_impressions.property_id,
                property_search_impressions.property_reference_snapshot,
                property_search_impressions.position,
                property_search_impressions.clicked_at
            FROM property_search_impressions
            INNER JOIN property_search_events
                ON property_search_events.id = property_search_impressions.search_event_id
        SQL);

        DB::statement(<<<'SQL'
            CREATE VIEW report_ml_transactions AS
            SELECT
                transactions.transaction_number,
                transactions.transaction_date,
                transactions.deal_type,
                transactions.price_amount,
                transactions.currency,
                transactions.commission_amount,
                transaction_property_snapshots.property_category,
                transaction_property_snapshots.area,
                transaction_property_snapshots.province_name,
                transaction_property_snapshots.district_name,
                COALESCE(payment_totals.amount_paid, 0) AS amount_paid,
                COALESCE(income_totals.linked_income, 0) AS linked_income
            FROM transactions
            LEFT JOIN transaction_property_snapshots
                ON transaction_property_snapshots.transaction_id = transactions.id
            LEFT JOIN (
                SELECT transaction_id, SUM(amount) AS amount_paid
                FROM transaction_payments
                GROUP BY transaction_id
            ) AS payment_totals ON payment_totals.transaction_id = transactions.id
            LEFT JOIN (
                SELECT transaction_id, SUM(amount) AS linked_income
                FROM income_entries
                WHERE transaction_id IS NOT NULL
                GROUP BY transaction_id
            ) AS income_totals ON income_totals.transaction_id = transactions.id
            WHERE transactions.deleted_at IS NULL
        SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS report_ml_transactions');
        DB::statement('DROP VIEW IF EXISTS report_ml_search_impressions');
        DB::statement('DROP VIEW IF EXISTS report_ml_property_searches');
        DB::statement('DROP VIEW IF EXISTS report_daily_property_searches');
        DB::statement('DROP VIEW IF EXISTS report_daily_property_registrations');

        Schema::dropIfExists('property_status_history');
        Schema::dropIfExists('property_search_impressions');
        Schema::dropIfExists('property_search_events');
    }
};
