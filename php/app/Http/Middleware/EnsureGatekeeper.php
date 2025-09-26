<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Ensures the authenticated user has at least one gatekeeper school pivot.
 * Optionally, future enhancement: enforce school param scoping.
 */
class EnsureGatekeeper
{
	public function handle(Request $request, Closure $next)
	{
		$user = $request->user();
		if (! $user) {
			return response()->json([
				'message' => 'Unauthenticated',
				'error_code' => 'AUTH_REQUIRED',
			], 401);
		}

		$user->loadMissing('schoolsWithPivot');
		$gatekeeperSchools = $user->schoolsWithPivot->filter(fn($s) => (bool) ($s->pivot->is_gatekeeper ?? false));

		if ($gatekeeperSchools->isEmpty()) {
			return response()->json([
				'message' => 'Forbidden – gatekeeper access required',
				'error_code' => 'GK_UNAUTHORISED',
				'user_id' => $user->id,
				'user_type' => $user->type->value,
				'is_admin' => (bool) $user->is_admin,
				'is_staff' => (bool) $user->is_staff,
				'is_gatekeeper' => false,
				'gatekeeper_schools' => [],
			], 403);
		}

		// Attach convenience attributes for downstream controllers.
		$request->attributes->set('gatekeeper_school_ids', $gatekeeperSchools->pluck('id')->all());
		return $next($request);
	}
}

