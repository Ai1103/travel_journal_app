<x-app-layout>
    <section class="text-gray-600 body-font">
        <div class="container px-5 py-8 mx-auto">
            <form action="{{ route('waypoints.store', $trip ) }}" method="post">
            @csrf
                <div class="mb-4 mt-3">
                    <label class="block text-sm font-medium">Place</label>
                    <input id="place_name" name="place_name" type="text" class="mt-1 w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">Date</label>
                    <input type="date" name="visited_on" class="mt-1 w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-medium">Note</label>
                    <input name="note" class="mt-1 w-full border rounded px-3 py-2">
                </div>

              
                <input type="hidden" name="lat" id="lat">
                <input type="hidden" name="lng" id="lng">
                <input type="hidden" name="address" id="address">
                <input type="hidden" name="place_id" id="place_id">

                <div class="flex justify-end gap-2">
                    <a href="{{ route('trips.show', ['trip' => $trip, 'tab' => 'waypoints']) }}" class="px-4 py-2 hover:bg-gray-200 rounded">戻る</a>
                    <button type="submit" class="px-4 py-2 hover:bg-cyan-200 rounded">追加</button>
                </div>
            </form>

            <div id="map" class="rounded border" style="height: 420px;"></div>

            @vite(['resources/css/trips.css','resources/js/waypoints.js'])
            <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_js_key') }}&libraries=places&callback=initTripMap" async defer></script>

        </div>
    </section>
</x-app-layout>
