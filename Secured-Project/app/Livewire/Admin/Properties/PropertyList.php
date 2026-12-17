<?php

namespace App\Livewire\Admin\Properties;

use App\Services\AreaMeasurement;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/** @property-read LengthAwarePaginator<int, mixed> $filteredProperties */
#[Layout('layouts.admin')]
#[Title('لیست املاک | راهنمای معاملات عروج')]
class PropertyList extends Component
{
    use WithPagination;

    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
    }

    #[Url(history: true)]
    public string $search = '';

    #[Url(history: true)]
    public string $deal_type = '';

    #[Url(history: true)]
    public string $property_category = '';

    #[Url(history: true)]
    public string $status = '';

    /** @return LengthAwarePaginator<int, mixed> */
    public function getFilteredPropertiesProperty(): LengthAwarePaginator
    {
        $rows = DB::table('properties')->join('districts', 'districts.id', '=', 'properties.district_id')->join('provinces', 'provinces.id', '=', 'districts.province_id')
            ->when($this->search !== '', function ($query): void {
                $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], trim($this->search)).'%';
                $query->where(function ($where) use ($term): void {
                    $where->where('properties.title', 'like', $term)->orWhere('properties.owner_name', 'like', $term)->orWhere('properties.phone', 'like', $term)->orWhere('provinces.name', 'like', $term)->orWhere('districts.name', 'like', $term);
                });
            })
            ->when($this->deal_type !== '', fn ($query) => $query->where('properties.deal_type', $this->deal_type))
            ->when($this->property_category !== '', fn ($query) => $query->where('properties.property_category', $this->property_category))
            ->when($this->status !== '', fn ($query) => $query->where('properties.status', $this->status))
            ->whereNull('properties.deleted_at')->orderByDesc('properties.created_at')->select('properties.*', 'districts.name as district_name', 'provinces.name as province_name')->paginate(25);
        $pageRows = $rows->getCollection();
        $photos = DB::table('property_images')->whereIn('property_id', $pageRows->pluck('id'))->orderBy('sort_order')->get()->groupBy('property_id');
        $statusLabels = ['pending' => 'در انتظار بررسی', 'saved' => 'ذخیره شده', 'needs_edit' => 'نیاز به اصلاح', 'rejected' => 'رد شده', 'published' => 'منتشر شده'];

        $rows->setCollection($pageRows->map(fn ($property): array => [
            'id' => $property->id, 'title' => $property->title, 'deal_type' => $property->deal_type,
            'property_category' => $property->property_category === 'بلاک' ? 'واحد' : $property->property_category, 'location' => $property->province_name.'، '.$property->district_name.($property->station ? '، '.$property->station : ''),
            'area' => $property->area !== null ? number_format((float) $property->area) : '—', 'area_unit_label' => AreaMeasurement::label($property->area_unit ?? 'sqm'), 'rooms' => (string) ($property->rooms ?? '—'), 'floors' => (string) ($property->floors ?? '—'),
            'price' => number_format((float) $property->price), 'price_negotiable' => (bool) $property->price_negotiable,
            'owner_name' => $property->owner_name, 'phone' => $property->phone, 'status' => $property->status,
            'status_label' => $statusLabels[$property->status] ?? $property->status, 'photos' => $photos->get($property->id, collect())->map(fn ($photo): string => Storage::disk($photo->disk)->url($photo->path))->all(),
            'created_at' => $property->created_at,
        ]));

        return $rows;
    }

    public function setStatus(int $id, string $status): void
    {
        abort_unless(in_array($status, ['pending', 'published', 'saved', 'needs_edit', 'rejected'], true), 422);
        $property = DB::table('properties')->where('id', $id)->whereNull('deleted_at')->first(['title', 'status']);
        if (! $property || $property->status === $status) {
            return;
        }
        $now = now();
        DB::transaction(function () use ($id, $status, $property, $now): void {
            DB::table('properties')->where('id', $id)->update(['status' => $status, 'reviewed_by' => auth()->id(), 'reviewed_at' => $now, 'published_at' => $status === 'published' ? $now : null, 'updated_at' => $now]);
            DB::table('property_status_history')->insert(['property_id' => $id, 'changed_by' => auth()->id(), 'property_reference_snapshot' => Str::limit($property->title, 100, ''), 'old_status' => $property->status, 'new_status' => $status, 'changed_at' => $now, 'reason' => null, 'created_at' => $now, 'updated_at' => $now]);
        });
    }

    public function delete(int $id): void
    {
        DB::table('properties')->where('id', $id)->whereNull('deleted_at')->update(['deleted_at' => now(), 'updated_at' => now()]);
        session()->flash('success', 'ملک حذف شد.');
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'deal_type', 'property_category', 'status'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'deal_type', 'property_category', 'status']);
        $this->resetPage();
    }

    public function hasActiveFilters(): bool
    {
        return $this->search !== '' || $this->deal_type !== '' || $this->property_category !== '' || $this->status !== '';
    }

    public function render(): View
    {
        return view('livewire.admin.properties.property-list', ['filteredProperties' => $this->filteredProperties]);
    }
}
