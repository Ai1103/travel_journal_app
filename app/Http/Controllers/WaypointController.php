<?php

namespace App\Http\Controllers;
use App\Models\Waypoint;
use App\Models\Trip;
use Illuminate\Http\Request;

class WaypointController extends Controller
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
        return view('waypoints.create', compact('trip'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Trip $trip)
    {
        $data = $request->validate([
            'place_name' => 'required|string|max:255',
            'visited_on' => 'nullable|date',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'note'  => 'nullable|string|max:255',
            'address'    => ['nullable','string','max:255'],
            'place_id'   => ['nullable','string','max:255'],
        ]);

        $trip->waypoints()->create($data);

       return redirect()->route('trips.show', ['trip' => $trip, 'tab' => 'waypoints'])->with('success', '追加しました');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trip $trip, Waypoint $waypoint)
    {
        return view('waypoints.edit', compact('trip', 'waypoint'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trip $trip, Waypoint $waypoint)
    {
        $data = $request->validate([
            'place_name' => 'required|string|max:255',
            'visited_on' => 'nullable|date',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'note'  => 'nullable|string|max:255',
        ]);

        $waypoint->update($data);

       return redirect()->route('trips.show', ['trip' => $trip, 'tab' => 'waypoints'])->with('success', '更新しました');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy (Trip $trip, Waypoint $waypoint)
    {
        $waypoint->delete();

        return redirect()->route('trips.show', ['trip' => $trip, 'tab' => 'waypoints']);
    }
}
