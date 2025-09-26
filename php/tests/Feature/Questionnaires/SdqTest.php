<?php

use App\Models\Intervention;
use App\Models\Participant;
use App\Models\SdqQuestionnaire;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

beforeEach(function () {
    $this->questionnaire = SdqQuestionnaire::query()->first();
});

test('sdq questionnaires can be viewed in index', function () {
    get('/sdq-questionnaires')
        ->assertOk()
        ->assertSee($this->questionnaire->participant->name);
});

test('sdq questionnaire show screen can be rendered', function () {
    get('/sdq-questionnaires/'.$this->questionnaire->id)
        ->assertOk()
        ->assertSee($this->questionnaire->participant->name);
});

test('sdq questionnaire edit screen can be rendered', function () {
    get('/sdq-questionnaires/'.$this->questionnaire->id.'/edit')
        ->assertOk()
        ->assertSee($this->questionnaire->participant->name);
});

test('sdq questionnaire creation screen can be rendered', function () {
    get('/sdq-questionnaires/create?participant='.$this->questionnaire->participant->id)
        ->assertOk();
});

test('sdq questionnaire can be submitted', function () {
    $questionnaire = SdqQuestionnaire::factory()->make();
    $data = $questionnaire->getAttributes();
    $data['participant_id'] = Participant::query()->first()->id;
    $data['intervention_id'] = Intervention::query()->first()->id;

    post('/sdq-questionnaires', $data)
        ->assertValid()
        ->assertSessionHas('questionnaires.sdq.submitted');

    assertDatabaseHas('sdq_questionnaires', $data);
});

test('sdq questionnaire can be submitted without answering questions above 27', function () {
    $questionnaire = SdqQuestionnaire::factory()->make();
    $data = $questionnaire->getAttributes();
    $data['participant_id'] = Participant::query()->first()->id;
    $data['intervention_id'] = Intervention::query()->first()->id;
    $data['answer_26'] = 1;

    foreach (range(27, 32) as $questionNumber) {
        unset($data["answer_{$questionNumber}"]);
    }

    post('/sdq-questionnaires', $data)
        ->assertValid()
        ->assertSessionHas('questionnaires.sdq.submitted');

    assertDatabaseHas('sdq_questionnaires', $data);
});

test('sdq questionnaire can be updated', function () {
    $data = $this->questionnaire->getAttributes();
    $data['answer_1'] = ($data['answer_1'] > 2) ? 1 : 3;

    patch('/sdq-questionnaires/'.$this->questionnaire->id, $data)
        ->assertValid()
        ->assertSessionHas('questionnaires.sdq.updated');

    assertDatabaseHas('sdq_questionnaires', collect($data)->except(['updated_at'])->toArray());
});

test('sdq questionnaire can be deleted', function () {
    $response = delete('/sdq-questionnaires/'.$this->questionnaire->id)
        ->assertRedirect();

    $this->followRedirects($response)
        ->assertSee('Questionnaire deleted!');

    get('/sdq-questionnaires/'.$this->questionnaire->id)
        ->assertNotFound();
});
