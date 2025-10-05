<x-app-layout>
    <section class="text-gray-600 body-font">
        <div class="container px-5 py-24 mx-auto">
            <form action="{{ route('trips.update', $trip)}}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <h2 class="text-gray-900 text-lg mt-4 mb-3 font-medium title-font">旅行を記録</h2>
                <div class="relative mb-3">
                    <label for="title" class="leading-7 text-sm text-gray-600">Title</label>
                    <input value="{{ old('title', $trip->title) }}" type="text" id="title" name="title" class="mt-1 w-full border rounded px-3 py-2" required>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="started_on" class="block text-sm font-medium text-gray-700">Start date</label>
                        <input id="started_on" name="started_on" type="date"
                            class="mt-1 block w-full border-gray-300 rounded-md focus:border-indigo-500 focus:ring-indigo-500"
                            value="{{ old('started_on', optional($trip->started_on)->format('Y-m-d')) }}">
                    </div>
                    <div>
                        <label for="ended_on" class="block text-sm font-medium text-gray-700">End date</label>
                        <input id="ended_on" name="ended_on" type="date"
                            class="mt-1 block w-full border-gray-300 rounded-md focus:border-indigo-500 focus:ring-indigo-500"
                            value="{{ old('ended_on',optional($trip->ended_on)->format('Y-m-d')) }}">
                    </div>
                </div>
                <div>
                    <input type="file" name="cover_image" class="block w-full rounded border-gray-300" accept="image/*,.heic,.heif">
                    @error('cover_image')<p class="text-sm text-red-600">{{$message}}</p>@enderror
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ url()->previous() }}" class="px-4 py-2 rounded bg-gray-200 text-gray-700">戻る</a>
                    <button class="px-4 py-2 rounded bg-indigo-600 hover:bg-indigo-700">更新</button>
                </div>
            </form>
        </div>
    </section>

</x-app-layout>
