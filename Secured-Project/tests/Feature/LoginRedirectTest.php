<?php

use App\Models\User;

it('redirects an authenticated admin to the admin panel after login', function () {
    $user = User::factory()->create();
    $user->forceFill(['is_admin' => true])->save();

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect('/admin');

    $this->assertAuthenticatedAs($user);
});

it('redirects guests to login when they request the admin panel', function () {
    $this->get(route('admin.dashboard'))
        ->assertRedirect(route('login'));
});

it('forbids a verified non-administrator from the admin panel', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

it('shows the admin login page and its public header link', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('ورود');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('href="'.route('login').'"', false)
        ->assertSee('ورود مدیر');
});
