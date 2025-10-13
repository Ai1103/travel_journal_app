<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Travel Journal Guest</title>
  <meta name="robots" content="noindex">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=20251010">
</head>
<body>
  <div class="welcome_img"
       style="background:url('{{ asset('images/IMG_3417.jpeg') }}') center/cover no-repeat; min-height:100vh;">
    <div class="welcome__overlay" aria-hidden="true"></div>

    <div class="welcome__content">
      <div class="container py-5 text-center text-white">
        <h1 class="mb-3 fw-bold">Travel Journal</h1>
        <p class="text-dark mb-1">バックパッカーの旅をする方へ〜</p>
        <p class="text-dark mb-5">旅の足跡を残そう</p>

        <div class="d-flex justify-content-center gap-3 flex-wrap">
            @if (Auth::check())
                <a href="{{ route('trips.index') }}" class="btn btn-primary btn-lg">マイページへ</a>
            @else
                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">新規登録</a>
                <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg">ログイン</a>
                <form action="{{ route('guest.login') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-lg">ゲストで試す</button>
                </form>
            @endif

          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
