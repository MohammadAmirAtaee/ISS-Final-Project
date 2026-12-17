<div>
    <section class="hero public-page-hero">
        <div class="hero-media"><div class="hero-slide active"><img src="{{ asset($brand['about_image'] ?? 'images/h2.jpg') }}" alt="درباره {{ $brand['brand_name'] }}"></div></div>
        <div class="wrap"><div class="hero-content"><div class="eyebrow">{{ $brand['about_eyebrow'] ?? 'درباره ما' }}</div><h1>{{ $brand['about_title'] ?? 'معامله‌ای روشن و مطمئن' }}</h1><p>{{ $brand['about_description'] ?? '' }}</p></div></div>
    </section>

    <section class="section">
        <div class="wrap about-grid">
            <div class="about-copy">
                <div class="eyebrow">{{ $brand['brand_name'] }}</div>
                <h2 class="section-title">همراه شما در مسیر انتخاب و معاملهٔ ملک</h2>
                <p class="section-copy">ما اطلاعات ملک را منظم و قابل بررسی ارائه می‌کنیم تا بتوانید با آگاهی بیشتر برای خرید، فروش، کرایه یا بیع وفا تصمیم بگیرید.</p>
                <a class="btn btn-primary" href="{{ route('contact') }}" wire:navigate>تماس با تیم عروج</a>
            </div>
            <div class="about-photo"><img src="{{ asset($brand['about_image'] ?? 'images/h2.jpg') }}" alt="تیم {{ $brand['brand_name'] }}"></div>
        </div>
    </section>

    <section class="section" style="padding-top: 0;">
        <div class="wrap">
            <div class="head-row"><div><div class="eyebrow">تعهد ما</div><h2 class="section-title">چرا عروج؟</h2></div></div>
            <div class="trust-list public-trust-grid">
                @foreach($brand['trust_items'] ?? [] as $item)
                    <div class="trust-item">
                        <span class="trust-icon">{{ $item['icon'] ?? '✓' }}</span>
                        <div><strong>{{ $item['title'] }}</strong><p>{{ $item['description'] }}</p></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
