@extends('layouts.app')

@section('title', '会員登録')

@section('content')

    <h1 class="page-title">会員登録</h1>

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
    
    <form class="form" method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        {{-- 名前 --}}
        <div class="field">
            <label for="name">名前</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                autocomplete="name"
            >
        </div>

        {{-- メールアドレス --}}
        <div class="field">
            <label for="email">メールアドレス</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="email"
            >
        </div>

        {{-- パスワード --}}
        <div class="field">
            <label for="password">パスワード</label>
            <input
                id="password"
                type="password"
                name="password"
                autocomplete="new-password"
            >
        </div>

        {{-- パスワード確認 --}}
        <div class="field">
            <label for="password_confirmation">パスワード（確認）</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                autocomplete="new-password"
            >
        </div>

        <button type="submit" class="btn">
            登録する
        </button>

        <div class="link">
            <a href="{{ route('login') }}">
                ログインはこちら
            </a>
        </div>
    </form>

@endsection