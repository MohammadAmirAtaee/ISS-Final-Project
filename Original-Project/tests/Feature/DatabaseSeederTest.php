<?php

use Database\Seeders\DatabaseSeeder;

it('does not create demo users or real estate records in production', function () {
    $this->app->detectEnvironment(static fn (): string => 'production');

    $this->app->make(DatabaseSeeder::class)->run();

    $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    $this->assertDatabaseCount('properties', 0);
});
