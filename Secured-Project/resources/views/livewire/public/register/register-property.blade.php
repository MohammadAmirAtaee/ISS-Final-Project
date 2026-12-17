<div>

    {{-- ==================== HERO ==================== --}}
    <section class="hero" style="min-height: 340px; padding: 140px 0 60px;">
        <div class="hero-media">
            <div class="hero-slide active">
                <img src="{{ asset('images/hero-2.jpg') }}" alt="ثبت ملک">
            </div>
        </div>
        <div class="wrap">
            <div class="hero-content">
                <div class="eyebrow">ثبت ملک توسط مالک</div>
                <h1>ملک خود را در <span>عروج</span> ثبت کنید</h1>
                <p>پس از بررسی توسط تیم عروج، ملک شما در فهرست نمایش داده می‌شود.</p>
            </div>
        </div>
    </section>

    {{-- ==================== FORM ==================== --}}
    <section class="section" style="padding: 60px 0 100px;">
        <div class="wrap" style="max-width: 900px;">

            {{-- پیام موفقیت --}}
            @if (session('success'))
                <div
                    style="background: #e9f7ef; border: 1px solid #c8e6d4; border-radius: 12px; padding: 16px 20px; margin-bottom: 24px; color: #2f7d56; font-weight: 700; display: flex; gap: 10px; align-items: flex-start;">
                    <span style="font-size: 20px;">✓</span>
                    <div>
                        <strong style="display: block; margin-bottom: 4px;">ملک شما ثبت شد</strong>
                        <span style="font-size: 13px;">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <form wire:submit="save" novalidate autocomplete="off">

                {{-- ==================== STEP 1: عکس‌ها ==================== --}}
                <div class="card" style="padding: 28px; margin-bottom: 24px;">
                    <h2 style="font-size: 17px; color: var(--navy-900); font-weight: 950; margin-bottom: 6px;">
                        عکس‌های ملک
                    </h2>
                    <p style="color: var(--muted); font-size: 13px; margin-bottom: 18px;">
                        سه عکس واضح از ملک (اجباری). حجم هر عکس باید کمتر از ۵MB باشد.
                    </p>

                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px;">
                        @foreach ([1, 2, 3] as $i)
                            @php $prop = 'photo' . $i; @endphp
                            <div>
                                <label
                                    style="display: block; cursor: pointer; position: relative; aspect-ratio: 4/3; border: 2px dashed {{ $errors->has($prop) ? '#c0392b' : ($this->$prop ? 'var(--gold)' : 'var(--line-strong)') }}; background: {{ $errors->has($prop) ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 12px; overflow: hidden; transition: all 0.2s;">
                                    @if ($this->$prop)
                                        <img src="{{ $this->$prop->temporaryUrl() }}" alt=""
                                            style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                        <button type="button"
                                            wire:click.prevent.stop="removePhoto({{ $i }})"
                                            style="position: absolute; top: 6px; left: 6px; width: 28px; height: 28px; border-radius: 50%; background: rgba(192, 57, 43, 0.9); color: #fff; border: none; cursor: pointer; font-size: 16px; line-height: 1;">
                                            ×
                                        </button>
                                    @else
                                        <div
                                            style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: {{ $errors->has($prop) ? '#c0392b' : 'var(--muted)' }}; gap: 8px;">
                                            <i class="fas fa-cloud-upload-alt"
                                                style="font-size: 24px; opacity: 0.5;"></i>
                                            <span style="font-size: 12px; font-weight: 800;">عکس شماره
                                                {{ $i }}</span>
                                            <span style="font-size: 10.5px; opacity: 0.7;">حداکثر ۵MB</span>
                                        </div>
                                        <input type="file" wire:model="{{ $prop }}" accept="image/*"
                                            style="display: none;">
                                    @endif
                                </label>

                                {{-- خطای مربوط به همین عکس --}}
                                @error($prop)
                                    <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- ==================== STEP 2: مشخصات اصلی ==================== --}}
                <div class="card" style="padding: 28px; margin-bottom: 24px;">
                    <h2 style="font-size: 17px; color: var(--navy-900); font-weight: 950; margin-bottom: 18px;">
                        مشخصات اصلی
                    </h2>

                    {{-- نوع معامله --}}
                    <div style="margin-bottom: 18px;">
                        <label
                            style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                            نوع معامله *
                        </label>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            @foreach (['کرایی', 'بیع وفا', 'فروشی'] as $type)
                                <label
                                    style="padding: 10px 20px; border: 1.5px solid {{ $deal_type === $type ? 'var(--gold)' : 'var(--line-strong)' }}; background: {{ $deal_type === $type ? 'var(--gold)' : '#fff' }}; color: {{ $deal_type === $type ? 'var(--navy-950)' : 'var(--muted)' }}; border-radius: 10px; cursor: pointer; font-weight: 900; font-size: 13px; transition: all 0.2s;">
                                    <input type="radio" wire:model.live="deal_type" value="{{ $type }}"
                                        style="display: none;">
                                    {{ $type }}
                                </label>
                            @endforeach
                        </div>
                        @error('deal_type')
                            <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                {{ $message }}</div>
                        @enderror
                    </div>

                    {{-- نوعیت قباله (اگر فروشی) --}}
                    @if ($this->isSale())
                        <div style="margin-bottom: 18px;">
                            <label
                                style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                نوعیت قباله *
                            </label>
                            <div style="display: flex; gap: 10px;">
                                @foreach (['شرعی', 'عرفی'] as $deed)
                                    <label
                                        style="padding: 10px 20px; border: 1.5px solid {{ $deed_type === $deed ? 'var(--gold)' : 'var(--line-strong)' }}; background: {{ $deed_type === $deed ? 'var(--gold)' : '#fff' }}; color: {{ $deed_type === $deed ? 'var(--navy-950)' : 'var(--muted)' }}; border-radius: 10px; cursor: pointer; font-weight: 900; font-size: 13px;">
                                        <input type="radio" wire:model.live="deed_type" value="{{ $deed }}"
                                            style="display: none;">
                                        {{ $deed }}
                                    </label>
                                @endforeach
                            </div>
                            @error('deed_type')
                                <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                    {{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    {{-- عنوان --}}
                    <div style="margin-bottom: 18px;">
                        <label
                            style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                            عنوان ملک *
                        </label>
                        <input type="text" wire:model="title" placeholder="مثلاً خانه سه اتاقه در کارته چهار"
                            style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('title') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('title') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                        @error('title')
                            <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                {{ $message }}</div>
                        @enderror
                    </div>

                    {{-- دسته + متراژ --}}
                    <div wire:key="property-location-fields-{{ $province === '' ? 'none' : $province }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 18px;">
                        <div>
                            <label
                                style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                دسته ملک *
                            </label>
                            <select wire:model.live="property_category"
                                style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('property_category') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('property_category') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                                <option value="">انتخاب کنید</option>
                                @foreach (['خانه' => 'خانه', 'بلاک' => 'واحد', 'زمین' => 'زمین', 'آپارتمان' => 'آپارتمان', 'دکان' => 'دکان'] as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('property_category')
                                <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                    {{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label
                                style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                مساحت ملک
                             (اختیاری)</label>
                            <div style="display:grid; grid-template-columns:minmax(0, 1fr) 150px; gap:8px;">
                                <input type="number" wire:model="area" min="1" step="0.01" placeholder="مثلاً ۱۲۰"
                                    style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('area') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('area') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                                <select wire:model="area_unit" style="width:100%; padding:12px 10px; border:1.5px solid {{ $errors->has('area_unit') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:13px; font-weight:700;">
                                    @foreach (\App\Services\AreaMeasurement::options() as $unitCode => $unitLabel)
                                        <option value="{{ $unitCode }}">{{ $unitLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('area')
                                <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                    {{ $message }}</div>
                            @enderror
                            @error('area_unit') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- فیلدهای ساختمانی --}}
                    @if ($this->showBuildingFields())
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 18px;">
                            <div>
                                <label
                                    style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                    تعداد منزل *
                                </label>
                                <input type="number" wire:model="floors" min="0" placeholder="۲"
                                    style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('floors') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('floors') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                                @error('floors')
                                    <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                        {{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label
                                    style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                    تعداد اتاق *
                                </label>
                                <input type="number" wire:model="rooms" min="1" placeholder="۳"
                                    style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('rooms') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('rooms') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                                @error('rooms')
                                    <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                        {{ $message }}</div>
                                @enderror
                            </div>
                        @if ($property_category === 'بلاک')
                            <div>
                                <label
                                    style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                    منزل چندم
                                </label>
                                <input type="number" wire:model="floor_number" min="0" placeholder="۱"
                                    style="width: 100%; padding: 12px 16px; border: 1.5px solid var(--line); background: #fbfcfd; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                            </div>
                        @endif
                        </div>
                    @endif
                </div>

                
                {{-- ==================== STEP 3: قیمت ==================== --}}
                <div class="card" style="padding: 28px; margin-bottom: 24px;">
                    <h2 style="font-size: 17px; color: var(--navy-900); font-weight: 950; margin-bottom: 18px;">
                        قیمت
                    </h2>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 18px;">
                        <div>
                            <label
                                style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                قیمت (افغانی) *
                            </label>
                            <input type="number" wire:model="price" min="1" placeholder="مثلاً ۱۰۰۰۰۰۰"
                                style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('price') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('price') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                            @error('price')
                                <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                    {{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label
                                style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                مبلغ به حروف *
                            </label>
                            <input type="text" wire:model="price_words" placeholder="مثلاً یک میلیون افغانی"
                                style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('price_words') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('price_words') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                            @error('price_words')
                                <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                    {{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- ⭐ چک‌باکس قابل مذاکره --}}
                    <div style="margin-bottom: 18px;">
                        <label
                            style="display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 14px 18px; background: {{ $price_negotiable ? '#fffbf2' : '#fbfcfd' }}; border: 1.5px solid {{ $price_negotiable ? 'var(--gold)' : 'var(--line)' }}; border-radius: 10px; transition: all 0.2s;">
                            <input type="checkbox" wire:model.live="price_negotiable"
                                style="width: 18px; height: 18px; accent-color: var(--gold); cursor: pointer;">
                            <div>
                                <strong
                                    style="display: block; font-size: 13.5px; color: var(--navy-900); font-weight: 900;">
                                    قیمت قابل مذاکره است
                                </strong>
                                <span style="font-size: 11.5px; color: var(--muted);">
                                    اگر فعال باشد، در فهرست ملک‌ها با برچسب «قابل مذاکره» نمایش داده می‌شود.
                                </span>
                            </div>
                        </label>
                    </div>

                    {{-- کرایه اختیاری برای بیع وفا --}}
                    @if ($this->isBuyBack())
                        <div>
                            <label
                                style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                مقدار کرایه (اختیاری)
                            </label>
                            <input type="number" wire:model="mortgage_rent" min="0"
                                placeholder="در صورت نیاز وارد کنید"
                                style="width: 100%; padding: 12px 16px; border: 1.5px solid var(--line); background: #fbfcfd; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                        </div>
                    @endif
                </div>

                {{-- ==================== STEP 4: آدرس ==================== --}}
                <div class="card" style="padding: 28px; margin-bottom: 24px;">
                    <h2 style="font-size: 17px; color: var(--navy-900); font-weight: 950; margin-bottom: 18px;">
                        آدرس ملک
                    </h2>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 18px;">
                        <div>
                            <label
                                style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                ولایت *
                            </label>
                            <select wire:model.live="province"
                                style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('province') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('province') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                                <option value="">انتخاب کنید</option>
                                @foreach ($provinces as $prov)
                                    <option value="{{ $prov->name }}">{{ $prov->name }}</option>
                                @endforeach
                            </select>
                            @error('province')
                                <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                    {{ $message }}</div>
                            @enderror
                        </div>
                        @if ($isKabul)
                            <div>
                                <label
                                    style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                    ولسوالی کابل
                                </label>
                                <select wire:model.live="district"
                                    style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('district') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('district') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                                    <option value="">انتخاب کنید</option>
                                    @foreach ($districts as $location)
                                        <option value="{{ $location->id }}">{{ $location->name }}</option>
                                    @endforeach
                                </select>
                                @error('district')
                                    <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                        {{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label
                                    style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                    ناحیه کابل
                                </label>
                                <select wire:model.live="nahia"
                                    style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('nahia') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('nahia') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                                    <option value="">انتخاب کنید</option>
                                    @foreach ($nahias as $location)
                                        <option value="{{ $location->id }}">{{ $location->name }}</option>
                                    @endforeach
                                </select>
                                @error('nahia')
                                    <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                        {{ $message }}</div>
                                @enderror
                            </div>
                        @else
                            <div>
                                <label
                                    style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                    ولسوالی *
                                </label>
                                <select wire:model.live="district" @disabled($province === '')
                                    style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('district') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('district') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                                    <option value="">{{ $province === '' ? 'ابتدا ولایت را انتخاب کنید' : 'انتخاب کنید' }}</option>
                                    @foreach ($districts as $location)
                                        <option value="{{ $location->id }}">{{ $location->name }}</option>
                                    @endforeach
                                </select>
                                @error('district')
                                    <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                        {{ $message }}</div>
                                @enderror
                            </div>
                        @endif
                    </div>

                    <div style="margin-bottom: 18px;">
                        <label
                            style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                            ساحه / ایستگاه *
                        </label>
                        <input type="text" wire:model="station" placeholder="مثلاً سرک سوم، نزدیک مسجد"
                            style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('station') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('station') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                        @error('station')
                            <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                {{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label
                            style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                            آدرس توضیحی *
                        </label>
                        <input type="text" wire:model="address" placeholder="آدرس دقیق‌تر برای تماس داخلی دفتر"
                            style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('address') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('address') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                        @error('address')
                            <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- ==================== STEP 5: امکانات ==================== --}}
                <div class="card" style="padding: 28px; margin-bottom: 24px;">
                    <h2 style="font-size: 17px; color: var(--navy-900); font-weight: 950; margin-bottom: 18px;">
                        امکانات و توضیحات
                    </h2>

                    <div style="margin-bottom: 18px;">
                        <label
                            style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                            امکانات * (حداقل یکی)
                        </label>
                        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                            @foreach ($featureOptions as $feature)
                                <label
                                    style="padding: 8px 16px; border: 1.5px solid {{ in_array($feature, $features) ? 'var(--gold)' : 'var(--line-strong)' }}; background: {{ in_array($feature, $features) ? 'var(--gold)' : '#fff' }}; color: {{ in_array($feature, $features) ? 'var(--navy-950)' : 'var(--muted)' }}; border-radius: 10px; cursor: pointer; font-weight: 900; font-size: 12.5px; transition: all 0.2s;">
                                    <input type="checkbox" wire:model.live="features" value="{{ $feature }}"
                                        style="display: none;">
                                    {{ $feature }}
                                </label>
                            @endforeach
                        </div>
                        @error('features')
                            <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                {{ $message }}</div>
                        @enderror
                    </div>

                    @if ($this->showBuildingFields())
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 18px;">
                            <div>
                                <label
                                    style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                    تعداد حمام *
                                </label>
                                <input type="number" wire:model="bathrooms" min="0" placeholder="۱"
                                    style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('bathrooms') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('bathrooms') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                                @error('bathrooms')
                                    <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                        {{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label
                                    style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                    تعداد تشناب *
                                </label>
                                <input type="number" wire:model="toilets" min="0" placeholder="۲"
                                    style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('toilets') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('toilets') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                                @error('toilets')
                                    <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                        {{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    @endif

                    <div>
                        <label
                            style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                            جزئیات بیشتر *
                        </label>
                        <textarea wire:model="details" rows="4"
                            placeholder="توضیحات تکمیلی درباره ملک، شرایط معامله، سند، امکانات و نکات مهم..."
                            style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('details') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('details') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none; resize: vertical; font-family: inherit;"></textarea>
                        @error('details')
                            <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- ==================== STEP 6: مالک ==================== --}}
                <div class="card" style="padding: 28px; margin-bottom: 24px;">
                    <h2 style="font-size: 17px; color: var(--navy-900); font-weight: 950; margin-bottom: 18px;">
                        معلومات مالک
                    </h2>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 18px;">
                        <div>
                            <label
                                style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                نام مالک *
                            </label>
                            <input type="text" wire:model="owner_name" placeholder="نام کامل"
                                style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('owner_name') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('owner_name') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                            @error('owner_name')
                                <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                    {{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label
                                style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                                شماره تماس *
                            </label>
                            <input type="tel" wire:model="phone" placeholder="۰۷۹۰۰۰۰۰۰۰"
                                style="width: 100%; padding: 12px 16px; border: 1.5px solid {{ $errors->has('phone') ? '#c0392b' : 'var(--line)' }}; background: {{ $errors->has('phone') ? '#fdf3f2' : '#fbfcfd' }}; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                            @error('phone')
                                <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                    {{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label
                            style="display: block; font-size: 13px; font-weight: 900; color: var(--navy-900); margin-bottom: 8px;">
                            واتساپ (اختیاری)
                        </label>
                        <input type="tel" wire:model="whatsapp" placeholder="اختیاری"
                            style="width: 100%; padding: 12px 16px; border: 1.5px solid var(--line); background: #fbfcfd; border-radius: 10px; font-size: 14px; font-weight: 700; outline: none;">
                        @error('whatsapp')
                            <div style="margin-top: 6px; color: #c0392b; font-size: 12px; font-weight: 700;">
                                {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- ==================== دکمه ثبت ==================== --}}
                <div style="text-align: center;">
                    <button type="submit" class="btn btn-primary"
                        style="min-height: 56px; padding: 16px 60px; font-size: 16px; font-weight: 950; border-radius: 12px;"
                        wire:loading.attr="disabled">
                        <span wire:loading.remove>✓ ثبت ملک</span>
                        <span wire:loading>در حال ارسال...</span>
                    </button>
                    <p style="margin-top: 12px; color: var(--muted); font-size: 12px;">
                        پس از ثبت، ملک با وضعیت «در انتظار بررسی» ذخیره می‌شود.
                    </p>
                </div>

            </form>

        </div>
    </section>

</div>
