@extends('layouts.app')

@section('title', '申請詳細')

@section('containerClass', 'container--full')
@section('cardClass', 'card--none')

@push('styles')
<style>
.detail-stage{
  background:#f3f3f5;
  min-height: calc(100vh - 70px);
  padding:34px 16px 60px;
}

.detail-wrap{
  max-width:720px;
  margin:0 auto;
}

.detail-title{
  display:flex;
  align-items:center;
  gap:10px;
  font-size:18px;
  font-weight:900;
  margin-bottom:16px;
}

.detail-title::before{
  content:"|";
  font-weight:900;
}

.pending-message{
  color:#d00;
  font-size:12px;
  font-weight:700;
  margin-bottom:10px;
}

.detail-card{
  background:#fff;
  border:1px solid #e6e6e6;
  border-radius:6px;
}

.detail-table{
  width:100%;
  border-collapse:collapse;
  font-size:12px;
}

.detail-table th,
.detail-table td{
  padding:14px 18px;
  border-bottom:1px solid #eee;
}

.detail-table th{
  width:150px;
  color:#666;
  font-weight:700;
  text-align:left;
}

.fake-input{
  display:inline-block;
  min-width:80px;
  padding:4px 8px;
  border:1px solid #ddd;
  border-radius:2px;
  background:#fff;
  font-weight:800;
}

.sep{
  margin:0 10px;
}

.links{
  margin-top:16px;
  text-align:center;
}

.links a{
  color:#1f5ed8;
  font-weight:700;
  margin:0 10px;
  text-decoration:none;
}

.links a:hover{
  text-decoration:underline;
}
</style>
@endpush

@section('content')

<div class="detail-stage">
  <div class="detail-wrap">

    <h1 class="detail-title">申請詳細</h1>

    @if($requestData->status === 'pending')
      <div class="pending-message">
        承認待ちのため修正はできません。
      </div>
    @endif

    <div class="detail-card">
      <table class="detail-table">

        <tr>
          <th>名前</th>
          <td>
            <span class="fake-input">{{ $userName }}</span>
          </td>
        </tr>

        <tr>
          <th>日付</th>
          <td>
            <span class="fake-input">{{ $yearText }}</span>
            <span class="fake-input" style="margin-left:10px;">{{ $dateText }}</span>
          </td>
        </tr>

        <tr>
          <th>出勤・退勤</th>
          <td>
            <span class="fake-input">{{ $clockIn }}</span>
            <span class="sep">〜</span>
            <span class="fake-input">{{ $clockOut }}</span>
          </td>
        </tr>

        <tr>
          <th>休憩</th>
          <td>
            <span class="fake-input">{{ $breakStart }}</span>
            <span class="sep">〜</span>
            <span class="fake-input">{{ $breakEnd }}</span>
          </td>
        </tr>

        <tr>
          <th>備考</th>
          <td>
            <span class="fake-input" style="min-width:200px;">
              {{ $requestData->reason }}
            </span>
          </td>
        </tr>

        <tr>
          <th>状態</th>
          <td>
            <span class="fake-input">
              {{ $requestData->status === 'pending' ? '承認待ち' : '承認済み' }}
            </span>
          </td>
        </tr>

      </table>
    </div>

    <div class="links">
      <a href="{{ route('stamp_correction_request.list') }}">申請一覧へ戻る</a>
      <a href="{{ route('attendance.list') }}">勤怠一覧へ戻る</a>
    </div>

  </div>
</div>

@endsection