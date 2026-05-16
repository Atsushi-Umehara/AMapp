@extends('layouts.app')

@section('title', 'ログイン')

@section('content')

    <h1 class="page-title">ログイン</h1>

    {{-- バリデーションエラー表示 --}}
    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="form" method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        {{-- メールアドレス --}}
        <div class="field">
            <label for="email">メールアドレス</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                autofocus
                autocomplete="email"
            >
        </div>

        {{-- パスワード --}}
        <div class="field" style="margin-top:34px;">
            <label for="password">パスワード</label>
            <input
                id="password"
                type="password"
                name="password"
                autocomplete="current-password"
            >
        </div>

        {{-- ログインボタン --}}
        <button type="submit" class="btn">
            ログインする
        </button>

        {{-- 会員登録導線 --}}
        <div class="link">
            <a href="{{ route('register') }}">
                会員登録はこちら
            </a>
        </div>
    </form>

@endsection