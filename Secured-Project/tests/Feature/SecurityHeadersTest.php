<?php

use App\Livewire\Public\Register\RegisterProperty;
use Livewire\Livewire;

test('adds security headers to public responses', function () {
    $this->get('/')
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(), geolocation=(), microphone=(), payment=(), usb=()')
        ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin')
        ->assertHeader('Cross-Origin-Resource-Policy', 'same-origin')
        ->assertHeader('Content-Security-Policy', "default-src 'self'; base-uri 'self'; object-src 'none'; frame-ancestors 'self'; form-action 'self'; img-src 'self' data: blob:; font-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; connect-src 'self'; media-src 'self'; worker-src 'self' blob:");
});

test('uses hardened defaults for session cookies and storage', function () {
    expect(config('session.expire_on_close'))->toBeTrue()
        ->and(config('session.secure'))->toBe(app()->isProduction())
        ->and(config('session.http_only'))->toBeTrue()
        ->and(config('session.same_site'))->toBe('lax');
});

test('limits public property registration requests by client IP', function () {
    foreach (range(1, 3) as $_) {
        Livewire::test(RegisterProperty::class)
            ->call('save')
            ->assertHasErrors();
    }

    Livewire::test(RegisterProperty::class)
        ->call('save')
        ->assertStatus(429);
});
