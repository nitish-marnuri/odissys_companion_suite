<?php

use App\Models\Participant;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

beforeEach(function () {
    $this->participant = Participant::query()->first();
});

test('participants can be viewed in index', function () {
    get('/participants')->assertSee($this->participant->name);
});

test('participant show screen can be rendered', function () {
    get('/participants/'.$this->participant->id)
        ->assertSee($this->participant->name);
});

test('participant edit screen can be rendered', function () {
    get('/participants/'.$this->participant->id)
        ->assertSee($this->participant->name);
});

test('participant creation screen can be rendered', function () {
    get('/participants/create')->assertOk();
});

test('participant creation screen can pre-select schools', function () {
    get('/participants/create?school=1')
        ->assertSee(['<input type="hidden" name="school_id"', 'value="1">'], escape: false);
});

test('participant can be created', function () {
    $participant = Participant::factory()->make();

    post('/participants', $data = [
        'name' => $participant->name,
        'school_id' => $this->participant->school_id,
        'status' => $this->participant->status->value,
    ])->assertSessionHas('participants.created');

    assertDatabaseHas('participants', $data);
});

test('participant can be updated', function () {
    patch('/participants/'.$this->participant->id, $data = [
        'name' => 'Updated Name',
        'school_id' => $this->participant->school_id,
        'status' => Participant\Status::Dormant->value,
    ])->assertSessionHas('participants.updated');

    assertDatabaseHas('participants', $data);
});
