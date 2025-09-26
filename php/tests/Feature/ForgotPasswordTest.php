<?php

use function Pest\Laravel\post;

beforeEach(function () {
    logout();
});

test('password reset can be requested for account', function () {
    post('password-reset', ['email' => $this->user->email])
        ->assertRedirect('password-reset')
        ->assertSessionHas('submitted', true);

    $this->assertDatabaseHas('password_resets', [
        'user_id' => $this->user->id,
    ]);
});

test('password reset can be requested when no matching account', function () {
    post('password-reset', ['email' => 'test@test.com'])
        ->assertRedirect('password-reset')
        ->assertSessionHas('submitted', true);

    $this->assertDatabaseEmpty('password_resets');
});
