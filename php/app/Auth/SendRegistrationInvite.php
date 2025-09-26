<?php

namespace App\Auth;

use App\Mail\RegistrationInviteMail;
use App\Models\RegistrationInvite;
use App\Models\User\Type;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SendRegistrationInvite
{
    public function send(Type $type, string $email, string $forename, string $surname): RegistrationInvite
    {
        $token = Str::random();

        $invite = new RegistrationInvite([
            'token' => $token,
            'type' => $type->value,
            'email' => $email,
            'forename' => $forename,
            'surname' => $surname,
        ]);

        $invite->save();

        Mail::to($email)->send(new RegistrationInviteMail($invite));

        return $invite;
    }
}
