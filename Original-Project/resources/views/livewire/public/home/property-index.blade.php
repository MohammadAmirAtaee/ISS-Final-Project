<div>

    {{-- ==================== HERO کوچک ==================== --}}
    <section class="hero" style="min-height: 400px; padding: 140px 0 60px;">
        <div class="hero-media">
            <div class="hero-slide active">
                <img src="{{ asset('images/hero-1.jpg') }}" alt="همه ملک‌ها">
            </div>
        </div>
        <div class="wrap">
            <div class="hero-content">
                <div class="eyebrow">همه ملک‌ها</div>
                <h1>فهرست کامل ملک‌های <span>عروج</span></h1>
                <p>با فیلترهای پیشرفته، ملک مناسب خود را سریع‌تر پیدا کنید.</p>
            </div>
        </div>
    </section>

    {{-- ==================== FILTERS ==================== --}}
    <section class="section" style="padding-top: 40px;">
        <div class="wrap">
            @unless($search_submitted)
            <div class="card" style="padding: 20px; margin-bottom: 24px;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px;">

                    {{-- جستجو --}}
                    <div class="filter-field" style="grid-column: 1 / -1;">
                        <label>جستجو</label>
                        <input type="search" wire:model.live.debounce.700ms="q" placeholder="عنوان یا موقعیت ملک...">
                    </div>

                    {{-- نوعیت --}}
                    <div class="filter-field">
                        <label>نوعیت معامله</label>
                        <select wire:model.live="deal_type">
                            <option value="">همه</option>
                            <option value="فروشی">فروشی</option>
                            <option value="کرایی">کرایی</option>
                            <option value="بیع وفا">بیع وفا</option>
                        </select>
                    </div>

                    <div class="filter-field">
                        <label>نوع ملک</label>
                        <select wire:model.live="property_category">
                            <option value="">همه نوع‌های ملک</option>
                            @foreach(['خانه' => 'خانه', 'زمین' => 'زمین', 'بلاک' => 'واحد', 'دکان' => 'دکان', 'آپارتمان' => 'آپارتمان'] as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- ولایت --}}
                    <div class="filter-field">
                        <label>ولایت</label>
                        <select wire:model.live="province">
                            <option value="">همه ولایت‌ها</option>
                            @foreach($provinces as $prov)
                                <option value="{{ $prov }}">{{ $prov }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if($isKabul)
                        <div class="filter-field">
                            <label>ولسوالی کابل</label>
                            <select wire:model.live="district">
                                <option value="">همه ولسوالی‌های کابل</option>
                                @foreach($districts as $id => $label)
                                    <option value="{{ $id }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter-field">
                            <label>ناحیه کابل</label>
                            <select wire:model.live="nahia">
                                <option value="">همه ناحیه‌های کابل</option>
                                @foreach($nahias as $id => $label)
                                    <option value="{{ $id }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <div class="filter-field">
                            <label>ولسوالی</label>
                            <select wire:model.live="district" @disabled($province === '')>
                                <option value="">{{ $province === '' ? 'ابتدا ولایت را انتخاب کنید' : 'همه ولسوالی‌ها' }}</option>
                                @foreach($districts as $id => $label)
                                    <option value="{{ $id }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    {{-- اتاق --}}
                    <div class="filter-field">
                        <label>تعداد اتاق</label>
                        <select wire:model.live="rooms">
                            <option value="">همه</option>
                            <option value="1">۱ اتاق</option>
                            <option value="2">۲ اتاق</option>
                            <option value="3">۳ اتاق</option>
                            <option value="4">۴ اتاق یا بیشتر</option>
                        </select>
                    </div>

                    {{-- قیمت از --}}
                    <div class="filter-field">
                        <label>قیمت از</label>
                        <input type="number" wire:model.live.debounce.700ms="price_min" placeholder="مثلاً ۱۰۰۰۰۰۰">
                    </div>

                    {{-- قیمت تا --}}
                    <div class="filter-field">
                        <label>قیمت تا</label>
                        <input type="number" wire:model.live.debounce.700ms="price_max" placeholder="مثلاً ۱۰۰۰۰۰۰۰">
                    </div>

                    {{-- مرتب‌سازی --}}
                    <div class="filter-field">
                        <label>مرتب‌سازی</label>
                        <select wire:model.live="sort">
                            <option value="newest">جدیدترین</option>
                            <option value="oldest">قدیمی‌ترین</option>
                            <option value="priceLow">قیمت کم به زیاد</option>
                            <option value="priceHigh">قیمت زیاد به کم</option>
                            <option value="areaHigh">متراژ زیاد به کم</option>
                        </select>
                    </div>

                    {{-- پاک کردن --}}
                    <div class="filter-field" style="display: flex; align-items: flex-end;">
                        <button type="button" class="btn btn-action-contrast w-full" wire:click="resetFilters" style="width: 100%;">
                            <i class="fas fa-times"></i> پاک کردن فیلترها
                        </button>
                    </div>
                </div>
            </div>
            @endunless

            {{-- تعداد نتایج --}}
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <span style="color: var(--muted); font-weight: 700; font-size: 14px;">
                    {{ count($filteredProperties) }} ملک یافت شد
                </span>
                <a class="btn btn-action-contrast" href="{{ route('home') }}" wire:navigate>
                    <i class="fas fa-house" aria-hidden="true"></i>
                    بازگشت به صفحه اصلی
                </a>
            </div>

            {{-- گرید ملک‌ها --}}
            @if(count($filteredProperties) > 0)
                <div class="property-grid {{ count($filteredProperties) <= 2 ? 'property-grid-centered' : '' }}">
                    @foreach($filteredProperties as $index => $property)
                        <x-public.property-card :property="$property" :index="$index" />
                    @endforeach
                </div>
            @else
                <div class="card" style="text-align: center; padding: 60px 20px;">
                    <i class="fas fa-inbox" style="font-size: 3rem; opacity: 0.3; color: var(--muted);"></i>
                    <p style="margin-top: 12px; color: var(--muted); font-weight: 700;">
                        هیچ ملکی با این فیلترها یافت نشد.
                    </p>
                    <button type="button" class="btn btn-action-contrast mt-12" wire:click="resetFilters" style="margin-top: 16px;">
                        پاک کردن فیلترها
                    </button>
                </div>
            @endif
        </div>
    </section>

</div>
