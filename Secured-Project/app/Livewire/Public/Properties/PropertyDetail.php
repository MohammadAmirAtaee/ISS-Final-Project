<?php

namespace App\Livewire\Public\Properties;

use App\Services\SearchPublicProperties;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('جزئیات ملک | راهنمای معاملات عروج')]
class PropertyDetail extends Component
{
    public int $id;

    /** @var array<string, mixed> */
    public array $property = [];

    public function mount(int $id): void
    {
        $this->id = $id;
        $this->property = app(SearchPublicProperties::class)->findPublished($id) ?? abort(404);

        $sessionKey = hash('sha256', session()->getId());
        $impression = DB::table('property_search_impressions')
            ->join('property_search_events', 'property_search_events.id', '=', 'property_search_impressions.search_event_id')
            ->where('property_search_events.session_key', $sessionKey)
            ->where('property_search_impressions.property_id', $id)
            ->whereNull('property_search_impressions.clicked_at')
            ->orderByDesc('property_search_events.searched_at')
            ->first(['property_search_impressions.id']);

        if ($impression) {
            DB::table('property_search_impressions')->where('id', $impression->id)->update(['clicked_at' => now(), 'updated_at' => now()]);
        }
    }

    public function render(): View
    {
        return view('livewire.public.home.property-detail');
    }
}
