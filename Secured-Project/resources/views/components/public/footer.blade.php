<footer>
    <div class="wrap">
        <div class="footer-grid">
            <div>
                <h4>{{ config('brand.brand_name') }}</h4>
                <p>{{ config('brand.footer_brand_description') }}</p>
            </div>
            <div>
                <h4>دسترسی سریع</h4>
                <ul>
                    <li><a href="{{ route('home') }}" wire:navigate>صفحه اصلی</a></li>
                    <li><a href="{{ route('properties.rent') }}" wire:navigate>کرایی</a></li>
                    <li><a href="{{ route('properties.mortgage') }}" wire:navigate>بیع وفا</a></li>
                    <li><a href="{{ route('properties.sale') }}" wire:navigate>فروشی</a></li>
                    <li><a href="{{ route('about') }}" wire:navigate>درباره ما</a></li>
                    <li><a href="{{ route('contact') }}" wire:navigate>تماس با ما</a></li>
                    <li><a href="{{ route('register-property') }}" wire:navigate>ثبت ملک</a></li>
                </ul>
            </div>
            <div>
                <h4>نوعیت‌ها</h4>
                <ul>
                    <li>خانه و آپارتمان</li>
                    <li>زمین و واحد</li>
                    <li>دکان و دفتر</li>
                </ul>
            </div>
            <div>
                <h4>تماس</h4>
                <p>
                    {{ config('brand.contact_address') }}<br>
                    {{ config('brand.contact_phone') }}<br>
                    {{ config('brand.contact_email') }}
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            <span>{{ config('brand.footer_copyright') }}</span>
            <span>{{ config('brand.footer_tagline') }}</span>
        </div>
    </div>
</footer>
