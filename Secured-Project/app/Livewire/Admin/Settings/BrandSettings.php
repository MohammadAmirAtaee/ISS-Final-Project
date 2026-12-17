<?php

namespace App\Livewire\Admin\Settings;

use App\Services\SiteSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('تنظیمات برند | پنل مدیریت عروج')]
class BrandSettings extends Component
{
    use WithFileUploads;

    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
    }

    // تب فعال
    public string $activeTab = 'tab-brand';

    // ============================================
    // تب ۱: هویت برند
    // ============================================
    public string $brand_name = '';

    public string $brand_name_en = '';

    public string $brand_tagline = '';

    public ?TemporaryUploadedFile $brand_logo = null;      // فایل آپلودی

    public ?TemporaryUploadedFile $brand_favicon = null;   // فایل آپلودی

    // ============================================
    // تب ۲: آمار
    // ============================================
    public string $stat_years_experience = '';

    public string $stat_properties_count = '';

    public string $stat_satisfaction = '';

    public string $stat_support_hours = '';

    public bool $stat_auto_count = false;

    // ============================================
    // تب ۳: تماس
    // ============================================
    public string $contact_address = '';

    public string $contact_address_detail = '';

    public string $contact_phone = '';

    public string $contact_phone_secondary = '';

    public string $contact_email = '';

    public string $contact_whatsapp = '';

    public string $contact_hours = '';

    public string $contact_map_embed = '';

    public string $contact_page_eyebrow = '';

    public string $contact_page_title = '';

    public string $contact_page_title_highlight = '';

    public string $contact_page_description = '';

    public string $contact_page_image = '';

    public string $contact_page_social_title = '';

    public string $social_facebook = '';

    public string $social_instagram = '';

    public string $social_youtube = '';

    public string $social_telegram = '';

    // ============================================
    // تب ۴: Hero
    // ============================================
    public string $hero_eyebrow = '';

    public string $hero_title = '';

    public string $hero_title_highlight = '';

    public string $hero_description = '';

    public string $hero_btn_primary_text = '';

    public string $hero_btn_primary_url = '';

    public string $hero_btn_secondary_text = '';

    public string $hero_btn_secondary_url = '';

    // ============================================
    // تب ۵: چرا عروج؟
    // ============================================
    public string $about_eyebrow = '';

    public string $about_title = '';

    public string $about_description = '';

    /** @var array<int, array<string, mixed>> */
    public array $trust_items = [];

    // ============================================
    // تب ۶: فوتر
    // ============================================
    public string $footer_brand_description = '';

    public string $footer_copyright = '';

    public string $footer_tagline = '';

    public string $footer_copyright_year = '';

    public string $footer_categories = '';

    // وضعیت ذخیره
    public bool $saved = false;

    /**
     * بارگذاری اولیه — خواندن از config
     */
    public function mount(): void
    {
        $this->loadFromConfig();
    }

    /**
     * خواندن داده‌ها از config/brand.php
     */
    public function loadFromConfig(): void
    {
        $config = app(SiteSettings::class)->all();

        // تب ۱
        $this->brand_name = $config['brand_name'];
        $this->brand_name_en = $config['brand_name_en'];
        $this->brand_tagline = $config['brand_tagline'];

        // تب ۲
        $this->stat_years_experience = $config['stat_years_experience'];
        $this->stat_properties_count = $config['stat_properties_count'];
        $this->stat_satisfaction = $config['stat_satisfaction'];
        $this->stat_support_hours = $config['stat_support_hours'];
        $this->stat_auto_count = $config['stat_auto_count'];

        // تب ۳
        $this->contact_address = $config['contact_address'];
        $this->contact_address_detail = $config['contact_address_detail'];
        $this->contact_phone = $config['contact_phone'];
        $this->contact_phone_secondary = $config['contact_phone_secondary'];
        $this->contact_email = $config['contact_email'];
        $this->contact_whatsapp = $config['contact_whatsapp'];
        $this->contact_hours = $config['contact_hours'];
        $this->contact_map_embed = $config['contact_map_embed'];
        $this->contact_page_eyebrow = $config['contact_page_eyebrow'];
        $this->contact_page_title = $config['contact_page_title'];
        $this->contact_page_title_highlight = $config['contact_page_title_highlight'];
        $this->contact_page_description = $config['contact_page_description'];
        $this->contact_page_image = $config['contact_page_image'];
        $this->contact_page_social_title = $config['contact_page_social_title'];
        $this->social_facebook = $config['social_facebook'];
        $this->social_instagram = $config['social_instagram'];
        $this->social_youtube = $config['social_youtube'];
        $this->social_telegram = $config['social_telegram'];

        // تب ۴
        $this->hero_eyebrow = $config['hero_eyebrow'];
        $this->hero_title = $config['hero_title'];
        $this->hero_title_highlight = $config['hero_title_highlight'];
        $this->hero_description = $config['hero_description'];
        $this->hero_btn_primary_text = $config['hero_btn_primary_text'];
        $this->hero_btn_primary_url = $config['hero_btn_primary_url'];
        $this->hero_btn_secondary_text = $config['hero_btn_secondary_text'];
        $this->hero_btn_secondary_url = $config['hero_btn_secondary_url'];

        // تب ۵
        $this->about_eyebrow = $config['about_eyebrow'];
        $this->about_title = $config['about_title'];
        $this->about_description = $config['about_description'];
        $this->trust_items = $config['trust_items'];

        // تب ۶
        $this->footer_brand_description = $config['footer_brand_description'];
        $this->footer_copyright = $config['footer_copyright'];
        $this->footer_tagline = $config['footer_tagline'];
        $this->footer_copyright_year = $config['footer_copyright_year'];
        $this->footer_categories = $config['footer_categories'];
    }

    /**
     * تغییر تب فعال
     */
    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    /**
     * ذخیره تغییرات (فقط UI — بدون ذخیره واقعی)
     */
    public function save(): void
    {
        // اعتبارسنجی
        $this->validate([
            'brand_name' => 'required|string|max:100',
            'brand_name_en' => 'required|string|max:100',
            'brand_tagline' => 'nullable|string|max:200',
            'contact_address' => 'required|string|max:200',
            'contact_phone' => 'required|string|max:50',
            'contact_email' => 'required|email|max:100',
            'contact_page_eyebrow' => 'nullable|string|max:100',
            'contact_page_title' => 'nullable|string|max:200',
            'contact_page_title_highlight' => 'nullable|string|max:100',
            'contact_page_description' => 'nullable|string|max:500',
            'contact_page_image' => 'nullable|string|max:255',
            'contact_page_social_title' => 'nullable|string|max:200',
            'stat_years_experience' => 'required|string|max:20',
            'stat_properties_count' => 'required|string|max:20',
            'stat_satisfaction' => 'required|string|max:20',
            'stat_support_hours' => 'required|string|max:20',
            'hero_title' => 'required|string|max:200',
            'about_title' => 'required|string|max:200',
            'brand_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'brand_favicon' => 'nullable|mimes:ico,png|max:1024',
        ]);

        $settings = array_intersect_key(get_object_vars($this), config('brand', []));
        unset($settings['brand_logo'], $settings['brand_favicon']);
        if ($this->brand_logo) {
            $path = $this->brand_logo->store('brand', 'public');
            if ($path === false) {
                $this->addError('brand_logo', 'ذخیرهٔ لوگو انجام نشد.');

                return;
            }
            $settings['brand_logo'] = Storage::disk('public')->url($path);
        }
        if ($this->brand_favicon) {
            $path = $this->brand_favicon->store('brand', 'public');
            if ($path === false) {
                $this->addError('brand_favicon', 'ذخیرهٔ آیکن انجام نشد.');

                return;
            }
            $settings['brand_favicon'] = Storage::disk('public')->url($path);
        }
        app(SiteSettings::class)->save($settings);
        config(['brand' => array_merge(config('brand', []), $settings)]);

        $this->saved = true;
    }

    /**
     * بستن پیام موفقیت
     */
    public function dismissSaved(): void
    {
        $this->saved = false;
    }

    public function render(): View
    {
        return view('livewire.admin.settings.brand-settings');
    }
}
