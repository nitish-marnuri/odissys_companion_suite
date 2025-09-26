<?php

use App\Models\Participant;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('shows admin dashboard', function () {
    actingAs($this->user)->get('/')
        ->assertSee('Overview')
        ->assertSee('My schools');
});

it('shows practitioner dashboard', function () {
    $this->user->update([
        'type' => User\Type::Practitioner,
    ]);

    actingAs($this->user)->get('/')
        ->assertSee('Overview')
        ->assertSee('My schools');
});

it('shows staff dashboard', function () {
    $this->user->update([
        'type' => User\Type::Staff,
    ]);

    actingAs($this->user)->get('/')
        ->assertDontSee('Overview')
        ->assertSee('My schools');
});

it('shows participants', function () {
    $participant = Participant::first();

    $this->user->schools()->attach($participant->school);

    actingAs($this->user)->get('/')
        ->assertSee($participant->name);
});

it('doesnt show dormant participants', function () {
    $participant = Participant::first();
    $participant->update(['status' => Participant\Status::Dormant]);

    $this->user->schools()->attach($participant->school);

    actingAs($this->user)->get('/')
        ->assertDontSee('Dormant');
});
