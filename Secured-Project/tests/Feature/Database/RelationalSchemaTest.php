<?php

use App\Livewire\Admin\Documents\RegisterDocument;
use App\Models\User;
use Database\Seeders\AfghanistanLocationSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]));
});

it('creates the operational and research tables', function () {
    $tables = [
        'provinces',
        'districts',
        'features',
        'properties',
        'property_images',
        'feature_property',
        'transactions',
        'transaction_property_snapshots',
        'transaction_participants',
        'transaction_contract_details',
        'transaction_payments',
        'documents',
        'document_property_details',
        'document_participants',
        'expense_reports',
        'expense_items',
        'income_entries',
        'site_settings',
        'property_search_events',
        'property_search_impressions',
        'property_status_history',
    ];

    foreach ($tables as $table) {
        expect(Schema::hasTable($table))->toBeTrue();
    }

    expect(Schema::hasColumns('districts', ['province_id', 'name', 'type']))->toBeTrue()
        ->and(Schema::hasColumns('properties', ['district_id', 'status', 'price', 'published_at']))->toBeTrue()
        ->and(Schema::hasColumns('property_search_events', ['event_uuid', 'searched_at', 'price_min', 'price_max']))->toBeTrue()
        ->and(Schema::hasColumns('document_contract_details', ['half_amount', 'commission_amount']))->toBeTrue();
});

it('suggests document half price and commission while keeping manual values editable', function () {
    DB::table('transactions')->insert([
        'transaction_number' => 'DOC-RENT-TEST',
        'deal_type' => 'کرایی',
        'transaction_date' => '2026-09-26',
        'price_amount' => 100000,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    Livewire::test(RegisterDocument::class)
        ->set('transaction_number', 'DOC-RENT-TEST')
        ->set('price_in_numbers', '100000')
        ->assertSet('price_half', '50000.00')
        ->assertSet('commission_fee', '50000.00')
        ->assertSet('suggested_price_half', '50000.00')
        ->set('commission_fee', '42000')
        ->set('price_in_numbers', '120000')
        ->assertSet('price_half', '60000.00')
        ->assertSet('commission_fee', '42000')
        ->assertSet('suggested_commission_fee', '60000.00')
        ->set('price_in_numbers', '')
        ->assertSet('price_half', '')
        ->assertSet('commission_fee', '42000')
        ->assertSet('suggested_commission_fee', '');
});

it('syncs the document location list and keeps Kabul nahias exclusive and idempotent', function () {
    $seeder = app(AfghanistanLocationSeeder::class);

    $seeder->run();
    $seeder->run();

    $kabulId = DB::table('provinces')->where('name', 'کابل')->value('id');

    $nonKabulProvinceIds = DB::table('provinces')->where('name', '!=', 'کابل')->pluck('id');

    expect(DB::table('provinces')->count())->toBe(34)
        ->and(DB::table('provinces')->where('name', 'قندوز')->exists())->toBeTrue()
        ->and(DB::table('provinces')->where('name', 'کندز')->exists())->toBeFalse()
        ->and(DB::table('districts')->where('province_id', $kabulId)->where('type', 'district')->count())->toBe(14)
        ->and(DB::table('districts')->where('province_id', $kabulId)->where('type', 'nahia')->count())->toBe(22)
        ->and(DB::table('districts')->whereIn('province_id', $nonKabulProvinceIds)->where('type', 'nahia')->count())->toBe(0)
        ->and(DB::table('districts')->where('type', 'district')->count())->toBeGreaterThan(300);
});

it('enforces property references and preserves analytics when a property is deleted', function () {
    $provinceId = DB::table('provinces')->insertGetId([
        'name' => 'Kabul',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $districtId = DB::table('districts')->insertGetId([
        'province_id' => $provinceId,
        'name' => 'District 4',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $featureId = DB::table('features')->insertGetId([
        'name' => 'Parking',
        'slug' => 'parking',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $propertyId = DB::table('properties')->insertGetId([
        'district_id' => $districtId,
        'created_via' => 'public_form',
        'status' => 'pending',
        'deal_type' => 'sale',
        'title' => 'Test property',
        'property_category' => 'house',
        'area' => 120,
        'price' => 2500000,
        'currency' => 'AFN',
        'address' => 'District 4, Kabul',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('feature_property')->insert([
        'property_id' => $propertyId,
        'feature_id' => $featureId,
    ]);

    expect(DB::table('feature_property')
        ->where('property_id', $propertyId)
        ->where('feature_id', $featureId)
        ->exists())->toBeTrue();

    expect(fn () => DB::table('feature_property')->insert([
        'property_id' => $propertyId,
        'feature_id' => $featureId,
    ]))->toThrow(QueryException::class);

    $searchEventId = DB::table('property_search_events')->insertGetId([
        'event_uuid' => (string) Str::uuid(),
        'visitor_key' => hash('sha256', 'anonymous-test-visitor'),
        'searched_at' => now(),
        'province_id' => $provinceId,
        'district_id' => $districtId,
        'province_name_snapshot' => 'Kabul',
        'district_name_snapshot' => 'District 4',
        'property_category' => 'house',
        'deal_type' => 'sale',
        'price_min' => 1000000,
        'price_max' => 3000000,
        'result_count' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('property_search_impressions')->insert([
        'search_event_id' => $searchEventId,
        'property_id' => $propertyId,
        'property_reference_snapshot' => 'Test property',
        'position' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('property_status_history')->insert([
        'property_id' => $propertyId,
        'property_reference_snapshot' => 'Test property',
        'old_status' => null,
        'new_status' => 'pending',
        'changed_at' => now(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect(DB::table('report_daily_property_registrations')
        ->where('province_id', $provinceId)
        ->where('property_category', 'house')
        ->value('pending_count'))->toBe(1)
        ->and(DB::table('report_daily_property_searches')
            ->where('province_name_snapshot', 'Kabul')
            ->value('search_count'))->toBe(1)
        ->and(DB::table('report_ml_property_searches')
            ->where('event_uuid', DB::table('property_search_events')->where('id', $searchEventId)->value('event_uuid'))
            ->exists())->toBeTrue()
        ->and(DB::table('report_ml_search_impressions')
            ->where('property_id', $propertyId)
            ->where('position', 1)
            ->exists())->toBeTrue();

    DB::table('properties')->where('id', $propertyId)->delete();

    expect(DB::table('property_search_impressions')->where('search_event_id', $searchEventId)->value('property_id'))
        ->toBeNull()
        ->and(DB::table('property_status_history')->where('property_reference_snapshot', 'Test property')->value('property_id'))
        ->toBeNull()
        ->and(DB::table('property_search_events')->where('id', $searchEventId)->value('result_count'))
        ->toBe(1)
        ->and(DB::table('property_images')->where('property_id', $propertyId)->exists())
        ->toBeFalse();
});

it('relates transaction snapshots, contract terms, participants, documents and financial records', function () {
    $provinceId = DB::table('provinces')->insertGetId([
        'name' => 'Herat',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $districtId = DB::table('districts')->insertGetId([
        'province_id' => $provinceId,
        'name' => 'District 1',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $propertyId = DB::table('properties')->insertGetId([
        'district_id' => $districtId,
        'created_via' => 'admin',
        'status' => 'published',
        'deal_type' => 'rent',
        'title' => 'Rental property',
        'property_category' => 'apartment',
        'area' => 90,
        'price' => 30000,
        'currency' => 'AFN',
        'address' => 'Herat',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $transactionId = DB::table('transactions')->insertGetId([
        'property_id' => $propertyId,
        'transaction_number' => 'UROOJ-TEST-1',
        'deal_type' => 'rent',
        'transaction_date' => '2026-09-26',
        'price_amount' => 30000,
        'currency' => 'AFN',
        'commission_amount' => 3000,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('transaction_property_snapshots')->insert([
        'transaction_id' => $transactionId,
        'title' => 'Rental property',
        'property_category' => 'apartment',
        'area' => 90,
        'province_name' => 'Herat',
        'district_name' => 'District 1',
        'address' => 'Herat',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('transaction_participants')->insert([
        'transaction_id' => $transactionId,
        'role' => 'tenant',
        'name' => 'Test tenant',
        'phone' => '0700000000',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('transaction_contract_details')->insert([
        'transaction_id' => $transactionId,
        'start_date' => '2026-10-01',
        'end_date' => '2027-09-30',
        'rent_amount' => 30000,
        'currency' => 'AFN',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('transaction_payments')->insert([
        'transaction_id' => $transactionId,
        'paid_on' => '2026-09-26',
        'amount' => 15000,
        'currency' => 'AFN',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $documentId = DB::table('documents')->insertGetId([
        'transaction_id' => $transactionId,
        'document_serial_number' => 'DOC-TEST-1',
        'document_type' => 'rent_contract',
        'transaction_date' => '2026-09-26',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('document_property_details')->insert([
        'document_id' => $documentId,
        'property_document_type' => 'official',
        'area' => 90,
        'province_name' => 'Herat',
        'district_name' => 'District 1',
        'property_type' => 'apartment',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('document_participants')->insert([
        'document_id' => $documentId,
        'role' => 'witness_1',
        'name' => 'Test witness',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $expenseReportId = DB::table('expense_reports')->insertGetId([
        'period_start' => '2026-09-01',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('expense_items')->insert([
        'expense_report_id' => $expenseReportId,
        'category' => 'electricity',
        'amount' => 1200,
        'currency' => 'AFN',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('income_entries')->insert([
        'transaction_id' => $transactionId,
        'income_date' => '2026-09-26',
        'amount' => 3000,
        'currency' => 'AFN',
        'purpose' => 'commission',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect(DB::table('transaction_payments')->where('transaction_id', $transactionId)->sum('amount'))
        ->toBe(15000)
        ->and(DB::table('documents')->where('transaction_id', $transactionId)->value('id'))
        ->toBe($documentId)
        ->and(DB::table('expense_items')->where('expense_report_id', $expenseReportId)->value('amount'))
        ->toBe(1200)
        ->and(DB::table('income_entries')->where('transaction_id', $transactionId)->value('amount'))
        ->toBe(3000)
        ->and(DB::table('report_ml_transactions')->where('transaction_number', 'UROOJ-TEST-1')->value('amount_paid'))
        ->toBe(15000)
        ->and(DB::table('report_ml_transactions')->where('transaction_number', 'UROOJ-TEST-1')->value('linked_income'))
        ->toBe(3000);
});
