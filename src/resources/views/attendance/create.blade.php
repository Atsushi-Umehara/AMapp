@extends('layouts.app')

@section('title', '勤怠')

{{-- ✅ このページはフルブリード（白カードを無効化） --}}
@section('containerClass', 'container--full')
@section('cardClass', 'card--none')

@push('styles')
<style>
  .attendance-stage{
    background:#f3f3f5;
    min-height: calc(100vh - 70px);
    display:flex;
    align-items:center;
    justify-content:center;
    padding: 70px 16px;
    box-sizing:border-box;
  }

  .attendance-box{
    width: 100%;
    max-width: 760px;
    text-align:center;
    padding: 40px 16px 56px;
    box-sizing:border-box;
  }

  .status-pill{
    display:inline-block;
    padding: 6px 18px;
    border-radius: 999px;
    background:#d9d9dd;
    color:#666;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 22px;
  }

  .date-text{
    font-size: 28px;
    font-weight: 700;
    margin: 0 0 14px;
    color:#111;
  }

  .time-text{
    font-size: 78px;
    font-weight: 900;
    letter-spacing: 1px;
    margin: 0 0 34px;
    color:#000;
    line-height: 1;
  }

  .actions{
    display:flex;
    justify-content:center;
    gap: 32px;
    flex-wrap: wrap;
    margin-top: 10px;
  }

  .btn-solid{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width: 220px;
    height: 54px;
    padding: 0 28px;
    border: none;
    border-radius: 12px;
    background:#000;
    color:#fff;
    font-size: 16px;
    font-weight: 900;
    cursor:pointer;
  }
  .btn-solid:disabled{
    opacity:.45;
    cursor:not-allowed;
  }

  .btn-outline{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width: 220px;
    height: 54px;
    padding: 0 28px;
    border-radius: 12px;
    background:#fff;
    border: 1px solid #ddd;
    color:#111;
    font-size: 16px;
    font-weight: 900;
    cursor:pointer;
  }
  .btn-outline:disabled{
    opacity:.45;
    cursor:not-allowed;
  }

  .flash-area{
    max-width: 520px;
    margin: 0 auto 14px;
    font-size: 13px;
  }
  .flash-success{ color:#0a7a2f; }
  .flash-info{ color:#0b5aa6; }
  .flash-error{ color:#c00; }

  .thanks{
    margin-top: 26px;
    font-size: 14px;
    font-weight: 700;
    color:#111;
  }
</style>
@endpush

@section('content')
  <div class="attendance-stage">
    <div class="attendance-box">

      {{-- フラッシュ --}}
      <div class="flash-area">
        @if (session('success'))
          <div class="flash-success">{{ session('success') }}</div>
        @endif
        @if (session('info'))
          <div class="flash-info">{{ session('info') }}</div>
        @endif
        @if ($errors->any())
          <div class="flash-error">
            @foreach ($errors->all() as $error)
              <div>{{ $error }}</div>
            @endforeach
          </div>
        @endif
      </div>

      <div class="status-pill">{{ $statusLabel ?? '勤務外' }}</div>

      <p class="date-text" id="js-date">----</p>
      <p class="time-text" id="js-time">--:--</p>

      {{-- ========== 状態ごとのボタン ========== --}}

      {{-- 出勤前：出勤ボタンだけ（黒） --}}
      @if (($state ?? 'before') === 'before')
        <div class="actions">
          <form method="POST" action="{{ route('attendance.clockIn') }}">
            @csrf
            <button class="btn-solid" type="submit">出勤</button>
          </form>
        </div>
      @endif

      {{-- 出勤後：退勤（黒） + 休憩入（白） --}}
      @if (($state ?? '') === 'working')
        <div class="actions">
          <form method="POST" action="{{ route('attendance.clockOut') }}">
            @csrf
            <button class="btn-solid" type="submit">退勤</button>
          </form>

          <form method="POST" action="{{ route('attendance.breakStart') }}">
            @csrf
            <button class="btn-outline" type="submit">休憩入</button>
          </form>
        </div>
      @endif

      {{-- 休憩中：休憩戻（白）だけ --}}
      @if (($state ?? '') === 'break')
        <div class="actions">
          <form method="POST" action="{{ route('attendance.breakEnd') }}">
            @csrf
            <button class="btn-outline" type="submit">休憩戻</button>
          </form>
        </div>
      @endif

      {{-- 退勤後：ボタンなし + お疲れ様でした --}}
      @if (($state ?? '') === 'after')
        <div class="thanks">お疲れ様でした。</div>
      @endif

    </div>
  </div>
@endsection

@push('scripts')
<script>
  function pad2(n){ return String(n).padStart(2,'0'); }
  function formatDateJP(d){
    const y = d.getFullYear();
    const m = d.getMonth() + 1;
    const day = d.getDate();
    const w = ['日','月','火','水','木','金','土'][d.getDay()];
    return `${y}年${m}月${day}日(${w})`;
  }
  function tick(){
    const now = new Date();
    document.getElementById('js-date').textContent = formatDateJP(now);
    document.getElementById('js-time').textContent = `${pad2(now.getHours())}:${pad2(now.getMinutes())}`;
  }
  tick();
  setInterval(tick, 1000);
</script>
@endpush