<?php

use App\Livewire\Admin\Dashboard\Overview;
use App\Livewire\Admin\Documents\DocumentList;
use App\Livewire\Admin\Documents\RegisterDocument;
use App\Livewire\Admin\Documents\ShowDocument;
use App\Livewire\Admin\Properties\PropertyForm;
use App\Livewire\Admin\Properties\PropertyList;
use App\Livewire\Admin\Properties\ShowProperty;
use App\Livewire\Admin\Settings\BrandSettings;
use App\Livewire\Admin\Statistics\StatisticsOverview;
use App\Livewire\Admin\Transactions\BailList;
use App\Livewire\Admin\Transactions\ExpenseList;
use App\Livewire\Admin\Transactions\IncomeList;
use App\Livewire\Admin\Transactions\PurchaseList;
use App\Livewire\Admin\Transactions\RentList;
use App\Livewire\Admin\Transactions\SalesList;
use App\Livewire\Admin\Transactions\ShowTransaction;
use App\Livewire\Admin\Transactions\TransactionForm;
use App\Livewire\Public\Register\RegisterProperty;
use App\Models\User;
use App\Services\SiteSettings;
use Database\Seeders\AfghanistanLocationSeeder;
use Database\Seeders\RealEstateSampleSeeder;
use Hekmatinasser\Verta\Verta;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $this->seed(AfghanistanLocationSeeder::class);
    $this->seed(RealEstateSampleSeeder::class);
});

it('renders database-backed admin lists, details, settings and reports', function () {
    $propertyId = (int) DB::table('properties')->where('created_via', 'seed')->value('id');
    $transactionId = (int) DB::table('transactions')->where('deal_type', 'کرایی')->where('transaction_number', 'like', 'SAMPLE-TX-%')->value('id');
    $documentId = (int) DB::table('documents')->where('document_serial_number', 'like', 'SAMPLE-DOC-%')->value('id');

    foreach ([PropertyList::class, DocumentList::class, ExpenseList::class, IncomeList::class, RentList::class, SalesList::class, PurchaseList::class, BailList::class, Overview::class, StatisticsOverview::class, BrandSettings::class, TransactionForm::class] as $component) {
        Livewire::test($component)->assertOk();
    }

    Livewire::test(ShowProperty::class, ['id' => $propertyId])->assertOk();
    Livewire::test(ShowTransaction::class, ['id' => $transactionId])->assertOk();
    Livewire::test(ShowDocument::class, ['id' => $documentId])->assertOk();
});

it('defaults new transaction, document and finance form dates to today', function () {
    $today = Verta::instance(now())->format('Y/m/d');
    $jalaliMonth = Verta::instance(now())->format('Y/m');

    Livewire::test(TransactionForm::class)->assertSet('transaction_date', $today);
    Livewire::test(RegisterDocument::class)->assertSet('transaction_date', $today);
    Livewire::test(IncomeList::class)
        ->call('openCreateModal')
        ->assertSet('incomeDate', $today);
    Livewire::test(ExpenseList::class)
        ->call('openCreateModal')
        ->assertSet('month', $jalaliMonth);
});

it('shows seller and buyer names in the purchase list', function () {
    $now = now();
    $transactionId = DB::table('transactions')->insertGetId([
        'transaction_number' => 'PURCHASE-PARTIES-TEST',
        'deal_type' => 'خرید',
        'transaction_date' => $now->toDateString(),
        'price_amount' => 100000,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    DB::table('transaction_property_snapshots')->insert([
        'transaction_id' => $transactionId,
        'title' => 'ملک تست خرید',
        'property_category' => 'خانه',
        'area' => 100,
        'area_sqm' => 100,
        'area_unit' => 'sqm',
        'province_name' => 'کابل',
        'district_name' => 'ناحیه اول',
        'address' => 'نشانی تست',
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    DB::table('transaction_participants')->insert([
        [
            'transaction_id' => $transactionId,
            'role' => 'current_owner',
            'name' => 'نام مالک خرید',
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'transaction_id' => $transactionId,
            'role' => 'previous_owner',
            'name' => 'نام خریدار خرید',
            'created_at' => $now,
            'updated_at' => $now,
        ],
    ]);

    Livewire::test(PurchaseList::class)
        ->assertSee('نام مالک خرید')
        ->assertSee('نام خریدار خرید');
});

it('shows the floor number field only for units across property and transaction forms', function () {
    foreach ([PropertyForm::class, RegisterProperty::class, TransactionForm::class] as $component) {
        Livewire::test($component)
            ->set('property_category', 'خانه')
            ->assertDontSee('منزل چندم')
            ->set('property_category', 'بلاک')
            ->assertSee('منزل چندم')
            ->set('floor_number', '3')
            ->set('property_category', 'آپارتمان')
            ->assertDontSee('منزل چندم')
            ->assertSet('floor_number', '');
    }
});

it('paginates property and transaction lists and resets to the first page after filtering', function () {
    $districtId = (int) DB::table('districts')->value('id');

    foreach (range(1, 30) as $number) {
        $createdAt = now()->addSeconds($number);
        DB::table('properties')->insert([
            'district_id' => $districtId,
            'created_via' => 'admin',
            'status' => 'published',
            'deal_type' => 'فروشی',
            'title' => sprintf('pagination-property-%02d', $number),
            'property_category' => 'خانه',
            'area' => 100,
            'price' => 100000,
            'address' => 'pagination test',
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        $transactionId = DB::table('transactions')->insertGetId([
            'transaction_number' => sprintf('PAGE-TX-%03d', $number),
            'deal_type' => 'کرایی',
            'transaction_date' => now()->subDays(30 - $number)->toDateString(),
            'price_amount' => 10000,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        DB::table('transaction_property_snapshots')->insert([
            'transaction_id' => $transactionId,
            'title' => sprintf('pagination-transaction-%02d', $number),
            'property_category' => 'خانه',
            'area' => 100,
            'province_name' => 'کابل',
            'district_name' => 'ناحیه چهار',
            'address' => 'pagination test',
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }

    Livewire::test(PropertyList::class)
        ->call('setPage', 2)
        ->assertSee('صفحه 2 از 2')
        ->assertSee('pagination-property-01')
        ->assertDontSee('pagination-property-30')
        ->set('search', 'pagination-property-30')
        ->assertSee('pagination-property-30');

    Livewire::test(RentList::class)
        ->call('setPage', 2)
        ->assertSee('صفحه 2 از 2')
        ->assertSee('PAGE-TX-001')
        ->assertDontSee('PAGE-TX-030')
        ->set('search', 'PAGE-TX-030')
        ->assertSee('PAGE-TX-030');
});

it('stores brand settings and applies property, transaction and document changes to database rows', function () {
    Livewire::test(BrandSettings::class)
        ->set('brand_name', 'Database Brand')
        ->set('contact_page_title', 'عنوان تماس آزمایشی')
        ->call('save')
        ->assertHasNoErrors();
    expect(app(SiteSettings::class)->all()['brand_name'])->toBe('Database Brand')
        ->and(app(SiteSettings::class)->all()['contact_page_title'])->toBe('عنوان تماس آزمایشی')
        ->and(app(SiteSettings::class)->all()['brand_logo'])->toBe('images/logo.jpeg');

    $propertyId = (int) DB::table('properties')->where('created_via', 'seed')->value('id');
    Livewire::test(PropertyList::class)->call('setStatus', $propertyId, 'rejected');
    expect(DB::table('properties')->where('id', $propertyId)->value('status'))->toBe('rejected');
    expect(DB::table('property_status_history')->where('property_id', $propertyId)->where('new_status', 'rejected')->exists())->toBeTrue();
    Livewire::test(PropertyList::class)->call('delete', $propertyId);
    expect(DB::table('properties')->where('id', $propertyId)->value('deleted_at'))->not->toBeNull();

    $transactionId = (int) DB::table('transactions')->where('deal_type', 'کرایی')->where('transaction_number', 'like', 'SAMPLE-TX-%')->value('id');
    Livewire::test(RentList::class)->call('delete', $transactionId);
    expect(DB::table('transactions')->where('id', $transactionId)->value('deleted_at'))->not->toBeNull();

    $documentId = (int) DB::table('documents')->where('document_serial_number', 'like', 'SAMPLE-DOC-%')->value('id');
    Livewire::test(DocumentList::class)->call('delete', $documentId);
    expect(DB::table('documents')->where('id', $documentId)->value('deleted_at'))->not->toBeNull();
});

it('persists and reloads every document section through its database relations', function () {
    $transactionNumber = 'SAMPLE-TX-002';
    $today = Verta::now()->format('Y/m/d');
    $fields = [
        'transaction_number' => $transactionNumber,
        'office_name' => 'دفتر آزمون',
        'office_phone' => '0701234567',
        'document_type' => 'سند کرایه آزمون',
        'document_serial_number' => 'TEST-DOC-001',
        'transaction_date' => $today,
        'document_price' => '250',
        'landlord_name' => 'مالک آزمون',
        'landlord_father_name' => 'پدر مالک',
        'landlord_id_details' => 'تذکره مالک',
        'landlord_main_address_province' => 'کابل',
        'landlord_main_address_district' => 'ناحیه ۴',
        'landlord_main_address_street' => 'سرک اول',
        'landlord_current_address_province' => 'کابل',
        'landlord_current_address_district' => 'ناحیه ۵',
        'landlord_current_address_street' => 'سرک دوم',
        'tenant_name' => 'کرایه‌گیرنده آزمون',
        'tenant_father_name' => 'پدر کرایه‌گیرنده',
        'tenant_id_details' => 'تذکره کرایه‌گیرنده',
        'tenant_main_address_province' => 'هرات',
        'tenant_main_address_district' => 'مرکز',
        'tenant_main_address_street' => 'سرک سوم',
        'tenant_current_address_province' => 'کابل',
        'tenant_current_address_district' => 'ناحیه ۶',
        'tenant_current_address_street' => 'سرک چهارم',
        'property_document_type' => 'رسمی',
        'property_document_number' => 'DOC-NO-TEST',
        'property_document_date' => $today,
        'property_area' => '180',
        'property_province' => 'کابل',
        'property_district' => 'ناحیه ۴',
        'property_area_details' => 'محله آزمون',
        'property_type' => 'حویلی',
        'property_room_count' => '3',
        'property_kitchen_count' => '1',
        'property_bathroom_count' => '2',
        'property_boundary_east' => 'ملک شرقی',
        'property_boundary_west' => 'سرک غربی',
        'property_boundary_south' => 'کوچه جنوبی',
        'property_boundary_north' => 'ملک شمالی',
        'contract_start_date' => $today,
        'contract_end_date' => Verta::now()->addYear()->format('Y/m/d'),
        'price_in_numbers' => '48000',
        'price_in_words' => 'چهل و هشت هزار افغانی',
        'price_half' => '21000',
        'commission_fee' => '17000',
        'witness_1_name' => 'شاهد یک',
        'witness_1_father_name' => 'پدر شاهد یک',
        'witness_1_id_details' => 'تذکره شاهد یک',
        'witness_2_name' => 'شاهد دو',
        'witness_2_father_name' => 'پدر شاهد دو',
        'witness_2_id_details' => 'تذکره شاهد دو',
        'register_book_number' => 'BOOK-TEST',
        'register_page_number' => 'PAGE-TEST',
    ];

    Livewire::withQueryParams(['transaction_number' => $transactionNumber])
        ->test(RegisterDocument::class)
        ->assertSet('transaction_number', $transactionNumber)
        ->assertSee($transactionNumber)
        ->set($fields)
        ->call('save')
        ->assertHasNoErrors();

    $document = DB::table('documents')->where('document_serial_number', 'TEST-DOC-001')->first();
    expect($document)->not->toBeNull()
        ->and($document->office_name)->toBe('دفتر آزمون')
        ->and((float) $document->document_price)->toBe(250.0);

    $documentId = (int) $document->id;
    expect(DB::table('document_property_details')->where('document_id', $documentId)->value('property_document_number'))->toBe('DOC-NO-TEST')
        ->and(DB::table('document_property_details')->where('document_id', $documentId)->value('room_count'))->toBe(3)
        ->and(DB::table('document_participants')->where('document_id', $documentId)->where('role', 'landlord')->value('current_address_street'))->toBe('سرک دوم')
        ->and(DB::table('document_participants')->where('document_id', $documentId)->where('role', 'witness_2')->value('name'))->toBe('شاهد دو')
        ->and((float) DB::table('document_contract_details')->where('document_id', $documentId)->value('half_amount'))->toBe(21000.0)
        ->and((float) DB::table('document_contract_details')->where('document_id', $documentId)->value('commission_amount'))->toBe(17000.0);

    Livewire::test(RegisterDocument::class, ['id' => $documentId])
        ->assertSet('landlord_name', 'مالک آزمون')
        ->assertSet('property_document_number', 'DOC-NO-TEST')
        ->assertSet('landlord_current_address_street', 'سرک دوم')
        ->assertSet('price_half', '21000')
        ->set('document_type', 'سند ویرایش‌شده')
        ->set('witness_2_name', 'شاهد ویرایش‌شده')
        ->call('save')
        ->assertHasNoErrors();

    expect(DB::table('documents')->where('id', $documentId)->value('document_type'))->toBe('سند ویرایش‌شده')
        ->and(DB::table('document_participants')->where('document_id', $documentId)->where('role', 'witness_2')->value('name'))->toBe('شاهد ویرایش‌شده')
        ->and((float) DB::table('document_contract_details')->where('document_id', $documentId)->value('commission_amount'))->toBe(17000.0);
});

it('creates and edits admin properties without requiring fields for another deal type', function () {
    $district = DB::table('districts')->join('provinces', 'provinces.id', '=', 'districts.province_id')->where('provinces.name', 'کابل')->first(['districts.id', 'provinces.name as province_name']);
    $feature = DB::table('features')->where('is_active', true)->value('name');
    $values = [
        'deal_type' => 'فروشی',
        'deed_type' => 'شرعی',
        'title' => 'ملک برای تست ذخیره',
        'property_category' => 'خانه',
        'area' => '140',
        'area_unit' => 'jerib',
        'floors' => '2',
        'rooms' => '3',
        'floor_number' => '1',
        'price' => '1500000',
        'price_words' => 'یک میلیون و پنجصد هزار',
        'price_negotiable' => true,
        'province' => $district->province_name,
        'district' => (string) $district->id,
        'station' => 'نزدیک سرک',
        'address' => 'آدرس تست',
        'features' => [$feature],
        'bathrooms' => '1',
        'toilets' => '1',
        'details' => 'شرح تست ملک',
        'owner_name' => 'مالک تست',
        'phone' => '0701234567',
    ];

    Livewire::test(PropertyForm::class)
        ->set($values)
        ->assertSee('قیمت قابل مذاکره است')
        ->call('save')
        ->assertHasNoErrors();

    $property = DB::table('properties')->where('title', 'ملک برای تست ذخیره')->first();
    expect($property)->not->toBeNull()
        ->and($property->status)->toBe('published')
        ->and($property->area_unit)->toBe('jerib')
        ->and((float) $property->area_sqm)->toBe(280000.0)
        ->and((float) $property->price)->toBe(1500000.0)
        ->and((bool) $property->price_negotiable)->toBeTrue()
        ->and(DB::table('feature_property')->where('property_id', $property->id)->exists())->toBeTrue();

    Livewire::test(PropertyForm::class, ['id' => $property->id])
        ->assertSet('title', 'ملک برای تست ذخیره')
        ->assertSet('price', '1500000')
        ->set('title', 'ملک تست ویرایش‌شده')
        ->set('area', '')
        ->call('save')
        ->assertHasNoErrors();

    expect(DB::table('properties')->where('id', $property->id)->value('title'))->toBe('ملک تست ویرایش‌شده');

    expect(DB::table('properties')->where('id', $property->id)->value('area'))->toBeNull()
        ->and(DB::table('properties')->where('id', $property->id)->value('area_sqm'))->toBeNull();
});

it('stores public property submissions as pending with database images and features', function () {
    Storage::fake('public');
    $district = DB::table('districts')->join('provinces', 'provinces.id', '=', 'districts.province_id')->where('provinces.name', 'کابل')->first(['districts.id', 'provinces.name as province_name']);
    $feature = DB::table('features')->where('is_active', true)->value('name');

    Livewire::test(RegisterProperty::class)
        ->set('photo1', UploadedFile::fake()->create('one.jpg', 10, 'image/jpeg'))
        ->set('photo2', UploadedFile::fake()->create('two.jpg', 10, 'image/jpeg'))
        ->set('photo3', UploadedFile::fake()->create('three.jpg', 10, 'image/jpeg'))
        ->set('deal_type', 'فروشی')
        ->set('deed_type', 'شرعی')
        ->set('title', 'ملک ارسالی عمومی')
        ->set('property_category', 'خانه')
        ->set('area', '110')
        ->set('area_unit', 'acre')
        ->set('floors', '2')
        ->set('rooms', '3')
        ->set('floor_number', '1')
        ->set('price', '1200000')
        ->set('price_words', 'یک میلیون و دوصد هزار')
        ->set('province', $district->province_name)
        ->set('district', (string) $district->id)
        ->set('station', 'نزدیک بازار')
        ->set('address', 'آدرس ملک عمومی')
        ->set('features', [$feature])
        ->set('bathrooms', '1')
        ->set('toilets', '1')
        ->set('details', 'توضیحات ملک')
        ->set('owner_name', 'مالک عمومی')
        ->set('phone', '0701234567')
        ->call('save')
        ->assertHasNoErrors();

    $property = DB::table('properties')->where('title', 'ملک ارسالی عمومی')->first();
    expect($property)->not->toBeNull()
        ->and($property->status)->toBe('pending')
        ->and($property->area_unit)->toBe('acre')
        ->and((float) $property->area_sqm)->toBe(445154.206464)
        ->and($property->created_via)->toBe('public_form')
        ->and(DB::table('property_images')->where('property_id', $property->id)->count())->toBe(3)
        ->and(DB::table('feature_property')->where('property_id', $property->id)->exists())->toBeTrue()
        ->and(DB::table('property_status_history')->where('property_id', $property->id)->where('new_status', 'pending')->exists())->toBeTrue();
});

it('allows a blank area in public property registration', function () {
    Livewire::test(RegisterProperty::class)
        ->set('area', '')
        ->assertHasNoErrors('area');
});

it('does not reopen soft-deleted records in edit forms', function () {
    $propertyId = (int) DB::table('properties')->where('created_via', 'seed')->value('id');
    $transactionId = (int) DB::table('transactions')->where('transaction_number', 'SAMPLE-TX-001')->value('id');
    $documentId = (int) DB::table('documents')->where('document_serial_number', 'SAMPLE-DOC-001')->value('id');
    DB::table('properties')->where('id', $propertyId)->update(['deleted_at' => now()]);
    DB::table('transactions')->where('id', $transactionId)->update(['deleted_at' => now()]);
    DB::table('documents')->where('id', $documentId)->update(['deleted_at' => now()]);

    Livewire::test(PropertyForm::class, ['id' => $propertyId])->assertNotFound();
    Livewire::test(TransactionForm::class, ['id' => $transactionId])->assertNotFound();
    Livewire::test(RegisterDocument::class, ['id' => $documentId])->assertNotFound();
});
