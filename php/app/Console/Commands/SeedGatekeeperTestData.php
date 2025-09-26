<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\School;

class SeedGatekeeperTestData extends Command
{
    protected $signature = 'gk:seed-test {--email=admin@admin.org} {--password=admin@1234} {--school=Test School}';

    protected $description = 'Create / update an admin user and attach a test school with gatekeeper + DSL flags';

    public function handle(): int
    {
        $email = $this->option('email');
        $password = $this->option('password');
        $schoolName = $this->option('school');

        // Create or update user
        $user = User::firstOrNew(['email' => $email]);
        $user->type = $user->type ?? 'admin';
        $user->forename = $user->forename ?? 'Admin';
        $user->surname = $user->surname ?? 'User';
        if (! $user->exists) {
            $user->password = bcrypt($password);
        }
        $user->status = $user->status ?? 'Active';
        $user->save();

        // Create or fetch school
        $school = School::firstOrCreate([
            'name' => $schoolName,
            'postcode' => 'TEST1',
        ], [
            'emails' => $email,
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

        // Attach pivot with flags
        $user->schools()->syncWithoutDetaching([
            $school->id => [
                'is_gatekeeper' => true,
                'is_dsl' => true,
            ],
        ]);

        $this->info("User ID: {$user->id} (email: {$user->email})");
        $this->info("School ID: {$school->id} (name: {$school->name})");
        $this->info('Pivot flags set: is_gatekeeper=true, is_dsl=true');
        $this->info('Done.');

        return Command::SUCCESS;
    }
}
