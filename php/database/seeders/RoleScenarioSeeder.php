<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\User;
use App\Models\User\Status;
use App\Models\User\Type;
use Illuminate\Database\Seeder;

/**
 * Seeds a small set of users and a school to support Staff Hub + Gatekeeper manual testing.
 */
class RoleScenarioSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure a predictable school exists
        $school = School::firstOrCreate([
            'name' => 'Test School',
            'postcode' => 'TEST1',
        ], [
            'emails' => 'admin@odissys.test',
            'address' => '1 Test Street',
            'sector' => null,
            'type' => null,
            'medium' => null,
            'aln' => false,
            'local_authority' => null,
            'website' => null,
            'telephone' => null,
            'religious_charter' => null,
            'subscribed' => false,
            'status' => 'Active',
            'school_number' => null,
        ]);

        // Admin user (also GK of Test School)
        $admin = User::firstOrCreate(
            ['email' => 'admin@odissys.test'],
            [
                'type' => Type::Admin,
                'status' => Status::Active,
                'forename' => 'Admin',
                'surname' => 'User',
                'password' => bcrypt('password'),
            ]
        );
        if (! $admin->schools()->where('school_id', $school->id)->exists()) {
            $admin->schools()->attach($school->id, ['is_gatekeeper' => true, 'is_dsl' => true]);
        } else {
            $admin->schools()->updateExistingPivot($school->id, ['is_gatekeeper' => true, 'is_dsl' => true]);
        }

        // Regular staff (not gatekeeper)
        $staff = User::firstOrCreate(
            ['email' => 'staff@odissys.test'],
            [
                'type' => Type::Staff,
                'status' => Status::Active,
                'forename' => 'Regular',
                'surname' => 'Staff',
                'password' => bcrypt('password'),
            ]
        );
        if (! $staff->schools()->where('school_id', $school->id)->exists()) {
            $staff->schools()->attach($school->id, ['is_gatekeeper' => false, 'is_dsl' => false]);
        } else {
            $staff->schools()->updateExistingPivot($school->id, ['is_gatekeeper' => false, 'is_dsl' => false]);
        }

        // Staff user who is also a gatekeeper (access to both Staff Hub and Gatekeeper functions)
        $staffGk = User::firstOrCreate(
            ['email' => 'staffgk@odissys.test'],
            [
                'type' => Type::Staff,
                'status' => Status::Active,
                'forename' => 'Staff',
                'surname' => 'Gatekeeper',
                'password' => bcrypt('password'),
            ]
        );
        if (! $staffGk->schools()->where('school_id', $school->id)->exists()) {
            $staffGk->schools()->attach($school->id, ['is_gatekeeper' => true, 'is_dsl' => false]);
        } else {
            $staffGk->schools()->updateExistingPivot($school->id, ['is_gatekeeper' => true]);
        }

        $this->command?->info('Seeded RoleScenario:');
        $this->command?->info(" School: {$school->id} {$school->name}");
        $this->command?->info(" Admin: {$admin->email} (GK: yes)");
    $this->command?->info(" Staff: {$staff->email} (GK: no)");
    $this->command?->info(" Staff GK: {$staffGk->email} (GK: yes)");
    }
}
