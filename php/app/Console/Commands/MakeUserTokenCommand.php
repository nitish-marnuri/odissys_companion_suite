<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class MakeUserTokenCommand extends Command
{
    protected $signature = 'user:token {email} {--name=manual-test}';

    protected $description = 'Create and print a Sanctum token for the given user email';

    public function handle(): int
    {
        $email = $this->argument('email');
        $name = $this->option('name');

        $user = User::where('email', $email)->first();
        if (! $user) {
            $this->error("User not found: {$email}");
            return Command::FAILURE;
        }

        $token = $user->createToken($name)->plainTextToken;
        // Print token only for easy capture in scripts
        $this->line($token);
        return Command::SUCCESS;
    }
}
