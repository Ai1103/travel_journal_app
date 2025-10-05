<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;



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
        return view('trips.show', compact('trip'));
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
