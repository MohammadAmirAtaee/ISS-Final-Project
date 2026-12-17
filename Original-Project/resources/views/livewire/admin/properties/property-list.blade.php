<div>
    <div class="admin-content">

        {{-- هدر صفحه --}}
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; gap:20px; flex-wrap:wrap;">
            <div>
                <h1 style="font-size:24px; color:var(--navy-900); font-weight:950; margin-bottom:6px;">
                    لیست املاک ثبت‌شده
                </h1>
                <p style="color:var(--muted); font-size:13.5px; max-width:640px; line-height:1.8;">
                    تمام ملک‌های ثبت‌شده توسط مالکان یا ادمین در این صفحه نمایش داده می‌شوند.
                </p>
            </div>
            <a href="{{ route('admin.properties.create') }}" wire:navigate
               style="padding:12px 24px; background:linear-gradient(135deg, #0d1f33, #16324a); color:#fff; border-radius:10px; text-decoration:none; font-weight:900; display:inline-flex; align-items:center; gap:8px;">
                <i class="fas fa-plus"></i> افزودن ملک جدید
            </a>
        </div>

        {{-- فیلترها --}}
        <div class="card" style="padding:20px; margin-bottom:20px;">
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:12px;">

                {{-- جستجو --}}
                <div style="grid-column:1 / -1;">
                    <input type="search" wire:model.live.debounce.400ms="search"
                           placeholder="🔍 جستجو در عنوان، موقعیت یا نام مالک..."
                           style="width:100%; padding:12px 16px; border:1.5px solid #e2e9ef; border-radius:10px; background:#fbfcfd; font-size:13.5px; font-weight:700; outline:none;">
                </div>

                {{-- نوع معامله --}}
                <select wire:model.live="deal_type"
                        style="padding:10px 16px; border:1.5px solid #e2e9ef; border-radius:10px; background:#fbfcfd; font-size:13px; font-weight:700; outline:none;">
                    <option value="">همه نوعیت‌ها</option>
                    <option value="فروشی">فروشی</option>
                    <option value="کرایی">کرایی</option>
                    <option value="بیع وفا">بیع وفا</option>
                </select>

                {{-- دسته --}}
                <select wire:model.live="property_category"
                        style="padding:10px 16px; border:1.5px solid #e2e9ef; border-radius:10px; background:#fbfcfd; font-size:13px; font-weight:700; outline:none;">
                    <option value="">همه دسته‌ها</option>
                    <option value="خانه">خانه</option>
                    <option value="بلاک">واحد</option>
                    <option value="زمین">زمین</option>
                    <option value="آپارتمان">آپارتمان</option>
                    <option value="دکان">دکان</option>
                </select>

                {{-- وضعیت --}}
                <select wire:model.live="status"
                        style="padding:10px 16px; border:1.5px solid #e2e9ef; border-radius:10px; background:#fbfcfd; font-size:13px; font-weight:700; outline:none;">
                    <option value="">همه وضعیت‌ها</option>
                    <option value="pending">در انتظار بررسی</option>
                    <option value="saved">ذخیره شده</option>
                    <option value="needs_edit">نیاز به اصلاح</option>
                    <option value="rejected">رد شده</option>
                    <option value="published">منتشر شده</option>
                </select>

                {{-- پاک کردن --}}
                @if($this->hasActiveFilters())
                    <button type="button" wire:click="resetFilters"
                            style="padding:10px 20px; background:#fff; color:var(--muted); border:1.5px solid var(--line-strong); border-radius:10px; font-weight:900; font-size:13px; cursor:pointer;">
                        <i class="fas fa-times"></i> پاک کردن
                    </button>
                @endif
            </div>
        </div>

        {{-- تعداد نتایج --}}
        <div style="margin-bottom:16px; color:var(--muted); font-weight:700; font-size:13.5px;">
            {{ $filteredProperties->total() }} ملک یافت شد
        </div>

        {{-- لیست ملک‌ها --}}
        @if(count($filteredProperties) > 0)
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(300px, 1fr)); gap:20px;">
                @foreach($filteredProperties as $property)
                    <div class="card" style="overflow:hidden; display:flex; flex-direction:column;">

                        {{-- عکس‌ها --}}
                        @php
                            $photos = $property['photos'] ?? [];
                            $photoCount = count($photos);
                        @endphp
                        <div style="display:grid; grid-template-columns:2fr 1fr; grid-template-rows:1fr 1fr; gap:3px; height:180px; position:relative; overflow:hidden; background:#eef3f6;">
                            @if($photoCount >= 3)
                                <img src="{{ asset($photos[0]) }}" alt="" style="grid-row:1 / 3; width:100%; height:100%; object-fit:cover;">
                                <img src="{{ asset($photos[1]) }}" alt="" style="width:100%; height:100%; object-fit:cover;">
                                <img src="{{ asset($photos[2]) }}" alt="" style="width:100%; height:100%; object-fit:cover;">
                            @elseif($photoCount == 1)
                                <img src="{{ asset($photos[0]) }}" alt="" style="grid-column:1 / -1; grid-row:1 / -1; width:100%; height:100%; object-fit:cover;">
                            @else
                                <div style="grid-column:1 / -1; display:flex; align-items:center; justify-content:center; color:#8b98a8;">
                                    <i class="fas fa-image" style="font-size:2.5rem; opacity:0.3;"></i>
                                </div>
                            @endif

                            @if($photoCount > 0)
                                <span style="position:absolute; top:8px; left:8px; background:rgba(13,31,51,.85); color:#F0D58A; padding:3px 10px; border-radius:20px; font-size:0.7rem; font-weight:700;">
                                    <i class="fas fa-camera"></i> {{ $photoCount }}
                                </span>
                            @endif
                        </div>

                        {{-- بدنه --}}
                        <div style="padding:16px 18px; flex:1; display:flex; flex-direction:column;">
                            <div style="display:flex; gap:6px; flex-wrap:wrap; margin-bottom:8px;">
                                <span style="background:linear-gradient(135deg, #d7a84f, #f0d58a); color:#0d1f33; padding:2px 10px; border-radius:20px; font-size:0.7rem; font-weight:800;">
                                    {{ $property['deal_type'] }}
                                </span>
                                <span style="background:rgba(0,0,0,0.05); padding:2px 10px; border-radius:20px; font-size:0.7rem; font-weight:800; color:var(--muted);">
                                    {{ $property['property_category'] }}
                                </span>
                                <span style="background:rgba(212,168,67,0.15); color:#936d12; padding:2px 10px; border-radius:20px; font-size:0.7rem; font-weight:800;">
                                    {{ $property['status_label'] }}
                                </span>
                            </div>

                            <h3 style="font-size:15px; font-weight:900; color:var(--navy-900); margin-bottom:6px;">
                                {{ $property['title'] }}
                            </h3>

                            <p style="font-size:12px; color:var(--muted); margin-bottom:8px;">
                                <i class="fas fa-map-marker-alt" style="color:var(--gold);"></i>
                                {{ $property['location'] }}
                            </p>

                            <div style="display:flex; gap:10px; font-size:12px; color:var(--muted); margin-bottom:8px;">
                                <span>{{ $property['area'] === '?' ? '?' : $property['area'].' '.$property['area_unit_label'] }}</span>
                                <span>{{ $property['rooms'] }} اتاق</span>
                            </div>

                            <div style="font-size:1.1rem; font-weight:950; color:var(--navy-900); margin-bottom:6px;">
                                {{ $property['price'] }} افغانی
                                @if($property['price_negotiable'])
                                    <span style="font-size:0.7rem; color:var(--gold-dim); font-weight:700;">قابل مذاکره</span>
                                @endif
                            </div>

                            <div style="font-size:12px; color:var(--muted); margin-bottom:12px;">
                                <i class="fas fa-user"></i> {{ $property['owner_name'] }}
                                <span style="margin-right:8px; direction:ltr; display:inline-block;">{{ $property['phone'] }}</span>
                            </div>

                            {{-- دکمه‌ها --}}
                            <div style="display:flex; gap:6px; margin-top:auto;">
                                <a href="{{ route('admin.properties.view', $property['id']) }}" wire:navigate
                                   style="flex:1; padding:8px 12px; background:#0d1f33; color:#fff; border-radius:8px; text-decoration:none; font-weight:900; font-size:12px; text-align:center;">
                                    <i class="fas fa-eye"></i> مشاهده
                                </a>
                                <a href="{{ route('admin.properties.edit', $property['id']) }}" wire:navigate
                                   style="flex:1; padding:8px 12px; background:#d7a84f; color:#0d1f33; border-radius:8px; text-decoration:none; font-weight:900; font-size:12px; text-align:center;">
                                    <i class="fas fa-edit"></i> ویرایش
                                </a>
                                <button type="button" class="btn btn-success btn-sm" wire:click="setStatus({{ $property['id'] }}, 'published')" title="نشر ملک"><i class="fas fa-check"></i></button>
                                <button type="button" class="btn btn-danger btn-sm" wire:click="delete({{ $property['id'] }})" wire:confirm="ملک حذف شود؟" title="حذف"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card" style="text-align:center; padding:60px 20px;">
                <i class="fas fa-inbox" style="font-size:3rem; opacity:0.3; color:var(--muted);"></i>
                <p style="margin-top:12px; color:var(--muted); font-weight:700;">
                    هیچ ملکی با این فیلترها یافت نشد.
                </p>
                @if($this->hasActiveFilters())
                    <button type="button" wire:click="resetFilters"
                            style="margin-top:16px; padding:10px 24px; background:#fff; color:var(--muted); border:1.5px solid var(--line-strong); border-radius:10px; font-weight:900; cursor:pointer;">
                        پاک کردن فیلترها
                    </button>
                @endif
            </div>
        @endif

    </div>
    {{ $filteredProperties->links('livewire.admin.partials.pagination') }}
</div>
