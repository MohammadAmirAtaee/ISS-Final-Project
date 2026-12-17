<?php

use App\Livewire\Public\Properties\PropertyDetail;
use Database\Seeders\AfghanistanLocationSeeder;
use Database\Seeders\RealEstateSampleSeeder;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

it('returns a not found response for an unknown property identifier', function () {
    $this->get(route('properties.show', 999))->assertNotFound();
});

it('renders a published property loaded from the database', function () {
    $this->seed(AfghanistanLocationSeeder::class);
    $this->seed(RealEstateSampleSeeder::class);
    $property = DB::table('properties')->where('status', 'published')->first();

    Livewire::test(PropertyDetail::class, ['id' => $property->id])
        ->assertSee($property->title);
});
