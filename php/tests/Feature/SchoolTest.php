<?php

use App\Models\School;
use App\Models\User;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

beforeEach(function () {
    $this->school = School::query()->first();
});

test('schools can be viewed in index', function () {
    get('/schools')->assertSee($this->school->name);
});

test('school show screen can be rendered', function () {
    get('/schools/'.$this->school->id)
        ->assertSee($this->school->name)
        ->assertSee($this->school->participants->first()->name);
});

test('admins can see the create participant button', function () {
    $this->user->update(['type' => User\Type::Admin]);

    get('/schools/'.$this->school->id)
        ->assertSee('/participants/create?school='.$this->school->id);
});

test('pracititioners cannot see the create participant button', function () {
    $this->user->update(['type' => User\Type::Practitioner]);
    $this->user->schools()->attach($this->school);

    get('/schools/'.$this->school->id)
        ->assertOk()
        ->assertDontSee('/participants/create?school='.$this->school->id);
});

test('school edit screen can be rendered', function () {
    get('/schools/'.$this->school->id)
        ->assertSee($this->school->name);
});

test('school creation screen can be rendered', function () {
    get('/schools/create')->assertOk();
});

test('school can be created', function () {
    $school = School::factory()->make();

    post('/schools', $data = [
        'name' => $school->name,
        'emails' => $school->emails,
        'address' => $school->address,
        'postcode' => $school->postcode,
    ])->assertSessionHas('schools.created');

    assertDatabaseHas('schools', $data);
});

test('school can be updated', function () {
    patch('/schools/'.$this->school->id, $data = [
        'name' => 'Updated Name',
        'emails' => $this->school->emails,
        'address' => $this->school->address,
        'postcode' => $this->school->postcode,
    ])->assertSessionHas('schools.updated');

    assertDatabaseHas('schools', $data);
});
