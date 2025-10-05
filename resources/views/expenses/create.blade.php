<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">費用を追加</h2>
    </x-slot>

    <div class="container max-w-2xl mx-auto py-10 mt-3">
            <form action="{{ route('expenses.store', $trip) }}" method="post">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium">カテゴリー</label>
                    <select name="category" id="category">
                        <option value="食費">食費</option>
                        <option value="交通費">交通費</option>
                        <option value="宿泊費">宿泊費</option>
                        <option value="観光">観光費</option>
                        <option value="その他">その他</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">金額</label>
                    <input type="number" step="0.01" name="amount" class="mt-1 block w-full rounded border-gray-300" required>
                </div>
                <div class="mb-4">
                    <label class="block text-xs font-medium">通貨</label>
                    <select name="currency" id="currency">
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
                    <label class="block text-sm font-medium">為替レート (対JPY)</label>
                    <input type="number" step="0.0001" name="rate" class="w-full border rounded px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">日付</label>
                    <input type="date" name="spent_on" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">メモ</label>
                    <textarea name="note" id="note" cols="100" rows="10" class="mt-1 block w-full rounded border-gray-300"></textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('trips.show', ['trip' => $trip, 'tab' => 'expense']) }}" class="px-4 py-2 bg-gray-200 rounded">戻る</a>
                    <button class="px-4 py-2 bg-indigo-600 rounded">追加</button>
                </div>
            </form>
    </div>
</x-app-layout>

