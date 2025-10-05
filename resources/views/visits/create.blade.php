<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">観光地を追加</h2>
    </x-slot>

    <section class="text-gray-600 body-font">
        <div class="container px-5 py-24 mx-auto">
            <form action="{{ route('visits.store', $trip) }}" method="post">
            @csrf
                <div class="mb-4 mt-3">
                    <label class="block text-sm font-medium">場所名</label>
                    <input name="place_name" class="mt-1 w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">日付</label>
                    <input type="date" name="visited_on" class="mt-1 w-full border rounded px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">国名</label>
                    <input name="country" class="mt-1 w-full border rounded px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">アドレス</label>
                    <input name="address" class="mt-1 w-full border rounded px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">移動方法</label>
                    <input name="transport" class="mt-1 w-full border rounded px-3 py-2">
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-medium">メモ</label>
                    <textarea name="note" id="note" cols="30" rows="10"></textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('trips.show', ['trip' => $trip, 'tab' => 'visits']) }}" class="px-4 py-2 bg-gray-200 rounded">戻る</a>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 rounded">追加</button>
                </div>


            </form>
        </div>
    </section>
</x-app-layout>
