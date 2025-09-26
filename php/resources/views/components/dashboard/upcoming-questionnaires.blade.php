<div>
    <h2 class="text-xl font-light mb-6">Upcoming questionnaires</h2>

    <div class="grid md:grid-cols-2 gap-4">
        @foreach(Auth::user()->upcomingScws() as $questionnaire)
            <p>{{ $questionnaire->participant->name }}</p>
        @endforeach
        </div>
</div>