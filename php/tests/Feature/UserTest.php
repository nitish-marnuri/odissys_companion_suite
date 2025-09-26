<?php

use App\Models\user;
use App\Models\User\Type;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

beforeEach(function () {
    $this->user = User::query()->first();
});

test('users can be viewed in index', function () {
    get('/users')->assertSee($this->user->name);
});

test('user show screen can be rendered', function () {
    get('/users/'.$this->user->id)
        ->assertSee($this->user->email);
});

test('user edit screen can be rendered', function () {
    get('/users/'.$this->user->id.'/edit')
        ->assertSee($this->user->forename)
        ->assertSee($this->user->surname);
});

test('user creation screen can be rendered', function () {
    get('/users/create')->assertOk();
});

test('user can be invited', function () {
    $user = User::factory()->make();

    post('/users', $data = [
        'type' => $user->type->value,
        'forename' => $user->forename,
        'surname' => $user->surname,
        'email' => $user->email,
    ])->assertSessionHas('invite.created');

    assertDatabaseHas('registration_invites', $data);
});

test('user can be updated', function () {
    patch('/users/'.$this->user->id, $data = [
        'type' => $this->user->type->value,
        'forename' => 'Updated Name',
        'surname' => $this->user->surname,
        'email' => 'new-'.$this->user->email,
    ])->assertSessionHas('users.updated');

    assertDatabaseHas('users', $data);
});

test('user can see their created questionnaires', function () {
    get('/users/'.$this->user->id)
        ->assertSee('SCWBS')
        ->assertSee('SDQ');
});

test('user password change screen can be rendered for self', function () {
    get('/users/'.$this->user->id.'/password-change')
        ->assertSee('Change password')
        ->assertSee('Current password');
});

test('current password not required to reset another users password', function () {
    get('/users/'.($this->user->id + 1).'/password-change')
        ->assertSee('Change password')
        ->assertDontSee('Current password');
});

test('user password change screen cannot be rendered for another user', function () {
    $this->user->update(['type' => Type::Practitioner]);
    actingAs($this->user)->get('/users/'.($this->user->id + 1).'/password-change')->assertForbidden();
});

test('admin can render password change for another user', function () {
    $this->user->update(['type' => Type::Admin]);
    actingAs($this->user)->get('/users/'.($this->user->id + 1).'/password-change')
        ->assertOk()
        ->assertSee('Change password');
});

test('change password option does not appear on other users profile for non admins', function () {
    $this->user->update(['type' => Type::Practitioner]);
    actingAs($this->user)->get('/users/'.($this->user->id + 1))
        ->assertDontSee('Change password');
});
