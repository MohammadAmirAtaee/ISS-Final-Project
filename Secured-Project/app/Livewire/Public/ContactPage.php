<?php

namespace App\Livewire\Public;

use App\PhoneNumber;
use App\Services\SiteSettings;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('تماس با ما | راهنمای معاملات عروج')]
class ContactPage extends Component
{
    /** @return array<string, mixed> */
    public function with(): array
    {
        $brand = app(SiteSettings::class)->all();

        return [
            'brand' => $brand,
            'phoneLink' => PhoneNumber::forTel((string) ($brand['contact_phone'] ?? '')),
            'whatsappLink' => PhoneNumber::forTel((string) ($brand['contact_whatsapp'] ?? '')),
            'socialLinks' => array_filter([
                ['name' => 'فیسبوک', 'icon' => 'fab fa-facebook-f', 'url' => $brand['social_facebook'] ?? ''],
                ['name' => 'یوتیوب', 'icon' => 'fab fa-youtube', 'url' => $brand['social_youtube'] ?? ''],
                ['name' => 'اینستاگرام', 'icon' => 'fab fa-instagram', 'url' => $brand['social_instagram'] ?? ''],
                ['name' => 'تلگرام', 'icon' => 'fab fa-telegram-plane', 'url' => $brand['social_telegram'] ?? ''],
            ], fn (array $social): bool => filled($social['url'])),
        ];
    }
}
