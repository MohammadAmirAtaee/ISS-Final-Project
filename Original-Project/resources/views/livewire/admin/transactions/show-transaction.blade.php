<div>
    <div class="admin-content">

        {{-- ⭐ نوار حالت نمایش --}}
        <div style="background:#e3f2fd; border:1px solid #90caf9; border-radius:10px; padding:14px 18px; margin-bottom:20px; display:flex; align-items:center; justify-content:space-between; gap:14px;">
            <div style="display:flex; align-items:center; gap:10px;">
                <span style="font-size:20px;">👁️</span>
                <div>
                    <strong style="display:block; color:#1565c0; font-size:14px;">حالت نمایش معامله</strong>
                    <span style="font-size:12px; color:#1565c0;">معامله #{{ $id }} — کد {{ $transaction['code'] }}</span>
                </div>
            </div>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('admin.transactions.edit', $id) }}" wire:navigate
                   style="padding:8px 18px; background:#1565c0; color:#fff; border-radius:8px; text-decoration:none; font-weight:900; font-size:13px;">
                    ✏️ ویرایش
                </a>
                <a href="{{ url()->previous() }}" wire:navigate
                   style="padding:8px 18px; background:#fff; color:#1565c0; border:1.5px solid #90caf9; border-radius:8px; text-decoration:none; font-weight:900; font-size:13px;">
                    بازگشت
                </a>
            </div>
        </div>

        {{-- ⭐ اطلاعات اصلی معامله --}}
        <div class="card" style="padding:24px; margin-bottom:20px;">
            <h3 style="font-size:15px; color:var(--navy-900); font-weight:950; margin-bottom:16px;">
                📋 اطلاعات معامله
            </h3>

            {{-- Badgeها --}}
            <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:20px;">
                <span style="background:linear-gradient(135deg, #d7a84f, #f0d58a); color:#0d1f33; padding:4px 14px; border-radius:20px; font-size:0.75rem; font-weight:900;">
                    {{ $transaction['deal_type'] }}
                </span>
                @if(!empty($transaction['deed_type']))
                    <span style="background:rgba(0,0,0,0.05); padding:4px 14px; border-radius:20px; font-size:0.75rem; font-weight:900; color:var(--muted);">
                        قباله {{ $transaction['deed_type'] }}
                    </span>
                @endif
                <span style="background:rgba(212,168,67,0.15); color:#936d12; padding:4px 14px; border-radius:20px; font-size:0.75rem; font-weight:900;">
                    {{ $transaction['status_label'] }}
                </span>
            </div>

            {{-- گرید --}}
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:12px;">

                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px; grid-column:1 / -1;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">کد معامله</div>
                    <div style="font-size:14px; font-weight:900; color:var(--navy-900); font-family:monospace; direction:ltr; text-align:right;">{{ $transaction['code'] }}</div>
                </div>

                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px; grid-column:1 / -1;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">عنوان ملک</div>
                    <div style="font-size:14px; font-weight:900; color:var(--navy-900);">{{ $transaction['title'] }}</div>
                </div>

                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">دسته</div>
                    <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $transaction['property_category'] }}</div>
                </div>

                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">متراژ</div>
                    <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $transaction['area'] === '?' ? '?' : $transaction['area'].' '.$transaction['area_unit_label'] }}</div>
                </div>

                @if($this->showBuildingFields())
                    <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                        <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">تعداد منزل</div>
                        <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $transaction['floors'] }}</div>
                    </div>
                    <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                        <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">تعداد اتاق</div>
                        <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $transaction['rooms'] }}</div>
                    </div>
                    <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                        <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">منزل چندم</div>
                        <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $transaction['floor_number'] }}</div>
                    </div>
                    <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                        <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">تعداد حمام</div>
                        <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $transaction['bathrooms'] }}</div>
                    </div>
                    <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                        <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">تعداد تشناب</div>
                        <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $transaction['toilets'] }}</div>
                    </div>
                @endif

                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">ولایت</div>
                    <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $transaction['province'] }}</div>
                </div>

                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">ناحیه</div>
                    <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $transaction['district'] }}</div>
                </div>

                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">ساحه / ایستگاه</div>
                    <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $transaction['station'] }}</div>
                </div>

                <div style="background:#f8fafc; padding:14px 16px; border-radius:10px; grid-column:1 / -1;">
                    <div style="font-size:11px; color:var(--muted); font-weight:700; margin-bottom:4px;">آدرس توضیحی</div>
                    <div style="font-size:13.5px; font-weight:900; color:var(--navy-900);">{{ $transaction['address'] }}</div>
                </div>
            </div>
        </div>

        {{-- ⭐ قیمت و مالی --}}
        <div class="card" style="padding:24px; margin-bottom:20px;">
            <h3 style="font-size:15px; color:var(--navy-900); font-weight:950; margin-bottom:16px;">
                💰 قیمت و مالی
            </h3>

            <div style="background:linear-gradient(135deg, #fff8e8, #fdf1d8); border:1px solid rgba(215,168,79,.22); padding:18px 20px; border-radius:12px; margin-bottom:14px;">
                <div style="font-size:11px; color:var(--gold-dim); font-weight:700; margin-bottom:6px;">قیمت کل</div>
                <div style="font-size:24px; font-weight:950; color:var(--gold-dim);">
                    {{ $transaction['price'] }} افغانی
                </div>
                <div style="font-size:12.5px; color:var(--muted); margin-top:6px;">{{ $transaction['price_words'] }}</div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px;">
                <div style="background:#f0f9f4; padding:14px 16px; border-radius:10px; border:1px solid #c8e6d4;">
                    <div style="font-size:11px; color:#2f7d56; font-weight:700; margin-bottom:6px;">مقدار پرداخت شده</div>
                    <div style="font-size:18px; font-weight:950; color:#2f7d56;">{{ $transaction['paid_amount'] }}</div>
                    <div style="font-size:11px; color:#2f7d56;">افغانی</div>
                </div>
                <div style="background:#fdf3f2; padding:14px 16px; border-radius:10px; border:1px solid #f5d6d3;">
                    <div style="font-size:11px; color:#c0392b; font-weight:700; margin-bottom:6px;">مقدار باقی‌مانده</div>
                    <div style="font-size:18px; font-weight:950; color:#c0392b;">{{ $transaction['remaining_amount'] }}</div>
                    <div style="font-size:11px; color:#c0392b;">افغانی</div>
                </div>
                <div style="background:#eef3fb; padding:14px 16px; border-radius:10px; border:1px solid #cdd9ef;">
                    <div style="font-size:11px; color:#1565c0; font-weight:700; margin-bottom:6px;">کمیشن دفتر</div>
                    <div style="font-size:18px; font-weight:950; color:#1565c0;">{{ $transaction['commission'] }}</div>
                    <div style="font-size:11px; color:#1565c0;">افغانی</div>
                </div>
            </div>
        </div>

        {{-- ⭐ طرفین معامله --}}
        <div class="card" style="padding:24px; margin-bottom:20px;">
            <h3 style="font-size:15px; color:var(--navy-900); font-weight:950; margin-bottom:16px;">
                👥 طرفین معامله
            </h3>

            {{-- فروشی --}}
            @if($this->isSale() || $this->isPurchase())
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div style="background:#f0f9f4; border:1px solid #c8e6d4; padding:16px; border-radius:12px;">
                        <div style="font-size:12px; color:#2f7d56; font-weight:900; margin-bottom:10px; padding-bottom:8px; border-bottom:1px solid #c8e6d4;">
                            🏠 {{ $this->isPurchase() ? 'فروشنده ملک' : 'فروشنده (مالک فعلی)' }}
                        </div>
                        <div style="font-size:14px; font-weight:900; color:var(--navy-900); margin-bottom:6px;">
                            {{ $transaction['current_owner_name'] }}
                        </div>
                        <div style="font-size:13px; color:var(--muted); direction:ltr; text-align:right;">
                            {{ $transaction['current_owner_phone'] }}
                        </div>
                    </div>
                    <div style="background:#eef3fb; border:1px solid #cdd9ef; padding:16px; border-radius:12px;">
                        <div style="font-size:12px; color:#1565c0; font-weight:900; margin-bottom:10px; padding-bottom:8px; border-bottom:1px solid #cdd9ef;">
                            🏠 {{ $this->isPurchase() ? 'خریدار' : 'خریدار (مالک قبلی)' }}
                        </div>
                        <div style="font-size:14px; font-weight:900; color:var(--navy-900); margin-bottom:6px;">
                            {{ $transaction['previous_owner_name'] }}
                        </div>
                        <div style="font-size:13px; color:var(--muted); direction:ltr; text-align:right;">
                            {{ $transaction['previous_owner_phone'] }}
                        </div>
                    </div>
                </div>
            @endif

            {{-- کرایه / بیع وفا --}}
            @if($this->isRent() || $this->isBuyBack())
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    @if($this->isRent())
                        <div class="card" style="padding:16px;"><strong>مالک</strong><div>{{ $transaction['landlord_name'] }}</div><small>{{ $transaction['landlord_phone'] }}</small></div>
                        <div class="card" style="padding:16px;"><strong>کرایه‌گیرنده</strong><div>{{ $transaction['tenant_name'] }}</div><small>{{ $transaction['tenant_phone'] }}</small></div>
                    @else
                        <div class="card" style="padding:16px;"><strong>مالک گروی</strong><div>{{ $transaction['owner_name'] }}</div><small>{{ $transaction['owner_phone'] }}</small></div>
                        <div class="card" style="padding:16px;"><strong>طرف مقابل</strong><div>{{ $transaction['recipient_name'] }}</div><small>{{ $transaction['recipient_phone'] }}</small></div>
                    @endif
                </div>
            @endif
        </div>

        @if ($identityParticipants !== [])
            <div class="card" style="padding:24px; margin-bottom:20px;">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:16px;">
                    <h3 style="margin:0; font-size:15px; color:var(--navy-900); font-weight:950;">تصاویر تذکره طرفین</h3>
                    <a href="{{ route('admin.transactions.edit', $id) }}" wire:navigate class="btn btn-warning btn-sm">مدیریت و ویرایش تذکره‌ها</a>
                </div>
                <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:14px;">
                    @foreach ($identityParticipants as $person)
                        <section style="padding:14px; border:1px solid var(--line); border-radius:10px;">
                            <strong>{{ $person['label'] }} — {{ $person['name'] }}</strong>
                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-top:10px;">
                                @foreach (['front' => 'روی تذکره', 'back' => 'پشت تذکره'] as $side => $label)
                                    @if ($person['has_'.$side])
                                        <a href="{{ route('admin.identity-images.image', ['source' => 'transactions', 'parentId' => $id, 'role' => $person['role'], 'side' => $side]) }}" target="_blank" rel="noopener" style="color:var(--navy-900);">{{ $label }}</a>
                                    @else
                                        <span style="color:var(--muted);">{{ $label }} ثبت نشده</span>
                                    @endif
                                @endforeach
                            </div>
                            @if ($person['has_front'] || $person['has_back'])
                                <a href="{{ route('admin.identity-images.print', ['source' => 'transactions', 'parentId' => $id, 'role' => $person['role']]) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm" style="display:inline-flex; margin-top:12px;">چاپ تذکره</a>
                            @endif
                        </section>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ⭐ امکانات و توضیحات --}}
        <div class="card" style="padding:24px;">
            @if(!empty($transaction['features']))
                <div style="margin-bottom:20px;">
                    <h4 style="font-size:13.5px; color:var(--navy-900); font-weight:900; margin-bottom:12px;">امکانات</h4>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        @foreach($transaction['features'] as $feature)
                            <span style="padding:8px 14px; background:#fffbf2; border:1px solid rgba(215,168,79,.32); border-radius:10px; color:var(--gold-dim); font-size:12.5px; font-weight:800;">
                                {{ $feature }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(!empty($transaction['details']))
                <div>
                    <h4 style="font-size:13.5px; color:var(--navy-900); font-weight:900; margin-bottom:12px;">جزئیات بیشتر</h4>
                    <p style="color:var(--muted); line-height:2; font-size:13.5px;">{{ $transaction['details'] }}</p>
                </div>
            @endif
        </div>

    </div>
</div>
