<?php

namespace App\Http\Controllers\CompanionApis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ValidationException;
use Exception;

class SchoolApiController extends Controller
{
    // List all schools
    public function index()
    {
        try {
            $schools = School::all();
            return response()->json($schools);
        } catch (Exception $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Failed to retrieve schools.',
                'error' => $e->getMessage(),
            ], 500));
        }
    }

    // Create a new school
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'              => 'required|string|max:191',
                'emails'            => 'nullable|string',
                'address'           => 'required|string',
                'postcode'          => 'required|string|max:191',
                'sector'            => 'nullable|string|max:191',
                'type'              => 'nullable|string|max:191',
                'medium'            => 'nullable|string|max:191',
                'aln'               => 'boolean',
                'local_authority'   => 'nullable|string|max:191',
                'website'           => 'nullable|string|max:191',
                'telephone'         => 'nullable|string|max:191',
                'religious_charter' => 'nullable|string|max:191',
                'subscribed'        => 'boolean',
                'logo'              => 'nullable|string|max:191',
                'status'            => 'required|string|max:191',
                'school_number'     => 'nullable|string|max:191',
            ]);

            // Check for duplicates by name + postcode (or school_number if preferred)
            $exists = School::where('name', $validated['name'])
                            ->where('postcode', $validated['postcode'])
                            ->first();

            if ($exists) {
                throw new HttpResponseException(response()->json([
                    'message' => 'A school with the same name and postcode already exists.',
                ], 409)); // 409 Conflict
            }

            $school = School::create($validated);

            return response()->json($school, 201);

        } catch (ValidationException $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422));

        } catch (Exception $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Failed to create school.',
                'error' => $e->getMessage(),
            ], 500));
        }
    }

    // Show a single school
    public function show($id)
    {
        try {
            $school = School::findOrFail($id);
            return response()->json($school);

        } catch (ModelNotFoundException $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'School not found.',
            ], 404));

        } catch (Exception $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Failed to retrieve school.',
                'error' => $e->getMessage(),
            ], 500));
        }
    }

    // Delete a school
    public function destroy($id)
    {
        try {
            $school = School::findOrFail($id);
            $school->delete();

            return response()->json(['message' => 'School deleted.']);

        } catch (ModelNotFoundException $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'School not found.',
            ], 404));

        } catch (Exception $e) {
            throw new HttpResponseException(response()->json([
                'message' => 'Failed to delete school.',
                'error' => $e->getMessage(),
            ], 500));
        }
    }
}
