<?php

use App\Livewire\Admin\Documents\DocumentList;
use App\Livewire\Public\Home\HomePage;
use App\Livewire\Public\Properties\MortgageList;
use App\Livewire\Public\Properties\PropertyIndex;
use App\Livewire\Public\Properties\RentList;
use App\Livewire\Public\Properties\SaleList;
use App\Livewire\Public\Register\RegisterProperty;
use App\Models\User;
use App\Services\SearchPublicProperties;
use Database\Seeders\AfghanistanLocationSeeder;
use Database\Seeders\RealEstateSampleSeeder;
use Hekmatinasser\Verta\Verta;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(AfghanistanLocationSeeder::class);
    $this->seed(RealEstateSampleSeeder::class);
});

it('applies the public property filters to database records', function () {
    $property = DB::table('properties')->where('status', 'published')->whereNotNull('rooms')->first();
    $province = DB::table('districts')->join('provinces', 'provinces.id', '=', 'districts.province_id')->where('districts.id', $property->district_id)->value('provinces.name');
    $feature = DB::table('feature_property')->join('features', 'features.id', '=', 'feature_property.feature_id')->where('feature_property.property_id', $property->id)->value('features.name');

    $results = app(SearchPublicProperties::class)->run([
        'q' => $property->title,
        'deal_type' => $property->deal_type,
        'province' => $province,
        'district' => $property->district_id,
        'property_category' => $property->property_category,
        'deed_type' => $property->deed_type,
        'rooms_min' => $property->rooms,
        'rooms_max' => $property->rooms,
        'price_min' => $property->price,
        'price_max' => $property->price,
        'area_min' => $property->area,
        'area_max' => $property->area,
        'features' => [$feature],
    ]);

    expect($results->pluck('id')->all())->toContain($property->id);
});

it('uses same-origin storage URLs for public property images', function () {
    $property = DB::table('properties')->where('status', 'published')->first();

    $result = app(SearchPublicProperties::class)->run(['id' => $property->id])->first();

    expect($result['image'])->toStartWith('/storage/');
});

it('filters public properties by normalized area across measurement units', function () {
    $property = DB::table('properties')->where('status', 'published')->first();
    DB::table('properties')->where('id', $property->id)->update([
        'area' => 1,
        'area_unit' => 'jerib',
        'area_sqm' => 2000,
    ]);

    $results = app(SearchPublicProperties::class)->run([
        'area_min' => 1500,
        'area_max' => 2500,
    ]);

    expect($results->pluck('id')->all())->toContain($property->id)
        ->and($results->firstWhere('id', $property->id)['area_unit_label'])->toBe('جریب');
});

it('renders all database-backed public property lists', function () {
    Livewire::test(PropertyIndex::class)->assertOk();
    Livewire::test(RentList::class)->assertOk();
    Livewire::test(SaleList::class)->assertOk();
    Livewire::test(MortgageList::class)->assertOk();
});

it('shows an existing matching property after searching each deal type list', function () {
    $dealTypeLists = [
        'کرایی' => RentList::class,
        'بیع وفا' => MortgageList::class,
        'فروشی' => SaleList::class,
    ];

    foreach ($dealTypeLists as $dealType => $component) {
        $property = DB::table('properties')
            ->where('status', 'published')
            ->where('deal_type', $dealType)
            ->first(['id', 'title']);

        Livewire::test($component)
            ->set('q', $property->title)
            ->assertSee($property->title)
            ->assertDontSee('data-reveal="up"', false)
            ->assertViewHas('filteredProperties', fn (array $properties): bool => collect($properties)->contains('id', $property->id));
    }
});

it('separates Kabul nahias from districts when registering a property', function () {
    Livewire::test(RegisterProperty::class)
        ->set('province', 'کابل')
        ->assertSee('ولسوالی کابل')
        ->assertSee('ناحیه کابل')
        ->assertViewHas('districts', fn ($districts): bool => $districts->every(fn ($location): bool => $location->type === 'district'))
        ->assertViewHas('nahias', fn ($nahias): bool => $nahias->every(fn ($location): bool => $location->type === 'nahia'))
        ->set('province', 'هرات')
        ->assertSee('ولسوالی *')
        ->assertDontSee('ناحیه کابل')
        ->assertViewHas('districts', fn ($districts): bool => $districts->every(fn ($location): bool => $location->type === 'district'))
        ->assertViewHas('nahias', fn ($nahias): bool => $nahias->isEmpty());
});

it('marks the matching deal type navigation link active for the current route', function () {
    $this->get(route('properties.rent'))
        ->assertOk()
        ->assertSee('href="'.route('properties.rent').'" wire:navigate class="active">کرایی', false);
});

it('stores a search event and its returned property impressions', function () {
    $property = DB::table('properties')->where('status', 'published')->first();

    Livewire::test(PropertyIndex::class)
        ->set('q', $property->title)
        ->assertSee($property->title);

    $event = DB::table('property_search_events')->latest('id')->first();
    expect($event)->not->toBeNull()
        ->and($event->query_text)->toBe($property->title)
        ->and($event->result_count)->toBeGreaterThan(0)
        ->and(DB::table('property_search_impressions')->where('search_event_id', $event->id)->where('property_id', $property->id)->exists())->toBeTrue();
});

it('records a homepage search once when the visitor submits the search', function () {
    $homepage = Livewire::test(HomePage::class)
        ->set('q', 'house')
        ->set('province', 'کابل')
        ->assertHasNoErrors();

    expect(DB::table('property_search_events')->count())->toBe(0);

    $homepage->call('search')->assertHasNoErrors();

    expect(DB::table('property_search_events')->count())->toBe(1);
});

it('returns to the homepage with one toast when a homepage search has no matches', function () {
    Livewire::test(HomePage::class)
        ->set('q', 'هیچ ملکی با این عبارت وجود ندارد')
        ->call('search')
        ->assertRedirect(route('home'));

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('public-toast')
        ->assertSee('ملکی با این اطلاعات یافت نشد');
});

it('shows matching properties and a homepage link after a successful homepage search', function () {
    $property = DB::table('properties')->where('status', 'published')->first();

    Livewire::test(HomePage::class)
        ->set('q', $property->title)
        ->set('property_category', $property->property_category)
        ->call('search')
        ->assertRedirect(route('properties.index', [
            'q' => $property->title,
            'property_category' => $property->property_category,
            'search_submitted' => true,
        ]));

    Livewire::test(PropertyIndex::class)
        ->set('q', $property->title)
        ->set('search_submitted', true)
        ->assertSee($property->title)
        ->assertDontSee('پاک کردن فیلترها')
        ->assertSee('بازگشت به صفحه اصلی');
});

it('filters homepage searches by property category', function () {
    $property = DB::table('properties')->where('status', 'published')->where('property_category', 'بلاک')->first();

    Livewire::test(HomePage::class)
        ->set('property_category', 'بلاک')
        ->call('search')
        ->assertRedirect(route('properties.index', [
            'property_category' => 'بلاک',
            'search_submitted' => true,
        ]));

    Livewire::test(PropertyIndex::class)
        ->set('property_category', 'بلاک')
        ->assertViewHas('filteredProperties', fn (array $properties): bool => collect($properties)->contains(fn (array $result): bool => $result['id'] === $property->id));
});

it('applies advanced homepage filters and preserves them on the results page', function () {
    $property = DB::table('properties')->where('status', 'published')->whereNotNull('deed_type')->first();
    $feature = DB::table('feature_property')
        ->join('features', 'features.id', '=', 'feature_property.feature_id')
        ->where('feature_property.property_id', $property->id)
        ->value('features.name');

    Livewire::test(HomePage::class)
        ->assertSee('فیلتر پیشرفته')
        ->assertSee('نوعیت معامله')
        ->set('deal_type', $property->deal_type)
        ->set('price_min', (float) $property->price)
        ->set('price_max', (float) $property->price)
        ->set('area_min', (float) $property->area_sqm)
        ->set('area_max', (float) $property->area_sqm)
        ->set('deed_type', $property->deed_type)
        ->set('features', [$feature])
        ->call('search')
        ->assertRedirect(route('properties.index', [
            'deal_type' => $property->deal_type,
            'price_min' => (float) $property->price,
            'price_max' => (float) $property->price,
            'area_min' => (float) $property->area_sqm,
            'area_max' => (float) $property->area_sqm,
            'deed_type' => $property->deed_type,
            'features' => [$feature],
            'search_submitted' => true,
        ]));

    Livewire::test(PropertyIndex::class)
        ->set('price_min', (float) $property->price)
        ->set('price_max', (float) $property->price)
        ->set('area_min', (float) $property->area_sqm)
        ->set('area_max', (float) $property->area_sqm)
        ->set('deed_type', $property->deed_type)
        ->set('features', [$feature])
        ->assertViewHas('filteredProperties', fn (array $properties): bool => collect($properties)->contains('id', $property->id));
});

it('filters public properties by category and centers one or two result cards', function () {
    $property = DB::table('properties')->where('status', 'published')->where('property_category', 'زمین')->first();

    Livewire::test(PropertyIndex::class)
        ->set('property_category', 'زمین')
        ->assertSee($property->title)
        ->assertSee('property-grid-centered')
        ->assertViewHas('filteredProperties', fn (array $properties): bool => count($properties) <= 2 && collect($properties)->every(fn (array $result): bool => $result['property_category'] === 'زمین'));

    $unit = DB::table('properties')->where('status', 'published')->where('property_category', 'بلاک')->first();

    Livewire::test(PropertyIndex::class)
        ->set('property_category', 'بلاک')
        ->assertSee($unit->title)
        ->assertSee('واحد')
        ->assertViewHas('filteredProperties', fn (array $properties): bool => collect($properties)->every(fn (array $result): bool => $result['property_category'] === 'واحد'));
});

it('shows Kabul nahias and other provinces districts in the homepage search', function () {
    $homepage = Livewire::test(HomePage::class)
        ->assertViewHas('districts', [])
        ->set('province', 'کابل')
        ->assertSee('ناحیه')
        ->assertSee('style="display: contents;"', false)
        ->assertViewHas('districts', function (array $districts): bool {
            $expectedIds = DB::table('districts')->where('province_id', DB::table('provinces')->where('name', 'کابل')->value('id'))->where('type', 'district')->orderBy('name')->pluck('id')->all();

            return count($districts) === 14 && array_keys($districts) === $expectedIds;
        })
        ->assertViewHas('nahias', function (array $nahias): bool {
            $kabulId = DB::table('provinces')->where('name', 'کابل')->value('id');
            $expectedIds = DB::table('districts')->where('province_id', $kabulId)->where('type', 'nahia')->orderBy('name')->pluck('id')->all();

            return count($nahias) === 22 && array_keys($nahias) === $expectedIds;
        });

    $homepage->set('district', (string) array_key_first($homepage->viewData('districts')))
        ->set('nahia', (string) array_key_first($homepage->viewData('nahias')))
        ->call('search')
        ->assertHasNoErrors();

    $event = DB::table('property_search_events')->latest('id')->first();
    expect(json_decode($event->additional_filters, true))->toHaveKey('nahia');

    $homepage->set('province', 'هرات')
        ->assertSee('ولسوالی')
        ->assertViewHas('districts', function (array $districts): bool {
            $heratId = DB::table('provinces')->where('name', 'هرات')->value('id');
            $expectedIds = DB::table('districts')->where('province_id', $heratId)->where('type', 'district')->orderBy('name')->pluck('id')->all();

            return count($districts) === count($expectedIds) && array_keys($districts) === $expectedIds;
        })
        ->assertViewHas('nahias', [])
        ->assertSet('district', '')
        ->assertSet('nahia', '');
});

it('searches Kabul properties from either a district or a nahia selection', function () {
    $districtId = DB::table('districts')
        ->join('provinces', 'provinces.id', '=', 'districts.province_id')
        ->where('provinces.name', 'کابل')
        ->where('districts.type', 'district')
        ->value('districts.id');
    $nahiaProperty = DB::table('properties')
        ->join('districts', 'districts.id', '=', 'properties.district_id')
        ->join('provinces', 'provinces.id', '=', 'districts.province_id')
        ->where('provinces.name', 'کابل')
        ->where('districts.type', 'nahia')
        ->where('properties.status', 'published')
        ->first(['properties.id', 'districts.id as nahia_id']);

    $results = app(SearchPublicProperties::class)->run([
        'province' => 'کابل',
        'district' => $districtId,
        'nahia' => $nahiaProperty->nahia_id,
    ]);

    expect($results->pluck('id')->all())->toContain($nahiaProperty->id);
});

it('includes the final day of a Jalali leap year in document year searches', function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $transactionId = DB::table('transactions')->where('transaction_number', 'SAMPLE-TX-002')->value('id');
    $lastDay = Verta::parse('1403/12/30')->toCarbon()->toDateString();
    DB::table('documents')->insert([
        'transaction_id' => $transactionId,
        'document_serial_number' => 'LEAP-YEAR-DOC',
        'document_type' => 'سند آزمون کبیسه',
        'transaction_date' => $lastDay,
        'currency' => 'AFN',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    Livewire::test(DocumentList::class)
        ->set('filterYear', 1403)
        ->assertSee('LEAP-YEAR-DOC');
});
