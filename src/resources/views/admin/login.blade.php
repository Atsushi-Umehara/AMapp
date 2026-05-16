@extends('layouts.app')

@section('title', '管理者ログイン')

@section('containerClass', 'container--full')
@section('cardClass', 'card--none')

@push('styles')
<style>
  .admin-login-stage{
    background:#f3f3f5;
    min-height: calc(100vh - 70px);
    padding: 60px 16px;
    box-sizing:border-box;
  }

  .admin-login-wrap{
    width:100%;
    max-width:480px;
    margin:0 auto;
    text-align:center;
  }

  .admin-login-title{
    font-size:26px;
    font-weight:900;
    margin-bottom:40px;
    color:#111;
  }

  .admin-form{
    text-align:left;
  }

  .form-group{
    margin-bottom:22px;
  }

  .form-group label{
    display:block;
    font-size:14px;
    font-weight:700;
    margin-bottom:6px;
    color:#111;
  }

  .form-group input{
    width:100%;
    height:40px;
    padding:8px 10px;
    border:1px solid #ccc;
    border-radius:4px;
    font-size:14px;
    box-sizing:border-box;
  }

  .login-btn{
    width:100%;
    height:44px;
    background:#000;
    color:#fff;
    border:none;
    font-size:15px;
    font-weight:800;
    margin-top:10px;
    cursor:pointer;
  }

  .login-btn:hover{
    opacity:.9;
  }

  .error{
    color:#d00;
    font-size:13px;
    margin-bottom:12px;
    text-align:left;
  }

  .error ul{
    margin:0;
    padding-left:18px;
  }

  .error li{
    margin-bottom:4px;
  }

  @media (max-width:640px){
    .admin-login-wrap{
      max-width:92vw;
    }
  }
</style>
@endpush

@section('content')

<div class="admin-login-stage">
  <div class="admin-login-wrap">

    <h1 class="admin-login-title">管理者ログイン</h1>

    @if ($errors->any())
      <div class="error">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form class="admin-form" method="POST" action="{{ route('admin.login.submit') }}" novalidate>
      @csrf

      <div class="form-group">
        <label for="email">メールアドレス</label>
        <input
          id="email"
          type="email"
          name="email"
          value="{{ old('email') }}"
        >
      </div>

      <div class="form-group">
        <label for="password">パスワード</label>
        <input
          id="password"
          type="password"
          name="password"
        >
      </div>

      <button class="login-btn" type="submit">
        管理者ログインする
      </button>

    </form>

  </div>
</div>

@endsection