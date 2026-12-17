<?php

namespace App\Livewire\Public\Register;

use App\Services\AreaMeasurement;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.public')]
#[Title('ثبت ملک | رهنمای معاملات عروج')]
class RegisterProperty extends Component
{
    use WithFileUploads;

    /* ============ عکس‌ها ============ */
    public ?TemporaryUploadedFile $photo1 = null;

    public ?TemporaryUploadedFile $photo2 = null;

    public ?TemporaryUploadedFile $photo3 = null;

    /* ============ مشخصات اصلی ============ */
    #[Url]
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

    public string $mortgage_rent = '';

    public bool $price_negotiable = false;   // ← جدید

    /* ============ آدرس ============ */
    public string $province = '';

    public string $district = '';

    public string $nahia = '';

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

    public function showBuildingFields(): bool
    {
        return ! in_array($this->property_category, ['دکان', 'زمین']);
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
        $this->nahia = '';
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

    /* ============ ذخیره ============ */
    public function save(): void
    {
        abort_if(RateLimiter::increment('public-property-registration:'.request()->ip(), 60) > 3, 429);

        // ============ قوانین ============
        $rules = [
            /* عکس‌ها — اجباری، حداکثر ۵MB */
            'photo1' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'photo2' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'photo3' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',

            /* مشخصات اصلی */
            'deal_type' => 'required|in:کرایی,بیع وفا,فروشی',
            'title' => 'required|string|max:255',
            'property_category' => 'required|in:خانه,بلاک,زمین,آپارتمان,دکان',
            'area' => 'nullable|numeric|min:1|max:9999999999.99',
            'area_unit' => 'required|string|in:'.implode(',', array_keys(AreaMeasurement::options())),

            /* قیمت */
            'price' => 'required|numeric|min:1|max:9999999999999999.99',
            'price_words' => 'required|string|max:255',
            'price_negotiable' => 'boolean',   // ← جدید

            /* آدرس */
            'province' => 'required|string|exists:provinces,name',
            'district' => 'nullable|integer|exists:districts,id',
            'nahia' => 'nullable|integer|exists:districts,id',
            'station' => 'required|string|max:255',
            'address' => 'required|string|max:500',

            /* امکانات و توضیحات */
            'features' => 'required|array|min:1',
            'features.*' => 'required|string|exists:features,name',
            'details' => 'required|string|max:2000',

            /* مالک */
            'owner_name' => 'required|string|max:255',
            'phone' => ['required', 'regex:/^[\d۰-۹\s+()-]{8,}$/'],
            'whatsapp' => ['nullable', 'regex:/^[\d۰-۹\s+()-]{8,}$/'],
        ];

        // ============ فروشی → قباله اجباری ============
        if ($this->isSale()) {
            $rules['deed_type'] = 'required|in:شرعی,عرفی';
        }

        // ============ فیلدهای ساختمانی ============
        if ($this->showBuildingFields()) {
            $rules['floors'] = 'required|integer|min:0|max:65535';
            $rules['rooms'] = 'required|integer|min:1|max:65535';
            $rules['bathrooms'] = 'required|integer|min:0|max:65535';
            $rules['toilets'] = 'required|integer|min:0|max:65535';
        }

        if ($this->property_category === 'بلاک') {
            $rules['floor_number'] = 'nullable|integer|min:0|max:65535';
        }

        // ============ بیع وفا → کرایه اختیاری ============
        if ($this->isBuyBack()) {
            $rules['mortgage_rent'] = 'nullable|numeric|min:0|max:9999999999999999.99';
        }

        $validated = $this->validate($rules, $this->messages());
        $provinceId = DB::table('provinces')->where('name', $this->province)->value('id');
        $isKabul = $this->province === 'کابل';

        if (! $isKabul && $this->district === '') {
            $this->addError('district', 'ولسوالی را انتخاب کنید.');

            return;
        }

        if ($isKabul && $this->district === '' && $this->nahia === '') {
            $this->addError('nahia', 'یک ولسوالی یا ناحیه را انتخاب کنید.');

            return;
        }

        if ($isKabul && $this->district !== '' && $this->nahia !== '') {
            $this->addError('nahia', 'فقط یکی از ولسوالی یا ناحیه را انتخاب کنید.');

            return;
        }

        $selectedLocationId = (int) ($isKabul ? ($this->district !== '' ? $this->district : $this->nahia) : $this->district);
        $selectedLocationType = $isKabul && $this->nahia !== '' ? 'nahia' : 'district';

        if (! DB::table('districts')->where('id', $selectedLocationId)->where('province_id', $provinceId)->where('type', $selectedLocationType)->exists()) {
            $this->addError('district', 'ولسوالی یا ناحیه با ولایت انتخاب‌شده مطابقت ندارد.');

            return;
        }

        $featureIds = DB::table('features')->whereIn('name', $this->features)->where('is_active', true)->pluck('id')->all();
        $photoPaths = collect([$this->photo1, $this->photo2, $this->photo3])
            ->filter()
            ->map(function (TemporaryUploadedFile $photo): string {
                $path = $photo->store('properties', 'public');
                if ($path === false) {
                    throw new \RuntimeException('Unable to store submitted property photo.');
                }

                return $path;
            })
            ->all();
        $now = now();
        $area = filled($validated['area'] ?? null) ? (float) $validated['area'] : null;

        DB::transaction(function () use ($validated, $featureIds, $photoPaths, $now, $area, $selectedLocationId): void {
            $propertyId = DB::table('properties')->insertGetId([
                'district_id' => $selectedLocationId,
                'created_by' => null,
                'created_via' => 'public_form',
                'status' => 'pending',
                'submitted_at' => $now,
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
                'currency' => 'AFN',
                'price_words' => $validated['price_words'],
                'price_negotiable' => $validated['price_negotiable'],
                'mortgage_rent' => ($validated['mortgage_rent'] ?? '') !== '' ? $validated['mortgage_rent'] : null,
                'station' => $validated['station'],
                'address' => $validated['address'],
                'details' => $validated['details'],
                'owner_name' => $validated['owner_name'],
                'phone' => $validated['phone'],
                'whatsapp' => $validated['whatsapp'] !== '' ? $validated['whatsapp'] : null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('property_status_history')->insert([
                'property_id' => $propertyId,
                'property_reference_snapshot' => Str::limit($validated['title'], 100, ''),
                'old_status' => null,
                'new_status' => 'pending',
                'changed_at' => $now,
                'reason' => 'Public property submission',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('feature_property')->insert(array_map(
                static fn (int $featureId): array => ['property_id' => $propertyId, 'feature_id' => $featureId],
                $featureIds,
            ));

            foreach ($photoPaths as $sortOrder => $path) {
                DB::table('property_images')->insert([
                    'property_id' => $propertyId,
                    'disk' => 'public',
                    'path' => $path,
                    'sort_order' => $sortOrder,
                    'is_primary' => $sortOrder === 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        session()->flash('success', 'ملک شما با موفقیت ثبت شد. پس از بررسی توسط تیم عروج، در فهرست نمایش داده می‌شود.');
        $this->reset();
    }

    /* ============ پیام‌های خطا — دری/فارسی و مربوط به فیلد ============ */
    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            /* عکس‌ها */
            'photo1.required' => 'لطفاً عکس شماره ۱ ملک را انتخاب کنید.',
            'photo1.image' => 'فایل عکس ۱ باید تصویر باشد.',
            'photo1.mimes' => 'فرمت عکس ۱ باید JPG، PNG یا WebP باشد.',
            'photo1.max' => 'حجم عکس ۱ باید کمتر از ۵MB باشد.',
            'photo2.required' => 'لطفاً عکس شماره ۲ ملک را انتخاب کنید.',
            'photo2.image' => 'فایل عکس ۲ باید تصویر باشد.',
            'photo2.mimes' => 'فرمت عکس ۲ باید JPG، PNG یا WebP باشد.',
            'photo2.max' => 'حجم عکس ۲ باید کمتر از ۵MB باشد.',
            'photo3.required' => 'لطفاً عکس شماره ۳ ملک را انتخاب کنید.',
            'photo3.image' => 'فایل عکس ۳ باید تصویر باشد.',
            'photo3.mimes' => 'فرمت عکس ۳ باید JPG، PNG یا WebP باشد.',
            'photo3.max' => 'حجم عکس ۳ باید کمتر از ۵MB باشد.',

            /* مشخصات اصلی */
            'deal_type.required' => 'نوع معامله را انتخاب کنید.',
            'deal_type.in' => 'نوع معامله معتبر نیست.',
            'deed_type.required' => 'نوعیت قباله را انتخاب کنید.',
            'deed_type.in' => 'نوعیت قباله معتبر نیست.',
            'title.required' => 'عنوان ملک را وارد کنید.',
            'title.max' => 'عنوان ملک طولانی است.',
            'property_category.required' => 'دسته ملک را انتخاب کنید.',
            'property_category.in' => 'دسته ملک معتبر نیست.',
            'area.numeric' => 'متراژ باید عدد باشد.',
            'area.min' => 'متراژ باید حداقل ۱ باشد.',

            /* قیمت */
            'price.required' => 'قیمت را وارد کنید.',
            'price.numeric' => 'قیمت باید عدد باشد.',
            'price.min' => 'قیمت معتبر وارد کنید.',
            'price_words.required' => 'مبلغ به حروف را وارد کنید.',
            'price_words.max' => 'مبلغ به حروف طولانی است.',

            /* آدرس */
            'province.required' => 'ولایت را انتخاب کنید.',
            'district.required' => 'ناحیه را انتخاب کنید.',
            'station.required' => 'ساحه یا ایستگاه را وارد کنید.',
            'station.max' => 'ساحه یا ایستگاه طولانی است.',
            'address.required' => 'آدرس توضیحی را وارد کنید.',
            'address.max' => 'آدرس توضیحی طولانی است.',

            /* امکانات و توضیحات */
            'features.required' => 'حداقل یک امکان را انتخاب کنید.',
            'features.min' => 'حداقل یک امکان را انتخاب کنید.',
            'floors.required' => 'تعداد منزل را وارد کنید.',
            'floors.numeric' => 'تعداد منزل باید عدد باشد.',
            'floors.min' => 'تعداد منزل معتبر وارد کنید.',
            'rooms.required' => 'تعداد اتاق را وارد کنید.',
            'rooms.numeric' => 'تعداد اتاق باید عدد باشد.',
            'rooms.min' => 'تعداد اتاق معتبر وارد کنید.',
            'bathrooms.required' => 'تعداد حمام را وارد کنید.',
            'bathrooms.numeric' => 'تعداد حمام باید عدد باشد.',
            'bathrooms.min' => 'تعداد حمام معتبر وارد کنید.',
            'toilets.required' => 'تعداد تشناب را وارد کنید.',
            'toilets.numeric' => 'تعداد تشناب باید عدد باشد.',
            'toilets.min' => 'تعداد تشناب معتبر وارد کنید.',
            'details.required' => 'جزئیات بیشتر را وارد کنید.',
            'details.max' => 'جزئیات طولانی است.',

            /* مالک */
            'owner_name.required' => 'نام مالک را وارد کنید.',
            'owner_name.max' => 'نام مالک طولانی است.',
            'phone.required' => 'شماره تماس را وارد کنید.',
            'phone.regex' => 'شماره تماس معتبر وارد کنید.',
            'whatsapp.regex' => 'شماره واتساپ معتبر وارد کنید.',
        ];
    }

    /** @return array<string, mixed> */
    public function with(): array
    {
        $selectedProvince = $this->province !== ''
            ? DB::table('provinces')->where('name', $this->province)->first(['id', 'name'])
            : null;

        return [
            'provinces' => DB::table('provinces')->orderBy('sort_order')->orderBy('id')->get(),
            'isKabul' => $selectedProvince?->name === 'کابل',
            'districts' => $selectedProvince === null
                ? collect()
                : DB::table('districts')->where('province_id', $selectedProvince->id)->where('type', 'district')->orderBy('name')->get(),
            'nahias' => $selectedProvince?->name !== 'کابل'
                ? collect()
                : DB::table('districts')->where('province_id', $selectedProvince->id)->where('type', 'nahia')->orderBy('name')->get(),
            'featureOptions' => DB::table('features')->where('is_active', true)->orderBy('sort_order')->pluck('name')->all(),
        ];
    }

    public function render(): View
    {
        return view('livewire.public.register.register-property');
    }
}
