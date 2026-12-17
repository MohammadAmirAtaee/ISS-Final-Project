<?php

use App\Livewire\Public\AboutPage;
use Livewire\Livewire;

it('renders the separate public about page', function () {
    Livewire::test(AboutPage::class)
        ->assertOk()
        ->assertSee('چرا عروج؟');

    $this->get(route('about'))
        ->assertOk()
        ->assertSee('درباره ما');
});
