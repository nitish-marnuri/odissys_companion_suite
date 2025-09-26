<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\School;

class MakeGatekeeperCommand extends Command
{
    protected $signature = 'user:make-gatekeeper {email} {schoolId} {--unset}';

    protected $description = 'Set or unset the gatekeeper flag for a user on a given school';

    public function handle(): int
    {
        $email = $this->argument('email');
        $schoolId = (int) $this->argument('schoolId');
        $unset = (bool) $this->option('unset');

        $user = User::where('email', $email)->first();
        if (! $user) {
            $this->error("User not found: {$email}");
            return Command::FAILURE;
        }

        $school = School::find($schoolId);
        if (! $school) {
            $this->error("School not found: ID {$schoolId}");
            return Command::FAILURE;
        }

        $pivot = $user->schools()->where('school_id', $schoolId)->first();
        if (! $pivot) {
            // attach if missing
            $user->schools()->attach($schoolId, [
                'is_gatekeeper' => ! $unset,
                'is_dsl' => false,
            ]);
        } else {
            // update existing pivot
            $user->schools()->updateExistingPivot($schoolId, [
                'is_gatekeeper' => ! $unset,
            ]);
        }

        $state = $unset ? 'UNSET' : 'SET';
        $this->info("Gatekeeper flag {$state} for {$email} on school {$schoolId}");
        return Command::SUCCESS;
    }
}
