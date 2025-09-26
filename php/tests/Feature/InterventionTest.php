<?php

use App\Models\Intervention;
use App\Models\User;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

beforeEach(function () {
    $this->intervention = Intervention::query()->first();
});

test('interventions can be viewed by anyone in the index', function () {
    get('/interventions')->assertSee($this->intervention->name);
});

test('intervention show screen can be rendered', function () {
    get('/interventions/'.$this->intervention->id)
        ->assertSee($this->intervention->name);
});

test('intervention edit screen can be rendered', function () {
    $this->user->update(['type' => User\Type::Admin]);

    get('/interventions/'.$this->intervention->id)
        ->assertSee($this->intervention->name);
});

test('intervention creation screen can be rendered', function () {
    $this->user->update(['type' => User\Type::Admin]);

    get('/interventions/create')->assertOk();
});

test('intervention can be created', function () {
    $intervention = Intervention::factory()->make();

    post('/interventions', $data = [
        'name' => $intervention->name,
        'website' => $intervention->website,
        'description' => $intervention->description,
        'labels' => $intervention->labels,
    ])->assertSessionHas('interventions.created');

    assertDatabaseHas('interventions', $data);
});
