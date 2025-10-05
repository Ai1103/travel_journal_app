<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between"> {{-- ← items-center に修正 --}}
            <h2 class="font-semibold text-xl text-gray-800">My Trips</h2>
            <a href="{{ route('trips.create') }}"
               class="inline-flex items-center px-4 py-2 rounded-md bg-indigo-600 hover:bg-indigo-700">
               旅を追加する
            </a>
        </div>
    </x-slot>

    <section class="text-gray-600 body-font">
        <div class="container px-5 py-24 mx-auto">
                <div class="p-4 md:w-1/3">
                    @if ($trips->isEmpty())
                        <div class="text-center bg-white rounded-lg p-10">
                            <p class="mb-4 text-gray-700">まだ旅行の記録がありません</p>
                            <a href="{{ route('trips.create') }}" class="text-indigo-600 hover:underline">旅行を作成する</a>
                        </div>
                    @else
                    <div class="row">
                        @foreach ($trips as $trip )
                            <div class="col-md-4 mb-3">
                                <div class="card mb-3" >
                                    <div class="rounded-top overflow-hidden" style="">
                                        <img class="card-img-top object-fit-cover" src="{{$trip->cover_image ? Storage::url($trip->cover_image) : 'https://dummyimage.com/720x400'}}"
                                        alt="cover">
                                    </div>
                                    <div class="card-body">
                                        <a href="{{route('trips.show', $trip)}}" class="block hover:bg-gray-50 rounded-lg p-2">
                                            <h1 class="card-title">
                                                {{$trip->title}}
                                            </h1>
                                            <h2 class="card-text text-muted">
                                                {{ optional($trip->started_on)->toDateString()}} ~ {{ optional($trip->ended_on)->toDateString()}}
                                            </h2>
                                        </a>
                                        <div class="d-flex gap-2" >
                                            <a href="{{ route('trips.edit', $trip)}}" class="btn"><i class="bi bi-pencil"></i></a>
                                            <form method="POST" action="{{ route('trips.destroy', $trip )}}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn flex ml-auto ">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @endif
                 </div>
        </div>
  </section>

</x-app-layout>
