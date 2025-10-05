<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">写真を追加</h2>
    </x-slot>

    <section class="text-gray-600 body-font">
        <div class="container px-5 py-24 mx-auto">
            <form action="{{ route('photos.store', $trip) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <input type="file" name="images[]" multiple accept="image/*"
                       class="mt-1 block w-full rounded border-gray-300">
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('trips.show', ['trip' => $trip, 'tab' => 'photos']) }}" class="px-4 py-2 bg-gray-200 rounded">戻る</a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 rounded">アップロード</button>
            </div>
            </form>
        </div>
    </section>
</x-app-layout>
