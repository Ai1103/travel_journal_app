<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">費用の編集</h2>
    </x-slot>

    <div class="container max-w-2xl mx-auto py-10 mt-3">
            <form action="{{ route('expenses.update', [$trip, $expense]) }}" method="post">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium">カテゴリー</label>
                    <select name="category" id="category"  required>
                        @foreach ($categories as $c )
                            <option value="{{ $c }}" @selected(old('category', $expense->category) === $c)>{{ $c }}></option>
                        @endforeach
                        </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">金額</label>
                    <input value="{{ old('amount', $expense->amount)}}" type="number" step="0.01" name="amount" class="mt-1 block w-full rounded border-gray-300" required>
                </div>
                <div class="mb-4">
                    <label class="block text-xs font-medium">通貨</label>
                    <select name="currency" id="currency">
                        @foreach ($currencies as $cur )
                            <option value="{{$cur}}" @selected(old('currency', $expense->currency) === $cur)>{{$cur}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">為替レート (対JPY)</label>
                    <input value="{{old('rate', $expense->rate)}}"  type="number" step="0.0001" name="rate" class="w-full border rounded px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">日付</label>
                    <input value="{{ old('spent_on', $expense->spent_on?->format('Y-m-d')) }}"
                    type="date" name="spent_on" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">メモ</label>
                    <textarea name="note" id="note" cols="100" rows="10"
                        class="mt-1 block w-full rounded border-gray-300">{{ old('note', $expense->note)}}
                    </textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('trips.show', ['trip' => $trip, 'tab' => 'expenses'] )}}" class="px-4 py-2 bg-gray-200 rounded">戻る</a>
                    <button class="px-4 py-2 bg-indigo-600 rounded">更新</button>
                </div>
            </form>
    </div>
</x-app-layout>

