<?php

namespace App\Http\Controllers\CompanionApis\Gatekeeper;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User\Type;

/**
 * Story 0: Minimal gatekeeper-only ping endpoint to validate auth + role path.
 */
class GatekeeperPingController extends Controller
{
    public function ping(Request $request)
    {
        $user = $request->user()->loadMissing('schoolsWithPivot');

        // Middleware already enforced gatekeeper membership; reuse loaded relation.
        $gatekeeperSchools = $user->schoolsWithPivot
            ->filter(fn ($s) => (bool) ($s->pivot->is_gatekeeper ?? false))
            ->map(fn ($s) => [
                'school_id' => $s->id,
                'name' => $s->name,
                'is_gatekeeper' => (bool) $s->pivot->is_gatekeeper,
            ])->values();

        return response()->json([
            'message' => 'gatekeeper ok',
            'user_id' => $user->id,
            'user_type' => $user->type->value,
            'is_admin' => (bool) $user->is_admin,
            'is_staff' => (bool) $user->is_staff,
            // Since this endpoint is protected by the gatekeeper middleware, user is a GK
            'is_gatekeeper' => true,
            'gatekeeper_schools' => $gatekeeperSchools,
        ]);
    }
}


