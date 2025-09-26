<?php

namespace App\Http\Controllers\CompanionApis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\User\Type;

class UserApiController extends Controller
{
    // list all users
    public function index() 
    {
        return response()-> json (User::all());
    }

    // create a user 
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string',
            'status' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'forename' => 'required|string',
            'surname' => 'required|string',
            'password' => 'required|string|min:8',
        ]);

        $user = \App\Models\User::create([
        'type' => $validated['type'],
        'status' => $validated['status'],
        'email' => $validated['email'],
        'forename' => $validated['forename'],
        'surname' => $validated['surname'],
        'password' => bcrypt($validated['password']),
        ]);

        return response() -> json ([
            'message' => 'User created successfully',
            'user' => $user,
        ], 201);
    }

    // return a single user's information 
    public function show($id)
    {
        $user = \App\Models\User::find($id);

        if (!$user) {
            return response ()-> json ([
                'message' => 'User not found',
            ], 404);
        }
        return response() -> json($user);
    }

    // delete a user 
    public function destroy($id)
    {
        $user = \App\Models\User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User not found',
            ], 404);
        }

        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully',
        ]);
    }

    public function me(Request $request)
    {
        return response()->json(Auth::user());
    }

    public function fullUser(Request $request)
    {
        $user = Auth::user()->load('schoolsWithPivot');

        $hasSchools = $user->schoolsWithPivot->isNotEmpty();

        $schools = $user->schoolsWithPivot->map(function ($school) {
            return [
                'school_id' => $school->id,
                'name' => $school->name,
                'is_gatekeeper' => (bool) $school->pivot->is_gatekeeper,  
                'is_dsl' => (bool) $school->pivot->is_dsl,                
            ];
        });

        $data = $user->toArray();
        unset($data['schools_with_pivot']);
        $data['has_schools'] = $hasSchools;
        $data['schools'] = $schools;

        return response()->json($data);
    }

    /**
     * Fetch a list of users based on their role using a query parameter.
     * This API endpoint handles the following requests:
     * - GET /api/users-by-role?role=admin
     * - GET /api/users-by-role?role=staff
     * - GET /api/users-by-role?role=practitioner
     */
    public function getUsersByRole(Request $request){

        // Get the 'role' from the URL query parameter.
        $role = $request->query('role');

        // Use  existing 'type' column for filtering, as this is 'role' field.
        $roleField = 'type';

        // Attempt to create a Type enum instance from the role string.
        $userRole = Type::tryFrom($role);

        // Validate that a role was provided and that it's an allowed role.
        if (!$role || !$userRole) {
            $allowedRoles = array_map(fn($case) => $case->value, Type::cases());

            return response()->json([
                'error' => 'Invalid or missing role parameter. Must be one of: ' . implode(', ', $allowedRoles)
            ], 400); // 400 Bad Request
        }

        // Fetch users with the specified role and select only the required fields.
        $users = User::where($roleField, $userRole->value)
                     ->select('id', 'forename', 'surname', 'email', $roleField)
                     ->get();

        // The get() method returns an empty collection if no users are found,
        // which  handles the case where there are no users for a given role.
        return response()->json($users);
    }

}
