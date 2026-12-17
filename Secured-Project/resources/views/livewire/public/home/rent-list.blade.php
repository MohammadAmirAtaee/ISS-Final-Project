<div>

    <section class="hero" style="min-height: 400px; padding: 140px 0 60px;">
        <div class="hero-media">
            <div class="hero-slide active">
                <img src="{{ asset('images/hero-2.jpg') }}" alt="کرایی">
            </div>
        </div>
        <div class="wrap">
            <div class="hero-content">
                <div class="eyebrow">کرایی خانه، آپارتمان و دکان</div>
                <h1>ملک کرایی مناسب خود را با <span>قیمت شفاف</span> پیدا کنید</h1>
                <p>گزیده‌ای از خانه، آپارتمان و دکان کرایی در موقعیت‌های معتبر.</p>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top: 40px;">
        <div class="wrap">
            <div class="card" style="padding: 20px; margin-bottom: 24px;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px;">
                    <div class="filter-field" style="grid-column: 1 / -1;">
                        <label>جستجو</label>
                        <input type="search" wire:model.live.debounce.400ms="q" placeholder="عنوان یا موقعیت ملک...">
                    </div>
                    <div class="filter-field">
                        <label>ولایت</label>
                        <select wire:model.live="province">
                            <option value="">همه ولایت‌ها</option>
                            @foreach($provinces as $prov)
                                <option value="{{ $prov }}">{{ $prov }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div wire:key="rent-location-fields-{{ $province === '' ? 'none' : $province }}" style="display: contents;">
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
                    </div>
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
                    <div class="filter-field" style="display: flex; align-items: flex-end;">
                        <button type="button" class="btn btn-dark" wire:click="resetFilters" style="width: 100%;">
                            پاک کردن
                        </button>
                    </div>
                </div>
            </div>

            @if(count($filteredProperties) > 0)
                <div class="property-grid">
                    @foreach($filteredProperties as $index => $property)
                        <x-public.property-card :property="$property" :index="$index" />
                    @endforeach
                </div>
            @else
                <div class="card" style="text-align: center; padding: 60px 20px;">
                    <p style="color: var(--muted);">هیچ ملک کرایی با این فیلترها یافت نشد.</p>
                </div>
            @endif
        </div>
    </section>

</div>
