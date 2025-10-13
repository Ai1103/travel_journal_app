<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl">{{ $trip->title }}</h2>
</x-slot>

@php $activeTab = request('tab', 'waypoints'); @endphp

<div class="p-6 space-y-2">
      <div class="text-sm text-gray-600">
        {{ optional($trip->started_on)->toDateString() }} ~ {{ optional($trip->ended_on)->toDateString() ?? optional($trip->started_on)->toDateString }}
      </div>
      <div class="container my-4">
            <ul class="nav nav-tabs" id="tripTabs" role="tablist">
                <li class="nav-item">
                    <button class= "nav-link {{ $activeTab==='waypoints' ? 'active' : '' }}"
                            id="tab-waypoints-tab" data-bs-toggle="tab" data-bs-target="#tab-waypoints"
                            type="button" role="tab" aria-controls="tab-waypoints"
                            aria-selected="{{ $activeTab ==='waypoints' ? 'true' : 'false' }}">経由地
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link {{ $activeTab==='expenses' ? 'active' : '' }}"
                            id="tab-expenses-tab" data-bs-toggle="tab" data-bs-target="#tab-expenses"
                            type="button" role="tab" aria-controls="tab-expenses"
                            aria-selected="{{ $activeTab==='expenses' ? 'true' : 'false' }}">費用
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link {{ $activeTab === 'stays' ? 'active' : '' }}" id="tab-stays-tab" data-bs-toggle="tab" data-bs-target="#tab-stays"
                            type="button" role="tab" aria-controls="tab-stays" aria-selected="{{ $activeTab === 'stays' ? 'true' : 'false' }}">宿泊場所
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link {{ $activeTab ==='visits' ? 'active' : '' }}"
                            id="tab-visits-tab" data-bs-toggle="tab" data-bs-target="#tab-visits"
                            type="button" role="tab" aria-controls="tab-visits"
                            aria-selected="{{ $activeTab==='visits' ? 'true' : 'false' }}">観光・レストランなど
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link {{ $activeTab==='photos' ? 'active' : '' }}"
                            id="tab-photos-tab" data-bs-toggle="tab" data-bs-target="#tab-photos"
                            type="button" role="tab" aria-controls="tab-photos"
                            aria-selected="{{ $activeTab==='photos' ? 'true' : 'false' }}">写真
                    </button>
                </li>
            </ul>
            <div class="tab-content mt-4" id="tripTabsContent">
                <div class="tab-pane fade {{ $activeTab==='waypoints' ? 'show active' : '' }}" id="tab-waypoints" role="tabpanel" aria-labelledby="tab-waypoints-tab" tabindex="0">
                    <div class="bg-white rounded shadow p-4 mb-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-semibold">経由地</h3>
                            <a href="{{ route('waypoints.create', $trip) }}"
                                class="px-3 py-1.5 rounded hover:bg-cyan-200">
                                + 追加
                            </a>
                        </div>
                        <div id="trip-map" class="rounded border" style="height: 420px;"></div>
                        @push('page-scripts')
                            @vite('resources/js/trip_map.js')
                            <script>
                                const center = @json($center ?? ['lat' => 35.681236, 'lng' => 139.767125]);
                                window.TRIP_POINTS     = @json($points);
                            </script>
                            <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_js_key') }}&callback=initTripMap" async defer></script>
                        @endpush
                        @forelse ($trip->waypoints as $wp)
                        <div class="flex items-center justify-between py-2 border-b">
                            <div>
                                <div class="font-medium">{{ $wp->place_name }}</div>
                                <div class="text-sm text-gray-500">{{ $wp->note }}</div>
                                <div class="text-sm text-gray-500">{{ optional($wp->visited_on)->toDateString() }}</div>
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('waypoints.edit', [$trip, $wp])}}" class="ml-auto hover:bg-yellow-100 px-4 py-2 rounded"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('waypoints.destroy', [$trip, $wp] )}}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="flex ml-auto border-0 py-2 px-6 focus:outline-none hover:bg-red-100 rounded">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">まだ登録がありません</p>
                    @endforelse

                    </div>
                </div>
                <div class="tab-pane fade {{ $activeTab === 'expenses' ? 'show active' : '' }}" id="tab-expenses" role="tabpanel" aria-labelledby="tab-expenses-tab" tabindex="0">
                    <div class="bg-white rounded shadow p-4 mb-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-semibold">費用</h3>
                            <div>
                                合計金額：
                                {{ number_format($totalJPY) }}円
                              </div>
                            <a href="{{ route('expenses.create', $trip) }}"
                                class="px-3 py-1.5 rounded hover:bg-cyan-200">
                                + 追加
                            </a>
                        </div>
                        @forelse ($trip->expenses as $expense)
                            <div class="flex items-center justify-between py-2 border-b">
                                <div>
                                    <div class="font-medium">金額: {{$expense->amount}}{{ $expense->currency }}</div>
                                    <div class="font-medium text-sm">換算金額: {{ $expense->converted_amount }}円</div>
                                    <div class="text-sm text-gray-500">カテゴリー: {{ $expense->category }}</div>
                                    <div class="text-sm text-gray-500">メモ: {{ $expense->note }}</div>
                                    <div class="text-sm text-gray-500">日付: {{ optional($expense->spent_on)->toDateString() }}</div>

                                </div>
                                <div class="flex space-x-2">
                                    <a href="{{ route('expenses.edit', [$trip, $expense])}}" class="ml-auto hover:bg-yellow-100 px-4 py-2 rounded"><i class="bi bi-pencil"></i></a>
                                    <form method="POST" action="{{ route('expenses.destroy', [$trip, $expense] )}}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex ml-auto border-0 py-2 px-6 focus:outline-none hover:bg-red-100 rounded">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                        <p class="text-gray-500">まだ登録がありません</p>
                        @endforelse
                    </div>
                </div>
                <div class="tab-pane fade {{ $activeTab === 'stays' ? 'show active' : '' }} " id="tab-stays" role="tabpanel" aria-labelledby="tab-stays-tab" tabindex="0">
                    <div class="bg-white rounded shadow p-4 mb-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-semibold">宿泊場所</h3>
                            <a href="{{ route('stays.create', $trip) }}"
                                class="px-3 py-1.5 rounded hover:bg-cyan-200">
                                + 追加
                            </a>
                        </div>

                        @forelse ($trip->stays as $stay)
                            <div class="flex items-center justify-between py-2 border-b">
                                <div>
                                    <div class="font-medium">ホテル: {{ $stay->place_name }}</div>
                                    <div class="font-medium text-sm">住所: {{ $stay->address }}</div>
                                    <div class="font-medium text-sm">チェックイン: {{ optional($stay->check_in)->toDateString() }}</div>
                                    <div class="font-medium text-sm">チェックアウト: {{ optional($stay->check_out)->toDateString() }}</div>
                                    <div class="font-medium text-sm">金額: {{ $stay->cost_amount }}{{ $stay->cost_currency }}</div>
                                    <div class="text-sm text-gray-500">メモ: {{ $stay->note }}</div>
                                </div>
                                <div class="flex space-x-2">
                                    <a href="{{ route('stays.edit', [$trip, $stay])}}" class="ml-auto hover:bg-yellow-100 px-4 py-2 rounded"><i class="bi bi-pencil"></i></a>
                                    <form method="POST" action="{{ route('stays.destroy', [$trip, $stay] )}}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex ml-auto border-0 py-2 px-6 focus:outline-none hover:bg-red-100 rounded">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                        <p class="text-gray-500">まだ登録がありません</p>
                        @endforelse
                    </div>
                </div>
                <div class="tab-pane fade {{ $activeTab === 'visits' ? 'show active' : '' }}" id="tab-visits" role="tabpanel" aria-labelledby="tab-visits-tab" tabindex="0">
                    <div class="bg-white rounded shadow p-4 mb-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-semibold">観光・レストランなど</h3>
                            <a href="{{ route('visits.create', $trip) }}"
                                class="px-3 py-1.5 rounded hover:bg-cyan-200">
                                + 追加
                            </a>
                        </div>

                        @forelse ($trip->visits as $visit)
                            <div class="flex items-center justify-between py-2 border-b">
                                <div>
                                    <div class="font-medium">場所名: {{$visit->place_name}}</div>
                                    <div class="font-medium text-sm">日付: {{ optional($visit->visited_on)->toDateString() }}</div>
                                    <div class="font-medium text-sm">国名: {{ $visit->country }}</div>
                                    <div class="font-medium text-sm">アドレス: {{ $visit->address }}</div>
                                    <div class="font-medium text-sm">移動方法: {{ $visit->transport }}</div>
                                    <div class="text-sm text-gray-500">メモ: {{ $visit->note }}</div>

                                </div>
                                <div class="flex space-x-2">
                                    <a href="{{ route('visits.edit', [$trip, $visit])}}" class="ml-auto hover:bg-yellow-100 px-4 py-2 rounded"><i class="bi bi-pencil"></i></a>
                                    <form method="POST" action="{{ route('visits.destroy', [$trip, $visit] )}}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex ml-auto  border-0 py-2 px-6 focus:outline-none hover:bg-red-100 rounded">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                        <p class="text-gray-500">まだ登録がありません</p>
                        @endforelse
                    </div>
                </div>
                <div class="tab-pane fade {{ $activeTab === 'photos' ? 'show active' : '' }}" id="tab-photos" role="tabpanel" aria-labelledby="tab-photos-tab" tabindex="0">
                    <div class="bg-white rounded shadow p-4 mb-6">
                        <h3 class="font-semibold mb-3">写真</h3>
                        <a href="{{ route('photos.create', $trip) }}"
                                class="px-3 py-1.5 rounded hover:bg-cyan-200">
                                + 追加
                        </a>
                        <div class="flex flex-wrap -m-4">
                            <div class="lg:w-1/3 sm:w-1/2 p-4">
                              <div class="flex relative">
                                <img alt="gallery" class="absolute inset-0 w-full h-full object-cover object-center" src="https://dummyimage.com/600x360">
                              </div>
                            </div>
                        </div>
                        @php $photos = $trip->photos()->latest()->get(); @endphp
                        @if($photos->isEmpty())
                        <p class="text-gray-500">まだ登録がありません</p>
                        @else
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                            @foreach($photos as $photo)
                            <div>
                                <img src="{{ asset('storage/'.$photo->path) }}" class="block w-full h-40 object-cover rounded ">
                                <div class="mt-2 text-right">
                                    <form method="POST" action="{{ route('photos.destroy', [$trip,$photo]) }}" class="inline-block hover:bg-red-100 rounded">
                                    @csrf @method('DELETE')
                                    <button class="btn"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
    </div>
      <a href="{{ route('trips.index') }}" class="text-gray-600 mt-6 inline-block">← Back to Trips</a>
</div>
</x-app-layout>
