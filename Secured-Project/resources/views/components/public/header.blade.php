<header class="site-header" id="siteHeader">
    <div class="wrap header-inner">
        <a class="brand" href="{{ route('home') }}" wire:navigate aria-label="{{ config('brand.brand_name') }}">
            <span class="brand-mark">
                <img src="{{ asset(config('brand.brand_logo')) }}" alt="{{ config('brand.brand_name') }}">
            </span>
            <span>
                <strong>{{ config('brand.brand_name') }}</strong>
                <span>{{ config('brand.brand_name_en') }}</span>
            </span>
        </a>

        <nav class="nav" id="mainNav">
            <a href="{{ route('home') }}" wire:navigate data-public-home-link data-public-route-active="{{ request()->routeIs('home') ? 'true' : 'false' }}" @class(['active' => request()->routeIs('home')])>صفحه اصلی</a>
            <a href="{{ route('properties.rent') }}" wire:navigate @class(['active' => request()->routeIs('properties.rent')])>کرایی</a>
            <a href="{{ route('properties.mortgage') }}" wire:navigate @class(['active' => request()->routeIs('properties.mortgage')])>بیع وفا</a>
            <a href="{{ route('properties.sale') }}" wire:navigate @class(['active' => request()->routeIs('properties.sale')])>فروشی</a>
            <a href="{{ route('about') }}" wire:navigate @class(['active' => request()->routeIs('about')])>درباره ما</a>
            <a href="{{ route('contact') }}" wire:navigate @class(['active' => request()->routeIs('contact')])>تماس</a>
            @guest
                <a href="{{ route('login') }}" @class(['active' => request()->routeIs('login')])>ورود مدیر</a>
            @endguest
            <a href="{{ route('register-property') }}" wire:navigate @class(['nav-cta', 'active' => request()->routeIs('register-property')])>ثبت ملک</a>
        </nav>

        <button class="nav-backdrop" id="navBackdrop" type="button" aria-label="بستن منو" tabindex="-1"></button>
        <button class="menu-btn" id="menuBtn" type="button" aria-label="باز کردن منو" aria-controls="mainNav" aria-expanded="false">
            <span class="menu-icon" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
    </div>
</header>
