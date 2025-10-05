<?php

namespace App\Http\Controllers;
use App\Models\Trip;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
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
        return view('expenses.create', compact('trip'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Trip $trip)
    {

        $data = $request->validate([
            'category' => 'required|string|max:255',
            'spent_on' => 'nullable|date',
            'amount' => 'required|numeric',
            'currency' => 'required|string|max:3',
            'rate' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'note'  => 'nullable|string|max:255',

        ]);

        $data['converted_amount'] = $data['amount'] * $data['rate'];
        $trip->expenses()->create($data);
       return redirect()->route('trips.show', ['trip' => $trip, 'tab' => 'expenses'])->with('success', '追加しました');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * 編集画面表示
     */
    public function edit(Trip $trip, Expense $expense)
    {
        $categories = ['食費','交通費','宿泊費','観光費','その他'];
        $currencies = ['JPY','USD','EUR','AUD','CAD','KRW','THB','TWD'];
        return view('expenses.edit', compact('trip', 'expense', 'categories', 'currencies'));
    }

    /**
     * 更新処理
     */
    public function update(Request $request, Trip $trip, Expense $expense)
    {
        $data = $request->validate([
            'category' => 'required|string|max:255',
            'spent_on' => 'nullable|date',
            'amount' => 'required|numeric',
            'currency' => 'required|string|max:3',
            'rate' => 'required|numeric',
            'lng' => 'nullable|numeric',
            'note'  => 'nullable|string|max:255',
        ]);

        $data['converted_amount'] = $data['amount'] * $data['rate'];
        $trip->expenses()->update($data);
       return redirect()->route('trips.show', ['trip'=>$trip,'tab'=>'expenses'])->with('status', '更新しました');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy (Trip $trip, Expense $expense)
    {
        $expense->delete();
        return redirect()->route('trips.show', ['trip' => $trip, 'tab' => 'expenses'])->with('success', '費用を削除しました');
    }
}
