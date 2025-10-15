<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Stay;
use Illuminate\Http\Request;

class StayController extends Controller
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
        return view('stays.create', compact('trip'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Trip $trip)
    {
        $data = $request->validate([
            'place_name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'check_in' => 'nullable|date',
            'check_out' => 'nullable|date',
            'cost_amount'  => 'nullable|integer|min:0',
            'cost_currency'  => 'nullable|string|max:3',
            'note' => 'nullable|string',
        ]);

        $data['note']     = $data['note'] ?? '';
        $data['address']  = $data['address'] ?? '';

        $trip->stays()->create($data);
       return redirect()->route('trips.show', ['trip' => $trip, 'tab' => 'stays'])->with('success', '追加しました');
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
    public function edit(Trip $trip, Stay $stay)
    {
        $cost_currencies = ['JPY','USD','EUR','AUD','CAD','KRW','THB','TWD'];
        return view('stays.edit', compact('trip', 'stay', 'cost_currencies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trip $trip, Stay $stay)
    {
        $data = $request->validate([
            'place_name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'check_in' => 'nullable|date',
            'check_out' => 'nullable|date',
            'cost_amount'  => 'nullable|integer|min:0',
            'cost_currency'  => 'nullable|string|max:3',
            'note' => 'nullable|string',
        ]);

        $stay->update($data);

       return redirect()->route('trips.show', ['trip'=>$trip,'tab'=>'stays'])->with('success', '更新しました');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy (Trip $trip, Stay $stay)
    {
        $stay->delete();

        return redirect()->route('trips.show', ['trip' => $trip, 'tab' => 'stays']);
    }
}
