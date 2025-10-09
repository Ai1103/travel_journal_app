<x-app-layout>
    <x-slot name="header">
        <div class="sticky top-0 z-30 bg-white border-b shadow-sm">
            <div class="max-w-7xl mx-auto px-5 py-3 flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800">My Trips</h2>
                @if($trips->isNotEmpty())<a href="{{ route('trips.create') }}"
                    class="inline-flex items-center px-4 py-2 rounded-md hover:bg-cyan-200">旅行を追加する</a>
                @endif
            </div>
        </div>
    </x-slot>

    <section class="text-gray-600 body-font">
        <div class="max-w-7xl mx-auto px-5 pt-8 pb-24">
          @if ($trips->isEmpty())
            <div class="text-center rounded-lg p-10">
              <p class="mb-4 text-gray-700">まだ旅行の記録がありません</p>
              <a href="{{ route('trips.create') }}" class="text-gray-600 hover:underline">旅行を作成する</a>
            </div>
          @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach ($trips as $trip)
                    <article class="bg-white rounded-xl shadow overflow-hidden">
                        <img
                            class="w-full h-48 object-cover"
                            src="{{ $trip->cover_image ? Storage::url($trip->cover_image) : 'https://dummyimage.com/720x400' }}"
                            alt="cover">
                        <div class="p-4">
                            <a href="{{ route('trips.show', $trip) }}" class="block rounded hover:bg-gray-50 p-2">
                            <h1 class="font-semibold truncate">{{ $trip->title }}</h1>
                            <p class="text-sm text-gray-500">
                                {{ optional($trip->started_on)->toDateString() }} ~ {{ optional($trip->ended_on)->toDateString() }}
                            </p>
                            </a>
                            <div class="mt-2 flex">
                                <a href="{{ route('trips.edit', $trip)}}" class="px-3 py-1 rounded hover:bg-yellow-100"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('trips.destroy', $trip )}}" class="">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded hover:bg-red-100">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
          @endif
        </div>
    </section>
</x-app-layout>
