<div>
    @if (session('transaction_toast'))
        <div role="status" aria-live="polite" style="position:fixed; top:20px; right:20px; z-index:9999; max-width:min(420px, calc(100vw - 40px)); padding:14px 20px; border-radius:10px; color:#fff; background:{{ $errors->has('transaction_number') ? '#b42318' : '#176b45' }}; box-shadow:0 8px 24px rgba(0,0,0,.2); font-weight:800; animation:transaction-toast-hide 7s ease forwards;">
            {{ session('transaction_toast') }}
        </div>
        <style>
            @keyframes transaction-toast-hide {
                0%, 75% { opacity: 1; }
                100% { opacity: 0; visibility: hidden; }
            }
        </style>
    @endif

    <div class="admin-content">

        {{-- پیام موفقیت --}}
        @if (session('success'))
            <div class="alert alert-success" style="margin-bottom:20px;">
                <span class="alert-icon">✓</span>
                <div class="alert-body">
                    <strong>موفق</strong>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- نوار حالت ویرایش --}}
        @if ($isEditMode)
            <div style="background:#fff8e1; border:1px solid #f0d58a; border-radius:10px; padding:14px 18px; margin-bottom:20px; display:flex; align-items:center; justify-content:space-between; gap:14px;">
                <div style="display:flex; align-items:center; gap:10px;">
                    <span style="font-size:20px;">✏️</span>
                    <div>
                        <strong style="display:block; color:#8a6f34; font-size:14px;">حالت ویرایش</strong>
                        <span style="font-size:12px; color:#8a6f34;">در حال ویرایش معامله #{{ $editId }}</span>
                    </div>
                </div>
                <div style="display:flex; gap:8px;">
                    <a href="{{ route('admin.transactions.view', $editId) }}" wire:navigate class="btn btn-outline">
                        👁️ نمایش
                    </a>
                    <a href="{{ url()->previous() }}" wire:navigate class="btn btn-outline">
                        انصراف
                    </a>
                </div>
            </div>
        @endif

        <form wire:submit="save">

            {{-- ==================== STEP 1: مشخصات معامله ==================== --}}
            <div class="card" style="padding:28px; margin-bottom:20px;">
                <h2 style="font-size:17px; color:var(--navy-900); font-weight:950; margin-bottom:18px;">
                    مشخصات معامله
                </h2>

                {{-- نوع معامله --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">
                        نوع معامله *
                    </label>
                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        @foreach(['خرید', 'فروشی', 'کرایی', 'بیع وفا'] as $type)
                            <label style="padding:10px 20px; border:1.5px solid {{ $deal_type === $type ? 'var(--gold)' : '#cfd9e2' }}; background:{{ $deal_type === $type ? 'var(--gold)' : '#fff' }}; color:{{ $deal_type === $type ? 'var(--navy-950)' : 'var(--muted)' }}; border-radius:10px; cursor:pointer; font-weight:900; font-size:13px; transition:all 0.2s;">
                                <input type="radio" wire:model.live="deal_type" value="{{ $type }}" style="display:none;">
                                {{ $type }}
                            </label>
                        @endforeach
                    </div>
                    @error('deal_type') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>وضعیت معامله</label>
                    <select wire:model="status">
                        <option value="new">جدید</option>
                        <option value="progress">در جریان</option>
                        <option value="completed">تکمیل شده</option>
                        <option value="cancelled">لغو شده</option>
                    </select>
                    @error('status') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                </div>

                {{-- نوعیت قباله (فقط فروشی) --}}
                @if($this->isSale())
                    <div style="margin-bottom:18px;">
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">
                            نوعیت قباله *
                        </label>
                        <div style="display:flex; gap:10px;">
                            @foreach(['شرعی', 'عرفی'] as $deed)
                                <label style="padding:10px 20px; border:1.5px solid {{ $deed_type === $deed ? 'var(--gold)' : '#cfd9e2' }}; background:{{ $deed_type === $deed ? 'var(--gold)' : '#fff' }}; color:{{ $deed_type === $deed ? 'var(--navy-950)' : 'var(--muted)' }}; border-radius:10px; cursor:pointer; font-weight:900; font-size:13px;">
                                    <input type="radio" wire:model.live="deed_type" value="{{ $deed }}" style="display:none;">
                                    {{ $deed }}
                                </label>
                            @endforeach
                        </div>
                        @error('deed_type') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                    </div>
                @endif

                {{-- کد معامله + کمیشن --}}
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:14px; margin-bottom:18px;">
                    <div>
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">
                            کد معامله
                        </label>
                        <input type="text" value="{{ $transaction_number }}" dir="ltr" placeholder="پس از ثبت، به‌صورت خودکار ساخته می‌شود" readonly
                               style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('transaction_number') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('transaction_number') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                        @error('transaction_number') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">
                            کمیشن دفتر (افغانی) *
                        </label>
                        <input type="number" wire:model="commission" min="0" placeholder="۱۵۰۰۰"
                               style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('commission') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('commission') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                        @error('commission') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">تاریخ معامله (شمسی) *</label>
                        <input type="text" wire:model="transaction_date" dir="ltr" placeholder="۱۴۰۵/۰۱/۰۱"
                               style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('transaction_date') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('transaction_date') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                        @error('transaction_date') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            {{-- ==================== STEP 2: مشخصات ملک ==================== --}}
            <div class="card" style="padding:28px; margin-bottom:20px;">
                <h2 style="font-size:17px; color:var(--navy-900); font-weight:950; margin-bottom:18px;">
                    مشخصات ملک
                </h2>

                {{-- عنوان --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">عنوان ملک *</label>
                    <input type="text" wire:model="title" placeholder="مثلاً خانه سه اتاقه در کارته چهار"
                           style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('title') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('title') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                    @error('title') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                </div>

                {{-- دسته + متراژ --}}
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:18px;">
                    <div>
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">دسته ملک *</label>
                        <select wire:model.live="property_category"
                                style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('property_category') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('property_category') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                            <option value="">انتخاب کنید</option>
                            @foreach(['خانه' => 'خانه', 'بلاک' => 'واحد', 'زمین' => 'زمین', 'آپارتمان' => 'آپارتمان', 'دکان' => 'دکان'] as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('property_category') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">مساحت ملک (اختیاری)</label>
                        <div style="display:grid; grid-template-columns:minmax(0, 1fr) 150px; gap:8px;">
                            <input type="number" wire:model="area" min="1" step="0.01" placeholder="۱۲۰"
                                   style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('area') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('area') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                            <select wire:model="area_unit" style="width:100%; padding:12px 10px; border:1.5px solid {{ $errors->has('area_unit') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:13px; font-weight:700;">
                                @foreach (\App\Services\AreaMeasurement::options() as $unitCode => $unitLabel)
                                    <option value="{{ $unitCode }}">{{ $unitLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('area') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                        @error('area_unit') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- ⭐ فیلدهای ساختمانی — فقط خانه/واحد/آپارتمان --}}
                @if($this->showBuildingFields())
                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:14px; margin-bottom:18px;">
                        <div>
                            <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">تعداد منزل *</label>
                            <input type="number" wire:model="floors" min="0" placeholder="۲"
                                   style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('floors') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('floors') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                            @error('floors') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">تعداد اتاق *</label>
                            <input type="number" wire:model="rooms" min="1" placeholder="۳"
                                   style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('rooms') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('rooms') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                            @error('rooms') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                        </div>
                        @if ($property_category === 'بلاک')
                            <div>
                                <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">منزل چندم</label>
                                <input type="number" wire:model="floor_number" min="0" placeholder="۱"
                                       style="width:100%; padding:12px 16px; border:1.5px solid var(--line); background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            {{-- ==================== STEP 3: قیمت و مالی ==================== --}}
            <div class="card" style="padding:28px; margin-bottom:20px;">
                <h2 style="font-size:17px; color:var(--navy-900); font-weight:950; margin-bottom:18px;">
                    قیمت و مالی
                </h2>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:18px;">
                    <div>
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">قیمت (افغانی) *</label>
                        <input type="number" wire:model.live="price" min="1" placeholder="۱۲۰۰۰۰۰"
                               style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('price') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('price') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                        @error('price') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">مبلغ به حروف *</label>
                        <input type="text" wire:model="price_words" placeholder="یک میلیون و دوصد هزار افغانی"
                               style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('price_words') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('price_words') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                        @error('price_words') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- کرایه اختیاری برای بیع وفا --}}
                @if($this->isBuyBack())
                    <div style="margin-bottom:18px;">
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">مقدار کرایه (اختیاری)</label>
                        <input type="number" wire:model.live="mortgage_rent" min="0" placeholder="در صورت نیاز"
                               style="width:100%; padding:12px 16px; border:1.5px solid var(--line); background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                    </div>
                @endif

                {{-- ⭐ پرداخت شده + باقی‌مانده --}}
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                    <div>
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">مقدار پرداخت شده (افغانی)</label>
                        <input type="number" wire:model.live="paid_amount" min="0" placeholder="۲۰۰۰۰۰"
                               style="width:100%; padding:12px 16px; border:1.5px solid var(--line); background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                    </div>
                    <div>
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">مقدار باقی‌مانده</label>
                        <input type="number" value="{{ $remaining_amount }}" readonly
                               style="width:100%; padding:12px 16px; border:1.5px solid var(--line); background:#f0f2f7; border-radius:10px; font-size:14px; font-weight:700; outline:none; color:var(--muted);">
                    </div>
                </div>
            </div>

            {{-- ==================== STEP 4: آدرس ==================== --}}
            <div class="card" style="padding:28px; margin-bottom:20px;">
                <h2 style="font-size:17px; color:var(--navy-900); font-weight:950; margin-bottom:18px;">آدرس ملک</h2>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:18px;">
                    <div>
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">ولایت *</label>
                        <select wire:model="province"
                                style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('province') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('province') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                            <option value="">انتخاب کنید</option>
                            @foreach($provinces as $prov)
                                <option value="{{ $prov->name }}">{{ $prov->name }}</option>
                            @endforeach
                        </select>
                        @error('province') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">ولسوالی یا ناحیه *</label>
                        <select wire:model="district"
                                style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('district') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('district') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                            <option value="">انتخاب کنید</option>
                            @foreach($districts as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                        @error('district') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div style="margin-bottom:18px;">
                    <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">ساحه / ایستگاه *</label>
                    <input type="text" wire:model="station" placeholder="سرک سوم، نزدیک مسجد"
                           style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('station') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('station') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                    @error('station') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">آدرس توضیحی *</label>
                    <input type="text" wire:model="address" placeholder="آدرس دقیق‌تر"
                           style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('address') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('address') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                    @error('address') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- ==================== STEP 5: امکانات ==================== --}}
            <div class="card" style="padding:28px; margin-bottom:20px;">
                <h2 style="font-size:17px; color:var(--navy-900); font-weight:950; margin-bottom:18px;">امکانات و توضیحات</h2>

                <div style="margin-bottom:18px;">
                    <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">امکانات * (حداقل یکی)</label>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        @foreach($featureOptions as $feature)
                            <label style="padding:8px 16px; border:1.5px solid {{ in_array($feature, $features) ? 'var(--gold)' : '#cfd9e2' }}; background:{{ in_array($feature, $features) ? 'var(--gold)' : '#fff' }}; color:{{ in_array($feature, $features) ? 'var(--navy-950)' : 'var(--muted)' }}; border-radius:10px; cursor:pointer; font-weight:900; font-size:12.5px;">
                                <input type="checkbox" wire:model.live="features" value="{{ $feature }}" style="display:none;">
                                {{ $feature }}
                            </label>
                        @endforeach
                    </div>
                    @error('features') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                </div>

                @if($this->showBuildingFields())
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:18px;">
                        <div>
                            <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">تعداد حمام *</label>
                            <input type="number" wire:model="bathrooms" min="0" placeholder="۱"
                                   style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('bathrooms') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('bathrooms') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                            @error('bathrooms') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">تعداد تشناب *</label>
                            <input type="number" wire:model="toilets" min="0" placeholder="۲"
                                   style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('toilets') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('toilets') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                            @error('toilets') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                        </div>
                    </div>
                @endif

                <div>
                    <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">جزئیات بیشتر *</label>
                    <textarea wire:model="details" rows="4" placeholder="توضیحات تکمیلی..."
                              style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('details') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('details') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none; resize:vertical; font-family:inherit;"></textarea>
                    @error('details') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- ==================== STEP 6: طرفین معامله ==================== --}}
            @if($this->isSale() || $this->isPurchase() || $this->isRent() || $this->isBuyBack())
                <div class="card" style="padding:28px; margin-bottom:20px;">
                    <h2 style="font-size:17px; color:var(--navy-900); font-weight:950; margin-bottom:18px;">
                        👥 طرفین معامله
                    </h2>

                    {{-- فروشی --}}
                    @if($this->isSale() || $this->isPurchase())
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                            <div style="background:#f0f9f4; border:1px solid #c8e6d4; padding:18px; border-radius:12px;">
                                <div style="font-size:12.5px; color:#2f7d56; font-weight:900; margin-bottom:14px; padding-bottom:10px; border-bottom:1px solid #c8e6d4;">
                                    🏠 {{ $this->isPurchase() ? 'فروشنده ملک' : 'فروشنده (مالک فعلی)' }}
                                </div>
                                <div style="margin-bottom:12px;">
                                    <label style="display:block; font-size:12px; font-weight:800; color:var(--navy-900); margin-bottom:6px;">نام *</label>
                                    <input type="text" wire:model="current_owner_name" placeholder="نام کامل"
                                           style="width:100%; padding:10px 14px; border:1.5px solid {{ $errors->has('current_owner_name') ? '#c0392b' : '#c8e6d4' }}; background:#fff; border-radius:10px; font-size:13.5px; font-weight:700; outline:none;">
                                    @error('current_owner_name') <div style="margin-top:4px; color:#c0392b; font-size:11.5px; font-weight:700;">{{ $message }}</div> @enderror
                                </div>
                                <div>
                                    <label style="display:block; font-size:12px; font-weight:800; color:var(--navy-900); margin-bottom:6px;">شماره تماس *</label>
                                    <input type="tel" wire:model="current_owner_phone" placeholder="۰۷۹۰۰۰۰۰۰۰"
                                           style="width:100%; padding:10px 14px; border:1.5px solid {{ $errors->has('current_owner_phone') ? '#c0392b' : '#c8e6d4' }}; background:#fff; border-radius:10px; font-size:13.5px; font-weight:700; outline:none;">
                                    @error('current_owner_phone') <div style="margin-top:4px; color:#c0392b; font-size:11.5px; font-weight:700;">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div style="background:#eef3fb; border:1px solid #cdd9ef; padding:18px; border-radius:12px;">
                                <div style="font-size:12.5px; color:#1565c0; font-weight:900; margin-bottom:14px; padding-bottom:10px; border-bottom:1px solid #cdd9ef;">
                                    🏠 {{ $this->isPurchase() ? 'خریدار' : 'خریدار (مالک بعدی)' }}
                                </div>
                                <div style="margin-bottom:12px;">
                                    <label style="display:block; font-size:12px; font-weight:800; color:var(--navy-900); margin-bottom:6px;">نام *</label>
                                    <input type="text" wire:model="previous_owner_name" placeholder="نام کامل"
                                           style="width:100%; padding:10px 14px; border:1.5px solid {{ $errors->has('previous_owner_name') ? '#c0392b' : '#cdd9ef' }}; background:#fff; border-radius:10px; font-size:13.5px; font-weight:700; outline:none;">
                                    @error('previous_owner_name') <div style="margin-top:4px; color:#c0392b; font-size:11.5px; font-weight:700;">{{ $message }}</div> @enderror
                                </div>
                                <div>
                                    <label style="display:block; font-size:12px; font-weight:800; color:var(--navy-900); margin-bottom:6px;">شماره تماس *</label>
                                    <input type="tel" wire:model="previous_owner_phone" placeholder="۰۷۸۸۰۰۰۰۰۰"
                                           style="width:100%; padding:10px 14px; border:1.5px solid {{ $errors->has('previous_owner_phone') ? '#c0392b' : '#cdd9ef' }}; background:#fff; border-radius:10px; font-size:13.5px; font-weight:700; outline:none;">
                                    @error('previous_owner_phone') <div style="margin-top:4px; color:#c0392b; font-size:11.5px; font-weight:700;">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- کرایی --}}
                    @if($this->isRent())
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:16px;">
                            <div>
                                <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">مدت قرارداد *</label>
                                <input type="text" wire:model="rent_contract_duration" placeholder="مثلاً یک سال"
                                       style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('rent_contract_duration') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                                @error('rent_contract_duration') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">تاریخ شروع *</label>
                                <input type="text" wire:model="rent_start_date" placeholder="۱۴۰۴/۰۱/۱۵"
                                       style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('rent_start_date') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                                @error('rent_start_date') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">تاریخ ختم *</label>
                                <input type="text" wire:model="rent_end_date" placeholder="۱۴۰۵/۰۱/۱۵"
                                       style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('rent_end_date') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                                @error('rent_end_date') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">نام مالک *</label>
                                <input type="text" wire:model="rent_owner_name" placeholder="نام کامل"
                                       style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('rent_owner_name') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                                @error('rent_owner_name') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">نام کرایه‌گیرنده *</label>
                                <input type="text" wire:model="tenant_name" placeholder="نام کامل"
                                       style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('tenant_name') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                                @error('tenant_name') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">شماره تماس مالک *</label>
                                <input type="tel" wire:model="rent_owner_phone" placeholder="۰۷۹۰۰۰۰۰۰۰"
                                       style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('rent_owner_phone') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                                @error('rent_owner_phone') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">شماره تماس کرایه‌گیرنده *</label>
                                <input type="tel" wire:model="tenant_phone" placeholder="۰۷۸۸۰۰۰۰۰۰"
                                       style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('tenant_phone') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                                @error('tenant_phone') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    @endif

                    {{-- بیع وفا --}}
                    @if($this->isBuyBack())
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                            <div>
                                <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">مدت قرارداد *</label>
                                <input type="text" wire:model="buyback_contract_duration" placeholder="مثلاً دو سال"
                                       style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('buyback_contract_duration') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                                @error('buyback_contract_duration') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">تاریخ شروع *</label>
                                <input type="text" wire:model="buyback_start_date" placeholder="۱۴۰۴/۰۳/۰۱"
                                       style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('buyback_start_date') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                                @error('buyback_start_date') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">تاریخ ختم *</label>
                                <input type="text" wire:model="buyback_end_date" placeholder="۱۴۰۶/۰۳/۰۱"
                                       style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('buyback_end_date') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                                @error('buyback_end_date') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">نام مالک *</label>
                                <input type="text" wire:model="buyback_owner_name" placeholder="نام کامل"
                                       style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('buyback_owner_name') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                                @error('buyback_owner_name') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">نام بیع وفا گیرنده *</label>
                                <input type="text" wire:model="buyback_recipient_name" placeholder="نام کامل"
                                       style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('buyback_recipient_name') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                                @error('buyback_recipient_name') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">شماره تماس مالک *</label>
                                <input type="tel" wire:model="buyback_owner_phone" placeholder="۰۷۹۰۰۰۰۰۰۰"
                                       style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('buyback_owner_phone') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                                @error('buyback_owner_phone') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">شماره تماس گیرنده *</label>
                                <input type="tel" wire:model="buyback_recipient_phone" placeholder="۰۷۸۸۰۰۰۰۰۰"
                                       style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('buyback_recipient_phone') ? '#c0392b' : 'var(--line)' }}; background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                                @error('buyback_recipient_phone') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    @endif

                    {{-- تصاویر تذکره طرفین — خارج از متن قرارداد --}}
                    <div style="margin-top:22px; padding-top:18px; border-top:1px solid var(--line);">
                        <style>
                            .transaction-identity-grid {
                                display: grid;
                                grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr));
                                gap: 14px;
                            }

                            .transaction-identity-card,
                            .transaction-identity-item {
                                min-width: 0;
                                box-sizing: border-box;
                            }

                            .transaction-identity-sides {
                                display: grid;
                                grid-template-columns: repeat(2, minmax(0, 1fr));
                                gap: 10px;
                            }

                            .transaction-identity-file {
                                position: absolute;
                                inset: 0;
                                width: 100%;
                                height: 100%;
                                opacity: 0;
                                cursor: pointer;
                            }

                            .transaction-identity-file-picker {
                                position: relative;
                                display: flex;
                                align-items: center;
                                gap: 8px;
                                width: 100%;
                                min-width: 0;
                                box-sizing: border-box;
                                padding: 8px;
                                overflow: hidden;
                                border: 1px solid #cbd5de;
                                border-radius: 8px;
                                background: #fff;
                                cursor: pointer;
                            }

                            .transaction-identity-file-picker:focus-within {
                                outline: 2px solid var(--gold);
                                outline-offset: 2px;
                            }

                            .transaction-identity-file-button {
                                flex: 0 0 auto;
                                padding: 7px 10px;
                                border-radius: 6px;
                                background: var(--navy-900);
                                color: #fff;
                                font-size: 11px;
                                font-weight: 800;
                            }

                            .transaction-identity-file-name {
                                min-width: 0;
                                overflow: hidden;
                                color: var(--muted);
                                font-size: 11px;
                                text-overflow: ellipsis;
                                white-space: nowrap;
                            }

                            @media (max-width: 520px) {
                                .transaction-identity-sides {
                                    grid-template-columns: minmax(0, 1fr);
                                }
                            }
                        </style>
                        <h3 style="font-size:14px; color:var(--navy-900); font-weight:900; margin:0 0 14px;">تصاویر تذکره طرفین</h3>
                        <div class="transaction-identity-grid">
                            @foreach ($this->participantIdentityRoles() as $role => $roleLabel)
                                <section wire:key="identity-role-{{ $role }}" class="transaction-identity-card" style="padding:14px; border:1px solid var(--line); border-radius:10px; background:#fbfcfd;">
                                    <strong style="display:block; margin-bottom:12px;">{{ $roleLabel }}</strong>
                                    <div class="transaction-identity-sides">
                                        @foreach (['front' => 'روی تذکره', 'back' => 'پشت تذکره'] as $side => $sideLabel)
                                            @php($upload = $identityUploads[$role][$side] ?? null)
                                            @php($existingPath = $identityPaths[$role][$side] ?? null)
                                            <div wire:key="identity-{{ $role }}-{{ $side }}" class="transaction-identity-item">
                                                <label style="display:block; margin-bottom:6px; font-size:12px; font-weight:800;">{{ $sideLabel }}</label>
                                                @if ($upload)
                                                    <img src="{{ $upload->temporaryUrl() }}" alt="پیش‌نمایش {{ $sideLabel }}" style="width:100%; height:110px; object-fit:contain; border:1px solid #dce3e9; border-radius:7px; margin-bottom:6px;">
                                                @elseif ($existingPath && !($identityRemovals[$role][$side] ?? false))
                                                    <a href="{{ route('admin.identity-images.image', ['source' => 'transactions', 'parentId' => $editId, 'role' => $role, 'side' => $side]) }}" target="_blank" rel="noopener">
                                                        <img src="{{ route('admin.identity-images.image', ['source' => 'transactions', 'parentId' => $editId, 'role' => $role, 'side' => $side]) }}" alt="{{ $sideLabel }} {{ $roleLabel }}" style="width:100%; height:110px; object-fit:contain; border:1px solid #dce3e9; border-radius:7px; margin-bottom:6px;">
                                                    </a>
                                                @else
                                                    <div style="height:110px; display:grid; place-items:center; color:var(--muted); border:1px dashed #cbd5de; border-radius:7px; margin-bottom:6px;">تصویر موجود نیست</div>
                                                @endif
                                                <label class="transaction-identity-file-picker">
                                                    <input class="transaction-identity-file" type="file" accept=".jpg,.jpeg,.png,.webp" wire:model="identityUploads.{{ $role }}.{{ $side }}" aria-label="بارگذاری {{ $sideLabel }} {{ $roleLabel }}">
                                                    <span class="transaction-identity-file-button">گزینش تصویر</span>
                                                    <span class="transaction-identity-file-name">{{ $upload?->getClientOriginalName() ?? 'هیچ تصویری انتخاب نشده' }}</span>
                                                </label>
                                                @error('identityUploads.'.$role.'.'.$side) <div style="margin-top:4px; color:#c0392b; font-size:11px;">{{ $message }}</div> @enderror
                                                @if ($existingPath && !($identityRemovals[$role][$side] ?? false))
                                                    <button type="button" wire:click="deleteIdentityImage('{{ $role }}', '{{ $side }}')" style="margin-top:6px; padding:5px 8px; border:0; border-radius:6px; background:#a93226; color:white; cursor:pointer;">حذف پس از ذخیره</button>
                                                @elseif ($identityRemovals[$role][$side] ?? false)
                                                    <span style="display:block; margin-top:6px; color:#a93226; font-size:11px;">پس از ذخیره حذف می‌شود.</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </section>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            {{-- ==================== دکمه‌ها ==================== --}}
            <div style="display:flex; gap:12px; justify-content:center; padding:10px 0 40px;">
                @if($isEditMode)
                    <a href="{{ url()->previous() }}" wire:navigate
                       style="padding:14px 32px; background:#fff; color:var(--muted); border:1.5px solid var(--line-strong); border-radius:10px; text-decoration:none; font-weight:900; display:inline-flex; align-items:center;">
                        انصراف
                    </a>
                @endif

                <button type="submit" wire:loading.attr="disabled"
                        style="padding:14px 40px; background:linear-gradient(135deg, var(--navy-900), var(--navy-800)); color:#fff; border:none; border-radius:10px; font-weight:900; cursor:pointer; font-size:15px;">
                    <span wire:loading.remove>
                        @if($isEditMode) ✓ ذخیره تغییرات @else ✓ ثبت معامله @endif
                    </span>
                    <span wire:loading>در حال ارسال...</span>
                </button>
            </div>

        </form>
    </div>
</div>
