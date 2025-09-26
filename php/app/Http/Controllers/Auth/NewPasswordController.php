<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(PasswordReset $reset)
    {
        if (! $reset->is_valid) {
            abort(Response::HTTP_NOT_FOUND);
        }

        $name = $reset->user->forename;

        return view('auth.reset-password', compact('name'));
    }

    /**
     * Handle an incoming new password request.
     */
    public function store(Request $request, PasswordReset $reset)
    {
        if (! $reset->is_valid) {
            abort(Response::HTTP_NOT_FOUND);
        }

        $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $reset->user->update(['password' => Hash::make($request->password)]);
        $reset->update(['used_at' => now()]);

        return redirect()->route('login')->with('password.reset', true);
    }
}
