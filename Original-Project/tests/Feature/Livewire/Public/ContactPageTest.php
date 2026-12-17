<?php

use App\Livewire\Public\ContactPage;
use App\PhoneNumber;
use Livewire\Livewire;

it('renders the separate public contact page', function () {
    Livewire::test(ContactPage::class)
        ->assertOk()
        ->assertSee('تماس با ما')
        ->assertSee('فیسبوک')
        ->assertSee('یوتیوب');

    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('تماس با ما');
});

it('normalizes Persian phone digits for telephone links', function () {
    expect(PhoneNumber::forTel('۰۷۰۰ ۱۲۳ ۴۵۶'))->toBe('0700123456');
});
