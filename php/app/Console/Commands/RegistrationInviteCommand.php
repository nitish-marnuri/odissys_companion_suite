<?php

namespace App\Console\Commands;

use App\Auth\SendRegistrationInvite;
use App\Models\User\Type;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Enum;

class RegistrationInviteCommand extends Command
{
    protected $signature = 'sonder:invite {type} {email} {forename} {surname}';

    protected $description = 'Send registration invite';

    public function handle(SendRegistrationInvite $sendRegistrationInvite): int
    {
        $validator = Validator::make($this->arguments(), [
            'type' => ['required', new Enum(Type::class)],
            'email' => ['required', 'email'],
            'forename' => ['required', 'string'],
            'surname' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return 1;
        }

        $data = $validator->validated();

        $invite = $sendRegistrationInvite->send(
            Type::from($data['type']),
            $data['email'],
            $data['forename'],
            $data['surname'],
        );

        $this->line("<info>Link created</info>: {$invite->link()}");

        return 0;
    }
}
