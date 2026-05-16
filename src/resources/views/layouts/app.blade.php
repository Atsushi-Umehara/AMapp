<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'COACHTECH')</title>

    <style>
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: #2b2b2b;
            color: #111;
        }

        a {
            color: inherit;
        }

        .header {
            background: #000;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-sizing: border-box;
        }

        .brand {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .logo-img {
            height: 34px;
            width: auto;
            display: block;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 18px;
            font-size: 14px;
            color: #fff;
        }

        .header-right a,
        .header-right button {
            color: #fff;
            background: transparent;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            padding: 6px 8px;
        }

        .header-right a:hover,
        .header-right button:hover {
            opacity: .85;
        }

        .container {
            max-width: 900px;
            margin: 48px auto;
            padding: 0 16px;
            box-sizing: border-box;
        }

        .card {
            background: #fff;
            padding: 48px 64px;
            box-sizing: border-box;
        }

        .container--full {
            max-width: none;
            margin: 0;
            padding: 0;
        }

        .card--none {
            background: transparent;
            padding: 0;
        }

        .screen-label {
            margin: 0 0 10px;
            font-size: 12px;
            color: #777;
        }

        .page-title {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 32px;
        }

        .form {
            max-width: 520px;
            margin: 0 auto;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            color: #111;
            font-weight: 600;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            height: 38px;
            padding: 8px 10px;
            border: 1px solid #bfbfbf;
            border-radius: 2px;
            box-sizing: border-box;
            font-size: 14px;
        }

        .btn {
            width: 100%;
            height: 44px;
            border: none;
            background: #000;
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 12px;
        }

        .btn:hover {
            opacity: .92;
        }

        .link {
            text-align: center;
            margin-top: 14px;
            font-size: 13px;
        }

        .link a {
            color: #1f5ed8;
            text-decoration: none;
        }

        .link a:hover {
            text-decoration: underline;
        }

        .errors {
            max-width: 520px;
            margin: 0 auto 16px;
            color: #c00;
            font-size: 13px;
        }

        .errors ul {
            margin: 0;
            padding-left: 18px;
        }

        @media (max-width: 640px) {
            .card {
                padding: 28px 18px;
            }

            .header {
                padding: 0 16px;
            }

            .header-right {
                gap: 10px;
                font-size: 13px;
            }

            .header-right a,
            .header-right button {
                font-size: 13px;
                padding: 6px 6px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

<header class="header">
    <a class="brand" href="{{ url('/') }}">
        <img class="logo-img" src="{{ asset('images/coachtech-logo.png') }}" alt="COACHTECH">
    </a>

    <div class="header-right">

        {{-- 管理者ログイン中 --}}
        @if (auth('admin')->check())
            <a href="{{ route('admin.attendance.list') }}">勤怠一覧</a>
            <a href="{{ route('admin.staff.list') }}">スタッフ一覧</a>
            <a href="{{ route('stamp_correction_request.list') }}">申請一覧</a>

            <form method="POST" action="{{ route('admin.logout') }}" style="display:inline;">
                @csrf
                <button type="submit">ログアウト</button>
            </form>

        {{-- 一般ユーザーログイン中 --}}
        @elseif (auth()->check())
            <a href="{{ route('attendance.create') }}">勤怠</a>
            <a href="{{ route('attendance.list') }}">勤怠一覧</a>
            <a href="{{ route('stamp_correction_request.list') }}">申請</a>

            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit">ログアウト</button>
            </form>
        @endif

    </div>
</header>

<main class="container @yield('containerClass')">
    <div class="card @yield('cardClass')">
        @yield('content')
    </div>
</main>

@stack('scripts')
</body>
</html>