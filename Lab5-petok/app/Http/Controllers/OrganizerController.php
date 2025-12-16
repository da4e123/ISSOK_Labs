<?php

namespace App\Http\Controllers;

use App\Http\Requests\Events\EventUpdateRequest;
use App\Http\Requests\Organizers\OrganizerUpdateRequest;
use App\Models\Event;
use App\Models\Organizer;
use Faker\Factory;
use Illuminate\Console\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() : View|Factory|Application
    {
        //
        $organizers = Organizer::paginate(10);
        return view('organizers/index', compact('organizers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() : View|Factory|Application
    {
        //
        return view('organizers/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) : RedirectResponse
    {
        //
        Organizer::query()->create($request->validated());

        return redirect()->route('organizers.index')
            ->with('success', 'Organizer create successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Organizer $organizer) : View|Factory|Application
    {
        //

        $organizer->loadMissing('events');

        return view('organizers/show', compact('organizer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Organizer $organizer) : View|Factory|Application
    {

        return view('organizers/edit', compact('organizer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(OrganizerUpdateRequest $request, Organizer $organizer) : RedirectResponse
    {
        //

        $organizer->update($request->validated());

        return redirect()->route('organizers.index')->with('success', 'Organizer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Organizer $organizer) : RedirectResponse
    {
        //

        $organizer->delete();

        return redirect()->route('organizers.index')->with('success', 'Organizer deleted successfully.');
    }
}
