<?php

namespace App\Http\Controllers\CompanionApis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pivots\SchoolUser;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class SchoolUserApiController extends Controller
{
    /**
     * List all users for a given school (pivot-only or with user details).
     */
    public function index($schoolId)
    {
        try {
            // Fetch pivot records with user details
            $schoolUsers = SchoolUser::with('user')
                ->where('school_id', $schoolId)
                ->get();

            // Map to a simple array including pivot + user info
            $result = $schoolUsers->map(function ($pivot) {
                return [
                    'id'      => $pivot->id,
                    'user_id'       => $pivot->user_id,
                    'school_id'     => $pivot->school_id,
                    'is_dsl'        => $pivot->is_dsl,
                    'is_gatekeeper' => $pivot->is_gatekeeper,
                    'forename'      => $pivot->user->forename,
                    'surname'       => $pivot->user->surname,
                    'email'         => $pivot->user->email,
                ];
            });

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch school users.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a new school-user pivot record.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'school_id'     => 'required|exists:schools,id',
                'user_id'       => 'required|exists:users,id',
                'is_dsl'        => 'boolean',
                'is_gatekeeper' => 'boolean',
            ]);

            $existing = SchoolUser::where('school_id', $validated['school_id'])
                ->where('user_id', $validated['user_id'])
                ->first();

            if ($existing) {
                throw new HttpResponseException(response()->json([
                    'message' => 'This user is already assigned to the school.',
                    'error_code' => 'SCHOOL_USER_DUPLICATE',
                ], 409)); // 409 Conflict
            }

            $pivot = SchoolUser::create([
                'school_id'     => $validated['school_id'],
                'user_id'       => $validated['user_id'],
                'is_dsl'        => $validated['is_dsl'] ?? false,
                'is_gatekeeper' => $validated['is_gatekeeper'] ?? false,
            ]);

            return response()->json($pivot, 201);

        } catch (ValidationException $e) {
            throw $e;

        } catch (\Exception $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Failed to create school user pivot.',
                'error' => $e->getMessage()
            ], 500));
        }
    }

    /**
     * Show a single pivot record.
     */
    public function show($id)
    {
        try {
            $pivot = SchoolUser::findOrFail($id);
            return response()->json($pivot);
        } catch (ModelNotFoundException $e) {
            abort(404, 'School user not found.');
        } catch (\Exception $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Failed to retrieve school user pivot.',
                'error' => $e->getMessage()
            ], 500));
        }
    }

    /**
     * Update pivot record (DSL or Gatekeeper flags).
     */
    public function update(Request $request, $id)
    {
        try {
            $pivot = SchoolUser::findOrFail($id);

            $validated = $request->validate([
                'is_dsl'        => 'boolean',
                'is_gatekeeper' => 'boolean',
            ]);

            $pivot->update($validated);

            return response()->json($pivot);
        } catch (ModelNotFoundException $e) {
            abort(404, 'School user not found.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Failed to update school user pivot.',
                'error' => $e->getMessage()
            ], 500));
        }
    }

    /**
     * Delete a pivot record (detach user from school).
     */
    public function destroy($id)
    {
        try {
            $pivot = SchoolUser::findOrFail($id);
            $pivot->delete();

            return response()->json(['message' => 'User removed from school']);
        } catch (ModelNotFoundException $e) {
            abort(404, 'School user not found.');
        } catch (\Exception $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Failed to delete school user pivot.',
                'error' => $e->getMessage()
            ], 500));
        }
    }
}
