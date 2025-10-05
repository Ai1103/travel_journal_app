<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">ホテルを追加</h2>
    </x-slot>

    <section class="text-gray-600 body-font">
        <div class="container px-5 py-24 mx-auto">
            <form action="{{ route('stays.store', $trip) }}" method="post">
            @csrf
                <div class="mb-4 mt-3">
                    <label class="block text-sm font-medium">ホテル</label>
                    <input name="place_name" class="mt-1 w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">アドレス</label>
                    <input name="address" class="mt-1 w-full border rounded px-3 py-2">
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-medium">チェックイン</label>
                    <input type="date" name="check_in" class="mt-1 w-full border rounded px-3 py-2">
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-medium">チェックアウト</label>
                    <input type="date" name="check_out" class="mt-1 w-full border rounded px-3 py-2">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium">金額</label>
                    <input type="number" step="1" min="0" name="cost_amount" class="mt-1 block w-full rounded border-gray-300">
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-medium">通貨</label>
                    <select name="cost_currency" id="cost_currency">
                        <option value="JPY">JPY</option>
                        <option value="USD">USD</option>
                        <option value="EUR">EUR</option>
                        <option value="AUD">AUD</option>
                        <option value="CAD">CAD</option>
                        <option value="KRW">KRW</option>
                        <option value="THB">THB</option>
                        <option value="TWD">TWD</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium">メモ</label>
                    <textarea name="note" id="note" cols="30" rows="10"></textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('trips.show', ['trip' => $trip, 'tab' => 'stays']) }}" class="px-4 py-2 bg-gray-200 rounded">戻る</a>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 rounded">追加</button>
                </div>


            </form>
        </div>
    </section>


</x-app-layout>
