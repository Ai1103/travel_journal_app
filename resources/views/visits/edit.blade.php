<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">観光地の編集</h2>
    </x-slot>

    <section class="text-gray-600 body-font">
        <div class="container px-5 py-24 mx-auto">
            <form action="{{ route('visits.update', [$trip, $visit]) }}" method="post">
            @csrf
            @method('PUT')
                <div class="mb-4 mt-3">
                    <label class="block text-sm font-medium">場所名</label>
                    <input value="{{ old('place_name', $visit->place_name) }}" name="place_name" class="mt-1 w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">日付</label>
                    <input value="{{ old('visited_on', $visit->visited_on?->format('Y-m-d')) }}" type="date" name="visited_on" class="mt-1 w-full border rounded px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">国名</label>
                    <input value="{{ old('country', $visit->country) }}" name="country" class="mt-1 w-full border rounded px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">アドレス</label>
                    <input value="{{ old('address', $visit->address) }}" name="address" class="mt-1 w-full border rounded px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">移動方法</label>
                    <input value="{{ old('transport', $visit->transport) }}" name="transport" class="mt-1 w-full border rounded px-3 py-2">
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-medium">メモ</label>
                    <textarea name="note" id="note" cols="30" rows="10">{{ old('note', $visit->note) }}</textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('trips.show', ['trip' => $trip, 'tab' => 'visits']) }}" class="px-4 py-2 hover:bg-gray-200 rounded">戻る</a>
                    <button type="submit" class="px-4 py-2 hover:bg-yellow-100 rounded">更新</button>
                </div>


            </form>
        </div>
    </section>
</x-app-layout>
