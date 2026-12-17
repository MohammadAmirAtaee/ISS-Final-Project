<div>

    {{-- ==================== HERO ==================== --}}
    <section style="padding: 140px 0 40px; background: var(--navy-950);">
        <div class="wrap">
            <a href="{{ route('properties.index') }}" wire:navigate
               style="color: var(--gold-soft); font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 16px;">
                ← بازگشت به لیست ملک‌ها
            </a>
            <h1 style="color: #fff; font-size: clamp(24px, 3vw, 36px); line-height: 1.4; font-weight: 950;">
                {{ $property['title'] }}
            </h1>
            <p style="color: #c8d0dc; margin-top: 8px; font-size: 14px;">
                {{ $property['location'] }}
            </p>
        </div>
    </section>

    {{-- ==================== CONTENT ==================== --}}
    <section class="section" style="padding: 40px 0;">
        <div class="wrap">
            <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 32px;">

                {{-- گالری --}}
                <div>
                    <div style="border-radius: 16px; overflow: hidden; box-shadow: 0 14px 34px -20px rgba(16,42,67,.28);">
                        <img src="{{ asset($property['images'][0]) }}" alt="{{ $property['title'] }}"
                             style="width: 100%; height: 460px; object-fit: cover; display: block;"
                             id="mainImage">
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-top: 10px;">
                        @foreach($property['images'] as $index => $img)
                            <button type="button"
                                    onclick="document.getElementById('mainImage').src='{{ asset($img) }}'"
                                    style="border-radius: 10px; overflow: hidden; padding: 0; border: 2px solid {{ $index === 0 ? 'var(--gold)' : 'transparent' }}; cursor: pointer;">
                                <img src="{{ asset($img) }}" alt=""
                                     style="width: 100%; height: 100px; object-fit: cover; display: block;">
                            </button>
                        @endforeach
                    </div>

                    <h3 style="margin-top: 32px; color: var(--navy-900); font-size: 18px; font-weight: 950;">
                        امکانات
                    </h3>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px;">
                        @foreach($property['features'] as $feature)
                            <span style="padding: 8px 14px; background: #fffbf2; border: 1px solid rgba(215,168,79,.32); border-radius: 10px; color: var(--gold-dim); font-size: 12.5px; font-weight: 900;">
                                {{ $feature }}
                            </span>
                        @endforeach
                    </div>

                    <h3 style="margin-top: 32px; color: var(--navy-900); font-size: 18px; font-weight: 950;">
                        توضیحات
                    </h3>
                    <p style="margin-top: 12px; color: var(--muted); line-height: 2; font-size: 14px;">
                        {{ $property['description'] }}
                    </p>
                </div>

                {{-- اطلاعات --}}
                <div>
                    <div style="background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 24px; box-shadow: 0 14px 34px -20px rgba(16,42,67,.28);">
                        <span style="display: inline-block; padding: 6px 14px; background: linear-gradient(135deg, var(--gold), #c8993e); color: var(--navy-950); border-radius: 10px; font-size: 12px; font-weight: 950;">
                            {{ $property['deal_type_label'] }}
                        </span>

                        <div style="margin-top: 18px; padding: 14px 16px; background: linear-gradient(135deg, #fff8e8, #fdf1d8); border-radius: 12px; border: 1px solid rgba(215,168,79,.22);">
                            <div style="font-size: 22px; font-weight: 950; color: var(--gold-dim);">
                                {{ $property['price_label'] }} افغانی
                            </div>
                            <small style="display: block; font-size: 12px; color: var(--muted); margin-top: 4px; font-weight: 700;">
                                {{ $property['price_note'] }}
                            </small>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 18px;">
                            <div style="padding: 10px 12px; background: #f4f7f9; border-radius: 10px;">
                                <div style="font-size: 11px; color: var(--muted); font-weight: 700;">متراژ</div>
                                <div style="font-weight: 950; color: var(--navy-900);">{{ $property['area'] !== null ? $property['area'].' '.$property['area_unit_label'] : '?' }}</div>
                            </div>
                            <div style="padding: 10px 12px; background: #f4f7f9; border-radius: 10px;">
                                <div style="font-size: 11px; color: var(--muted); font-weight: 700;">اتاق</div>
                                <div style="font-weight: 950; color: var(--navy-900);">{{ $property['rooms'] }}</div>
                            </div>
                            <div style="padding: 10px 12px; background: #f4f7f9; border-radius: 10px;">
                                <div style="font-size: 11px; color: var(--muted); font-weight: 700;">منزل</div>
                                <div style="font-weight: 950; color: var(--navy-900);">{{ $property['floors'] }}</div>
                            </div>
                            <div style="padding: 10px 12px; background: #f4f7f9; border-radius: 10px;">
                                <div style="font-size: 11px; color: var(--muted); font-weight: 700;">قباله</div>
                                <div style="font-weight: 950; color: var(--navy-900);">{{ $property['deed_type'] }}</div>
                            </div>
                        </div>

                        <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--line);">
                            <a href="tel:{{ \App\PhoneNumber::forTel((string) config('brand.contact_phone')) }}"
                               class="btn btn-primary"
                               style="width: 100%; text-align: center; display: block; padding: 14px;">
                                📞 تماس با مشاور
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</div>
