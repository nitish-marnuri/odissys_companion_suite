<?php

use App\Models\Participant;
use App\Models\User\Type;
use Carbon\Carbon;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

beforeEach(function () {
    $this->participant = Participant::query()->first();
    $this->report = $this->participant->reports()->create($data = [
        'period_from' => Carbon::create(2021, 2),
        'period_to' => Carbon::create(2021, 6),
        'comments' => 'Testing comments 🗂',
        'created_by_user_id' => $this->user->id,
    ]);
});

test('reports can be viewed on participant page', function () {
    get('/participants/'.$this->participant->id)->assertSee('Feb 2021 - Jun 2021');
});

test('reports edit screen can be rendered', function () {
    get('/participants/'.$this->participant->id.'/reports/'.$this->report->id.'/edit')
        ->assertSee($this->report->comments);
});

test('report edit form cannot be accessed by staff from a non subbed school', function () {
    $this->user->update(['type' => Type::Staff]);
    $this->user->schools()->attach($this->participant->school);
    $this->participant->school->update(['subscribed' => false]);

    get('/participants/'.$this->participant->id.'/reports/'.$this->report->id.'/edit')
        ->assertSee('Subscription required');
});

test('report edit form can be accessed by staff from a subbed school', function () {
    $this->user->update(['type' => Type::Staff]);
    $this->user->schools()->attach($this->participant->school);
    $this->participant->school->update(['subscribed' => true]);

    get('/participants/'.$this->participant->id.'/reports/'.$this->report->id.'/edit')
        ->assertOk()
        ->assertDontSee('Subscription required')
        ->assertSee('Edit report');
});

test('report creation screen can be rendered', function () {
    get('/participants/'.$this->participant->id.'/reports/create')->assertOk();
});

test('report creation screen can be rendered for authorised practitioners', function () {
    $this->user->update(['type' => Type::Practitioner]);
    $this->user->schools()->attach($this->participant->school);

    get('/participants/'.$this->participant->id.'/reports/create')->assertOk();
});

test('report creation screen cannot be rendered for unauthorised practitioners', function () {
    $this->user->update(['type' => Type::Practitioner]);

    get('/participants/'.$this->participant->id.'/reports/create')->assertForbidden();
});

test('report creation form cannot be accessed by staff from a non subbed school', function () {
    $this->user->update(['type' => Type::Staff]);
    $this->user->schools()->attach($this->participant->school);
    $this->participant->school->update(['subscribed' => false]);

    get('/participants/'.$this->participant->id.'/reports/create')->assertSee('Subscription required');
});

test('report creation form can be accessed by staff from a subbed school', function () {
    $this->user->update(['type' => Type::Staff]);
    $this->user->schools()->attach($this->participant->school);
    $this->participant->school->update(['subscribed' => true]);

    get('/participants/'.$this->participant->id.'/reports/create')
        ->assertOk()
        ->assertDontSee('Subscription required')
        ->assertSee('Create report');
});

test('report can be created', function () {
    $periodFrom = Carbon::create(2020, 1);
    $periodTo = Carbon::create(2022, 7);

    post('/participants/'.$this->participant->id.'/reports', [
        'period_from_month' => $periodFrom->month,
        'period_from_year' => $periodFrom->year,
        'period_to_month' => $periodTo->month,
        'period_to_year' => $periodTo->year,
        'comments' => 'Testing comments created',
    ])->assertSessionHas('reports.created');

    assertDatabaseHas('reports', [
        'comments' => 'Testing comments created',
        'period_from' => $periodFrom,
        'period_to' => $periodTo,
    ]);
});

test('report can be updated', function () {
    $periodFrom = Carbon::create(2022, 4);
    $periodTo = Carbon::create(2022, 8);

    patch('/participants/'.$this->participant->id.'/reports/'.$this->report->id, [
        'period_from_month' => $periodFrom->month,
        'period_from_year' => $periodFrom->year,
        'period_to_month' => $periodTo->month,
        'period_to_year' => $periodTo->year,
        'comments' => 'Updated comments',
    ])->assertSessionHas('reports.updated');

    assertDatabaseHas('reports', [
        'comments' => 'Updated comments',
        'period_from' => $periodFrom,
        'period_to' => $periodTo,
    ]);
});
