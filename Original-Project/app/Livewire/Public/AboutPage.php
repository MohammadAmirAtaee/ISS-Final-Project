<?php

namespace App\Livewire\Public;

use App\Services\SiteSettings;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('درباره ما | راهنمای معاملات عروج')]
class AboutPage extends Component
{
    /** @return array<string, mixed> */
    public function with(): array
    {
        return [
            'brand' => app(SiteSettings::class)->all(),
        ];
    }
}
