<?php

namespace App\Http\Controllers\CompanionApis\Gatekeeper;

use App\Http\Controllers\Controller;
use App\Models\GatekeeperSetting;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GatekeeperSettingsController extends Controller
{
    /**
     * GET /api/staff-hub/gatekeeper/schools/{schoolId}/settings
     */
    public function show(Request $request, int $schoolId)
    {
        $allowedIds = (array) $request->attributes->get('gatekeeper_school_ids', []);
        if (!in_array($schoolId, $allowedIds, true)) {
            return response()->json([
                'message' => 'Forbidden – not a gatekeeper of this school',
                'error_code' => 'GK_SCOPE_VIOLATION',
                'school_id' => $schoolId,
            ], 403);
        }

        $school = School::findOrFail($schoolId);
        $settings = GatekeeperSetting::firstOrCreate(
            ['school_id' => $school->id],
            ['data' => self::defaultSettings()]
        );

        return response()->json([
            'school_id' => $school->id,
            'settings' => $settings->data,
            'updated_at' => $settings->updated_at,
        ]);
    }

    /**
     * PUT /api/staff-hub/gatekeeper/schools/{schoolId}/settings
     */
    public function update(Request $request, int $schoolId)
    {
        $allowedIds = (array) $request->attributes->get('gatekeeper_school_ids', []);
        if (!in_array($schoolId, $allowedIds, true)) {
            return response()->json([
                'message' => 'Forbidden – not a gatekeeper of this school',
                'error_code' => 'GK_SCOPE_VIOLATION',
                'school_id' => $schoolId,
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'settings' => 'required|array',
            // flags optional for now (administrative-only)
            'settings.flags' => 'sometimes|array',
            'settings.flags.scws_threshold' => 'sometimes|numeric|min:0',
            'settings.flags.sdq_total_difficulties_threshold' => 'sometimes|numeric|min:0',
            'settings.flags.recent_window_days' => 'sometimes|integer|min:1|max:365',
            'settings.toggles' => 'sometimes|array',
            'settings.toggles.enable_safeguarding' => 'sometimes|boolean',
            'settings.notifications' => 'sometimes|array',
            'settings.notifications.email_recipients' => 'sometimes|array',
            'settings.notifications.email_recipients.*' => 'sometimes|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $school = School::findOrFail($schoolId);
        $settings = GatekeeperSetting::firstOrCreate(
            ['school_id' => $school->id],
            ['data' => self::defaultSettings()]
        );

        // Merge existing with incoming to allow partial updates.
        $incoming = $request->input('settings');
        $merged = array_replace_recursive(self::defaultSettings(), (array) $settings->data, $incoming);
        $settings->data = $merged;
        $settings->save();

        return response()->json([
            'school_id' => $school->id,
            'settings' => $settings->data,
            'updated_at' => $settings->updated_at,
        ]);
    }

    public static function defaultSettings(): array
    {
        return [
            'flags' => [
                'scws_threshold' => 2.0,
                'sdq_total_difficulties_threshold' => 17,
                'recent_window_days' => 30,
            ],
            'toggles' => [
                'enable_safeguarding' => true,
            ],
            'notifications' => [
                'email_recipients' => [],
            ],
        ];
    }
}
