<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\RegistrationInvite;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Symfony\Component\HttpFoundation\Response;

class RegisterController extends Controller
{
    public function create(RegistrationInvite $invite): View
    {
        if ($invite->hasExpired()) {
            $invite = null;
        }

        return view('auth.register', compact('invite'));
    }

    public function store(Request $request, RegistrationInvite $invite): RedirectResponse
    {
        if ($invite->hasExpired()) {
            abort(Response::HTTP_FORBIDDEN, 'Invalid Registration Invite');
        }

        $validated = $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'type' => $invite->type,
            'email' => $invite->email,
            'forename' => $invite->forename,
            'surname' => $invite->surname,
            'password' => Hash::make($validated['password']),
        ]);

        $invite->delete();

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}
