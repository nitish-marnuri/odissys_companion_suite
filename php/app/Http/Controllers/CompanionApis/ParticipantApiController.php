<?php

namespace App\Http\Controllers\CompanionApis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Participant;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Exception;

class ParticipantApiController extends Controller
{
    // List all participants
    public function index()
    {
        try {
            $participants = Participant::all();
            return response()->json($participants);
        } catch (Exception $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Failed to retrieve participants.',
                'error' => $e->getMessage(),
            ], 500));
        }
    }

    // Create a new participant
    public function store(Request $request)
    {
        try {
            // Pass the request to validationRules for unique check
            $validated = $request->validate($this->validationRules($request));

            // Check for duplicates (based on school_id + name + dob)
            $exists = Participant::where('school_id', $validated['school_id'])
                ->where('name', $validated['name'])
                ->where('dob', $validated['dob'])
                ->exists();

            if ($exists) {
                return response()->json([
                    'message' => 'Duplicate participant found.',
                    'errors' => [
                        'duplicate' => ['A participant with the same name and DOB already exists for this school.']
                    ]
                ], 422);
            }

            $participant = Participant::create($validated);
            return response()->json($participant, 201);

        } catch (ValidationException $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422));

        } catch (Exception $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Failed to create participant.',
                'error' => $e->getMessage(),
            ], 500));
        }
    }

    // Show a single participant
    public function show($id)
    {
        try {
            $participant = Participant::findOrFail($id);
            return response()->json($participant);
        } catch (ModelNotFoundException $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Participant not found.',
            ], 404));
        } catch (Exception $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Failed to retrieve participant.',
                'error' => $e->getMessage(),
            ], 500));
        }
    }

    // Update a participant
    public function update(Request $request, $id)
    {
        try {
            $participant = Participant::findOrFail($id);

            $validated = $request->validate($this->updateValidationRules($request, $id));

            $participant->update($validated);

            return response()->json($participant);

        } catch (ValidationException $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422));

        } catch (ModelNotFoundException $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Participant not found.',
            ], 404));

        } catch (Exception $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Failed to update participant.',
                'error' => $e->getMessage(),
            ], 500));
        }
    }

    // Delete a participant
    public function destroy($id)
    {
        try {
            $participant = Participant::findOrFail($id);
            $participant->delete();

            return response()->json(['message' => 'Participant deleted.']);
        } catch (ModelNotFoundException $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Participant not found.',
            ], 404));
        } catch (Exception $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Failed to delete participant.',
                'error' => $e->getMessage(),
            ], 500));
        }
    }

    // Full validation rules for store
    private function validationRules(Request $request): array
    {
        return [
            'school_id'   => 'required|exists:schools,id',
            'name'        => [
                'required',
                'string',
                'max:191',
                Rule::unique('participants')->where(function ($query) use ($request) {
                    return $query->where('school_id', $request->school_id);
                }),
            ],
            'dob'         => 'nullable|date',
            'status'      => 'nullable|in:active,dormant',
            'photo_consent' => 'boolean',

            // ACE fields
            'ace_pha' => 'required|in:yes,no,unknown',
            'ace_ema' => 'required|in:yes,no,unknown',
            'ace_sea' => 'required|in:yes,no,unknown',
            'ace_phn' => 'required|in:yes,no,unknown',
            'ace_emn' => 'required|in:yes,no,unknown',
            'ace_hmi' => 'required|in:yes,no,unknown',
            'ace_inr' => 'required|in:yes,no,unknown',
            'ace_hsm' => 'required|in:yes,no,unknown',
            'ace_hda' => 'required|in:yes,no,unknown',
            'ace_paa' => 'required|in:yes,no,unknown',
            'ace_notes' => 'nullable|string',

            // Behaviour fields
            'behaviour_asb'           => 'boolean',
            'behaviour_truanting'     => 'boolean',
            'behaviour_risk_taking'   => 'boolean',
            'behaviour_exclusion'     => 'boolean',
            'behaviour_defiance'      => 'boolean',
            'behaviour_bullying'      => 'boolean',
            'behaviour_anger'         => 'boolean',
            'behaviour_peer_concerns' => 'boolean',
            'behaviour_notes'         => 'nullable|string',

            // Vulnerability fields
            'vuln_lse'  => 'boolean',
            'vuln_lic'  => 'boolean',
            'vuln_por'  => 'boolean',
            'vuln_lsb'  => 'boolean',
            'vuln_hia'  => 'boolean',
            'vuln_nef'  => 'boolean',
            'vuln_bul'  => 'boolean',
            'vuln_seh'  => 'boolean',
            'vuln_his'  => 'boolean',
            'vuln_ber'  => 'boolean',
            'vuln_pec'  => 'boolean',
            'vuln_notes'=> 'nullable|string',

            // Outcome fields
            'outcome_behaviour'   => 'boolean',
            'outcome_attitude'    => 'boolean',
            'outcome_attendance'  => 'boolean',
            'outcome_self_esteem' => 'boolean',
            'outcome_confidence'  => 'boolean',
            'outcome_positivity'  => 'boolean',
            'outcome_notes'       => 'nullable|string',

            'sensitive_areas' => 'nullable|string',
        ];
    }

    // Validation rules for update (partial updates allowed)
    private function updateValidationRules(Request $request, $id): array
    {
        return [
            'school_id'   => 'sometimes|exists:schools,id',
            'name'        => [
                'sometimes',
                'string',
                'max:191',
                Rule::unique('participants')->where(function ($query) use ($request) {
                    return $query->where('school_id', $request->school_id);
                })->ignore($id),
            ],
            'dob'         => 'sometimes|date',
            'status'      => 'sometimes|in:active,dormant',
            'photo_consent' => 'sometimes|boolean',

            // same rules for other fields with `sometimes|`
            'ace_pha' => 'sometimes|in:yes,no,unknown',
            'ace_ema' => 'sometimes|in:yes,no,unknown',
            'ace_sea' => 'sometimes|in:yes,no,unknown',
            'ace_phn' => 'sometimes|in:yes,no,unknown',
            'ace_emn' => 'sometimes|in:yes,no,unknown',
            'ace_hmi' => 'sometimes|in:yes,no,unknown',
            'ace_inr' => 'sometimes|in:yes,no,unknown',
            'ace_hsm' => 'sometimes|in:yes,no,unknown',
            'ace_hda' => 'sometimes|in:yes,no,unknown',
            'ace_paa' => 'sometimes|in:yes,no,unknown',
            'ace_notes' => 'sometimes|string|nullable',

            'behaviour_asb'           => 'sometimes|boolean',
            'behaviour_truanting'     => 'sometimes|boolean',
            'behaviour_risk_taking'   => 'sometimes|boolean',
            'behaviour_exclusion'     => 'sometimes|boolean',
            'behaviour_defiance'      => 'sometimes|boolean',
            'behaviour_bullying'      => 'sometimes|boolean',
            'behaviour_anger'         => 'sometimes|boolean',
            'behaviour_peer_concerns' => 'sometimes|boolean',
            'behaviour_notes'         => 'sometimes|string|nullable',

            'vuln_lse'  => 'sometimes|boolean',
            'vuln_lic'  => 'sometimes|boolean',
            'vuln_por'  => 'sometimes|boolean',
            'vuln_lsb'  => 'sometimes|boolean',
            'vuln_hia'  => 'sometimes|boolean',
            'vuln_nef'  => 'sometimes|boolean',
            'vuln_bul'  => 'sometimes|boolean',
            'vuln_seh'  => 'sometimes|boolean',
            'vuln_his'  => 'sometimes|boolean',
            'vuln_ber'  => 'sometimes|boolean',
            'vuln_pec'  => 'sometimes|boolean',
            'vuln_notes'=> 'sometimes|string|nullable',

            'outcome_behaviour'   => 'sometimes|boolean',
            'outcome_attitude'    => 'sometimes|boolean',
            'outcome_attendance'  => 'sometimes|boolean',
            'outcome_self_esteem' => 'sometimes|boolean',
            'outcome_confidence'  => 'sometimes|boolean',
            'outcome_positivity'  => 'sometimes|boolean',
            'outcome_notes'       => 'sometimes|string|nullable',

            'sensitive_areas' => 'sometimes|string|nullable',
        ];
    }
}