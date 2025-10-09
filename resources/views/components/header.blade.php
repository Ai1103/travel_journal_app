
<nav class="navbar navbar-expand-md navbar-light bg-white border-bottom shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('trips.index') }}">
            <span class="fw-semibold">Travel Journal</span>
        </a>
        <div class="d-flex ms-auto align-items-center">
            <form method="POST" action="{{ route('logout') }}" class="mb-0">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center">
                    ログアウト
                </button>
            </form>
        </div>
    </div>
</nav>
