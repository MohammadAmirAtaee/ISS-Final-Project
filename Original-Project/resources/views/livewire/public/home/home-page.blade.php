<div>

    {{-- ==================== HERO ==================== --}}
    <section class="hero" id="home">
        <div class="hero-media" id="heroMedia">
            @foreach($heroSlides as $index => $slide)
                <div class="hero-slide {{ $index === 0 ? 'active' : '' }}">
                    <img src="{{ asset($slide['image']) }}" alt="{{ $slide['alt'] }}">
                </div>
            @endforeach

            {{-- Orbهای متحرک --}}
            <div class="hero-orb hero-orb-1" aria-hidden="true"></div>
            <div class="hero-orb hero-orb-2" aria-hidden="true"></div>
            <div class="hero-orb hero-orb-3" aria-hidden="true"></div>

            {{-- Glow موس --}}
            <div class="hero-glow" id="heroGlow" aria-hidden="true"></div>

            {{-- Grain --}}
            <div class="hero-grain" aria-hidden="true"></div>
        </div>

        <div class="wrap">
            <div class="hero-content">
                <div class="eyebrow">مشاور قابل اعتماد در خرید، فروش و کرایه</div>
                <h1>ملک مناسب خود را با <span>اطمینان</span> پیدا کنید</h1>
                <p>عروج برای خانواده‌ها، سرمایه‌گذاران و مالکان، مسیر پیدا کردن خانه، زمین، دکان و واحد را ساده‌تر، شفاف‌تر و سریع‌تر می‌سازد.</p>

                <div class="hero-actions">
                    <a class="btn btn-primary" href="#listings">دیدن ملک‌ها</a>
                    <a class="btn btn-dark" href="{{ route('register-property') }}" wire:navigate>ثبت ملک شما</a>
                </div>


                {{-- دات‌های اسلایدر --}}
                <div class="hero-dots" id="heroDots" aria-label="کنترل اسلایدر"></div>
            </div>
        </div>
    </section>

    <div class="filter-modal-veil" id="filterModalVeil" aria-hidden="true">
        <div class="filter-modal" role="dialog" aria-modal="true" aria-labelledby="advancedFilterTitle">
            <div class="filter-modal-head">
                <div>
                    <h3 id="advancedFilterTitle">فیلتر پیشرفته</h3>
                    <p>قیمت، مساحت، نوع سند و امکانات دلخواه خود را مشخص کنید.</p>
                </div>
                <button class="filter-close" id="filterModalClose" type="button" aria-label="بستن فیلتر">×</button>
            </div>

            <form class="filter-modal-body" wire:submit="search">
                <div class="filter-grid">
                    <div class="filter-field">
                        <label for="advancedDealType">نوعیت معامله</label>
                        <select id="advancedDealType" wire:model="deal_type">
                            <option value="">همه نوعیت‌ها</option>
                            <option value="فروشی">فروشی</option>
                            <option value="کرایی">کرایی</option>
                            <option value="بیع وفا">بیع وفا</option>
                        </select>
                    </div>
                    <div class="filter-field">
                        <label for="advancedPriceMin">قیمت از</label>
                        <input id="advancedPriceMin" type="number" min="0" step="1" wire:model="price_min" placeholder="مثلاً ۱۰۰۰۰۰۰">
                    </div>
                    <div class="filter-field">
                        <label for="advancedPriceMax">قیمت تا</label>
                        <input id="advancedPriceMax" type="number" min="0" step="1" wire:model="price_max" placeholder="مثلاً ۵۰۰۰۰۰۰">
                    </div>
                    <div class="filter-field">
                        <label for="advancedDeedType">نوع سند</label>
                        <select id="advancedDeedType" wire:model="deed_type">
                            <option value="">همه سندها</option>
                            <option value="شرعی">شرعی</option>
                            <option value="عرفی">عرفی</option>
                        </select>
                    </div>
                    <div class="filter-field">
                        <label for="advancedAreaMin">مساحت از (متر مربع)</label>
                        <input id="advancedAreaMin" type="number" min="0" step="0.01" wire:model="area_min" placeholder="مثلاً ۱۰۰">
                    </div>
                    <div class="filter-field">
                        <label for="advancedAreaMax">مساحت تا (متر مربع)</label>
                        <input id="advancedAreaMax" type="number" min="0" step="0.01" wire:model="area_max" placeholder="مثلاً ۵۰۰">
                    </div>
                    <div class="filter-field advanced-features">
                        <label>امکانات</label>
                        <div class="advanced-feature-options">
                            @foreach($featureOptions as $feature)
                                <label wire:key="advanced-feature-{{ $feature }}">
                                    <input type="checkbox" value="{{ $feature }}" wire:model="features">
                                    <span>{{ $feature }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="filter-actions">
                        <button id="resetAdvanced" type="button" wire:click="resetAdvancedFilters">پاک کردن</button>
                        <button id="applyAdvanced" type="submit">اعمال فیلتر و جستجو</button>
                    </div>
                </div>
                <p class="filter-note">امکانات انتخاب‌شده هم‌زمان در نتیجه جستجو اعمال می‌شوند.</p>
            </form>
        </div>
    </div>

    {{-- ==================== STATS ==================== --}}
    <div class="wrap stats-strip">
        <div class="stats-box">
            @foreach($stats as $index => $stat)
                <div class="stat" data-reveal="up" style="--i:{{ $index }}">
                    <b>
                        @if($stat['num'])
                            <span data-count="{{ $stat['num'] }}" data-suffix="{{ $stat['suffix'] ?? '' }}">۰</span>
                        @else
                            {{ $stat['text'] ?? $stat['num'] ?? '—' }}
                        @endif
                    </b>
                    <span>{{ $stat['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="wrap home-search-wrap">
                {{-- ⭐ جستجوی پیشرفته: نوعیت + ولایت + ناحیه + اتاق --}}
        <form class="quick-search" id="quickSearch" wire:submit="search" autocomplete="off">
            <input
                id="searchText"
                type="search"
                wire:model="q"
                placeholder="جستجو بر اساس موقعیت یا عنوان ملک"
            />

            <select id="typeFilter" wire:model="deal_type" title="نوعیت معامله">
                <option value="">همه نوعیت‌ها</option>
                <option value="فروشی">فروشی</option>
                <option value="کرایی">کرایی</option>
                <option value="بیع وفا">بیع وفا</option>
            </select>

            <select id="propertyCategoryFilter" wire:model="property_category" title="نوع ملک">
                <option value="">همه نوع‌های ملک</option>
                @foreach(['خانه' => 'خانه', 'زمین' => 'زمین', 'بلاک' => 'واحد', 'دکان' => 'دکان', 'آپارتمان' => 'آپارتمان'] as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>

            <select id="provinceFilter" wire:model.live="province" title="ولایت">
                <option value="">همه ولایت‌ها</option>
                @foreach($provinces as $prov)
                    <option value="{{ $prov }}">{{ $prov }}</option>
                @endforeach
            </select>

            <div wire:key="location-fields-{{ $province === '' ? 'none' : $province }}" style="display: contents;">
            @if($isKabul)
                <select id="districtFilter" wire:model.live="district" title="ولسوالی">
                    <option value="">همه ولسوالی‌های کابل</option>
                    @foreach($districts as $id => $label)
                        <option value="{{ $id }}">{{ $label }}</option>
                    @endforeach
                </select>

                <select id="nahiaFilter" wire:model.live="nahia" title="ناحیه">
                    <option value="">همه ناحیه‌های کابل</option>
                    @foreach($nahias as $id => $label)
                        <option value="{{ $id }}">{{ $label }}</option>
                    @endforeach
                </select>
            @else
                <select id="districtFilter" wire:model.live="district" title="ولسوالی" @disabled($province === '')>
                    <option value="">{{ $province === '' ? 'ابتدا ولایت را انتخاب کنید' : 'همه ولسوالی‌ها' }}</option>
                    @foreach($districts as $id => $label)
                        <option value="{{ $id }}">{{ $label }}</option>
                    @endforeach
                </select>
            @endif
            </div>

            <select id="roomFilter" wire:model="rooms" title="تعداد اتاق‌ها">
                <option value="">همه اتاق‌ها</option>
                <option value="1">۱ اتاق</option>
                <option value="2">۲ اتاق</option>
                <option value="3">۳ اتاق</option>
                <option value="4">۴ اتاق یا بیشتر</option>
            </select>

            <button type="submit">جستجو</button>
        </form>
    </div>

    {{-- ==================== LISTINGS ==================== --}}
    <section class="section listings" id="listings">
        <div class="wrap">
            <div class="head-row">
                <div data-reveal="right">
                    <div class="eyebrow">املاک پیشنهادی</div>
                    <h2 class="section-title">گزیده‌ای از ملک‌های آماده معامله</h2>
                    <p class="section-copy">فهرست زیر نمونه‌ای از ملک‌های قابل بازدید است. با فیلترها سریع‌تر به گزینه مناسب برسید.</p>
                </div>
                <div class="filters" id="filterButtons" data-reveal="left">
                    <a class="filter-btn" href="{{ route('properties.sale') }}" wire:navigate>فروشی</a>
                    <a class="filter-btn" href="{{ route('properties.rent') }}" wire:navigate>کرایی</a>
                    <a class="filter-btn" href="{{ route('properties.mortgage') }}" wire:navigate>بیع وفا</a>
                    <button class="advanced-open" id="openAdvancedFilter" type="button">فیلتر پیشرفته</button>
                </div>
            </div>

            <div class="property-grid" id="propertyGrid">
                @foreach($featuredProperties as $index => $property)
                    <x-public.property-card :property="$property" :index="$index" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- ==================== ABOUT ==================== --}}
    <section class="section about-band" id="about">
        <div class="wrap about-grid">
            <div class="about-copy" data-reveal="right">
                <div class="eyebrow">{{ $aboutEyebrow }}</div>
                <h2 class="section-title">{{ $aboutTitle }}</h2>
                <p class="section-copy">{{ $aboutDescription }}</p>

                <div class="trust-list">
                    @foreach($trustItems as $index => $item)
                        <div class="trust-item" data-reveal="up" style="--i:{{ $index }}">
                            <span class="trust-icon">✓</span>
                            <div>
                                <strong>{{ $item['title'] }}</strong>
                                <p>{{ $item['description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="about-photo" data-reveal="left">
                <img src="{{ asset($aboutImage) }}" alt="درباره {{ config('brand.brand_name') }}">
            </div>
        </div>
    </section>

    {{-- ==================== CTA ==================== --}}
    <section class="cta" id="contact">
        <div class="wrap cta-inner">
            <div data-reveal="right">
                <h2>ملک دارید یا دنبال ملک مناسب می‌گردید؟</h2>
                <p>برای ثبت ملک، هماهنگی بازدید یا مشوره رایگان با تیم عروج تماس بگیرید.</p>
            </div>
            <div class="hero-actions" data-reveal="left">
                <a class="btn btn-primary" href="{{ route('register-property') }}" wire:navigate>ثبت ملک</a>
                <a class="btn btn-dark" href="tel:{{ $phoneLink }}">تماس با مشاور</a>
            </div>
        </div>
    </section>

</div>
