<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Visit;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Trip $trip)
    {
        return view('visits.create', compact('trip'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Trip $trip)
    {
        $data = $request->validate([
            'place_name' => 'required|string|max:255',
            'visited_on' => 'nullable|date',
            'country'    => 'required|string',
            'address'    => 'nullable|string',
            'transport'  => 'nullable|string',
            'note'       => 'nullable|string',
        ]);

        $trip->visits()->create($data);
        return redirect()->route('trips.show', ['trip' => $trip, 'tab' => 'visits'])->with('success', '追加しました');
    }

    /**
     * Display the specified resource.
     */
    public function show(Visit $visit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trip $trip, Visit $visit)
    {
        return view('visits.edit', compact('trip', 'visit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trip $trip, Visit $visit)
    {
        $data = $request->validate([
            'place_name' => 'required|string|max:255',
            'visited_on' => 'nullable|date',
            'country'    => 'required|string',
            'address'    => 'nullable|string',
            'transport'  => 'nullable|string',
            'note'       => 'nullable|string',
        ]);

        $trip->visits()->update($data);
        return redirect()->route('trips.show', ['trip'=>$trip,'tab'=>'visits']);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trip $trip, Visit $visit)
    {
        $visit->delete();
        return redirect()->route('trips.show', ['trip'=>$trip,'tab'=>'visits']);

    }
}
