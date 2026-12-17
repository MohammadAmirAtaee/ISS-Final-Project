<div>
    <div class="admin-content">

        {{-- ===== Page Header ===== --}}
        <div class="page-head">
            <div>
                <h1 class="page-title">تنظیمات برند</h1>
                <p class="page-subtitle">
                    اطلاعات برند، لوگو، آمار و شعار را از اینجا مدیریت کنید. تمام تغییرات در صفحه اصلی و صفحات فرعی نمایش داده می‌شوند.
                </p>
            </div>
            <div class="page-head-actions">
                <a class="btn btn-ghost" href="#" target="_blank">
                    <span>↗</span> پیش‌نمایش سایت
                </a>
                <button class="btn btn-primary" type="button" wire:click="save">
                    <span>✓</span> ذخیره تغییرات
                </button>
            </div>
        </div>

        {{-- ===== Alert ===== --}}
        @if($saved)
            <div class="alert alert-success">
                <span class="alert-icon">✓</span>
                <div class="alert-body">
                    <strong>تغییرات ذخیره شد</strong>
                    <p>اطلاعات برند با موفقیت به‌روزرسانی شد.</p>
                </div>
                <button class="alert-close" type="button" wire:click="dismissSaved" aria-label="بستن">×</button>
            </div>
        @endif

        {{-- =============== TABS =============== --}}
        <div class="tabs" role="tablist">
            <button class="tab {{ $activeTab === 'tab-brand' ? 'active' : '' }}" type="button" wire:click="setTab('tab-brand')" role="tab">
                <span>◈</span> هویت برند
            </button>
            <button class="tab {{ $activeTab === 'tab-stats' ? 'active' : '' }}" type="button" wire:click="setTab('tab-stats')" role="tab">
                <span>▤</span> آمار
            </button>
            <button class="tab {{ $activeTab === 'tab-contact' ? 'active' : '' }}" type="button" wire:click="setTab('tab-contact')" role="tab">
                <span>☎</span> تماس
            </button>
            <button class="tab {{ $activeTab === 'tab-hero' ? 'active' : '' }}" type="button" wire:click="setTab('tab-hero')" role="tab">
                <span>★</span> بخش Hero
            </button>
            <button class="tab {{ $activeTab === 'tab-about' ? 'active' : '' }}" type="button" wire:click="setTab('tab-about')" role="tab">
                <span>✓</span> بخش «چرا عروج؟»
            </button>
            <button class="tab {{ $activeTab === 'tab-footer' ? 'active' : '' }}" type="button" wire:click="setTab('tab-footer')" role="tab">
                <span>▬</span> فوتر و کپی‌رایت
            </button>
        </div>

        {{-- ============================================================ --}}
        {{-- TAB 1: هویت برند --}}
        {{-- ============================================================ --}}
        @if($activeTab === 'tab-brand')
            <div class="card">
                <div class="card-head">
                    <div>
                        <h2>هویت برند</h2>
                        <p>نام برند، نام انگلیسی و لوگو که در هدر و فوتر نمایش داده می‌شود.</p>
                    </div>
                </div>
                <div class="card-body">

                    <div class="form-grid form-grid-2">
                        <div class="field">
                            <label class="field-label" for="brandNameInput">
                                نام برند (فارسی/دری) <span class="required">*</span>
                            </label>
                            <input class="input" type="text" id="brandNameInput" wire:model="brand_name" placeholder="مثلاً رهنمای معاملات عروج" />
                            @error('brand_name') <span class="field-help" style="color:var(--danger);">{{ $message }}</span> @enderror
                        </div>

                        <div class="field">
                            <label class="field-label" for="brandNameEnInput">
                                نام برند (انگلیسی) <span class="required">*</span>
                            </label>
                            <input class="input" type="text" id="brandNameEnInput" wire:model="brand_name_en" placeholder="UROOJ REAL ESTATE" dir="ltr" />
                            @error('brand_name_en') <span class="field-help" style="color:var(--danger);">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="field">
                        <label class="field-label" for="brandTaglineInput">شعار برند</label>
                        <input class="input" type="text" id="brandTaglineInput" wire:model="brand_tagline" placeholder="مرجع منظم برای معرفی، بررسی و معامله ملک" />
                        <p class="field-help">این متن در فوتر زیر نام برند نمایش داده می‌شود.</p>
                    </div>

                    {{-- لوگو --}}
                    <div class="field">
                        <label class="field-label">لوگوی برند</label>
                        <div class="upload-row">
                            <div class="upload-preview" id="logoPreview">
                                <img src="{{ asset(config('brand.brand_logo')) }}" alt="لوگوی فعلی" />
                            </div>
                            <div class="upload-actions">
                                <label class="btn btn-outline">
                                    <input type="file" wire:model="brand_logo" accept="image/*" style="display:none" />
                                    <span>◉</span> انتخاب لوگوی جدید
                                </label>
                                <p class="field-help">فرمت پیشنهادی: PNG یا JPG — حداکثر ۲MB — ابعاد مربع (۳۰۰×۳۰۰).</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- TAB 2: آمار --}}
        {{-- ============================================================ --}}
        @if($activeTab === 'tab-stats')
            <div class="card">
                <div class="card-head">
                    <div>
                        <h2>آمار صفحه اصلی</h2>
                        <p>اعدادی که در نوار آماری زیر بخش Hero نمایش داده می‌شوند.</p>
                    </div>
                </div>
                <div class="card-body">

                    <div class="form-grid form-grid-2">
                        <div class="field">
                            <label class="field-label" for="statYearsInput">سال‌های تجربه <span class="required">*</span></label>
                            <input class="input" type="text" id="statYearsInput" wire:model="stat_years_experience" placeholder="۱۲+" />
                            <p class="field-help">می‌توانی علامت + هم وارد کنی، مثل «۱۲+».</p>
                        </div>

                        <div class="field">
                            <label class="field-label" for="statPropertiesInput">تعداد ملک بررسی‌شده <span class="required">*</span></label>
                            <input class="input" type="text" id="statPropertiesInput" wire:model="stat_properties_count" placeholder="۳۵۰+" />
                        </div>

                        <div class="field">
                            <label class="field-label" for="statSatisfactionInput">رضایت مشتریان <span class="required">*</span></label>
                            <input class="input" type="text" id="statSatisfactionInput" wire:model="stat_satisfaction" placeholder="۹۸٪" />
                        </div>

                        <div class="field">
                            <label class="field-label" for="statSupportInput">پاسخ‌گویی مشاور <span class="required">*</span></label>
                            <input class="input" type="text" id="statSupportInput" wire:model="stat_support_hours" placeholder="۲۴/۷" />
                        </div>
                    </div>

                    <div class="field">
                        <label class="field-label">
                            <input type="checkbox" wire:model="stat_auto_count" style="margin-left:8px" />
                            محاسبه خودکار «تعداد ملک بررسی‌شده» از دیتابیس
                        </label>
                        <p class="field-help">اگر فعال باشد، مقدار بالا نادیده گرفته شده و تعداد واقعی ملک‌ها نمایش داده می‌شود.</p>
                    </div>

                </div>
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- TAB 3: تماس --}}
        {{-- ============================================================ --}}
        @if($activeTab === 'tab-contact')
            <div class="card">
                <div class="card-head">
                    <div>
                        <h2>اطلاعات تماس</h2>
                        <p>آدرس، شماره تماس و ایمیل که در فوتر و بخش CTA نمایش داده می‌شوند.</p>
                    </div>
                </div>
                <div class="card-body">

                    <h3 class="form-section-title">محتوای صفحهٔ تماس</h3>

                    <div class="form-grid form-grid-2">
                        <div class="field">
                            <label class="field-label" for="contactPageEyebrowInput">برچسب بالای عنوان</label>
                            <input class="input" type="text" id="contactPageEyebrowInput" wire:model="contact_page_eyebrow" placeholder="تماس با ما" />
                        </div>
                        <div class="field">
                            <label class="field-label" for="contactPageImageInput">مسیر تصویر بالای صفحه</label>
                            <input class="input" type="text" id="contactPageImageInput" wire:model="contact_page_image" placeholder="images/hero-2.jpg" dir="ltr" />
                        </div>
                        <div class="field">
                            <label class="field-label" for="contactPageTitleInput">عنوان صفحه</label>
                            <input class="input" type="text" id="contactPageTitleInput" wire:model="contact_page_title" placeholder="برای مشوره و هماهنگی" />
                        </div>
                        <div class="field">
                            <label class="field-label" for="contactPageTitleHighlightInput">بخش برجستهٔ عنوان</label>
                            <input class="input" type="text" id="contactPageTitleHighlightInput" wire:model="contact_page_title_highlight" placeholder="در کنار شما هستیم" />
                        </div>
                        <div class="field" style="grid-column: 1 / -1;">
                            <label class="field-label" for="contactPageDescriptionInput">توضیح صفحه</label>
                            <textarea class="input textarea" id="contactPageDescriptionInput" wire:model="contact_page_description" rows="3"></textarea>
                        </div>
                        <div class="field" style="grid-column: 1 / -1;">
                            <label class="field-label" for="contactPageSocialTitleInput">عنوان بخش شبکه‌های اجتماعی</label>
                            <input class="input" type="text" id="contactPageSocialTitleInput" wire:model="contact_page_social_title" placeholder="ما را در شبکه‌های اجتماعی دنبال کنید" />
                        </div>
                    </div>

                    <div class="form-grid form-grid-2">

                        <div class="field">
                            <label class="field-label" for="contactAddressInput">آدرس دفتر <span class="required">*</span></label>
                            <input class="input" type="text" id="contactAddressInput" wire:model="contact_address" placeholder="کابل، افغانستان" />
                        </div>

                        <div class="field">
                            <label class="field-label" for="contactAddressDetailInput">آدرس دقیق‌تر (اختیاری)</label>
                            <input class="input" type="text" id="contactAddressDetailInput" wire:model="contact_address_detail" placeholder="کارته چهار، سرک سوم" />
                        </div>

                        <div class="field">
                            <label class="field-label" for="contactPhoneInput">شماره تماس اصلی <span class="required">*</span></label>
                            <input class="input" type="tel" id="contactPhoneInput" wire:model="contact_phone" placeholder="۰۷۰۰ ۰۰۰ ۰۰۰" dir="ltr" />
                            <p class="field-help">این شماره در دکمه «تماس با مشاور» استفاده می‌شود.</p>
                        </div>

                        <div class="field">
                            <label class="field-label" for="contactPhoneSecondaryInput">شماره تماس دوم (اختیاری)</label>
                            <input class="input" type="tel" id="contactPhoneSecondaryInput" wire:model="contact_phone_secondary" placeholder="۰۷۸۸ ۰۰۰ ۰۰۰" dir="ltr" />
                        </div>

                        <div class="field">
                            <label class="field-label" for="contactEmailInput">ایمیل <span class="required">*</span></label>
                            <input class="input" type="email" id="contactEmailInput" wire:model="contact_email" placeholder="info@urooj-realestate.com" dir="ltr" />
                        </div>

                        <div class="field">
                            <label class="field-label" for="contactWhatsappInput">شماره واتس‌اپ (اختیاری)</label>
                            <input class="input" type="tel" id="contactWhatsappInput" wire:model="contact_whatsapp" placeholder="0093788000000" dir="ltr" />
                        </div>

                        <div class="field">
                            <label class="field-label" for="contactHoursInput">ساعات کاری</label>
                            <input class="input" type="text" id="contactHoursInput" wire:model="contact_hours" placeholder="شنبه تا پنجشنبه، ۸ صبح تا ۵ عصر" />
                        </div>

                    </div>

                    <h3 class="form-section-title">شبکه‌های اجتماعی</h3>

                    <div class="form-grid form-grid-2">
                        <div class="field">
                            <label class="field-label" for="socialFacebookInput">فیسبوک</label>
                            <input class="input" type="url" id="socialFacebookInput" wire:model="social_facebook" dir="ltr" />
                        </div>
                        <div class="field">
                            <label class="field-label" for="socialInstagramInput">اینستاگرام</label>
                            <input class="input" type="url" id="socialInstagramInput" wire:model="social_instagram" dir="ltr" />
                        </div>
                        <div class="field">
                            <label class="field-label" for="socialYoutubeInput">یوتیوب</label>
                            <input class="input" type="url" id="socialYoutubeInput" wire:model="social_youtube" dir="ltr" />
                        </div>
                        <div class="field">
                            <label class="field-label" for="socialTelegramInput">تلگرام</label>
                            <input class="input" type="url" id="socialTelegramInput" wire:model="social_telegram" dir="ltr" />
                        </div>
                    </div>

                </div>
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- TAB 4: Hero --}}
        {{-- ============================================================ --}}
        @if($activeTab === 'tab-hero')
            <div class="card">
                <div class="card-head">
                    <div>
                        <h2>محتوای بخش Hero</h2>
                        <p>متن‌ها و تصاویر اسلایدری که در بالای صفحه اصلی نمایش داده می‌شوند.</p>
                    </div>
                </div>
                <div class="card-body">

                    <div class="field">
                        <label class="field-label" for="heroEyebrowInput">برچسب بالای عنوان (Eyebrow)</label>
                        <input class="input" type="text" id="heroEyebrowInput" wire:model="hero_eyebrow" placeholder="مشاور قابل اعتماد در خرید، فروش و کرایه" />
                    </div>

                    <div class="field">
                        <label class="field-label" for="heroTitleInput">عنوان اصلی <span class="required">*</span></label>
                        <input class="input" type="text" id="heroTitleInput" wire:model="hero_title" placeholder="ملک مناسب خود را با اطمینان پیدا کنید" />
                        <p class="field-help">کلمه‌ای که می‌خواهی با رنگ طلایی برجسته شود را در فیلد زیر وارد کن.</p>
                    </div>

                    <div class="field">
                        <label class="field-label" for="heroTitleHighlightInput">کلمه برجسته در عنوان</label>
                        <input class="input" type="text" id="heroTitleHighlightInput" wire:model="hero_title_highlight" placeholder="اطمینان" />
                    </div>

                    <div class="field">
                        <label class="field-label" for="heroDescriptionInput">توضیح زیر عنوان</label>
                        <textarea class="input textarea" id="heroDescriptionInput" wire:model="hero_description" rows="3" placeholder="توضیح کوتاه درباره خدمات برند..."></textarea>
                    </div>

                    <div class="form-grid form-grid-2">
                        <div class="field">
                            <label class="field-label" for="heroBtnPrimaryInput">متن دکمه اصلی</label>
                            <input class="input" type="text" id="heroBtnPrimaryInput" wire:model="hero_btn_primary_text" placeholder="دیدن ملک‌ها" />
                        </div>
                        <div class="field">
                            <label class="field-label" for="heroBtnPrimaryUrlInput">لینک دکمه اصلی</label>
                            <input class="input" type="text" id="heroBtnPrimaryUrlInput" wire:model="hero_btn_primary_url" dir="ltr" />
                        </div>
                        <div class="field">
                            <label class="field-label" for="heroBtnSecondaryInput">متن دکمه دوم</label>
                            <input class="input" type="text" id="heroBtnSecondaryInput" wire:model="hero_btn_secondary_text" placeholder="ثبت ملک شما" />
                        </div>
                        <div class="field">
                            <label class="field-label" for="heroBtnSecondaryUrlInput">لینک دکمه دوم</label>
                            <input class="input" type="text" id="heroBtnSecondaryUrlInput" wire:model="hero_btn_secondary_url" dir="ltr" />
                        </div>
                    </div>

                </div>
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- TAB 5: چرا عروج؟ --}}
        {{-- ============================================================ --}}
        @if($activeTab === 'tab-about')
            <div class="card">
                <div class="card-head">
                    <div>
                        <h2>بخش «چرا عروج؟»</h2>
                        <p>عنوان، توضیح و سه مزیت کلیدی که در بخش درباره ما نمایش داده می‌شود.</p>
                    </div>
                </div>
                <div class="card-body">

                    <div class="field">
                        <label class="field-label" for="aboutEyebrowInput">برچسب بخش (Eyebrow)</label>
                        <input class="input" type="text" id="aboutEyebrowInput" wire:model="about_eyebrow" placeholder="چرا عروج؟" />
                    </div>

                    <div class="field">
                        <label class="field-label" for="aboutTitleInput">عنوان بخش <span class="required">*</span></label>
                        <input class="input" type="text" id="aboutTitleInput" wire:model="about_title" placeholder="معامله ملک باید روشن، سریع و بی‌دردسر باشد" />
                    </div>

                    <div class="field">
                        <label class="field-label" for="aboutDescriptionInput">توضیح بخش</label>
                        <textarea class="input textarea" id="aboutDescriptionInput" wire:model="about_description" rows="3"></textarea>
                    </div>

                    <h3 class="form-section-title">مزیت‌های کلیدی (حداکثر ۳ مورد)</h3>

                    <div class="trust-list-form">
                        @foreach($trust_items as $index => $item)
                            <div class="trust-item-form" wire:key="trust-{{ $index }}">
                                <div class="trust-item-head">
                                    <span class="trust-item-num">{{ $item['number'] }}</span>
                                    <strong>مزیت {{ $item['number'] }}</strong>
                                </div>
                                <div class="form-grid form-grid-2">
                                    <div class="field">
                                        <label class="field-label">عنوان</label>
                                        <input class="input" type="text" wire:model="trust_items.{{ $index }}.title" />
                                    </div>
                                    <div class="field">
                                        <label class="field-label">آیکون (کاراکتر)</label>
                                        <input class="input" type="text" wire:model="trust_items.{{ $index }}.icon" maxlength="4" />
                                    </div>
                                </div>
                                <div class="field">
                                    <label class="field-label">توضیح</label>
                                    <textarea class="input textarea" wire:model="trust_items.{{ $index }}.description" rows="2"></textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- TAB 6: فوتر --}}
        {{-- ============================================================ --}}
        @if($activeTab === 'tab-footer')
            <div class="card">
                <div class="card-head">
                    <div>
                        <h2>فوتر و کپی‌رایت</h2>
                        <p>متن‌های پایین صفحه، لینک‌های سریع و اطلاعات کپی‌رایت.</p>
                    </div>
                </div>
                <div class="card-body">

                    <div class="form-grid form-grid-2">
                        <div class="field">
                            <label class="field-label" for="footerBrandDescInput">توضیح برند در فوتر</label>
                            <textarea class="input textarea" id="footerBrandDescInput" wire:model="footer_brand_description" rows="2"></textarea>
                        </div>

                        <div class="field">
                            <label class="field-label" for="footerCopyrightInput">متن کپی‌رایت</label>
                            <input class="input" type="text" id="footerCopyrightInput" wire:model="footer_copyright" />
                        </div>

                        <div class="field">
                            <label class="field-label" for="footerTaglineInput">شعار پایین فوتر</label>
                            <input class="input" type="text" id="footerTaglineInput" wire:model="footer_tagline" />
                        </div>

                        <div class="field">
                            <label class="field-label" for="footerCopyrightYearInput">سال کپی‌رایت</label>
                            <input class="input" type="text" id="footerCopyrightYearInput" wire:model="footer_copyright_year" />
                        </div>
                    </div>

                    <div class="field">
                        <label class="field-label" for="footerCategoriesInput">دسته‌بندی‌های نمایش‌داده‌شده در فوتر</label>
                        <textarea class="input textarea" id="footerCategoriesInput" wire:model="footer_categories" rows="3"></textarea>
                        <p class="field-help">هر دسته را در یک خط جدید بنویسید.</p>
                    </div>

                </div>
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- Sticky Save Bar --}}
        {{-- ============================================================ --}}
        <div class="save-bar">
            <div class="save-bar-info">
                <span class="save-bar-dot"></span>
                <span>تغییرات ذخیره‌نشده دارید</span>
            </div>
            <div class="save-bar-actions">
                <button class="btn btn-ghost" type="button" wire:click="loadFromConfig">انصراف</button>
                <button class="btn btn-primary" type="button" wire:click="save">
                    <span>✓</span> ذخیره تغییرات
                </button>
            </div>
        </div>

    </div>
</div>
