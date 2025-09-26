<?php

use App\Models\Participant;
use App\Models\User\Type;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

beforeEach(function () {
    $this->participant = Participant::query()->first();
    $this->safeguardingDisclosure = $this->participant->safeguardingDisclosures()->create([
        'tell_me_more' => 'Tell me more.',
        'when_happened' => 'When happened.',
        'where_happened' => 'Where happened.',
        'involved_person' => 'Involved person.',
        'witnessed' => 'Witnessed.',
        'feel_safe' => 'Feel safe.',
        'created_by_user_id' => $this->user->id,
    ]);
});

test('safeguarding disclosure edit screen can be rendered', function () {
    get('/participants/'.$this->participant->id.'/safeguarding-disclosures/'.$this->safeguardingDisclosure->id.'/edit')
        ->assertSee($this->safeguardingDisclosure->tell_me_more)
        ->assertSee($this->safeguardingDisclosure->when_happened)
        ->assertSee($this->safeguardingDisclosure->where_happened)
        ->assertSee($this->safeguardingDisclosure->involved_person)
        ->assertSee($this->safeguardingDisclosure->witnessed)
        ->assertSee($this->safeguardingDisclosure->feel_safe);
});

test('safeguarding disclosure creation screen can be rendered', function () {
    get('/participants/'.$this->participant->id.'/safeguarding-disclosures/create')->assertOk();
});

test('safeguarding disclosure creation screen can be rendered for authorised practitioners', function () {
    $this->user->update(['type' => Type::Practitioner]);
    $this->user->schools()->attach($this->participant->school);

    get('/participants/'.$this->participant->id.'/safeguarding-disclosures/create')->assertOk();
});

test('safeguarding disclosure creation screen cannot be rendered for unauthorised practitioners', function () {
    $this->user->update(['type' => Type::Practitioner]);

    get('/participants/'.$this->participant->id.'/safeguarding-disclosures/create')->assertForbidden();
});

test('safeguarding disclosures can be created', function () {
    post('/participants/'.$this->participant->id.'/safeguarding-disclosures', $data = [
        'tell_me_more' => 'New tell me more.',
        'when_happened' => 'New when happened.',
        'where_happened' => 'where happened.',
        'involved_person' => 'New involved person.',
        'witnessed' => 'New witnessed.',
        'feel_safe' => 'New feel safe.',
    ])->assertSessionHas('safeguarding-disclosures.created');

    assertDatabaseHas('safeguarding_disclosures', $data);
});

test('safeguarding disclosures can be updated', function () {
    patch('/participants/'.$this->participant->id.'/safeguarding-disclosures/'.$this->safeguardingDisclosure->id, $data = [
        'tell_me_more' => 'Updated tell me more.',
        'when_happened' => 'Updated when happened.',
        'where_happened' => 'where happened.',
        'involved_person' => 'Updated involved person.',
        'witnessed' => 'Updated witnessed.',
        'feel_safe' => 'Updated feel safe.',
    ])->assertSessionHas('safeguarding-disclosures.updated');

    assertDatabaseHas('safeguarding_disclosures', $data);
});
