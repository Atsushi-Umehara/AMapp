@extends('layouts.app')

@section('title','勤怠詳細')

@section('containerClass','container--full')
@section('cardClass','card--none')

@push('styles')
<style>
.admin-detail-stage{
  background:#f3f3f5;
  min-height:calc(100vh - 70px);
  padding:34px 16px 60px;
  box-sizing:border-box;
}

.admin-detail-wrap{
  width:100%;
  max-width:720px;
  margin:0 auto;
}

.admin-detail-title{
  font-size:18px;
  font-weight:900;
  margin-bottom:18px;
  color:#111;
}

.admin-detail-title::before{
  content:"| ";
  font-weight:900;
}

.success-message{
  color:green;
  font-size:12px;
  font-weight:700;
  margin-bottom:10px;
}

.pending-message,
.error-text{
  color:#d00;
  font-size:12px;
  font-weight:700;
  margin-top:6px;
  margin-bottom:10px;
}

.detail-card{
  background:#fff;
  border:1px solid #e6e6e6;
  border-radius:6px;
  overflow:hidden;
}

.detail-table{
  width:100%;
  border-collapse:collapse;
  font-size:13px;
}

.detail-table th,
.detail-table td{
  border-bottom:1px solid #eee;
  padding:18px 14px;
  vertical-align:middle;
}

.detail-table th{
  width:140px;
  background:#fafafa;
  text-align:left;
  font-weight:700;
  color:#555;
}

.inline-fields{
  display:flex;
  align-items:center;
  gap:14px;
  flex-wrap:wrap;
}

.inline-box,
.time-input{
  min-width:70px;
  height:30px;
  border:1px solid #ddd;
  background:#fff;
  border-radius:4px;
  font-weight:700;
  color:#111;
  text-align:center;
  box-sizing:border-box;
}

.inline-box{
  display:flex;
  align-items:center;
  justify-content:center;
}

.time-input{
  width:80px;
}

.memo-input{
  width:100%;
  max-width:420px;
  min-height:54px;
  border:1px solid #ddd;
  border-radius:4px;
  padding:10px 12px;
  box-sizing:border-box;
  font-size:13px;
}

.detail-actions{
  display:flex;
  justify-content:flex-end;
  margin-top:28px;
}

.edit-btn{
  min-width:84px;
  height:38px;
  border:none;
  background:#000;
  color:#fff;
  font-size:14px;
  font-weight:800;
  border-radius:4px;
  cursor:pointer;
}

.edit-btn:hover{
  opacity:.92;
}
</style>
@endpush

@section('content')

@php
  $oldClockIn = old('clock_in', $clockIn ?? '');
  $oldClockOut = old('clock_out', $clockOut ?? '');
  $oldBreakStart = old('break_start', $breakStart ?? '');
  $oldBreakEnd = old('break_end', $breakEnd ?? '');
  $oldReason = old('reason', $note ?? $attendance->note ?? '');
@endphp

<div class="admin-detail-stage">
  <div class="admin-detail-wrap">

    <h1 class="admin-detail-title">勤怠詳細</h1>

    @if(session('success'))
      <div class="success-message">
        {{ session('success') }}
      </div>
    @endif

    @if(!empty($hasPendingRequest))
      <div class="pending-message">
        承認待ちのため修正はできません。
      </div>
    @endif

    @if($errors->has('pending'))
      <div class="error-text">
        {{ $errors->first('pending') }}
      </div>
    @endif

    <form method="POST" action="{{ route('admin.attendance.update', ['id' => $attendance->id]) }}">
      @csrf
      @method('PATCH')

      <div class="detail-card">
        <table class="detail-table">

          <tr>
            <th>名前</th>
            <td>{{ $userName }}</td>
          </tr>

          <tr>
            <th>日付</th>
            <td>
              <div class="inline-fields">
                <div class="inline-box">{{ $yearText }}</div>
                <div class="inline-box">{{ $dateText }}</div>
              </div>
            </td>
          </tr>

          <tr>
            <th>出勤・退勤</th>
            <td>
              <div class="inline-fields">
                <input class="time-input" type="time" name="clock_in" value="{{ $oldClockIn }}">
                <span>〜</span>
                <input class="time-input" type="time" name="clock_out" value="{{ $oldClockOut }}">
              </div>

              @error('clock_in')
                <div class="error-text">{{ $message }}</div>
              @enderror

              @if(!$errors->has('clock_in'))
                @error('clock_out')
                  <div class="error-text">{{ $message }}</div>
                @enderror
              @endif
            </td>
          </tr>

          <tr>
            <th>休憩</th>
            <td>
              <div class="inline-fields">
                <input class="time-input" type="time" name="break_start" value="{{ $oldBreakStart }}">
                <span>〜</span>
                <input class="time-input" type="time" name="break_end" value="{{ $oldBreakEnd }}">
              </div>

              @if($errors->has('break_start'))
                <div class="error-text">{{ $errors->first('break_start') }}</div>
              @elseif($errors->has('break_end'))
                <div class="error-text">{{ $errors->first('break_end') }}</div>
              @endif
            </td>
          </tr>

          <tr>
            <th>備考</th>
            <td>
              <textarea class="memo-input" name="reason">{{ $oldReason }}</textarea>

              @error('reason')
                <div class="error-text">{{ $message }}</div>
              @enderror
            </td>
          </tr>

        </table>
      </div>

      @if(empty($hasPendingRequest))
        <div class="detail-actions">
          <button class="edit-btn" type="submit">修正</button>
        </div>
      @endif

    </form>

  </div>
</div>

@endsection