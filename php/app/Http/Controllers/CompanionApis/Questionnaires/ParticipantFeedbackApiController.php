<?php

namespace App\Http\Controllers\CompanionApis\Questionnaires;

use App\Http\Controllers\Controller;
use App\Models\ParticipantFeedback;
use App\Models\Participant;
use Illuminate\Http\JsonResponse;

/**
 * Controller for handling ParticipantFeedback questionnaire API endpoints
 *
 * Thorough comments stemming from phpactor suggestions, a nvim PHP LSP.
 */
class ParticipantFeedbackApiController extends Controller
{
    /**
     * Get all Participant Feedback questionnaires
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return response()->json(ParticipantFeedback::all());
    }

    /**
     * Get a specific Participant Feedback questionnaire by ID
     *
     * param  int $id
     * return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $questionnaire = ParticipantFeedback::find($id);
        if (!$questionnaire) {
            return response()->json([
                'message' => 'Participant Feedback Questionnaire not found'], 404)
            ;
        }
        return response()->json($questionnaire);
    }

    /**
     * Get completion stats for Participant Feedback questionnaires
     *
     * return JsonResponse
     */
    public function completionStats(): JsonResponse
    {
        $totalParticipants = Participant::count();

        $participantsWithCompletions = Participant::whereHas('participantFeedback')->count();

        $completionRate = $totalParticipants > 0
            ? ($participantsWithCompletions / $totalParticipants) * 100
            : 0;

        return response()->json([
            'total_participants' => $totalParticipants,
            'participants_with_completions' => $participantsWithCompletions,
            'completion_rate' => round($completionRate, 2)
        ]);
    }

    /**
     * Get participant Feedback completion rates for a specific school
     *
     * param  int schoolId
     * return JsonResponse
     */
    public function schoolCompletionRate(int $schoolId): JsonResponse
    {
        $schoolParticipants = Participant::where('school_id', $schoolId)->count();

        $participantsWithCompletions = Participant::where('school_id', $schoolId)
            ->whereHas('participantFeedback')
            ->count();

        $completionRate = $schoolParticipants > 0
            ? ($participantsWithCompletions / $schoolParticipants) * 100
            : 0;

        return response()->json([
            'school_id' => $schoolId,
            'participants' => $schoolParticipants,
            'completions' => $participantsWithCompletions,
            'completion_rate' => round($completionRate, 2)
        ]);
    }
}
