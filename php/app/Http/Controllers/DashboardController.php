<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $type = $user->type->value;
        $data = [
            'user' => $user,
            'type' => $type,
        ];

        $data = array_merge($data, [
            'schools' => new \App\Models\School,
            'users' => new \App\Models\User,
            'participants' => new \App\Models\Participant,
            'scwsQuestionnaires' => new \App\Models\ScwsQuestionnaire,
            'resilienceQuestionnaires' => new \App\Models\ResilienceQuestionnaire,
            'sdqQuestionnaires' => new \App\Models\SdqQuestionnaire,
            'feedback' => new \App\Models\ParticipantFeedback,
            'reports' => new \App\Models\Report,
            'safeguardingDisclosures' => new \App\Models\SafeguardingDisclosure,
            'notes' => new \App\Models\Note,
        ]);

        return view("dashboards.{$type}")->with($data);
    }
}
