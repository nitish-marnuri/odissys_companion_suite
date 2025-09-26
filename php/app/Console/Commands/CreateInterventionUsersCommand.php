<?php

namespace App\Console\Commands;

use App\Models\Pivots\InterventionUser;
use App\Models\User;
use Illuminate\Console\Command;

class CreateInterventionUsersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sonder:create:intervention-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Creates a link between practitioner users and the Baxter project intervention';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $inserts = 0;
        $practitioners = User::whereIn('type', ['practitioner', 'admin'])->where('status', 'Active')->get();

        foreach ($practitioners as $practitioner) {
            $assignedToIntervention = InterventionUser::where('user_id', $practitioner->id)->exists();

            if (! $assignedToIntervention) {
                $inserts++;

                InterventionUser::create([
                    'user_id' => $practitioner->id,
                    'intervention_id' => 1,
                ]);
            }
        }

        $this->info("Created {$inserts} intervention users");

        return self::SUCCESS;
    }
}
