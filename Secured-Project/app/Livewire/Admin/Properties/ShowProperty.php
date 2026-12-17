<?php

namespace App\Livewire\Admin\Properties;

use App\Services\AreaMeasurement;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('مشاهده ملک | راهنمای معاملات عروج')]
class ShowProperty extends Component
{
    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
    }

    public int $id;

    /** @var array<string, mixed> */
    public array $property = [];

    public function mount(int $id): void
    {
        $row = DB::table('properties')->join('districts', 'districts.id', '=', 'properties.district_id')->join('provinces', 'provinces.id', '=', 'districts.province_id')->where('properties.id', $id)->whereNull('properties.deleted_at')->first(['properties.*', 'districts.name as district_name', 'provinces.name as province_name']);
        if ($row === null) {
            abort(404);
        }
        $features = DB::table('feature_property')->join('features', 'features.id', '=', 'feature_property.feature_id')->where('property_id', $id)->orderBy('features.sort_order')->pluck('features.name')->all();
        $this->id = $id;
        $this->property = ['id' => $id, 'title' => $row->title, 'deal_type' => $row->deal_type, 'deed_type' => $row->deed_type, 'property_category' => $row->property_category === 'بلاک' ? 'واحد' : $row->property_category, 'area' => $row->area !== null ? number_format((float) $row->area) : '?', 'area_unit_label' => AreaMeasurement::label($row->area_unit ?? 'sqm'), 'floors' => $row->floors, 'rooms' => $row->rooms, 'floor_number' => $row->floor_number, 'price' => number_format((float) $row->price), 'price_words' => $row->price_words ?? '', 'price_negotiable' => (bool) $row->price_negotiable, 'province' => $row->province_name, 'district' => $row->district_name, 'station' => $row->station ?? '', 'address' => $row->address, 'features' => $features, 'bathrooms' => $row->bathrooms, 'toilets' => $row->toilets, 'details' => $row->details ?? '', 'owner_name' => $row->owner_name ?? '', 'phone' => $row->phone ?? '', 'whatsapp' => $row->whatsapp ?? '', 'photos' => DB::table('property_images')->where('property_id', $id)->orderBy('sort_order')->get()->map(fn ($image): string => Storage::disk($image->disk)->url($image->path))->all(), 'status_label' => $row->status];
    }

    public function showBuildingFields(): bool
    {
        return ! in_array($this->property['property_category'], ['دکان', 'زمین'], true);
    }

    public function render(): View
    {
        return view('livewire.admin.properties.show-property');
    }
}
