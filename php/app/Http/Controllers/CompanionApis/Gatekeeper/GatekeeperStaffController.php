<?php

namespace App\Http\Controllers\CompanionApis\Gatekeeper;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Pivots\SchoolUser;
use App\Models\User;
use App\Models\User\Status;
use App\Models\Gatekeeper\StaffAuditLog;

class GatekeeperStaffController extends Controller
{
    /**
     * List trusted staff for the gatekeeper's primary school.
     * Returns a normalized shape expected by the Dashboard frontend.
     */
    public function index(Request $request)
    {
        $authUser = $request->user()->loadMissing('schoolsWithPivot');
        $gkSchool = $authUser->schoolsWithPivot->first(function ($s) {
            return (bool) ($s->pivot->is_gatekeeper ?? false);
        });

        if (!$gkSchool) {
            return response()->json(['message' => 'No gatekeeper school found for user'], 403);
        }

        $schoolId = $gkSchool->id;

        $schoolUsers = SchoolUser::with('user')
            ->where('school_id', $schoolId)
            ->get();

        $result = $schoolUsers->map(function ($pivot) {
            $u = $pivot->user;
            return [
                'id' => $u->id, // normalize id to user id for downstream edit/toggle operations
                'user' => [
                    'first_name' => $u->forename,
                    'last_name'  => $u->surname,
                    'email'      => $u->email,
                ],
                'is_active' => $u->status === Status::Active,
                // may be null if pivot table is missing timestamps
                'assigned_at' => optional($pivot->created_at)?->toISOString(),
            ];
        });

        return response()->json($result->values());
    }

    /**
     * Attach an existing user to the gatekeeper's school as trusted staff.
     */
    public function add(Request $request)
    {
        $authUser = $request->user()->loadMissing('schoolsWithPivot');
        $gkSchool = $authUser->schoolsWithPivot->first(function ($s) {
            return (bool) ($s->pivot->is_gatekeeper ?? false);
        });
        if (!$gkSchool) {
            return response()->json(['message' => 'No gatekeeper school found for user'], 403);
        }

        $validated = $request->validate([
            'user' => ['required', 'integer', Rule::exists('users', 'id')],
        ]);

        $schoolId = $gkSchool->id;
        $userId = (int) $validated['user'];

        $existing = SchoolUser::where('school_id', $schoolId)
            ->where('user_id', $userId)
            ->first();
        if ($existing) {
            return response()->json([
                'message' => 'This user is already assigned to the school.',
                'error_code' => 'SCHOOL_USER_DUPLICATE',
            ], 409);
        }

        $pivot = SchoolUser::create([
            'school_id' => $schoolId,
            'user_id' => $userId,
            'is_dsl' => false,
            'is_gatekeeper' => false,
        ]);

        // audit log
        StaffAuditLog::create([
            'school_id' => $schoolId,
            'staff_user_id' => $userId,
            'action' => 'added',
            'performed_by_user_id' => $authUser->id,
            'notes' => null,
        ]);

        return response()->json([
            'id' => $pivot->id,
            'school_id' => $pivot->school_id,
            'user_id' => $pivot->user_id,
        ], 201);
    }

    /**
     * Edit basic user details for a trusted staff member.
     */
    public function edit(Request $request, int $userId)
    {
    $user = User::findOrFail($userId);

        $validated = $request->validate([
            'first_name' => ['sometimes', 'string', 'max:255'],
            'last_name'  => ['sometimes', 'string', 'max:255'],
            'email'      => ['sometimes', 'email', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        if (array_key_exists('first_name', $validated)) {
            $user->forename = $validated['first_name'];
        }
        if (array_key_exists('last_name', $validated)) {
            $user->surname = $validated['last_name'];
        }
        if (array_key_exists('email', $validated)) {
            $user->email = $validated['email'];
        }
        $user->save();

        // audit log (change summary)
        $authUser = $request->user();
        $schoolId = optional($authUser->schoolsWithPivot->first(function ($s) { return (bool) ($s->pivot->is_gatekeeper ?? false); }))->id;
        StaffAuditLog::create([
            'school_id' => $schoolId ?? 0,
            'staff_user_id' => $user->id,
            'action' => 'edited',
            'performed_by_user_id' => $authUser->id,
            'notes' => null,
        ]);

        return response()->json([
            'id' => $user->id,
            'first_name' => $user->forename,
            'last_name' => $user->surname,
            'email' => $user->email,
        ]);
    }

    /**
     * Toggle user active/inactive status.
     */
    public function toggleStatus(int $userId)
    {
        // Prevent self-deactivation
        $authUser = request()->user();
        if ($authUser && (int) $authUser->id === (int) $userId) {
            return response()->json([
                'message' => 'You cannot deactivate your own account.',
                'error_code' => 'CANNOT_DEACTIVATE_SELF',
            ], 400);
        }

        $user = User::findOrFail($userId);
        $user->status = ($user->status === Status::Active) ? Status::Inactive : Status::Active;
        $user->save();

        // audit log
        $schoolId = optional($authUser->loadMissing('schoolsWithPivot')->schoolsWithPivot->first(function ($s) { return (bool) ($s->pivot->is_gatekeeper ?? false); }))->id;
        StaffAuditLog::create([
            'school_id' => $schoolId ?? 0,
            'staff_user_id' => $user->id,
            'action' => $user->status === Status::Active ? 'reactivated' : 'deactivated',
            'performed_by_user_id' => $authUser->id,
            'notes' => null,
        ]);

        return response()->json([
            'id' => $user->id,
            'is_active' => $user->status === Status::Active,
            'status' => $user->status->value,
        ]);
    }

    /**
     * Return audit log entries (placeholder for now).
     */
    public function auditLog(Request $request)
    {
        $authUser = $request->user()->loadMissing('schoolsWithPivot');
        $gkSchool = $authUser->schoolsWithPivot->first(function ($s) {
            return (bool) ($s->pivot->is_gatekeeper ?? false);
        });
        if (!$gkSchool) {
            return response()->json(['message' => 'No gatekeeper school found for user'], 403);
        }

        $logs = StaffAuditLog::where('school_id', $gkSchool->id)
            ->latest()
            ->limit(200)
            ->get();

        // hydrate performed_by user details to match frontend shape
        $performerIds = $logs->pluck('performed_by_user_id')->filter()->unique()->values();
        $performers = User::whereIn('id', $performerIds)->get()->keyBy('id');

        $out = $logs->map(function ($log) use ($performers) {
            $p = $performers->get($log->performed_by_user_id);
            return [
                'id' => $log->id,
                'action' => $log->action,
                'staff' => $log->staff_user_id,
                'performed_by' => $p ? [
                    'first_name' => $p->forename,
                    'last_name'  => $p->surname,
                    'email'      => $p->email,
                ] : null,
                'timestamp' => optional($log->created_at)->toISOString(),
                'notes' => $log->notes,
            ];
        });

        return response()->json($out->values());
    }
}
