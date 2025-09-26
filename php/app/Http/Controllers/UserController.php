<?php

namespace App\Http\Controllers;

use App\Auth\SendRegistrationInvite;
use App\Http\Requests\UserRequest;
use App\Mail\PasswordResetMail;
use App\Models\Participant;
use App\Models\PasswordReset;
use App\Models\RegistrationInvite;
use App\Models\User;
use App\Models\User\Type;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(User::class);
    }

    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->is_admin) {
            $users = User::sortable()
                ->where('status', User\Status::Active)
                ->orderBy('forename')
                ->orderBy('surname')
                ->paginate(config('portal.pagination.per_page'));
        } else {
            $schools = $user->schools()->get()->pluck('id')->toArray();

            $users = User::sortable()
                ->where('status', User\Status::Active)
                ->whereIn('id', function ($query) use ($schools) {
                    $query->select('user_id')
                        ->from('school_user')
                        ->whereIn('school_id', $schools);
                })
                ->orderBy('forename')
                ->orderBy('surname')
                ->paginate(config('portal.pagination.per_page'));
        }

        $invitations = [];

        if (Gate::allows('view-invitations')) {
            $invitations = RegistrationInvite::query()
                ->where('created_at', '>', now()
                    ->subMonth())
                ->orderBy('created_at', 'desc')
                ->paginate(config('portal.pagination.per_page'));
        }

        return view('users.index', compact('users', 'invitations'));
    }

    public function create(): View
    {
        $types = User\Type::labels();

        return view('users.invite', compact('types'));
    }

    public function store(UserRequest $request, SendRegistrationInvite $sendRegistrationInvite): RedirectResponse
    {
        $validated = $request->validated();

        $invite = $sendRegistrationInvite->send(
            Type::from($validated['type']),
            $validated['email'],
            $validated['forename'],
            $validated['surname'],
        );

        return redirect()->route('users.index')
            ->with('invite.created', $invite->link())->withFragment('#invitations');
    }

    public function show(Request $request, User $user): View
    {
        $questionnaires = $user->allQuestionnaires();
        $disclosures = $user->safeguardingDisclosures()->latest()->paginate(config('portal.pagination.per_page'));
        $reports = $user->reports()->latest()->paginate(config('portal.pagination.per_page'));
        $termReports = $user->termReports()->latest()->paginate(config('portal.pagination.per_page'));

        if ($request->user()->is_staff) {
            $notes = $user->notes()->staff()->latest()->paginate(config('portal.pagination.per_page'));
        } elseif ($request->user()->is_admin) {
            $notes = $user->notes()->latest()->paginate(config('portal.pagination.per_page'));
        } else {
            $notes = $user->notes()->practitioner()->latest()->paginate(config('portal.pagination.per_page'));
        }

        return view('users.show', compact('user', 'questionnaires', 'disclosures', 'reports', 'notes', 'termReports'));
    }

    public function edit(User $user): View
    {
        $types = User\Type::labels();
        $statuses = User\Status::labels();

        return view('users.edit', compact('user', 'types', 'statuses'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $user->update($request->validated());

        return redirect()->route('users.show', $user)
            ->with('users.updated', true);
    }

    public function destroy(Participant $school)
    {
        //
    }

    public function createPasswordReset(User $user)
    {
        // Allow the user to generate a password reset link for themselves
        if ($user != Auth::user()) {
            Gate::authorize('generate-password-reset-links', $user);
        }

        $passwordReset = PasswordReset::create([
            'user_id' => $user->id,
            'token' => Str::random(32),
        ]);

        Mail::to($user->email)->send(new PasswordResetMail($passwordReset, $user));

        return redirect()->route('users.show', $user)->with('password.reset.link', true);
    }

    public function showChangePassword(User $user)
    {
        $this->authorize('update', $user);

        return view('users.change-password', compact('user'));
    }

    public function changePassword(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $rules = [
            'new_password' => ['required', 'confirmed', Rules\Password::defaults()],
            'new_password_confirmation' => ['required', 'same:new_password'],
        ];

        if (Auth::user() == $user || ! Auth::user()->is_admin) {
            $rules['current_password'] = 'required';
        }

        $request->validate($rules);

        if (Auth::user() == $user || ! Auth::user()->is_admin) {
            $credentials = [
                'email' => $user->email,
                'password' => $request->current_password,
            ];

            if (! Auth::attempt($credentials)) {
                throw ValidationException::withMessages([
                    'email' => __('auth.failed'),
                ]);
            }
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return redirect()->route('users.show', $user)->with('password.changed', true);
    }
}
