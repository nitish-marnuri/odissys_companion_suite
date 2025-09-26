<?php

namespace App\Http\Controllers;

use App\Http\Requests\InterventionRequest;
use App\Models\Intervention;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InterventionController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Intervention::class);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Intervention $intervention)
    {
        $interventions = Intervention::sortable()->paginate(config('portal.pagination.per_page'));

        return view('interventions.index', compact('interventions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('interventions.edit');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InterventionRequest $request)
    {
        $intervention = Intervention::query()->create($request->validated());

        return redirect()->route('interventions.show', $intervention)->with('interventions.created', true);
    }

    /**
     * Display the specified resource.
     */
    public function show(Intervention $intervention)
    {
        return view('interventions.show', compact('intervention'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Intervention $intervention)
    {
        return view('interventions.edit', compact('intervention'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(InterventionRequest $request, Intervention $intervention)
    {
        $intervention->update($request->validated());

        return redirect()->route('interventions.show', $intervention)->with('interventions.updated', true);
    }

    /**
     * Show the form for uploading a logo for the specified resource.
     */
    public function storeLogo(Intervention $intervention, Request $request)
    {
        $validated = $request->validate([
            'logo' => ['required', 'image', 'max:1000'],
        ]);

        // Delete the existing logo if there is one
        if ($intervention->logo) {
            Storage::disk('public')->delete($intervention->logo);
        }

        // Add the new logo
        $intervention->update([
            'logo' => $request->file('logo')->store('logos', 'public'),
        ]);

        return redirect()->route('interventions.show', $intervention);
    }

    public function destroyLogo(Intervention $intervention)
    {
        if ($intervention->logo) {
            Storage::disk('public')->delete($intervention->logo);
        }

        $intervention->update([
            'logo' => null,
        ]);

        return redirect()->route('interventions.show', $intervention);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Intervention $intervention)
    {
        //
    }
}
