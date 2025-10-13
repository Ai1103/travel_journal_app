<nav class="navbar navbar-expand-md navbar-dark border-bottom shadow-sm position-relative"
     style="background: url('{{ asset('images/IMG_3417.jpeg') }}') center/cover no-repeat;">
  <div class="position-absolute top-0 start-0 w-100 h-100"
       style="background: rgba(0,0,0,0.15); pointer-events: none;"></div>

  <div class="container position-relative">
    <a class="navbar-brand d-flex align-items-center text-white" href="{{ route('trips.index') }}">
      <span class="fw-semibold">Travel Journal</span>
    </a>
    <div class="d-flex ms-auto align-items-center">
      <form method="POST" action="{{ route('logout') }}" class="mb-0">
        @csrf
        <button type="submit" class="btn btn-outline-light btn-sm d-inline-flex align-items-center">
          ログアウト
        </button>
      </form>
    </div>
  </div>
</nav>
