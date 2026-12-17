<?php

namespace App\Livewire\Public\Properties;

use App\Services\SearchPublicProperties;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

/** @property-read array<int, array<string, mixed>> $filteredProperties */
#[Layout('layouts.public')]
#[Title('همه ملک‌ها | راهنمای معاملات عروج')]
class PropertyIndex extends Component
{
    #[Url]
    public bool $search_submitted = false;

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

    #[Url(history: true)]
    public string $sort = 'newest';

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'deal_type', 'property_category', 'province', 'district', 'nahia', 'rooms', 'price_min', 'price_max', 'area_min', 'area_max', 'deed_type', 'features', 'sort'], true)) {
            app(SearchPublicProperties::class)->record($this->searchFilters());
        }
    }

    public function updatedProvince(): void
    {
        $this->district = '';
        $this->nahia = '';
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
            'rooms' => $this->rooms !== '' ? $this->rooms : null,
            'rooms_min' => $this->rooms !== '' ? (int) $this->rooms : null,
            'rooms_max' => $this->rooms !== '' && $this->rooms !== '4' ? (int) $this->rooms : null,
            'price_min' => $this->price_min,
            'price_max' => $this->price_max,
            'area_min' => $this->area_min,
            'area_max' => $this->area_max,
            'deed_type' => $this->deed_type,
            'features' => $this->features,
            'sort' => $this->sort,
        ];
    }

    /** @return array<int, array<string, mixed>> */
    public function getFilteredPropertiesProperty(): array
    {
        return app(SearchPublicProperties::class)->run($this->searchFilters())->all();
    }

    public function resetFilters(): void
    {
        $this->q = '';
        $this->deal_type = '';
        $this->property_category = '';
        $this->province = '';
        $this->district = '';
        $this->nahia = '';
        $this->rooms = '';
        $this->price_min = null;
        $this->price_max = null;
        $this->area_min = null;
        $this->area_max = null;
        $this->deed_type = '';
        $this->features = [];
        $this->sort = 'newest';
    }

    /** @return array<string, mixed> */
    public function with(): array
    {
        $selectedProvince = $this->province !== ''
            ? DB::table('provinces')->where('name', $this->province)->first(['id', 'name'])
            : null;

        return [
            'provinces' => DB::table('provinces')->orderBy('sort_order')->orderBy('name')->pluck('name')->all(),
            'isKabul' => $selectedProvince?->name === 'کابل',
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
            'filteredProperties' => $this->filteredProperties,
        ];
    }

    public function render(): View
    {
        return view('livewire.public.home.property-index');
    }
}
