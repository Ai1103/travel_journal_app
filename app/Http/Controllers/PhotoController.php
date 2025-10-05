<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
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
        return view('photos.create', compact('trip'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Trip $trip)
    {
        $request->validate([
            'images' => ['required', 'array'],
            'images.*' => ['file', 'mimetypes:image/jpeg,image/png,image/webp,image/heic,image/heif','max:12288'],
        ]);

        foreach ($request->file('images') as $file) {
            $path = $file->store('images', 'public'); // storage/app/public/images/
            $trip->photos()->create(['path' => $path]);
        }
        return redirect()->route('trips.show', ['trip' => $trip, 'tab' => 'photos']);

    }

    /**
     * Display the specified resource.
     */
    public function show(Photo $photo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Photo $photo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Photo $photo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trip $trip, Photo $photo)
    {
        Storage::disk('public')->delete($photo->path);
        $photo->delete();
        return redirect()->route('trips.show', ['trip'=>$trip, 'tab'=>'photos']);
    }
}
