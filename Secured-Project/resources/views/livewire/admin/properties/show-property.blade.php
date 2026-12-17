<div>
    <div class="admin-content">

        {{-- نوار حالت نمایش --}}
        <div style="background:#e3f2fd; border:1px solid #90caf9; border-radius:10px; padding:14px 18px; margin-bottom:20px; display:flex; align-items:center; justify-content:space-between; gap:14px;">
            <div style="display:flex; align-items:center; gap:10px;">
                <span style="font-size:20px;">👁️</span>
                <div>
                    <strong style="display:block; color:#1565c0; font-size:14px;">حالت نمایش</strong>
                    <span style="font-size:12px; color:#1565c0;">در حال مشاهده ملک #{{ $id }}</span>
                </div>
            </div>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('admin.properties.edit', $id) }}" wire:navigate
                   style="padding:8px 18px; background:#1565c0; color:#fff; border-radius:8px; text-decoration:none; font-weight:900; font-size:13px;">
                    ✏️ ویرایش
                </a>
                <a href="{{ route('admin.properties.list') }}" wire:navigate
                   style="padding:8px 18px; background:#fff; color:#1565c0; border:1.5px solid #90caf9; border-radius:8px; text-decoration:none; font-weight:900; font-size:13px;">
                    بازگشت
                </a>
            </div>
        </div>

        {{-- ⭐ عکس‌ها --}}
        @if(!empty($property['photos']))
            <div class="card" style="padding:20px; margin-bottom:20px;">
                <h3 style="font-size:15px; color:var(--navy-900); font-weight:950; margin-bottom:14px;">
                    📷 عکس‌های ملک
                </h3>
                <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:12px;">
                    @foreach($property['photos'] as $index => $photo)
                        <div style="position:relative; aspect-ratio:4/3; border:1.5px solid var(--gold); border-radius:12px; overflow:hidden; background:#fbf9f3;">
                            <img src="{{ asset($photo) }}" alt="عکس {{ $index + 1 }}"
                                 style="width:100%; height:100%; object-fit:cover;"
                                 onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect width=%22100%22 height=%22100%22 fill=%22%23eef3f6%22/><circle cx=%2250%22 cy=%2235%22 r=%2215%22 fill=%22%234A90D9%22/><path d=%22M20 90 Q20 60 50 60 Q80 60 80 90 Z%22 fill=%22%234A90D9%22/></svg>';">
                            <span style="position:absolute; bottom:6px; right:6px; background:rgba(13,31,51,.85); color:#F0D58A; padding:2px 10px; border-radius:20px; font-size:0.7rem; font-weight:700;">
                                عکس {{ $index + 1 }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ⭐ جزئیات ملک — فقط اطلاعات ملک، بدون معامله --}}
        <div class="card" style="padding:24px;">
            <h3 style="font-size:15px; color:var(--navy-900); font-weight:950; margin-bottom:16px;">
                📋 مشخصات ملک
            </h3>

            {{-- Badgeها --}}
            <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:20px;">
                <span style="background:linear-gradient(135deg, #d7a84f, #f0d58a); color:#0d1f33; padding:4px 14px; border-radius:20px; font-size:0.75rem; font-weight:900;">
                    {{ $property['deal_type'] }}
                </span>
                <span style="background:rgba(0,0,0,0.05); padding:4px 14px; border-radius:20px; font-size:0.75rem; font-weight:900; color:var(--muted);">
                    {{ $property['property_category'] }}
                </span>
                <span style="background:rgba(212,168,67,0.15); color:#936d12; padding:4px 14px; border-radius:20px; font-size:0.75rem; font-weight:900;">
                    {{ $property['status_label'] }}
                </span>
            </div>

            {{-- گرید اطلاعات --}}
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:12px;">

                {{-- عنوان --}}
                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px; grid-column:1 / -1;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">عنوان ملک</div>
                    <div style="font-size:14px; font-weight:900; color:var(--navy-900);">{{ $property['title'] }}</div>
                </div>

                {{-- نوع معامله --}}
                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">نوع معامله</div>
                    <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $property['deal_type'] }}</div>
                </div>

                {{-- نوعیت قباله --}}
                @if(!empty($property['deed_type']))
                    <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                        <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">نوعیت قباله</div>
                        <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $property['deed_type'] }}</div>
                    </div>
                @endif

                {{-- دسته --}}
                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">دسته ملک</div>
                    <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $property['property_category'] }}</div>
                </div>

                {{-- متراژ --}}
                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">متراژ</div>
                    <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $property['area'] === '?' ? '?' : $property['area'].' '.$property['area_unit_label'] }}</div>
                </div>

                {{-- ⭐ فیلدهای ساختمانی — فقط برای خانه/واحد/آپارتمان --}}
                @if($this->showBuildingFields())
                    @if(!empty($property['floors']))
                        <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                            <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">تعداد منزل</div>
                            <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $property['floors'] }}</div>
                        </div>
                    @endif

                    @if(!empty($property['rooms']))
                        <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                            <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">تعداد اتاق</div>
                            <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $property['rooms'] }}</div>
                        </div>
                    @endif

                    @if(!empty($property['floor_number']))
                        <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                            <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">منزل چندم</div>
                            <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $property['floor_number'] }}</div>
                        </div>
                    @endif

                    @if(!empty($property['bathrooms']))
                        <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                            <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">تعداد حمام</div>
                            <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $property['bathrooms'] }}</div>
                        </div>
                    @endif

                    @if(!empty($property['toilets']))
                        <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                            <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">تعداد تشناب</div>
                            <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $property['toilets'] }}</div>
                        </div>
                    @endif
                @endif

                {{-- ولایت --}}
                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">ولایت</div>
                    <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $property['province'] }}</div>
                </div>

                {{-- ناحیه --}}
                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">ناحیه</div>
                    <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $property['district'] }}</div>
                </div>

                {{-- ساحه --}}
                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">ساحه / ایستگاه</div>
                    <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $property['station'] }}</div>
                </div>

                {{-- آدرس --}}
                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px; grid-column:1 / -1;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">آدرس توضیحی</div>
                    <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $property['address'] }}</div>
                </div>
            </div>

            {{-- ⭐ قیمت --}}
            <div style="margin-top:20px; background:linear-gradient(135deg, #fff8e8, #fdf1d8); border:1px solid rgba(215,168,79,.22); padding:18px 20px; border-radius:12px;">
                <div style="font-size:11px; color:var(--gold-dim); font-weight:700; margin-bottom:6px;">قیمت</div>
                <div style="font-size:24px; font-weight:950; color:var(--gold-dim);">
                    {{ $property['price'] }} افغانی
                    @if($property['price_negotiable'])
                        <span style="font-size:13px; color:var(--muted); font-weight:700; background:rgba(215,168,79,.15); padding:2px 10px; border-radius:8px; margin-right:8px;">
                            قابل مذاکره
                        </span>
                    @endif
                </div>
                <div style="font-size:12.5px; color:var(--muted); margin-top:6px;">{{ $property['price_words'] }}</div>
            </div>

            {{-- ⭐ امکانات --}}
            @if(!empty($property['features']))
                <div style="margin-top:24px;">
                    <h4 style="font-size:13.5px; color:var(--navy-900); font-weight:900; margin-bottom:12px;">امکانات</h4>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        @foreach($property['features'] as $feature)
                            <span style="padding:8px 14px; background:#fffbf2; border:1px solid rgba(215,168,79,.32); border-radius:10px; color:var(--gold-dim); font-size:12.5px; font-weight:800;">
                                {{ $feature }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ⭐ توضیحات --}}
            @if(!empty($property['details']))
                <div style="margin-top:24px;">
                    <h4 style="font-size:13.5px; color:var(--navy-900); font-weight:900; margin-bottom:12px;">توضیحات</h4>
                    <p style="color:var(--muted); line-height:2; font-size:13.5px;">{{ $property['details'] }}</p>
                </div>
            @endif

            {{-- ⭐ معلومات مالک --}}
            <div style="margin-top:24px; padding-top:24px; border-top:2px solid #e2e9ef;">
                <h4 style="font-size:13.5px; color:var(--navy-900); font-weight:900; margin-bottom:12px;">
                    👤 معلومات مالک
                </h4>
                <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:12px;">
                    <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                        <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">نام مالک</div>
                        <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $property['owner_name'] }}</div>
                    </div>
                    <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                        <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">شماره تماس</div>
                        <div style="font-size:13.5px; font-weight:900; color:var(--navy-900); direction:ltr; text-align:right;">{{ $property['phone'] }}</div>
                    </div>
                    @if(!empty($property['whatsapp']))
                        <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                            <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">واتساپ</div>
                            <div style="font-size:13.5px; font-weight:900; color:var(--navy-900); direction:ltr; text-align:right;">{{ $property['whatsapp'] }}</div>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- ⭐ توضیح: معامله‌ای صورت نگرفته --}}
        <div style="margin-top:20px; padding:16px 20px; background:#e3f2fd; border:1px solid #90caf9; border-radius:12px; font-size:13px; color:#1565c0; line-height:1.9;">
            <strong style="display:block; margin-bottom:4px;">ℹ️ توجه:</strong>
            این ملک فقط ثبت شده و هنوز معامله‌ای روی آن انجام نشده است. برای ثبت معامله (خرید، فروش، کرایه، بیع وفا) از بخش <strong>معاملات</strong> یا <strong>ثبت سند</strong> استفاده کنید.
        </div>

    </div>
</div>
