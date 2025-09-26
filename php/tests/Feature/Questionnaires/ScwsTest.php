<?php

use App\Models\Intervention;
use App\Models\Participant;
use App\Models\ScwsQuestionnaire;
use App\Models\User\Type;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

beforeEach(function () {
    $this->questionnaire = ScwsQuestionnaire::query()->first();
});

test('scws questionnaires can be viewed in index', function () {
    get('/scws-questionnaires')
        ->assertOk()
        ->assertSee($this->questionnaire->participant->name);
});

test('scws questionnaire show screen can be rendered', function () {
    get('/scws-questionnaires/'.$this->questionnaire->id)
        ->assertOk()
        ->assertSee($this->questionnaire->participant->name);
});

test('scws questionnaire edit screen can be rendered', function () {
    get('/scws-questionnaires/'.$this->questionnaire->id.'/edit')
        ->assertOk()
        ->assertSee($this->questionnaire->participant->name);
});

test('scws questionnaire edit form can be shown for staff at a subbed school', function () {
    $this->user->update(['type' => Type::Staff]);
    $this->questionnaire->participant->school->update(['subscribed' => true]);

    get('/scws-questionnaires/'.$this->questionnaire->id.'/edit')
        ->assertOk()
        ->assertSee('SCWBS questionnaire');
});

test('scws questionnaire edit form cannot be shown for staff at a non subbed school', function () {
    $this->user->update(['type' => Type::Staff]);
    $this->questionnaire->participant->school->update(['subscribed' => false]);

    get('/scws-questionnaires/'.$this->questionnaire->id.'/edit')
        ->assertOk()
        ->assertSee('Subscription required');
});

test('scws questionnaire creation form can be rendered for staff in a subbed school', function () {
    $this->user->update(['type' => Type::Staff]);
    $this->questionnaire->participant->school->update(['subscribed' => true]);

    get('/scws-questionnaires/create?participant='.$this->questionnaire->participant->id)
        ->assertOk()
        ->assertSee('SCWBS questionnaire');
});

test('scws questionnaire creation form cannot be rendered for staff in a non subbed school', function () {
    $this->user->update(['type' => Type::Staff]);
    $this->questionnaire->participant->school->update(['subscribed' => false]);

    get('/scws-questionnaires/create?participant='.$this->questionnaire->participant->id)
        ->assertOk()
        ->assertSee('Subscription required');
});

test('scws questionnaire can be submitted', function () {
    $questionnaire = ScwsQuestionnaire::factory()->make();
    $data = $questionnaire->getAttributes();
    $data['participant_id'] = Participant::query()->first()->id;
    $data['intervention_id'] = Intervention::query()->first()->id;

    post('/scws-questionnaires', $data)
        ->assertValid()
        ->assertSessionHas('questionnaires.scws.submitted');

    assertDatabaseHas('scws_questionnaires', $data);
});

test('scws questionnaire can be submitted with no answers', function () {
    $data = [
        'participant_id' => Participant::query()->first()->id,
        'intervention_id' => Intervention::query()->first()->id,
        'comments' => 'Test comments.',
        'cant_complete' => true,
        'answer_1' => null,
    ];

    post('/scws-questionnaires', $data)
        ->assertValid()
        ->assertSessionHas('questionnaires.scws.submitted');

    assertDatabaseHas('scws_questionnaires', collect($data)->except(['cant_complete'])->toArray());
});

test('scws questionnaire can be updated', function () {
    $data = $this->questionnaire->getAttributes();
    $data['answer_1'] = ($data['answer_1'] > 2) ? 1 : 5;

    patch('/scws-questionnaires/'.$this->questionnaire->id, $data)
        ->assertValid()
        ->assertSessionHas('questionnaires.scws.updated');

    assertDatabaseHas('scws_questionnaires', collect($data)->except(['updated_at'])->toArray());
});

test('scws questionnaire can be deleted', function () {
    $response = delete('/scws-questionnaires/'.$this->questionnaire->id)
        ->assertRedirect();

    $this->followRedirects($response)
        ->assertSee('Questionnaire deleted!');

    get('/scws-questionnaires/'.$this->questionnaire->id)
        ->assertNotFound();
});
