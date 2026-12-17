<div>
    <div class="admin-content">

        {{-- پیام موفقیت --}}
        @if (session('success'))
            <div class="alert alert-success" style="margin-bottom: 20px;">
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
                        <span style="font-size:12px; color:#8a6f34;">در حال ویرایش ملک #{{ $editId }}</span>
                    </div>
                </div>
                <div style="display:flex; gap:8px;">
                    <a href="{{ route('admin.properties.view', $editId) }}" wire:navigate class="btn btn-outline">
                        👁️ نمایش
                    </a>
                    <a href="{{ route('admin.properties.list') }}" wire:navigate class="btn btn-outline">
                        انصراف
                    </a>
                </div>
            </div>
        @endif

        <form wire:submit="save">

            {{-- ==================== STEP 1: عکس‌ها ==================== --}}
            <div class="card" style="padding:28px; margin-bottom:20px;">
                <h2 style="font-size:17px; color:var(--navy-900); font-weight:950; margin-bottom:6px;">
                    عکس‌های ملک
                </h2>
                <p style="color:var(--muted); font-size:13px; margin-bottom:18px;">
                    سه عکس واضح از ملک (اختیاری). حجم هر عکس باید کمتر از ۱۰MB باشد.
                </p>

                {{-- عکس‌های موجود (حالت ویرایش) --}}
                @if($isEditMode && !empty($existingPhotos))
                    <div style="margin-bottom:22px;">
                        <h4 style="font-size:13px; font-weight:700; color:#0d1f33; margin-bottom:12px;">
                            عکس‌های فعلی:
                        </h4>
                        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(160px, 1fr)); gap:12px;">
                            @foreach($existingPhotos as $index => $photo)
                                <div style="position:relative; aspect-ratio:4/3; border:1.5px solid #d4a843; border-radius:10px; overflow:hidden; background:#fbf9f3;">
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($photo) }}" alt="عکس {{ $index + 1 }}"
                                         style="width:100%; height:100%; object-fit:cover;"
                                         onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect width=%22100%22 height=%22100%22 fill=%22%23eef3f6%22/><circle cx=%2250%22 cy=%2235%22 r=%2215%22 fill=%22%234A90D9%22/></svg>';">
                                    <span style="position:absolute; bottom:6px; right:6px; background:rgba(13,31,51,.85); color:#F0D58A; padding:2px 10px; border-radius:20px; font-size:0.7rem; font-weight:700;">
                                        عکس {{ $index + 1 }}
                                    </span>
                                    <button type="button" wire:click="removeExistingPhoto({{ $index }})"
                                            onclick="return confirm('حذف این عکس؟')"
                                            style="position:absolute; top:6px; left:6px; width:24px; height:24px; border-radius:50%; background:rgba(192,57,43,.9); color:#fff; border:none; cursor:pointer; font-size:14px; line-height:1;">
                                        ×
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- آپلود عکس‌های جدید --}}
                <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:14px;">
                    @foreach([1, 2, 3] as $i)
                        @php $prop = 'photo' . $i; @endphp
                        <div>
                            <label style="display:block; cursor:pointer; position:relative; aspect-ratio:4/3; border:2px dashed {{ $errors->has($prop) ? '#c0392b' : ($this->$prop ? 'var(--gold)' : '#cfd9e2') }}; background:{{ $errors->has($prop) ? '#fdf3f2' : '#fbfcfd' }}; border-radius:12px; overflow:hidden;">
                                @if($this->$prop)
                                    <img src="{{ $this->$prop->temporaryUrl() }}" alt="" style="width:100%; height:100%; object-fit:cover;">
                                    <button type="button" wire:click.prevent.stop="removePhoto({{ $i }})"
                                            style="position:absolute; top:6px; left:6px; width:28px; height:28px; border-radius:50%; background:rgba(192,57,43,.9); color:#fff; border:none; cursor:pointer; font-size:16px;">
                                        ×
                                    </button>
                                @else
                                    <div style="display:flex; flex-direction:column; align-items:center; justify-content:center; height:100%; color:{{ $errors->has($prop) ? '#c0392b' : 'var(--muted)' }}; gap:8px;">
                                        <i class="fas fa-cloud-upload-alt" style="font-size:24px; opacity:0.5;"></i>
                                        <span style="font-size:12px; font-weight:800;">
                                            @if($isEditMode) عکس جدید {{ $i }} @else عکس شماره {{ $i }} @endif
                                        </span>
                                    </div>
                                    <input type="file" wire:model="{{ $prop }}" accept="image/*" style="display:none;">
                                @endif
                            </label>
                            @error($prop) <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ==================== STEP 2: مشخصات اصلی ==================== --}}
            <div class="card" style="padding:28px; margin-bottom:20px;">
                <h2 style="font-size:17px; color:var(--navy-900); font-weight:950; margin-bottom:18px;">
                    مشخصات اصلی
                </h2>

                {{-- نوع معامله --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">نوع معامله *</label>
                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        @foreach(['کرایی', 'بیع وفا', 'فروشی'] as $type)
                            <label style="padding:10px 20px; border:1.5px solid {{ $deal_type === $type ? 'var(--gold)' : '#cfd9e2' }}; background:{{ $deal_type === $type ? 'var(--gold)' : '#fff' }}; color:{{ $deal_type === $type ? 'var(--navy-950)' : 'var(--muted)' }}; border-radius:10px; cursor:pointer; font-weight:900; font-size:13px;">
                                <input type="radio" wire:model.live="deal_type" value="{{ $type }}" style="display:none;">
                                {{ $type }}
                            </label>
                        @endforeach
                    </div>
                    @error('deal_type') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                </div>

                {{-- نوعیت قباله --}}
                @if($this->isSale())
                    <div style="margin-bottom:18px;">
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">نوعیت قباله *</label>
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

                {{-- ⭐ فیلدهای ساختمانی — فقط برای خانه/واحد/آپارتمان --}}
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

            {{-- ==================== STEP 3: قیمت ==================== --}}
            <div class="card" style="padding:28px; margin-bottom:20px;">
                <h2 style="font-size:17px; color:var(--navy-900); font-weight:950; margin-bottom:18px;">
                    قیمت
                </h2>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:18px;">
                    <div>
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">قیمت (افغانی) *</label>
                        <input type="number" wire:model="price" min="1" placeholder="۱۲۰۰۰۰۰"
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

                {{-- ⭐ چک‌باکس قابل مذاکره --}}
                <div style="margin-bottom:18px;">
                    <label style="display:flex; align-items:center; gap:10px; cursor:pointer; padding:14px 18px; background:{{ $price_negotiable ? '#fffbf2' : '#fbfcfd' }}; border:1.5px solid {{ $price_negotiable ? 'var(--gold)' : 'var(--line)' }}; border-radius:10px;">
                        <input type="checkbox" wire:model.live="price_negotiable" style="width:18px; height:18px; accent-color:var(--gold); cursor:pointer;">
                        <div>
                            <strong style="display:block; font-size:13.5px; color:var(--navy-900); font-weight:900;">قیمت قابل مذاکره است</strong>
                            <span style="font-size:11.5px; color:var(--muted);">با فعال بودن، در فهرست با برچسب «قابل مذاکره» نمایش داده می‌شود.</span>
                        </div>
                    </label>
                </div>

                @if($this->isBuyBack())
                    <div>
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">مقدار کرایه (اختیاری)</label>
                        <input type="number" wire:model="mortgage_rent" min="0" placeholder="در صورت نیاز"
                               style="width:100%; padding:12px 16px; border:1.5px solid var(--line); background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                    </div>
                @endif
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
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">ناحیه *</label>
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

                {{-- ⭐ حمام و تشناب — فقط برای خانه/واحد/آپارتمان --}}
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

            {{-- ==================== STEP 6: مالک ==================== --}}
            <div class="card" style="padding:28px; margin-bottom:20px;">
                <h2 style="font-size:17px; color:var(--navy-900); font-weight:950; margin-bottom:18px;">معلومات مالک</h2>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:18px;">
                    <div>
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">نام مالک *</label>
                        <input type="text" wire:model="owner_name" placeholder="نام کامل"
                               style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('owner_name') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('owner_name') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                        @error('owner_name') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">شماره تماس *</label>
                        <input type="tel" wire:model="phone" placeholder="۰۷۹۰۰۰۰۰۰۰"
                               style="width:100%; padding:12px 16px; border:1.5px solid {{ $errors->has('phone') ? '#c0392b' : 'var(--line)' }}; background:{{ $errors->has('phone') ? '#fdf3f2' : '#fbfcfd' }}; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                        @error('phone') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:900; color:var(--navy-900); margin-bottom:8px;">واتساپ (اختیاری)</label>
                    <input type="tel" wire:model="whatsapp" placeholder="اختیاری"
                           style="width:100%; padding:12px 16px; border:1.5px solid var(--line); background:#fbfcfd; border-radius:10px; font-size:14px; font-weight:700; outline:none;">
                    @error('whatsapp') <div style="margin-top:6px; color:#c0392b; font-size:12px; font-weight:700;">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- ==================== دکمه‌ها ==================== --}}
            <div style="display:flex; gap:12px; justify-content:center; padding:10px 0 40px;">
                @if($isEditMode)
                    <a href="{{ route('admin.properties.list') }}" wire:navigate
                       style="padding:14px 32px; background:#fff; color:var(--muted); border:1.5px solid var(--line-strong); border-radius:10px; text-decoration:none; font-weight:900; display:inline-flex; align-items:center;">
                        انصراف
                    </a>
                @endif

                <button type="submit" wire:loading.attr="disabled"
                        style="padding:14px 40px; background:linear-gradient(135deg, var(--navy-900), var(--navy-800)); color:#fff; border:none; border-radius:10px; font-weight:900; cursor:pointer; font-size:15px;">
                    <span wire:loading.remove>
                        @if($isEditMode) ✓ ذخیره تغییرات @else ✓ ثبت ملک @endif
                    </span>
                    <span wire:loading>در حال ارسال...</span>
                </button>
            </div>

        </form>
    </div>
</div>
