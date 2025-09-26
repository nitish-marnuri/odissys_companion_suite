<?php

namespace App\Http\Controllers;

use App\Models\ResilienceQuestionnaire;
use Illuminate\Contracts\View\View;

class QuestionnaireController extends Controller
{
    public function index(ResilienceQuestionnaire $model): View
    {
        $questionnaires = $model->allQuestionnaires();

        return view('questionnaires.index', compact('questionnaires'));
    }
}
