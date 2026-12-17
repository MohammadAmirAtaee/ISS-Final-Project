<?php

namespace App\Livewire\Public\Home;

use App\PhoneNumber;
use App\Services\SearchPublicProperties;
use App\Services\SiteSettings;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('راهنمای معاملات عروج | خانه')]
class HomePage extends Component
{
    #[Url(history: true)]
    public string $q = '';

    #[Url(history: true)]
    public string $deal_type = '';

    #[Url(history: true)]
    public string $property_category = '';

    #[Url(history: true)]
    public string $province = '';

    #[Url(history: true)]
    public string $district = '';

    #[Url(history: true)]
    public string $nahia = '';

    #[Url(history: true)]
    public string $rooms = '';

    #[Url(history: true)]
    public ?float $price_min = null;

    #[Url(history: true)]
    public ?float $price_max = null;

    #[Url(history: true)]
    public ?float $area_min = null;

    #[Url(history: true)]
    public ?float $area_max = null;

    #[Url(history: true)]
    public string $deed_type = '';

    #[Url(history: true)]
    public array $features = [];

    public function updatedProvince(): void
    {
        $this->district = '';
        $this->nahia = '';
    }

    public function search(): mixed
    {
        $search = app(SearchPublicProperties::class);
        $filters = $this->searchFilters();
        $search->record($filters);

        if ($search->run($filters)->isEmpty()) {
            session()->flash('public_toast', 'ملکی با این اطلاعات یافت نشد');

            return $this->redirect(route('home'), navigate: true);
        }

        $resultParameters = array_filter($filters, fn (mixed $value): bool => $value !== '' && $value !== null);
        $resultParameters['search_submitted'] = true;

        return $this->redirect(route('properties.index', $resultParameters), navigate: true);
    }

    public function resetAdvancedFilters(): void
    {
        $this->price_min = null;
        $this->price_max = null;
        $this->area_min = null;
        $this->area_max = null;
        $this->deed_type = '';
        $this->features = [];
    }

    /** @return array<string, mixed> */
    private function searchFilters(): array
    {
        return [
            'q' => $this->q,
            'deal_type' => $this->deal_type,
            'property_category' => $this->property_category,
            'province' => $this->province,
            'district' => $this->district,
            'nahia' => $this->nahia,
            'rooms_min' => $this->rooms !== '' ? (int) $this->rooms : null,
            'rooms_max' => $this->rooms !== '' && $this->rooms !== '4' ? (int) $this->rooms : null,
            'price_min' => $this->price_min,
            'price_max' => $this->price_max,
            'area_min' => $this->area_min,
            'area_max' => $this->area_max,
            'deed_type' => $this->deed_type,
            'features' => $this->features,
        ];
    }

    /** @return array<string, mixed> */
    public function with(): array
    {
        $brand = app(SiteSettings::class)->all();
        $selectedProvince = $this->province !== ''
            ? DB::table('provinces')->where('name', $this->province)->first(['id', 'name'])
            : null;
        $publishedCount = DB::table('properties')->where('status', 'published')->whereNull('deleted_at')->count();
        $heroSlides = collect(array_values(is_array($brand['hero_slides'] ?? null) ? $brand['hero_slides'] : []))->sortBy('order')->values()->all();

        return [
            'heroSlides' => $heroSlides,
            'stats' => [
                ['num' => (int) filter_var($brand['stat_years_experience'] ?? '0', FILTER_SANITIZE_NUMBER_INT), 'suffix' => '+', 'label' => 'سال تجربه'],
                ['num' => $publishedCount, 'suffix' => '+', 'label' => 'ملک آمادهٔ معامله'],
                ['num' => (int) filter_var($brand['stat_satisfaction'] ?? '0', FILTER_SANITIZE_NUMBER_INT), 'suffix' => '٪', 'label' => 'رضایت مشتریان'],
                ['num' => null, 'text' => $brand['stat_support_hours'] ?? '۲۴/۷', 'label' => 'پاسخ‌گویی مشاور'],
            ],
            'featuredProperties' => app(SearchPublicProperties::class)->run(['sort' => 'newest'])->take(6)->all(),
            'trustItems' => $brand['trust_items'] ?? [],
            'aboutEyebrow' => $brand['about_eyebrow'] ?? 'چرا عروج؟',
            'aboutTitle' => $brand['about_title'] ?? '',
            'aboutDescription' => $brand['about_description'] ?? '',
            'aboutImage' => $brand['about_image'] ?? 'images/hero-2.jpg',
            'phoneLink' => PhoneNumber::forTel((string) ($brand['contact_phone'] ?? '')),
            'provinces' => DB::table('provinces')->orderBy('sort_order')->orderBy('name')->pluck('name')->all(),
            'isKabul' => $selectedProvince?->name === 'کابل',
            'districtLabel' => 'ولسوالی',
            'districts' => $selectedProvince === null
                ? []
                : DB::table('districts')
                    ->where('province_id', $selectedProvince->id)
                    ->where('type', 'district')
                    ->orderBy('name')
                    ->pluck('name', 'id')
                    ->all(),
            'nahias' => $selectedProvince?->name !== 'کابل'
                ? []
                : DB::table('districts')
                    ->where('province_id', $selectedProvince->id)
                    ->where('type', 'nahia')
                    ->orderBy('name')
                    ->pluck('name', 'id')
                    ->all(),
            'featureOptions' => DB::table('features')->where('is_active', true)->orderBy('sort_order')->pluck('name')->all(),
        ];
    }
}
