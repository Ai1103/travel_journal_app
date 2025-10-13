<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;



class TripController extends Controller
{
    public function index()
    {
        $trips = Trip::where('user_id', auth()->id())
        ->latest('started_on')->paginate(6);
        return view('trips.index', [
            'trips' => $trips
        ]);
    }

    public function show(Trip $trip)
    {
        $trip->load('expenses');
        $totalJPY = (float) DB::table('expenses')
            ->where('trip_id', $trip->id)
            ->sum('converted_amount');

        $trip->load([
            'waypoints:id,trip_id,place_name,note,visited_on,lat,lng,address'
        ]);

        $center = ['lat' => 35.681236, 'lng' => 139.767125];

        $points = $trip->waypoints()
            ->whereNotNull('lat')->whereNotNull('lng')
            ->orderBy('visited_on')   
            ->get(['place_name as name', 'note', 'visited_on', 'address', 'lat', 'lng'])
            ->map(function($w){
                return [
                    'name' => $w->name,
                    'note' => $w->note,
                    'date' => optional($w->visited_on)->toDateString(),
                    'address' => $w->address,
                    'lat' => (float)$w->lat,
                    'lng' => (float)$w->lng,
                ];
            });
            return view('trips.show', [
                'trip' => $trip,
                'totalJPY' => $totalJPY,
                'points' => $points,
            ]);
    }

    public function create()
    {
        return view('trips.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'started_on' => 'required|date',
            'ended_on' => 'required|date',
            'cover_image' => 'nullable|file|mimetypes:image/jpeg,image/png,image/webp,image/heic,image/heif|max:12288',
        ]);

        $trip = Trip::create([
            'user_id' => auth()->id(),
            'title' => $data['title'],
            'started_on' => $data['started_on'],
            'ended_on' => $data['ended_on']
        ]);

        if($request->hasFile('cover_image')){
            $path = $request->file('cover_image')->store('trip_covers', 'public');
            $trip->update(['cover_image' => $path]);
        }
        return redirect()->route('trips.index');
    }

    public function edit(Trip $trip)
    {
        return view('trips.edit', compact('trip'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trip $trip)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'started_on' => 'nullable|date',
            'ended_on' => 'nullable|date',
            'cover_image' => 'nullable|file|mimetypes:image/jpeg,image/png,image/webp,image/heic,image/heif|max:12288',
        ]);

        $trip->fill([
            'title'      => $data['title'],
            'started_on' => $data['started_on'],
            'ended_on'   => $data['ended_on'],
        ]);

        if ($request->hasFile('cover_image')) {
            if ($trip->cover_image) {
                Storage::disk('public')->delete($trip->cover_image);
            }
            $trip->cover_image = $request->file('cover_image')->store('trip_covers', 'public');
        }

        $trip->save();

       return redirect()->route('trips.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy (Trip $trip)
    {
        $trip->delete();

        return redirect()->route('trips.index', $trip);
    }

}
