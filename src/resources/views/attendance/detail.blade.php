@extends('layouts.app')

@section('title', '勤怠詳細')

@section('containerClass', 'container--full')
@section('cardClass', 'card--none')

@push('styles')
<style>
.detail-stage{
  background:#f3f3f5;
  min-height: calc(100vh - 70px);
  padding: 34px 16px 60px;
  box-sizing: border-box;
}

.detail-wrap{
  width: 100%;
  max-width: 720px;
  margin: 0 auto;
}

.detail-title{
  display:flex;
  align-items:center;
  gap:10px;
  font-size:18px;
  font-weight:900;
  margin:0 0 14px;
  color:#111;
}

.detail-title::before{
  content:"|";
  font-weight:900;
}

.detail-card{
  background:#fff;
  border:1px solid #e6e6e6;
  border-radius:6px;
  overflow:hidden;
}

.detail-table{
  width:100%;
  border-collapse: collapse;
  font-size:12px;
}

.detail-table th,
.detail-table td{
  padding: 14px 18px;
  border-bottom:1px solid #efefef;
}

.detail-table th{
  width:150px;
  color:#666;
  font-weight:700;
}

.time-input{
  width:76px;
  height:26px;
  border:1px solid #e1e1e1;
  text-align:center;
  font-size:12px;
  font-weight:700;
}

.time-input:disabled,
.reason-textarea:disabled{
  background:#f8f8f8;
  color:#777;
}

.sep{
  margin:0 10px;
}

.reason-textarea{
  width:260px;
  min-height:60px;
  padding:8px;
  border:1px solid #e1e1e1;
}

.error-text{
  color:#d00;
  font-size:12px;
  margin:0 0 8px;
  font-weight:700;
}

.detail-actions{
  display:flex;
  justify-content:flex-end;
  margin-top:14px;
}

.btn-edit{
  width:110px;
  height:34px;
  background:#000;
  color:#fff;
  border:none;
  font-weight:900;
  border-radius:4px;
  cursor:pointer;
}

.links{
  margin-top:10px;
  text-align:center;
}

.links a{
  color:#1f5ed8;
  text-decoration:none;
  font-weight:700;
}
</style>
@endpush

@section('content')

@php
$userName = auth()->user()->name ?? '';
$d = \Carbon\Carbon::parse($attendance->work_date);

$yearText = $d->format('Y').'年';
$mdText = $d->format('n').'月'.$d->format('j').'日';

$in = old('clock_in', $in ?? '');
$out = old('clock_out', $out ?? '');

$breakStart = old('break_start', $breaks[0]['start'] ?? '');
$breakEnd = old('break_end', $breaks[0]['end'] ?? '');

$reason = old('reason', '');
$isPending = $pendingRequest ?? false;
@endphp

<div class="detail-stage">
  <div class="detail-wrap">

    <h1 class="detail-title">勤怠詳細</h1>

    @if($isPending)
      <div class="error-text">承認待ちのため修正はできません。</div>
    @endif

    @error('already')
      <div class="error-text">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('stamp_correction_request.store', ['id' => $attendance->id]) }}">
      @csrf

      <div class="detail-card">
        <table class="detail-table">

          <tr>
            <th>名前</th>
            <td>{{ $userName }}</td>
          </tr>

          <tr>
            <th>日付</th>
            <td>{{ $yearText }} {{ $mdText }}</td>
          </tr>

          <tr>
            <th>出勤・退勤</th>
            <td>
              <input class="time-input" type="time" name="clock_in" value="{{ $in }}" {{ $isPending ? 'disabled' : '' }}>
              <span class="sep">〜</span>
              <input class="time-input" type="time" name="clock_out" value="{{ $out }}" {{ $isPending ? 'disabled' : '' }}>

              @error('clock_in')
                <div class="error-text">{{ $message }}</div>
              @enderror

              @error('clock_out')
                <div class="error-text">{{ $message }}</div>
              @enderror
            </td>
          </tr>

          <tr>
            <th>休憩</th>
            <td>
              <input
                class="time-input"
                type="time"
                name="break_start"
                value="{{ $breakStart }}"
                {{ $isPending ? 'disabled' : '' }}
              >
              <span class="sep">〜</span>
              <input
                class="time-input"
                type="time"
                name="break_end"
                value="{{ $breakEnd }}"
                {{ $isPending ? 'disabled' : '' }}
              >

              @error('break_start')
                <div class="error-text">{{ $message }}</div>
              @enderror

              @error('break_end')
                <div class="error-text">{{ $message }}</div>
              @enderror
            </td>
          </tr>

          @if(isset($breaks) && count($breaks) > 1)
            @foreach($breaks as $index => $break)
              @if($index > 0)
                <tr>
                  <th>休憩{{ $index + 1 }}</th>
                  <td>
                    <input
                      class="time-input"
                      type="time"
                      value="{{ $break['start'] }}"
                      disabled
                    >
                    <span class="sep">〜</span>
                    <input
                      class="time-input"
                      type="time"
                      value="{{ $break['end'] }}"
                      disabled
                    >
                  </td>
                </tr>
              @endif
            @endforeach
          @endif

          <tr>
            <th>備考</th>
            <td>
              <textarea class="reason-textarea" name="reason" {{ $isPending ? 'disabled' : '' }}>{{ $reason }}</textarea>

              @error('reason')
                <div class="error-text">{{ $message }}</div>
              @enderror
            </td>
          </tr>

        </table>
      </div>

      @unless($isPending)
        <div class="detail-actions">
          <button class="btn-edit" type="submit">修正</button>
        </div>
      @endunless

    </form>

    <div class="links">
      <a href="{{ route('attendance.list') }}">勤怠一覧へ戻る</a>
    </div>

  </div>
</div>

@endsection