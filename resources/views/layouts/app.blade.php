<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cytech EC')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet" integrity>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header class="app-header">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('index') }}"
            class="text-decoration-none text-dark fs-3">
            Cytech EC
        </a>

        <nav class="d-flex align-items-center gap-3">
            <a href="{{ route('index') }}"
                class="text-decoration-none">
                Home
            </a>

            <a href="{{ route('mypage') }}" class="text-decoration-none">
                マイページ
            </a>

            @auth
                <span>
                    ログインユーザー: {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        ログアウト
                    </button>
                </form>
            @endauth
        </nav>
    </div>
</header>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-8">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger validation-error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

    <footer class="app-footer">
        <a href="{{ route('contact.form') }}" class="btn btn-primary app-footer-contact">お問い合わせ</a>

        <div class="d-flex justify-content-center gap-4">
            <a href="{{ route('index') }}" class="text-decoration-none">Home</a>

            <a href="{{ route('mypage') }}" class="text-decoration-none">マイページ</a>
        </div>

        <hr class="app-footer-divider">
        <p class="text-secondary">&copy; 2024 Company, Inc</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>