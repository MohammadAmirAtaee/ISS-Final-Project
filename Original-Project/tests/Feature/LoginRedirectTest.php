<?php

use App\Models\User;

it('redirects an authenticated admin to the admin panel after login', function () {
    $user = User::factory()->create();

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

it('shows the admin login page and its public header link', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('ورود');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('href="'.route('login').'"', false)
        ->assertSee('ورود مدیر');
});
