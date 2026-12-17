<?php

namespace App\Livewire\Admin\Properties;

use App\Services\AreaMeasurement;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use RuntimeException;

#[Layout('layouts.admin')]
#[Title('ثبت ملک | رهنمای معاملات عروج')]
class PropertyForm extends Component
{
    use WithFileUploads;

    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
    }

    /* ============ عکس‌ها ============ */
    public ?TemporaryUploadedFile $photo1 = null;

    public ?TemporaryUploadedFile $photo2 = null;

    public ?TemporaryUploadedFile $photo3 = null;

    /* ============ عکس‌های موجود (حالت ویرایش) ============ */
    /** @var array<int, string> */
    public array $existingPhotos = [];

    /* ============ مشخصات اصلی ============ */
    #[Url]
    public string $type = '';

    public string $deal_type = '';

    public string $deed_type = '';

    public string $title = '';

    public string $property_category = '';

    public string $area = '';

    public string $area_unit = 'sqm';

    public string $floors = '';

    public string $rooms = '';

    public string $floor_number = '';

    /* ============ قیمت ============ */
    public string $price = '';

    public string $price_words = '';

    public bool $price_negotiable = false;

    public string $mortgage_rent = '';

    /* ============ آدرس ============ */
    public string $province = '';

    public string $district = '';

    public string $station = '';

    public string $address = '';

    /* ============ امکانات ============ */
    /** @var array<int, string> */
    public array $features = [];

    public string $bathrooms = '';

    public string $toilets = '';

    public string $details = '';

    /* ============ مالک ============ */
    public string $owner_name = '';

    public string $phone = '';

    public string $whatsapp = '';

    /* ============ حالت ویرایش ============ */
    public ?int $editId = null;

    public bool $isEditMode = false;

    /* ============ Computed ============ */
    public function isSale(): bool
    {
        return $this->deal_type === 'فروشی';
    }

    public function isRent(): bool
    {
        return $this->deal_type === 'کرایی';
    }

    public function isBuyBack(): bool
    {
        return $this->deal_type === 'بیع وفا';
    }

    /**
     * آیا فیلدهای ساختمانی نمایش داده شوند؟
     * برای «دکان» و «زمین» → خیر
     * برای بقیه → بله
     */
    public function showBuildingFields(): bool
    {
        return ! in_array($this->property_category, ['دکان', 'زمین']);
    }

    /* ============ Mount ============ */
    public function mount(?int $id = null): void
    {
        if ($id) {
            $this->editId = $id;
            $this->isEditMode = true;
            $this->loadEditData($id);
        } else {
            if ($this->type) {
                $this->deal_type = match ($this->type) {
                    'sale' => 'فروشی',
                    'rent' => 'کرایی',
                    'buyback' => 'بیع وفا',
                    'buy' => 'فروشی',
                    default => '',
                };
            }
        }
    }

    private function loadEditData(int $id): void
    {
        $property = DB::table('properties')
            ->join('districts', 'districts.id', '=', 'properties.district_id')
            ->join('provinces', 'provinces.id', '=', 'districts.province_id')
            ->where('properties.id', $id)
            ->whereNull('properties.deleted_at')
            ->select('properties.*', 'provinces.name as province_name')
            ->first();

        if ($property === null) {
            abort(404);
        }

        foreach (['deal_type', 'deed_type', 'title', 'property_category', 'area', 'area_unit', 'floors', 'rooms', 'floor_number', 'price', 'price_words', 'price_negotiable', 'mortgage_rent', 'station', 'address', 'bathrooms', 'toilets', 'details', 'owner_name', 'phone', 'whatsapp'] as $field) {
            $this->{$field} = $property->{$field} ?? '';
        }
        $this->area_unit = $property->area_unit ?? 'sqm';

        $this->province = $property->province_name;
        $this->district = (string) $property->district_id;
        $this->features = DB::table('features')
            ->join('feature_property', 'feature_property.feature_id', '=', 'features.id')
            ->where('feature_property.property_id', $id)
            ->pluck('features.name')
            ->all();
        $this->existingPhotos = DB::table('property_images')
            ->where('property_id', $id)
            ->orderBy('sort_order')
            ->pluck('path')
            ->all();
    }

    /* ============ Reactivity ============ */
    public function updatedDealType(): void
    {
        $this->deed_type = '';
        $this->mortgage_rent = '';
    }

    public function updatedProvince(): void
    {
        $this->district = '';
    }

    public function updatedPropertyCategory(): void
    {
        if ($this->property_category !== 'بلاک') {
            $this->floor_number = '';
        }

        if (in_array($this->property_category, ['دکان', 'زمین'])) {
            $this->rooms = '';
            $this->floors = '';
            $this->floor_number = '';
            $this->bathrooms = '';
            $this->toilets = '';
        }
    }

    /* ============ عکس‌ها ============ */
    public function removePhoto(int $index): void
    {
        $this->{'photo'.$index} = null;
    }

    public function removeExistingPhoto(int $index): void
    {
        if (isset($this->existingPhotos[$index])) {
            unset($this->existingPhotos[$index]);
            $this->existingPhotos = array_values($this->existingPhotos);
        }
    }

    /* ============ ذخیره ============ */
    public function save(): void
    {
        $rules = [
            'photo1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'photo2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'photo3' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',

            'deal_type' => 'required|in:کرایی,بیع وفا,فروشی',
            'title' => 'required|string|max:255',
            'property_category' => 'required|in:خانه,بلاک,زمین,آپارتمان,دکان',
            'area' => 'nullable|numeric|min:1|max:9999999999.99',
            'area_unit' => 'required|string|in:'.implode(',', array_keys(AreaMeasurement::options())),

            'price' => 'required|numeric|min:1|max:9999999999999999.99',
            'price_words' => 'required|string|max:255',
            'price_negotiable' => 'boolean',

            'province' => 'required|string|exists:provinces,name',
            'district' => 'required|integer|exists:districts,id',
            'station' => 'required|string|max:255',
            'address' => 'required|string|max:500',

            'features' => 'required|array|min:1',
            'features.*' => 'required|string|exists:features,name',
            'details' => 'required|string|max:2000',

            'owner_name' => 'required|string|max:255',
            'phone' => ['required', 'regex:/^[\d۰-۹\s+()-]{8,}$/'],
            'whatsapp' => ['nullable', 'regex:/^[\d۰-۹\s+()-]{8,}$/'],
        ];

        if ($this->isSale()) {
            $rules['deed_type'] = 'required|in:شرعی,عرفی';
        }

        if ($this->showBuildingFields()) {
            $rules['floors'] = 'required|integer|min:0|max:65535';
            $rules['rooms'] = 'required|integer|min:1|max:65535';
            $rules['bathrooms'] = 'required|integer|min:0|max:65535';
            $rules['toilets'] = 'required|integer|min:0|max:65535';
        }

        if ($this->property_category === 'بلاک') {
            $rules['floor_number'] = 'nullable|integer|min:0|max:65535';
        }

        if ($this->isBuyBack()) {
            $rules['mortgage_rent'] = 'nullable|numeric|min:0|max:9999999999999999.99';
        }

        $validated = $this->validate($rules, $this->messages());
        $provinceId = DB::table('provinces')->where('name', $this->province)->value('id');

        if (! DB::table('districts')->where('id', $this->district)->where('province_id', $provinceId)->exists()) {
            $this->addError('district', 'ولسوالی یا ناحیه با ولایت انتخاب‌شده مطابقت ندارد.');

            return;
        }

        $featureIds = DB::table('features')->whereIn('name', $this->features)->where('is_active', true)->pluck('id')->all();
        $now = now();
        $photosToAdd = collect([$this->photo1, $this->photo2, $this->photo3])->filter();
        $storedPhotos = $photosToAdd->map(function (TemporaryUploadedFile $photo): string {
            $path = $photo->store('properties', 'public');
            if ($path === false) {
                throw new RuntimeException('Unable to store property photo.');
            }

            return $path;
        })->all();

        $area = filled($validated['area'] ?? null) ? (float) $validated['area'] : null;

        DB::transaction(function () use ($validated, $featureIds, $storedPhotos, $now, $area): void {
            $values = [
                'district_id' => (int) $validated['district'],
                'created_by' => auth()->id(),
                'created_via' => 'admin',
                'deal_type' => $validated['deal_type'],
                'deed_type' => $validated['deed_type'] ?? null,
                'title' => $validated['title'],
                'property_category' => $validated['property_category'],
                'area' => $area,
                'area_unit' => $validated['area_unit'],
                'area_sqm' => $area !== null ? AreaMeasurement::toSquareMeters($area, $validated['area_unit']) : null,
                'floors' => $validated['floors'] ?? null,
                'rooms' => $validated['rooms'] ?? null,
                'floor_number' => $this->property_category === 'بلاک' && ($validated['floor_number'] ?? '') !== '' ? $validated['floor_number'] : null,
                'bathrooms' => $validated['bathrooms'] ?? null,
                'toilets' => $validated['toilets'] ?? null,
                'price' => $validated['price'],
                'price_words' => $validated['price_words'],
                'price_negotiable' => $validated['price_negotiable'],
                'mortgage_rent' => ($validated['mortgage_rent'] ?? '') !== '' ? $validated['mortgage_rent'] : null,
                'station' => $validated['station'],
                'address' => $validated['address'],
                'details' => $validated['details'],
                'owner_name' => $validated['owner_name'],
                'phone' => $validated['phone'],
                'whatsapp' => $validated['whatsapp'] !== '' ? $validated['whatsapp'] : null,
                'updated_at' => $now,
            ];

            if ($this->isEditMode && $this->editId) {
                DB::table('properties')->where('id', $this->editId)->update($values);
                $propertyId = $this->editId;
            } else {
                $propertyId = DB::table('properties')->insertGetId($values + [
                    'status' => 'published',
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => $now,
                    'published_at' => $now,
                    'submitted_at' => $now,
                    'created_at' => $now,
                ]);
                DB::table('property_status_history')->insert([
                    'property_id' => $propertyId,
                    'changed_by' => auth()->id(),
                    'property_reference_snapshot' => Str::limit($validated['title'], 100, ''),
                    'old_status' => null,
                    'new_status' => 'published',
                    'changed_at' => $now,
                    'reason' => 'Admin property registration',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            DB::table('feature_property')->where('property_id', $propertyId)->delete();

            if ($featureIds !== []) {
                DB::table('feature_property')->insert(array_map(
                    static fn (int $featureId): array => ['property_id' => $propertyId, 'feature_id' => $featureId],
                    $featureIds,
                ));
            }

            if ($this->isEditMode) {
                $removedPhotos = DB::table('property_images')
                    ->where('property_id', $propertyId)
                    ->whereNotIn('path', $this->existingPhotos)
                    ->pluck('path');
                DB::table('property_images')->where('property_id', $propertyId)->whereNotIn('path', $this->existingPhotos)->delete();
                Storage::disk('public')->delete($removedPhotos->all());
            }

            foreach ([...($this->isEditMode ? $this->existingPhotos : []), ...$storedPhotos] as $sortOrder => $path) {
                DB::table('property_images')->updateOrInsert(
                    ['property_id' => $propertyId, 'sort_order' => $sortOrder],
                    ['disk' => 'public', 'path' => $path, 'is_primary' => $sortOrder === 0, 'updated_at' => $now, 'created_at' => $now],
                );
            }
        });

        $this->existingPhotos = [];

        $message = $this->isEditMode
            ? 'ملک با موفقیت به‌روزرسانی شد.'
            : 'ملک با موفقیت ثبت شد.';

        session()->flash('success', $message);

        if (! $this->isEditMode) {
            $this->reset();
        }
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'photo1.image' => 'لطفاً فقط عکس انتخاب کنید.',
            'photo1.mimes' => 'فرمت عکس باید JPG، PNG یا WebP باشد.',
            'photo1.max' => 'حجم عکس ۱ باید کمتر از ۱۰MB باشد.',
            'photo2.image' => 'لطفاً فقط عکس انتخاب کنید.',
            'photo2.mimes' => 'فرمت عکس باید JPG، PNG یا WebP باشد.',
            'photo2.max' => 'حجم عکس ۲ باید کمتر از ۱۰MB باشد.',
            'photo3.image' => 'لطفاً فقط عکس انتخاب کنید.',
            'photo3.mimes' => 'فرمت عکس باید JPG، PNG یا WebP باشد.',
            'photo3.max' => 'حجم عکس ۳ باید کمتر از ۱۰MB باشد.',

            'deal_type.required' => 'نوع معامله را انتخاب کنید.',
            'deed_type.required' => 'نوعیت قباله را انتخاب کنید.',
            'title.required' => 'عنوان ملک را وارد کنید.',
            'property_category.required' => 'دسته ملک را انتخاب کنید.',
            'area.numeric' => 'متراژ معتبر وارد کنید.',
            'area.min' => 'متراژ معتبر وارد کنید.',

            'price.required' => 'قیمت را وارد کنید.',
            'price.numeric' => 'قیمت معتبر وارد کنید.',
            'price.min' => 'قیمت معتبر وارد کنید.',
            'price_words.required' => 'مبلغ به حروف را وارد کنید.',

            'province.required' => 'ولایت را انتخاب کنید.',
            'district.required' => 'ناحیه را انتخاب کنید.',
            'station.required' => 'ساحه یا ایستگاه را وارد کنید.',
            'address.required' => 'آدرس توضیحی را وارد کنید.',

            'features.required' => 'حداقل یک امکان را انتخاب کنید.',
            'features.min' => 'حداقل یک امکان را انتخاب کنید.',
            'floors.required' => 'تعداد منزل را وارد کنید.',
            'floors.numeric' => 'تعداد منزل معتبر وارد کنید.',
            'rooms.required' => 'تعداد اتاق را وارد کنید.',
            'rooms.numeric' => 'تعداد اتاق معتبر وارد کنید.',
            'bathrooms.required' => 'تعداد حمام را وارد کنید.',
            'bathrooms.numeric' => 'تعداد حمام معتبر وارد کنید.',
            'toilets.required' => 'تعداد تشناب را وارد کنید.',
            'toilets.numeric' => 'تعداد تشناب معتبر وارد کنید.',
            'details.required' => 'جزئیات بیشتر را وارد کنید.',

            'owner_name.required' => 'نام مالک را وارد کنید.',
            'phone.required' => 'شماره تماس مالک را وارد کنید.',
            'phone.regex' => 'شماره تماس مالک معتبر وارد کنید.',
            'whatsapp.regex' => 'شماره واتساپ معتبر وارد کنید.',
        ];
    }

    /** @return array<string, mixed> */
    public function with(): array
    {
        return [
            'provinces' => DB::table('provinces')->orderBy('sort_order')->orderBy('id')->get(),
            'districts' => DB::table('districts')
                ->when($this->province !== '', fn ($query) => $query->where('province_id', DB::table('provinces')->where('name', $this->province)->value('id')))
                ->orderBy('type')
                ->orderBy('name')
                ->get(),
            'featureOptions' => DB::table('features')->where('is_active', true)->orderBy('sort_order')->pluck('name')->all(),
        ];
    }

    public function render(): View
    {
        return view('livewire.admin.properties.property-form');
    }
}
