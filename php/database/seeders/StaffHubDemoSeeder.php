<?php

namespace Database\Seeders;

use App\Models\Intervention;
use App\Models\Note;
use App\Models\Participant;
use App\Models\ParticipantFeedback;
use App\Models\ResilienceQuestionnaire;
use App\Models\SafeguardingDisclosure;
use App\Models\School;
use App\Models\ScwsQuestionnaire;
use App\Models\SdqQuestionnaire;
use App\Models\Report;
use App\Models\User;
use App\Models\User\Status as UserStatus;
use App\Models\User\Type as UserType;
use App\Models\Gatekeeper\StaffAuditLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Seeds realistic demo data for the Staff Hub and Gatekeeper dashboard stories.
 *
 * What you get (all within 'Test School'):
 * - Users: admin (GK), staff (non-GK), gatekeeper (GK), practitioner (non-GK)
 * - ~20 participants with varied vulnerabilities/behaviours
 * - Recent SDQ/SCWS/Resilience questionnaires (last 30 days)
 * - Participant feedback (last 14 days)
 * - Safeguarding disclosures (last 30 days)
 * - Notes (last 7 days), both staff and practitioner
 * - A few interventions referenced by questionnaires/feedback
 */
class StaffHubDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure basic role scenario exists first
        $this->call(RoleScenarioSeeder::class);

        // Unguard to allow bulk attribute setting in seed data
        \Illuminate\Database\Eloquent\Model::unguard();

        $school = School::firstOrCreate([
            'name' => 'Test School',
            'postcode' => 'TEST1',
        ]);

        // Ensure baseline users exist and are attached to Test School
        $admin = User::firstOrCreate(['email' => 'admin@odissys.test'], [
            'type' => UserType::Admin,
            'status' => UserStatus::Active,
            'forename' => 'Admin',
            'surname' => 'User',
            'password' => bcrypt('password'),
        ]);
        if (! $admin->schools()->where('school_id', $school->id)->exists()) {
            $admin->schools()->attach($school->id, ['is_gatekeeper' => true, 'is_dsl' => true]);
        }

        $staff = User::firstOrCreate(['email' => 'staff@odissys.test'], [
            'type' => UserType::Staff,
            'status' => UserStatus::Active,
            'forename' => 'Regular',
            'surname' => 'Staff',
            'password' => bcrypt('password'),
        ]);
        if (! $staff->schools()->where('school_id', $school->id)->exists()) {
            $staff->schools()->attach($school->id, ['is_gatekeeper' => false, 'is_dsl' => false]);
        }

        // Extra users for Gatekeeper/Practitioner flows
        $gatekeeper = User::firstOrCreate(['email' => 'gk@odissys.test'], [
            'type' => UserType::Staff,
            'status' => UserStatus::Active,
            'forename' => 'Gate',
            'surname' => 'Keeper',
            'password' => bcrypt('password'),
        ]);
        if (! $gatekeeper->schools()->where('school_id', $school->id)->exists()) {
            $gatekeeper->schools()->attach($school->id, ['is_gatekeeper' => true, 'is_dsl' => false]);
        } else {
            $gatekeeper->schools()->updateExistingPivot($school->id, ['is_gatekeeper' => true]);
        }

        $practitioner = User::firstOrCreate(['email' => 'practitioner@odissys.test'], [
            'type' => UserType::Practitioner,
            'status' => UserStatus::Active,
            'forename' => 'Pat',
            'surname' => 'Smith',
            'password' => bcrypt('password'),
        ]);
        if (! $practitioner->schools()->where('school_id', $school->id)->exists()) {
            $practitioner->schools()->attach($school->id, ['is_gatekeeper' => false, 'is_dsl' => false]);
        }

        // Interventions referenced by questionnaires/feedback
        $interventions = Intervention::query()->take(3)->get();
        if ($interventions->count() < 3) {
            $needed = 3 - $interventions->count();
            $more = Intervention::factory()->count($needed)->create();
            $interventions = $interventions->concat($more);
        }

        $interventionIds = $interventions->pluck('id')->all();

        // Create ~20 participants in Test School
        $participants = collect();
        for ($i = 1; $i <= 20; $i++) {
            $p = new Participant();
            $p->school_id = $school->id;
            $p->name = "Student ".$i;
            // Set a few heuristics for flagging
            $p->behaviour_anger = $i % 5 === 0;
            $p->vuln_seh = $i % 7 === 0;
            $p->photo_consent = true;
            $p->created_at = now()->subDays(rand(0, 60));
            $p->updated_at = now();
            $p->save();
            $participants->push($p);
        }

    // Helper to random timestamp within past N days
        $recent = function (int $days) {
            return now()->subDays(rand(0, $days))->subMinutes(rand(0, 1440));
        };

    $faker = \Faker\Factory::create();

        // Seed some Gatekeeper staff audit log entries (scoped to Test School)
        // Ensure a few realistic actions exist for the demo (added, edited, deactivated, reactivated)
        $seedAudit = function (int $staffUserId, string $action, int $performedByUserId, ?string $notes = null) use ($school, $recent) {
            $ts = $recent(10);
            StaffAuditLog::create([
                'school_id' => $school->id,
                'staff_user_id' => $staffUserId,
                'action' => $action,
                'performed_by_user_id' => $performedByUserId,
                'notes' => $notes,
                'created_at' => $ts,
                'updated_at' => $ts,
            ]);
        };
        // Only add a handful so the page has immediate content
        $seedAudit($staff->id, 'added', $admin->id, 'Added staff to Test School');
        $seedAudit($staff->id, 'edited', $gatekeeper->id, 'Updated staff email');
        $seedAudit($staff->id, 'deactivated', $gatekeeper->id, 'Account temporarily disabled');
        $seedAudit($staff->id, 'reactivated', $admin->id, 'Account re-enabled after review');
        $seedAudit($gatekeeper->id, 'edited', $admin->id, 'Adjusted display name');

        // Recent questionnaires (last 30 days) for about half of participants
        foreach ($participants->random(10) as $p) {
            // SDQ
            SdqQuestionnaire::factory()->create([
                'participant_id' => $p->id,
                'submitted_by_user_id' => $staff->id,
                'intervention_id' => $interventionIds[array_rand($interventionIds)],
                'type' => 'baseline',
                'created_at' => $recent(20),
            ]);
            // SCWS (completed)
            ScwsQuestionnaire::factory()->create([
                'participant_id' => $p->id,
                'submitted_by_user_id' => $practitioner->id,
                'intervention_id' => $interventionIds[array_rand($interventionIds)],
                'type' => 'followup',
                'completed' => 1,
                'created_at' => $recent(25),
            ]);
            // Resilience (populate all required answers 1..12 and keep score consistent)
            $rq = new ResilienceQuestionnaire();
            $rq->participant_id = $p->id;
            $rq->submitted_by_user_id = $staff->id;
            $rq->type = 'baseline';
            $rq->intervention_id = $interventionIds[array_rand($interventionIds)];
            $answers = [];
            for ($iAns = 1; $iAns <= 12; $iAns++) {
                $answers[$iAns] = rand(1, 5);
            }
            // Assign individual answer fields
            $rq->answer_1 = $answers[1];
            $rq->answer_2 = $answers[2];
            $rq->answer_3 = $answers[3];
            $rq->answer_4 = $answers[4];
            $rq->answer_5 = $answers[5];
            $rq->answer_6 = $answers[6];
            $rq->answer_7 = $answers[7];
            $rq->answer_8 = $answers[8];
            $rq->answer_9 = $answers[9];
            $rq->answer_10 = $answers[10];
            $rq->answer_11 = $answers[11];
            $rq->answer_12 = $answers[12];
            $rq->score = array_sum($answers); // 12..60 range
            $rq->created_at = $recent(28);
            $rq->save();
            // Participant Feedback (last 14 days)
            $pf = new ParticipantFeedback();
            $pf->school_id = $school->id;
            $pf->participant_id = $p->id;
            $pf->intervention_id = $interventionIds[array_rand($interventionIds)];
            $pf->submitted_by_user_id = $practitioner->id;
            $pf->type = 'session';
            // Required demographics
            // Valid enum-backed values
            $pf->age_group = rand(0, 1) ? '11-13' : '14-16';
            $pf->gender = ['Male', 'Female', 'Prefer not to say'][rand(0, 2)];
            $pf->answer_1 = rand(1, 5);
            $pf->answer_2 = rand(1, 5);
            $pf->answer_3 = rand(1, 5);
            $pf->like_most = Str::title($faker->words(3, true));
            $pf->like_least = Str::title($faker->words(3, true));
            $pf->recommendation_rating = rand(1, 5);
            $pf->intervention_rating = rand(1, 5);
            $pf->created_at = $recent(14);
            $pf->save();
        }

        // Safeguarding disclosures for a few participants (last 30 days)
        foreach ($participants->random(3) as $p) {
            $sd = new SafeguardingDisclosure();
            $sd->participant_id = $p->id;
            $sd->tell_me_more = 'Disclosure details';
            $sd->when_happened = 'recently';
            $sd->where_happened = 'school';
            $sd->involved_person = 'peer';
            $sd->witnessed = 'yes';
            $sd->feel_safe = 'unsure';
            $sd->created_by_user_id = $staff->id;
            $sd->created_at = $recent(30);
            $sd->save();
        }

        // Reports (last 30 days) for a handful of participants so Staff Hub > Reports has data
        $reportParticipants = $participants->count() >= 8 ? $participants->random(8) : $participants;
        foreach ($reportParticipants as $p) {
            $report = new Report();
            $report->participant_id = $p->id;
            // Pick a period within the last few months
            $monthsAgo = rand(0, 2); // this month to 2 months ago
            $periodFrom = now()->copy()->subMonths($monthsAgo)->startOfMonth();
            $periodTo = (clone $periodFrom)->endOfMonth();
            $report->period_from = $periodFrom->toDateString();
            $report->period_to = $periodTo->toDateString();
            $report->comments = $faker->paragraphs(2, true);
            $report->created_by_user_id = rand(0, 1) ? $staff->id : $practitioner->id;
            // Ensure the created_at is within the last 30 days so it appears in recent by default
            $report->created_at = $recent(25);
            $report->save();
        }

        // Notes (last 7 days): mix of staff/practitioner
        foreach ($participants->random(8) as $p) {
            $n = new Note();
            $n->participant_id = $p->id;
            $n->created_by_user_id = $staff->id;
            $n->staff = true;
            $n->text = 'Staff note: check-in';
            $n->created_at = $recent(7);
            $n->save();
        }
        foreach ($participants->random(6) as $p) {
            $n = new Note();
            $n->participant_id = $p->id;
            $n->created_by_user_id = $practitioner->id;
            $n->staff = false;
            $n->text = 'Practitioner note: session summary';
            $n->created_at = $recent(7);
            $n->save();
        }

        $this->command?->info('StaffHubDemoSeeder complete.');
        $this->command?->info(' Users: admin@odissys.test (GK), staff@odissys.test (staff), gk@odissys.test (GK), practitioner@odissys.test');
        $this->command?->info(' School: '.$school->name.' (participants: '.$participants->count().')');
    }
}
