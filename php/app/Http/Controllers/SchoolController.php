<?php

namespace App\Http\Controllers;

use App\Http\Requests\SchoolRequest;
use App\Models\School;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SchoolController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(School::class);
    }

    public function index(): View
    {
        if (Auth::user()->is_admin) {
            $schools = School::sortable()
                ->where('status', School\Status::Active)
                ->orderBy('name')
                ->paginate(config('portal.pagination.per_page'));
        } else {
            $schools = Auth::user()->schools()
                ->sortable()
                ->where('status', School\Status::Active)
                ->orderBy('name')
                ->paginate(config('portal.pagination.per_page'));
        }

        return view('schools.index', compact('schools'));
    }

    public function create(): View
    {
        $types = School\Type::labels();
        $sectors = School\Sector::labels();
        $mediums = School\Medium::labels();
        $status = School\Status::labels();

        return view('schools.edit', compact('types', 'sectors', 'mediums', 'status'));
    }

    public function store(SchoolRequest $request): RedirectResponse
    {
        $school = School::query()->create($request->validated());

        return redirect()->route('schools.show', $school)
            ->with('schools.created', true);
    }

    public function show(School $school): View
    {
        $userCount = $school->users()->count();
        $participants = $school->participants()
            ->orderBy('status')
            ->orderBy('name')
            ->paginate(config('portal.pagination.per_page'))->fragment('participants');

        if (Auth::user()->is_staff) {
            $reports = $school->reports()->completed()
                ->paginate(config('portal.pagination.per_page'))->fragment('reports');
        } else {
            $reports = $school->reports()
                ->paginate(config('portal.pagination.per_page'))->fragment('reports');
        }

        return view('schools.show', compact('school', 'userCount', 'participants', 'reports'));
    }

    public function edit(School $school): View
    {
        $types = School\Type::labels();
        $sectors = School\Sector::labels();
        $mediums = School\Medium::labels();
        $status = School\Status::labels();

        return view('schools.edit', compact('school', 'types', 'sectors', 'mediums', 'status'));
    }

    public function update(SchoolRequest $request, School $school): RedirectResponse
    {
        $input = $request->validated();
        $input['aln'] = $request->has('aln');
        $input['subscribed'] = $request->has('subscribed');

        $school->update($input);

        return redirect()->route('schools.show', $school)
            ->with('schools.updated', true);
    }

    public function destroy(School $school)
    {
        //
    }

    /**
     * Show the form for uploading a logo for the specified resource.
     */
    public function storeLogo(School $school, Request $request)
    {
        $validated = $request->validate([
            'logo' => ['required', 'image', 'max:1000'],
        ]);

        // Delete the existing logo
        if ($school->logo) {
            Storage::disk('public')->delete($school->logo);
        }

        // Add the new logo if there is one
        $school->update([
            'logo' => $request->file('logo')->store('logos', 'public'),
        ]);

        return redirect()->route('schools.show', $school);
    }

    public function destroyLogo(School $school)
    {
        if ($school->logo) {
            Storage::disk('public')->delete($school->logo);
        }

        $school->update([
            'logo' => null,
        ]);

        return redirect()->route('schools.show', $school);
    }
}
