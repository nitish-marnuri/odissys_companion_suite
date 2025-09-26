<?php

namespace App\Providers;

use App\Models\Intervention;
use App\Models\Note;
use App\Models\Participant;
use App\Models\Pivots\SchoolUser;
use App\Models\Report;
use App\Models\SafeguardingDisclosure;
use App\Models\School;
use App\Models\ScwsQuestionnaire;
use App\Models\SdqQuestionnaire;
use App\Models\User;
use App\Policies\InterventionPolicy;
use App\Policies\NotePolicy;
use App\Policies\ParticipantPolicy;
use App\Policies\ReportPolicy;
use App\Policies\SafeguardingDisclosurePolicy;
use App\Policies\SchoolPolicy;
use App\Policies\SchoolUserPolicy;
use App\Policies\ScwsQuestionnairePolicy;
use App\Policies\SdqQuestionnairePolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Participant::class => ParticipantPolicy::class,
        Intervention::class => InterventionPolicy::class,
        School::class => SchoolPolicy::class,
        User::class => UserPolicy::class,
        ScwsQuestionnaire::class => ScwsQuestionnairePolicy::class,
        SdqQuestionnaire::class => SdqQuestionnairePolicy::class,
        Note::class => NotePolicy::class,
        Report::class => ReportPolicy::class,
        SchoolUser::class => SchoolUserPolicy::class,
        SafeguardingDisclosure::class => SafeguardingDisclosurePolicy::class,
    ];

    public function boot(): void
    {
        Gate::define('update-user-type', fn (User $user) => $user->is_admin || $user->super_admin);
        Gate::define('import-questionnaires', fn (User $user) => $user->super_admin);
        Gate::define('export-questionnaires', fn (User $user) => $user->super_admin);

        foreach ([
            'link-schools' => [User\Type::Admin],
            'link-interventions' => [User\Type::Admin],
            'update-schools' => [User\Type::Admin, User\Type::Staff],
            'update-users' => [User\Type::Admin, User\Type::Staff],
            'update-participant-school' => [User\Type::Admin],
            'update-participant-status' => [User\Type::Admin, User\Type::Practitioner],
            'view-note-history' => [User\Type::Admin],
            'view-practitioner-notes' => [User\Type::Admin, User\Type::Practitioner],
            'view-staff-notes' => [User\Type::Admin, User\Type::Staff],
            'view-scws-graph' => [User\Type::Admin, User\Type::Practitioner, User\Type::Staff],
            'view-invitations' => [User\Type::Admin, User\Type::Staff],
            'view-all-questionnaires' => [User\Type::Admin],
            'generate-password-reset-links' => [User\Type::Admin],
        ] as $ability => $types) {
            Gate::define($ability, fn (User $user) => in_array($user->type, $types));
        }
    }
}
