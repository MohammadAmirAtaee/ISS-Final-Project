<?php

namespace App\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use stdClass;

class SearchPublicProperties
{
    /** @param array<string, mixed> $filters
     * @return Collection<int, array<string, mixed>>
     */
    public function run(array $filters, ?string $forcedDealType = null): Collection
    {
        $query = $this->query($filters, $forcedDealType);

        $rows = $query
            ->orderBy(...$this->sortOrder((string) ($filters['sort'] ?? 'newest')))
            ->orderBy('properties.id', 'desc')
            ->limit(100)
            ->get();

        if ($rows->isEmpty()) {
            return collect();
        }

        $propertyIds = $rows->pluck('id')->all();
        $images = DB::table('property_images')
            ->whereIn('property_id', $propertyIds)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('property_id');
        $features = DB::table('feature_property')
            ->join('features', 'features.id', '=', 'feature_property.feature_id')
            ->whereIn('feature_property.property_id', $propertyIds)
            ->orderBy('features.sort_order')
            ->get(['feature_property.property_id', 'features.name'])
            ->groupBy('property_id');

        return $rows->map(function (stdClass $property) use ($images, $features): array {
            $imageRows = $images->get($property->id, collect())->all();
            $featureNames = $features->get($property->id, collect())->pluck('name')->all();

            return $this->propertyCard($property, $imageRows, $featureNames);
        });
    }

    /**
     * @param  array<int, stdClass>  $imageRows
     * @param  array<int, mixed>  $featureNames
     * @return array<string, mixed>
     */
    private function propertyCard(stdClass $property, array $imageRows, array $featureNames): array
    {
        $imageUrls = array_map(
            fn (stdClass $image): string => Storage::disk($image->disk)->url($image->path),
            $imageRows,
        );
        $dealTypeLabel = (string) $property->deal_type;
        $dealTypeKey = match ($dealTypeLabel) {
            'کرایی' => 'rent',
            'بیع وفا' => 'mortgage',
            'خرید' => 'purchase',
            default => 'sale',
        };
        $price = (float) $property->price;
        $priceLabel = number_format($price, 0);

        return [
            'id' => (int) $property->id,
            'title' => $property->title,
            'deal_type' => $dealTypeKey,
            'deal_type_label' => $dealTypeLabel,
            'location' => $property->province_name.', '.$property->district_name.($property->station ? ', '.$property->station : ''),
            'province' => $property->province_name,
            'district' => (string) $property->district_id,
            'district_name' => $property->district_name,
            'image' => $imageUrls[0] ?? asset('images/property-placeholder.svg'),
            'images' => $imageUrls !== [] ? $imageUrls : [asset('images/property-placeholder.svg')],
            'photo_count' => count($imageUrls),
            'area' => $property->area,
            'area_unit_label' => AreaMeasurement::label($property->area_unit ?? 'sqm'),
            'rooms' => $property->rooms ?? 0,
            'floors' => $property->floors ?? 0,
            'floor_number' => $property->floor_number,
            'bathrooms' => $property->bathrooms ?? 0,
            'toilets' => $property->toilets ?? 0,
            'features' => $featureNames,
            'price' => $priceLabel,
            'price_label' => $priceLabel,
            'price_raw' => $price,
            'price_note' => $dealTypeKey === 'rent' ? 'در ماه' : ($property->price_negotiable ? 'قابل مذاکره' : ''),
            'price_negotiable' => (bool) $property->price_negotiable,
            'deed_type' => $property->deed_type ?? '—',
            'property_category' => $property->property_category === 'بلاک' ? 'واحد' : $property->property_category,
            'description' => $property->details ?? '',
            'address' => $property->address,
            'owner_name' => $property->owner_name,
            'phone' => $property->contact_is_public ? $property->phone : null,
            'created_at' => $property->created_at,
            'published_at' => $property->published_at,
        ];
    }

    /** @return array<string, mixed>|null */
    public function findPublished(int $id): ?array
    {
        return $this->run(['id' => $id])->first();
    }

    /** @param array<string, mixed> $filters */
    public function record(array $filters, ?string $forcedDealType = null): void
    {
        $query = $this->query($filters, $forcedDealType);
        $resultCount = (clone $query)->count();
        $impressionIds = (clone $query)
            ->orderBy(...$this->sortOrder((string) ($filters['sort'] ?? 'newest')))
            ->orderBy('properties.id', 'desc')
            ->limit(50)
            ->pluck('properties.id');

        $province = filled($filters['province'] ?? null)
            ? DB::table('provinces')->where('name', $filters['province'])->first(['id', 'name'])
            : null;
        $selectedLocationId = $filters['district'] ?? $filters['nahia'] ?? null;
        $district = filled($selectedLocationId)
            ? DB::table('districts')->where('id', $selectedLocationId)->first(['id', 'name'])
            : null;
        $now = now();
        $eventUuid = (string) Str::uuid();
        $sessionId = session()->getId();

        $eventId = DB::table('property_search_events')->insertGetId([
            'event_uuid' => $eventUuid,
            'visitor_key' => hash('sha256', request()->ip().'|'.request()->userAgent()),
            'session_key' => hash('sha256', $sessionId),
            'searched_at' => $now,
            'query_text' => filled($filters['q'] ?? null) ? Str::limit((string) $filters['q'], 255, '') : null,
            'province_id' => $province?->id,
            'district_id' => $district?->id,
            'province_name_snapshot' => $province?->name,
            'district_name_snapshot' => $district?->name,
            'property_category' => $filters['property_category'] ?? null,
            'deal_type' => $forcedDealType ?? ($filters['deal_type'] ?? null),
            'rooms_min' => $filters['rooms_min'] ?? null,
            'rooms_max' => $filters['rooms_max'] ?? null,
            'price_min' => $filters['price_min'] ?? null,
            'price_max' => $filters['price_max'] ?? null,
            'area_min' => $filters['area_min'] ?? null,
            'area_max' => $filters['area_max'] ?? null,
            'currency' => 'AFN',
            'sort_key' => $filters['sort'] ?? null,
            'result_count' => $resultCount,
            'additional_filters' => json_encode(array_intersect_key($filters, array_flip(['deed_type', 'features', 'nahia'])), JSON_UNESCAPED_UNICODE),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        if ($impressionIds->isNotEmpty()) {
            DB::table('property_search_impressions')->insert($impressionIds
                ->values()
                ->map(fn (int $propertyId, int $index): array => [
                    'search_event_id' => $eventId,
                    'property_id' => $propertyId,
                    'property_reference_snapshot' => (string) $propertyId,
                    'position' => $index + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
                ->all());
        }
    }

    /** @param array<string, mixed> $filters */
    private function query(array $filters, ?string $forcedDealType = null): Builder
    {
        return DB::table('properties')
            ->join('districts', 'districts.id', '=', 'properties.district_id')
            ->join('provinces', 'provinces.id', '=', 'districts.province_id')
            ->where('properties.status', 'published')
            ->whereNull('properties.deleted_at')
            ->when(isset($filters['id']), fn (Builder $query) => $query->where('properties.id', $filters['id']))
            ->when($forcedDealType !== null, fn (Builder $query) => $query->where('properties.deal_type', $forcedDealType))
            ->when($forcedDealType === null && filled($filters['deal_type'] ?? null), fn (Builder $query) => $query->where('properties.deal_type', $filters['deal_type']))
            ->when(filled($filters['q'] ?? null), function (Builder $query) use ($filters): void {
                $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], (string) $filters['q']).'%';
                $query->where(function (Builder $search) use ($term): void {
                    $search->where('properties.title', 'like', $term)
                        ->orWhere('properties.address', 'like', $term)
                        ->orWhere('properties.station', 'like', $term)
                        ->orWhere('properties.details', 'like', $term)
                        ->orWhere('provinces.name', 'like', $term)
                        ->orWhere('districts.name', 'like', $term);
                });
            })
            ->when(filled($filters['province'] ?? null), fn (Builder $query) => $query->where('provinces.name', $filters['province']))
            ->when(filled($filters['district'] ?? null) || filled($filters['nahia'] ?? null), function (Builder $query) use ($filters): void {
                $locationIds = collect([$filters['district'] ?? null, $filters['nahia'] ?? null])
                    ->filter(fn (mixed $locationId): bool => is_numeric($locationId))
                    ->map(fn (mixed $locationId): int => (int) $locationId)
                    ->unique()
                    ->values()
                    ->all();

                $query->whereIn('districts.id', $locationIds);
            })
            ->when(filled($filters['property_category'] ?? null), fn (Builder $query) => $query->where('properties.property_category', $filters['property_category']))
            ->when(filled($filters['deed_type'] ?? null), fn (Builder $query) => $query->where('properties.deed_type', $filters['deed_type']))
            ->when(is_numeric($filters['rooms_min'] ?? $filters['rooms'] ?? null), fn (Builder $query) => $query->where('properties.rooms', '>=', (int) ($filters['rooms_min'] ?? $filters['rooms'])))
            ->when(is_numeric($filters['rooms_max'] ?? null), fn (Builder $query) => $query->where('properties.rooms', '<=', (int) $filters['rooms_max']))
            ->when(is_numeric($filters['price_min'] ?? null), fn (Builder $query) => $query->where('properties.price', '>=', (float) $filters['price_min']))
            ->when(is_numeric($filters['price_max'] ?? null), fn (Builder $query) => $query->where('properties.price', '<=', (float) $filters['price_max']))
            ->when(is_numeric($filters['area_min'] ?? null), fn (Builder $query) => $query->where('properties.area_sqm', '>=', (float) $filters['area_min']))
            ->when(is_numeric($filters['area_max'] ?? null), fn (Builder $query) => $query->where('properties.area_sqm', '<=', (float) $filters['area_max']))
            ->when(is_array($filters['features'] ?? null) && $filters['features'] !== [], function (Builder $query) use ($filters): void {
                foreach ($filters['features'] as $feature) {
                    $query->whereExists(function ($subquery) use ($feature): void {
                        $subquery->selectRaw('1')
                            ->from('feature_property')
                            ->join('features', 'features.id', '=', 'feature_property.feature_id')
                            ->whereColumn('feature_property.property_id', 'properties.id')
                            ->where('features.name', $feature);
                    });
                }
            })
            ->select([
                'properties.id', 'properties.title', 'properties.deal_type', 'properties.deed_type',
                'properties.property_category', 'properties.area', 'properties.area_unit', 'properties.floors', 'properties.rooms',
                'properties.floor_number', 'properties.bathrooms', 'properties.toilets', 'properties.price',
                'properties.price_negotiable', 'properties.details', 'properties.station', 'properties.address',
                'properties.owner_name', 'properties.phone', 'properties.contact_is_public', 'properties.created_at',
                'properties.published_at', 'districts.id as district_id', 'districts.name as district_name',
                'provinces.name as province_name',
            ]);
    }

    /** @return array{0: string, 1: 'asc'|'desc'} */
    private function sortOrder(string $sort): array
    {
        return match ($sort) {
            'oldest' => ['properties.created_at', 'asc'],
            'priceLow' => ['properties.price', 'asc'],
            'priceHigh' => ['properties.price', 'desc'],
            'areaHigh' => ['properties.area_sqm', 'desc'],
            default => ['properties.created_at', 'desc'],
        };
    }
}
