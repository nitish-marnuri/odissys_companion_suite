<?php

use App\Providers\RouteServiceProvider;

use function Pest\Laravel\get;
use function Pest\Laravel\post;

beforeEach(function () {
    logout();
});

test('login screen can be rendered', function () {
    get('/login')->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    post('/login', [
        'email' => $this->user->email,
        'password' => 'password',
    ])->assertRedirect(RouteServiceProvider::HOME);

    $this->assertAuthenticated();
});

test('users can not authenticate using invalid password', function () {
    $auth = $this->app['auth'];
    $auth->guard(null)->logout();

    post('/login', [
        'email' => $this->user->email,
        'password' => 'invalid_password',
    ]);

    $this->assertGuest();
});
