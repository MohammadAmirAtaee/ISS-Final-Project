<div>
    <section class="hero public-page-hero">
        <div class="hero-media"><div class="hero-slide active"><img src="{{ asset($brand['contact_page_image'] ?? 'images/hero-2.jpg') }}" alt="تماس با {{ $brand['brand_name'] }}"></div></div>
        <div class="wrap"><div class="hero-content"><div class="eyebrow">{{ $brand['contact_page_eyebrow'] ?? 'تماس با ما' }}</div><h1>{{ $brand['contact_page_title'] ?? 'برای مشوره و هماهنگی' }} <span>{{ $brand['contact_page_title_highlight'] ?? 'در کنار شما هستیم' }}</span></h1><p>{{ $brand['contact_page_description'] ?? '' }}</p></div></div>
    </section>

    <section class="section contact-page-section">
        <div class="wrap contact-grid">
            <article class="card contact-card contact-card-featured"><i class="fas fa-phone"></i><h2>تماس تلفنی</h2><p>{{ $brand['contact_phone'] }}</p><a class="contact-action" href="tel:{{ $phoneLink }}"><i class="fas fa-phone"></i> تماس با شمارهٔ اصلی</a>@if(filled($brand['contact_phone_secondary'] ?? null))<p class="contact-secondary">{{ $brand['contact_phone_secondary'] }}</p>@endif</article>
            <article class="card contact-card"><i class="fas fa-location-dot"></i><h2>آدرس دفتر</h2><p>{{ $brand['contact_address'] }}</p>@if(filled($brand['contact_address_detail'] ?? null))<p class="contact-secondary">{{ $brand['contact_address_detail'] }}</p>@endif</article>
            <article class="card contact-card"><i class="fas fa-envelope"></i><h2>ایمیل و ساعات کاری</h2><p>{{ $brand['contact_email'] }}</p><a class="contact-action contact-action-outline" href="mailto:{{ $brand['contact_email'] }}"><i class="fas fa-paper-plane"></i> ارسال ایمیل</a><p class="contact-secondary">{{ $brand['contact_hours'] }}</p></article>
            @if(filled($brand['contact_whatsapp'] ?? null))
                <article class="card contact-card"><i class="fab fa-whatsapp"></i><h2>واتس‌اپ</h2><p>پیام خود را در واتس‌اپ بفرستید.</p><a class="contact-action contact-action-whatsapp" href="https://wa.me/{{ $whatsappLink }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> گفتگو در واتس‌اپ</a></article>
            @endif
        </div>
    </section>

    @if($socialLinks !== [])
        <section class="section contact-social-section">
            <div class="wrap contact-social-panel">
                <div><div class="eyebrow">شبکه‌های اجتماعی</div><h2 class="section-title">{{ $brand['contact_page_social_title'] ?? 'ما را دنبال کنید' }}</h2></div>
                <div class="contact-social-links">
                    @foreach($socialLinks as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['name'] }}"><i class="{{ $social['icon'] }}"></i><span>{{ $social['name'] }}</span></a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</div>
