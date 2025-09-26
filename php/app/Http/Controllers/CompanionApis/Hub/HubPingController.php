<?php

namespace App\Http\Controllers\CompanionApis\Hub;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * Staff Hub capability ping.
 * Accessible to any authenticated user. Returns lightweight capability flags
 * so the frontend can decide whether to mount gatekeeper-only modules.
 */
class HubPingController extends Controller
{
	public function ping(Request $request)
	{
		$user = $request->user()->loadMissing('schoolsWithPivot');

		$gatekeeperSchools = $user->schoolsWithPivot
			->filter(fn ($s) => (bool) ($s->pivot->is_gatekeeper ?? false))
			->map(fn ($s) => [
				'school_id' => $s->id,
				'name' => $s->name,
				'is_gatekeeper' => (bool) $s->pivot->is_gatekeeper,
			])->values();

		return response()->json([
			'message' => 'hub ok',
			'user_id' => $user->id,
			'user_type' => $user->type->value,
			'is_admin' => (bool) $user->is_admin,
			'is_staff' => (bool) $user->is_staff,
			'is_gatekeeper' => $gatekeeperSchools->isNotEmpty(),
			'gatekeeper_schools' => $gatekeeperSchools,
		]);
	}
}
