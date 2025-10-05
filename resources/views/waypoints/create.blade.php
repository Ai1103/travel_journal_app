<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">ピンを追加</h2>
    </x-slot>

    <section class="text-gray-600 body-font">
        <div class="container px-5 py-24 mx-auto">
            <form action="{{ route('waypoints.store', $trip ) }}" method="post">
            @csrf
                <div class="mb-4 mt-3">
                    <label class="block text-sm font-medium">Place</label>
                    <input name="place_name" class="mt-1 w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">Date</label>
                    <input type="date" name="visited_on" class="mt-1 w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-medium">Note</label>
                    <input name="note" class="mt-1 w-full border rounded px-3 py-2">
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('trips.show', ['trip' => $trip, 'tab' => 'waypoints']) }}" class="px-4 py-2 bg-gray-200 rounded">戻る</a>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 rounded">追加</button>
                </div>


            </form>
        </div>
    </section>
</x-app-layout>
