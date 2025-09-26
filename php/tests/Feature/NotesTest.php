<?php

use App\Models\Participant;
use App\Models\User;
use App\Models\User\Type;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

beforeEach(function () {
    $this->participant = Participant::query()->first();
    $this->note = $this->participant->notes()->create($data = [
        'text' => 'Testing notes 👋',
        'created_by_user_id' => $this->user->id,
        'staff' => '0',
    ]);
    $this->note->history()->create($data);
});

test('notes can be viewed on participant page', function () {
    get('/participants/'.$this->participant->id)->assertSee($this->note->text);
});

test('note edit screen can be rendered', function () {
    get('/participants/'.$this->participant->id.'/notes/'.$this->note->id.'/edit')
        ->assertSee($this->note->text);
});

test('note creation screen can be rendered', function () {
    get('/participants/'.$this->participant->id.'/notes/create')->assertOk();
});

test('practitioner notes cannot be seen by staff', function () {
    $this->user->update(['type' => Type::Staff]);
    $this->user->schools()->attach($this->participant->school);

    get('/participants/'.$this->participant->id.'#notes')
        ->assertDontSee($this->note->text)
        ->assertSee('No notes found');
});

test('staff notes can be seen by practitioners', function () {
    $this->participant->notes()->create($data = [
        'text' => 'Staff note',
        'created_by_user_id' => User::factory()->create()->id,
        'staff' => '1',
    ]);

    $this->user->update(['type' => Type::Practitioner]);
    $this->user->schools()->attach($this->participant->school);

    get('/participants/'.$this->participant->id.'#notes')
        ->assertSee('Staff note');
});

test('note creation screen can be rendered for authorised practitioners', function () {
    $this->user->update(['type' => Type::Practitioner]);
    $this->user->schools()->attach($this->participant->school);

    get('/participants/'.$this->participant->id.'/notes/create')->assertOk();
});

test('note creation screen cannot be rendered for unauthorised practitioners', function () {
    $this->user->update(['type' => Type::Practitioner]);

    get('/participants/'.$this->participant->id.'/notes/create')->assertForbidden();
});

test('note can be created', function () {
    post('/participants/'.$this->participant->id.'/notes', $data = [
        'text' => 'New testing note️',
        'staff' => '0',
    ])->assertSessionHas('notes.created');

    assertDatabaseHas('notes', $data);
});

test('note can be updated', function () {
    patch('/participants/'.$this->participant->id.'/notes/'.$this->note->id, $data = [
        'text' => 'Updated note',
        'staff' => '0',
    ])->assertSessionHas('notes.updated');

    assertDatabaseHas('notes', $data);
});

test('can view note history', function () {
    get('/participants/'.$this->participant->id.'/notes/'.$this->note->id.'/history')
        ->assertSee($this->note->text);

    patch('/participants/'.$this->participant->id.'/notes/'.$this->note->id, [
        'text' => 'Updated note',
        'staff' => '0',
    ]);

    get('/participants/'.$this->participant->id.'/notes/'.$this->note->id.'/history')
        ->assertSee($this->note->text)
        ->assertSee('Updated note');
});
