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
#[Title('ملک‌های فروشی | راهنمای معاملات عروج')]
class SaleList extends Component
{
    #[Url(history: true)]
    public string $q = '';

    #[Url(history: true)]
    public string $province = '';

    #[Url(history: true)]
    public string $district = '';

    #[Url(history: true)]
    public string $nahia = '';

    #[Url(history: true)]
    public string $rooms = '';

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'province', 'district', 'nahia', 'rooms'], true)) {
            app(SearchPublicProperties::class)->record($this->searchFilters(), 'فروشی');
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
            'province' => $this->province,
            'district' => $this->district,
            'nahia' => $this->nahia,
            'rooms_min' => $this->rooms !== '' ? (int) $this->rooms : null,
            'rooms_max' => $this->rooms !== '' && $this->rooms !== '4' ? (int) $this->rooms : null,
        ];
    }

    /** @return array<int, array<string, mixed>> */
    public function getFilteredPropertiesProperty(): array
    {
        return app(SearchPublicProperties::class)->run($this->searchFilters(), 'فروشی')->all();
    }

    public function resetFilters(): void
    {
        $this->q = '';
        $this->province = '';
        $this->district = '';
        $this->nahia = '';
        $this->rooms = '';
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
                : DB::table('districts')->where('province_id', $selectedProvince->id)->where('type', 'district')->orderBy('name')->pluck('name', 'id')->all(),
            'nahias' => $selectedProvince?->name !== 'کابل'
                ? []
                : DB::table('districts')->where('province_id', $selectedProvince->id)->where('type', 'nahia')->orderBy('name')->pluck('name', 'id')->all(),
            'filteredProperties' => $this->filteredProperties,
        ];
    }

    public function render(): View
    {
        return view('livewire.public.home.sale-list');
    }
}
