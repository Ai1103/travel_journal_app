<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">ホテルの編集</h2>
    </x-slot>

    <section class="text-gray-600 body-font">
        <div class="container px-5 py-24 mx-auto">
            <form action="{{ route('stays.update', [$trip, $stay]) }}" method="post">
            @csrf
            @method('PUT')
                <div class="mb-4 mt-3">
                    <label class="block text-sm font-medium">ホテル</label>
                    <input value="{{ old('place_name', $stay->place_name)}}" name="place_name" class="mt-1 w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">アドレス</label>
                    <input value="{{ old('address', $stay->address)}}" name="address" class="mt-1 w-full border rounded px-3 py-2">
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-medium">チェックイン</label>
                    <input value="{{ old('check_in', $stay->check_in?->format('Y-m-d'))}}" type="date" name="check_in" class="mt-1 w-full border rounded px-3 py-2">
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-medium">チェックアウト</label>
                    <input value="{{ old('check_out', $stay->check_out?->format('Y-m-d'))}}" type="date" name="check_out" class="mt-1 w-full border rounded px-3 py-2">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium">金額</label>
                    <input value="{{ old('cost_amount', $stay->cost_amount)}}" type="number" step="1" min="0" name="cost_amount" class="mt-1 block w-full rounded border-gray-300">
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-medium">通貨</label>
                    <select name="cost_currency" id="cost_currency">
                        @foreach ($cost_currencies as $cost_cur )
                            <option value="{{$cost_cur}}" @selected(old('cost_currency', $stay->cost_currency) === $cost_cur)>{{$cost_cur}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium">メモ</label>
                    <textarea name="note" id="note" cols="30" rows="10">{{ old('note', $stay->note)}}</textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('trips.show', ['trip' => $trip, 'tab' => 'stays']) }}" class="px-4 py-2 hover:bg-gray-200 rounded">戻る</a>
                    <button type="submit" class="px-4 py-2 hover:bg-yellow-100 rounded">更新</button>
                </div>


            </form>
        </div>
    </section>


</x-app-layout>
