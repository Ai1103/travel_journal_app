<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Travel Journal Guest</title>
  <meta name="robots" content="noindex">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5 text-center">
    <h1 class="mb-3">Travel Journal</h1>
    <p class="text-muted mb-5">バックパッカーの旅をする方へ〜</p>
    <p class="text-muted mb-5">旅の足跡を残そう</p>

    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">新規登録</a>
      <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg">ログイン</a>
      <form action="{{ route('guest.login') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary btn-lg">ゲストで試す</button>
      </form>
    </div>
  </div>
</body>
</html>
