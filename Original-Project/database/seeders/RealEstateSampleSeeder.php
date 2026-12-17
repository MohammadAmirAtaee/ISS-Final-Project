<?php

namespace Database\Seeders;

use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use stdClass;

class RealEstateSampleSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            return;
        }

        $this->seedProperties();
        $this->seedTransactionsAndDocuments();
        $this->seedFinances();
        $this->seedBrandSettings();
    }

    private function seedProperties(): void
    {
        $locations = [
            ['province' => 'کابل', 'district' => 'ناحیه ۴', 'category' => 'خانه', 'deal' => 'فروشی', 'area' => 220, 'rooms' => 3, 'price' => 6800000, 'photo' => 'sample-house.jpg'],
            ['province' => 'کابل', 'district' => 'ناحیه ۱۰', 'category' => 'آپارتمان', 'deal' => 'کرایی', 'area' => 115, 'rooms' => 2, 'price' => 32000, 'photo' => 'sample-apartment.jpg'],
            ['province' => 'هرات', 'district' => 'هرات', 'category' => 'خانه', 'deal' => 'بیع وفا', 'area' => 310, 'rooms' => 4, 'price' => 1900000, 'photo' => 'sample-interior.jpg'],
            ['province' => 'کابل', 'district' => 'ناحیه ۱۳', 'category' => 'زمین', 'deal' => 'فروشی', 'area' => 500, 'rooms' => null, 'price' => 3200000, 'photo' => 'sample-house.jpg'],
            ['province' => 'کابل', 'district' => 'ناحیه ۲', 'category' => 'دکان', 'deal' => 'کرایی', 'area' => 45, 'rooms' => null, 'price' => 40000, 'photo' => 'sample-building.jpg'],
            ['province' => 'بلخ', 'district' => 'مزار شریف', 'category' => 'بلاک', 'deal' => 'فروشی', 'area' => 180, 'rooms' => 4, 'price' => 5100000, 'photo' => 'sample-building.jpg'],
            ['province' => 'کابل', 'district' => 'ناحیه ۶', 'category' => 'آپارتمان', 'deal' => 'بیع وفا', 'area' => 145, 'rooms' => 3, 'price' => 2200000, 'photo' => 'sample-interior.jpg'],
            ['province' => 'ننگرهار', 'district' => 'جلال‌آباد', 'category' => 'خانه', 'deal' => 'فروشی', 'area' => 260, 'rooms' => 4, 'price' => 4100000, 'photo' => 'sample-house.jpg'],
        ];
        $featureNames = DB::table('features')->where('is_active', true)->orderBy('sort_order')->pluck('name')->all();
        $now = now();

        foreach ($locations as $index => $location) {
            $provinceId = DB::table('provinces')->where('name', $location['province'])->value('id');
            $district = DB::table('districts')->where('province_id', $provinceId)->where('name', $location['district'])->first();
            $district ??= DB::table('districts')->where('province_id', $provinceId)->orderBy('id')->first();

            if (! $provinceId || ! $district) {
                continue;
            }

            $title = '[نمونه] '.$location['category'].' نمونه در '.$location['district'];
            $propertyValues = [
                'district_id' => $district->id,
                'created_by' => null,
                'reviewed_by' => null,
                'created_via' => 'seed',
                'status' => 'published',
                'submitted_at' => $now->copy()->subDays($index + 1),
                'reviewed_at' => $now->copy()->subDays($index + 1),
                'published_at' => $now->copy()->subDays($index + 1),
                'deal_type' => $location['deal'],
                'deed_type' => $location['deal'] === 'فروشی' ? 'شرعی' : 'عرفی',
                'title' => $title,
                'property_category' => $location['category'],
                'area' => $location['area'],
                'area_sqm' => $location['area'],
                'floors' => $location['rooms'] ? 2 : null,
                'rooms' => $location['rooms'],
                'floor_number' => $location['rooms'] ? 1 : null,
                'bathrooms' => $location['rooms'] ? 2 : null,
                'toilets' => $location['rooms'] ? 2 : null,
                'price' => $location['price'],
                'currency' => 'AFN',
                'price_words' => null,
                'price_negotiable' => $index % 2 === 0,
                'mortgage_rent' => null,
                'station' => 'نزدیک سرک عمومی',
                'address' => $location['province'].'، '.$location['district'].'، سرک سوم',
                'details' => 'این ملک نمونه برای آزمایش جست‌وجو و فورم‌ها ثبت شده است.',
                'owner_name' => 'مالک نمونه '.($index + 1),
                'phone' => '07000000'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'whatsapp' => null,
                'contact_is_public' => false,
                'updated_at' => $now,
            ];
            $propertyId = DB::table('properties')->where('created_via', 'seed')->where('title', $title)->value('id');

            if ($propertyId) {
                DB::table('properties')->where('id', $propertyId)->update($propertyValues);
            } else {
                $propertyId = DB::table('properties')->insertGetId($propertyValues + ['created_at' => $now]);
            }

            DB::table('feature_property')->where('property_id', $propertyId)->delete();
            $chosenFeatures = array_slice($featureNames, 0, 2 + ($index % 3));

            if ($chosenFeatures !== []) {
                $featureIds = DB::table('features')->whereIn('name', $chosenFeatures)->pluck('id');
                DB::table('feature_property')->insert($featureIds->map(fn (int $featureId): array => [
                    'property_id' => $propertyId,
                    'feature_id' => $featureId,
                ])->all());
            }

            $imagePath = 'properties/'.$location['photo'];
            if (Storage::disk('public')->exists($imagePath)) {
                DB::table('property_images')->updateOrInsert(
                    ['property_id' => $propertyId, 'sort_order' => 0],
                    ['disk' => 'public', 'path' => $imagePath, 'mime_type' => 'image/jpeg', 'size_bytes' => Storage::disk('public')->size($imagePath), 'is_primary' => true, 'created_at' => $now, 'updated_at' => $now],
                );
            }

            DB::table('property_status_history')->updateOrInsert(
                ['property_id' => $propertyId, 'new_status' => 'published', 'reason' => 'نمونهٔ seed'],
                ['changed_by' => null, 'property_reference_snapshot' => (string) $propertyId, 'old_status' => 'pending', 'changed_at' => $now, 'created_at' => $now, 'updated_at' => $now],
            );
        }
    }

    private function seedTransactionsAndDocuments(): void
    {
        $properties = DB::table('properties')->where('created_via', 'seed')->orderBy('id')->get();
        if ($properties->isEmpty()) {
            return;
        }

        $now = now();
        $deals = [
            ['type' => 'فروشی', 'status' => 'completed', 'price' => 6800000, 'commission' => 102000, 'role1' => 'current_owner', 'name1' => 'فروشنده نمونه', 'role2' => 'previous_owner', 'name2' => 'خریدار نمونه'],
            ['type' => 'کرایی', 'status' => 'progress', 'price' => 32000, 'commission' => 16000, 'role1' => 'landlord', 'name1' => 'مالک نمونه', 'role2' => 'tenant', 'name2' => 'کرایه‌گیرنده نمونه'],
            ['type' => 'بیع وفا', 'status' => 'new', 'price' => 1900000, 'commission' => 28500, 'role1' => 'owner', 'name1' => 'مالک گروی نمونه', 'role2' => 'recipient', 'name2' => 'طرف دوم نمونه'],
            ['type' => 'خرید', 'status' => 'cancelled', 'price' => 5100000, 'commission' => 76500, 'role1' => 'current_owner', 'name1' => 'فروشنده نمونه', 'role2' => 'previous_owner', 'name2' => 'خریدار نمونه'],
        ];

        foreach ($deals as $index => $deal) {
            $property = $properties[$index % $properties->count()];
            if ($property === null) {
                continue;
            }

            $number = 'SAMPLE-TX-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
            $district = DB::table('districts')->join('provinces', 'provinces.id', '=', 'districts.province_id')->where('districts.id', $property->district_id)->first(['districts.name as district_name', 'provinces.name as province_name']);
            if ($district === null) {
                continue;
            }
            $transactionValues = [
                'property_id' => $property->id,
                'created_by' => null,
                'deal_type' => $deal['type'],
                'status' => $deal['status'],
                'deed_type' => $deal['type'] === 'فروشی' ? 'شرعی' : null,
                'transaction_date' => $now->copy()->subDays($index + 3)->toDateString(),
                'price_amount' => $deal['price'],
                'currency' => 'AFN',
                'price_words' => null,
                'price_negotiable' => false,
                'mortgage_amount' => $deal['type'] === 'بیع وفا' ? $deal['price'] : null,
                'commission_amount' => $deal['commission'],
                'updated_at' => $now,
            ];
            $transactionId = DB::table('transactions')->where('transaction_number', $number)->value('id');

            if ($transactionId) {
                DB::table('transactions')->where('id', $transactionId)->update($transactionValues);
            } else {
                $transactionId = DB::table('transactions')->insertGetId($transactionValues + ['transaction_number' => $number, 'created_at' => $now]);
            }

            DB::table('transaction_property_snapshots')->updateOrInsert(
                ['transaction_id' => $transactionId],
                ['title' => $property->title, 'property_category' => $property->property_category, 'area' => $property->area, 'area_sqm' => $property->area, 'rooms' => $property->rooms, 'floors' => $property->floors, 'province_name' => $district->province_name, 'district_name' => $district->district_name, 'station' => $property->station, 'address' => $property->address, 'details' => $property->details, 'created_at' => $now, 'updated_at' => $now],
            );
            $snapshotId = DB::table('transaction_property_snapshots')->where('transaction_id', $transactionId)->value('id');
            DB::table('transaction_property_snapshot_features')->where('snapshot_id', $snapshotId)->delete();
            foreach (array_slice(DB::table('feature_property')->join('features', 'features.id', '=', 'feature_property.feature_id')->where('property_id', $property->id)->pluck('features.name')->all(), 0, 3) as $sortOrder => $featureName) {
                DB::table('transaction_property_snapshot_features')->insert(['snapshot_id' => $snapshotId, 'feature_name' => $featureName, 'sort_order' => $sortOrder, 'created_at' => $now, 'updated_at' => $now]);
            }

            DB::table('transaction_participants')->where('transaction_id', $transactionId)->delete();
            foreach ([[$deal['role1'], $deal['name1']], [$deal['role2'], $deal['name2']]] as [$role, $name]) {
                DB::table('transaction_participants')->insert(['transaction_id' => $transactionId, 'role' => $role, 'name' => $name, 'phone' => '0700000000', 'created_at' => $now, 'updated_at' => $now]);
            }

            if (in_array($deal['type'], ['کرایی', 'بیع وفا'], true)) {
                DB::table('transaction_contract_details')->updateOrInsert(
                    ['transaction_id' => $transactionId],
                    ['duration' => 'یک سال', 'start_date' => $now->toDateString(), 'end_date' => $now->copy()->addYear()->toDateString(), 'rent_amount' => $deal['type'] === 'کرایی' ? $deal['price'] : null, 'deposit_amount' => $deal['type'] === 'بیع وفا' ? $deal['price'] : null, 'currency' => 'AFN', 'created_at' => $now, 'updated_at' => $now],
                );
            } else {
                DB::table('transaction_contract_details')->where('transaction_id', $transactionId)->delete();
            }

            DB::table('transaction_payments')->where('transaction_id', $transactionId)->delete();
            DB::table('transaction_payments')->insert(['transaction_id' => $transactionId, 'paid_on' => $now->toDateString(), 'amount' => $deal['price'] / 4, 'currency' => 'AFN', 'reference' => 'SAMPLE-PAYMENT', 'notes' => 'نمونهٔ پرداخت', 'created_at' => $now, 'updated_at' => $now]);

            $this->seedDocument($transactionId, $number, $deal, $property, $district, $index, $now);
        }
    }

    /** @param array<string, mixed> $deal
     */
    private function seedDocument(int $transactionId, string $transactionNumber, array $deal, stdClass $property, stdClass $district, int $index, CarbonInterface $now): void
    {
        $serial = 'SAMPLE-DOC-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
        $documentValues = [
            'transaction_id' => $transactionId,
            'created_by' => null,
            'document_type' => 'سند نمونه '.$deal['type'],
            'transaction_date' => $now->copy()->subDays($index + 3)->toDateString(),
            'document_price' => 100,
            'currency' => 'AFN',
            'office_name' => 'رهنمای معاملات عروج',
            'office_phone' => '0700000000',
            'register_book_number' => 'SAMPLE-BOOK',
            'register_page_number' => (string) ($index + 1),
            'updated_at' => $now,
        ];
        $documentId = DB::table('documents')->where('document_serial_number', $serial)->value('id');

        if ($documentId) {
            DB::table('documents')->where('id', $documentId)->update($documentValues);
        } else {
            $documentId = DB::table('documents')->insertGetId($documentValues + ['document_serial_number' => $serial, 'created_at' => $now]);
        }

        DB::table('document_property_details')->updateOrInsert(
            ['document_id' => $documentId],
            ['property_document_type' => 'رسمی', 'property_document_number' => 'SAMPLE-DOC-NO-'.$index, 'property_document_date' => $now->toDateString(), 'area' => $property->area, 'province_name' => $district->province_name, 'district_name' => $district->district_name, 'area_details' => 'محلهٔ نمونه', 'property_type' => $property->property_category, 'room_count' => $property->rooms, 'kitchen_count' => $property->rooms ? 1 : null, 'bathroom_count' => $property->bathrooms, 'boundary_east' => 'ملک همسایه', 'boundary_west' => 'سرک', 'boundary_south' => 'کوچه', 'boundary_north' => 'ملک همسایه', 'created_at' => $now, 'updated_at' => $now],
        );
        DB::table('document_participants')->where('document_id', $documentId)->delete();
        foreach ([['landlord', 'مالک نمونه'], ['tenant', 'طرف معامله نمونه'], ['witness_1', 'شاهد اول نمونه'], ['witness_2', 'شاهد دوم نمونه']] as [$role, $name]) {
            DB::table('document_participants')->insert(['document_id' => $documentId, 'role' => $role, 'name' => $name, 'father_name' => 'ولد نمونه', 'id_details' => 'مشخصات نمونه', 'created_at' => $now, 'updated_at' => $now]);
        }
        DB::table('document_contract_details')->updateOrInsert(
            ['document_id' => $documentId],
            ['contract_start_date' => $now->toDateString(), 'contract_end_date' => $now->copy()->addYear()->toDateString(), 'contract_amount' => $deal['price'], 'half_amount' => $deal['price'] / 2, 'currency' => 'AFN', 'amount_in_words' => 'مبلغ نمونه', 'commission_amount' => $deal['commission'], 'created_at' => $now, 'updated_at' => $now],
        );
    }

    private function seedFinances(): void
    {
        $now = now();
        foreach ([0, 1, 2] as $offset) {
            $periodStart = $now->copy()->subMonths($offset)->startOfMonth()->toDateString();
            $reportId = DB::table('expense_reports')->where('period_start', $periodStart)->value('id');
            if ($reportId) {
                DB::table('expense_reports')->where('id', $reportId)->update(['description' => 'گزارش مصرف نمونه', 'updated_at' => $now]);
            } else {
                $reportId = DB::table('expense_reports')->insertGetId(['period_start' => $periodStart, 'description' => 'گزارش مصرف نمونه', 'created_at' => $now, 'updated_at' => $now]);
            }

            foreach (['rent' => 9500, 'electricity' => 2800, 'chowkidar' => 3800, 'tax' => 1800, 'extra' => 600] as $category => $amount) {
                DB::table('expense_items')->updateOrInsert(['expense_report_id' => $reportId, 'category' => $category], ['amount' => $amount + ($offset * 100), 'currency' => 'AFN', 'description' => 'مورد نمونه', 'created_at' => $now, 'updated_at' => $now]);
            }
        }

        $transactionIds = DB::table('transactions')->where('transaction_number', 'like', 'SAMPLE-TX-%')->pluck('id');
        foreach ($transactionIds as $index => $transactionId) {
            DB::table('income_entries')->updateOrInsert(
                ['transaction_id' => $transactionId, 'purpose' => 'SAMPLE-INCOME'],
                ['income_date' => $now->copy()->subDays($index + 1)->toDateString(), 'amount' => 15000 + ($index * 2000), 'currency' => 'AFN', 'description' => 'درآمد نمونه از معامله', 'created_at' => $now, 'updated_at' => $now],
            );
        }
    }

    private function seedBrandSettings(): void
    {
        $now = now();
        foreach (config('brand') as $key => $value) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => $key],
                ['value' => json_encode($value, JSON_UNESCAPED_UNICODE), 'updated_by' => null, 'created_at' => $now, 'updated_at' => $now],
            );
        }
    }
}
