@extends('layouts.app')

@section('title', '勤怠一覧')

@section('containerClass', 'container--full')
@section('cardClass', 'card--none')

@push('styles')
<style>
  .list-stage{
    background:#f3f3f5;
    min-height: calc(100vh - 70px);
    padding: 34px 16px 60px;
    box-sizing: border-box;
  }

  .list-wrap{
    width: 100%;
    max-width: 720px;
    margin: 0 auto;
  }

  .list-title{
    display:flex;
    align-items:center;
    gap: 10px;
    font-size: 18px;
    font-weight: 900;
    margin: 0 0 14px;
    color:#111;
  }
  .list-title::before{
    content:"|";
    display:inline-block;
    font-weight: 900;
    color:#111;
  }

  .month-bar{
    background:#fff;
    border: 1px solid #e6e6e6;
    border-radius: 6px;
    padding: 10px 12px;
    display:flex;
    align-items:center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 14px;
  }
  .month-btn{
    display:inline-flex;
    align-items:center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    color:#111;
    text-decoration:none;
    padding: 6px 10px;
    border-radius: 6px;
  }
  .month-btn:hover{ background:#f3f3f5; }

  .month-center{
    display:flex;
    align-items:center;
    gap: 8px;
    font-size: 12px;
    font-weight: 800;
    color:#111;
  }
  .month-center .icon{
    font-size: 13px;
    opacity: .85;
  }

  .table-card{
    background:#fff;
    border: 1px solid #e6e6e6;
    border-radius: 6px;
    overflow: hidden;
  }

  table{
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
  }
  thead th{
    background:#f7f7f7;
    font-weight: 800;
    color:#111;
    padding: 10px 8px;
    border-bottom: 1px solid #e6e6e6;
    text-align: center;
    white-space: nowrap;
  }
  tbody td{
    padding: 10px 8px;
    border-bottom: 1px solid #efefef;
    text-align: center;
    color:#111;
    white-space: nowrap;
  }
  tbody tr:last-child td{ border-bottom: none; }

  td.col-date, th.col-date{
    text-align: left;
    padding-left: 16px;
  }

  .detail-link{
    color:#111;
    font-weight: 800;
    text-decoration: none;
  }
  .detail-link:hover{ text-decoration: underline; }

  .empty-row{
    padding: 22px 16px;
    text-align:center;
    color:#888;
    font-size: 12px;
  }

  .footer-link{
    margin-top: 14px;
    text-align: right;
    font-size: 12px;
  }
  .footer-link a{
    color:#1f5ed8;
    text-decoration:none;
    font-weight: 700;
  }
  .footer-link a:hover{ text-decoration: underline; }

  @media (max-width: 640px){
    .list-stage{ padding-top: 20px; }
    .list-wrap{ max-width: 92vw; }
    td.col-date, th.col-date{ padding-left: 10px; }
  }
</style>
@endpush

@section('content')
  <div class="list-stage">
    <div class="list-wrap">

      <h1 class="list-title">勤怠一覧</h1>

      <div class="month-bar">
        <a class="month-btn" href="{{ route('attendance.list', ['month' => $prevMonth]) }}">
          ← 前月
        </a>

        <div class="month-center">
          <span class="icon">📅</span>
          <span>{{ $month->format('Y/m') }}</span>
        </div>

        <a class="month-btn" href="{{ route('attendance.list', ['month' => $nextMonth]) }}">
          翌月 →
        </a>
      </div>

      <div class="table-card">
        <table>
          <thead>
            <tr>
              <th class="col-date">日付</th>
              <th>出勤</th>
              <th>退勤</th>
              <th>休憩</th>
              <th>合計</th>
              <th>詳細</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($days as $row)
              @php
                /** @var \Carbon\Carbon $d */
                $d = $row['date'];
                /** @var \App\Models\Attendance|null $a */
                $a = $row['attendance'];

                $dateText = $d->format('m/d').'('.['日','月','火','水','木','金','土'][$d->dayOfWeek].')';

                if (!$a) {
                  $in = $out = $breakText = $totalText = '';
                } else {
                  $in  = $a->clock_in
                    ? \Carbon\Carbon::createFromFormat('H:i:s', $a->clock_in)->format('H:i')
                    : '';

                  $out = $a->clock_out
                    ? \Carbon\Carbon::createFromFormat('H:i:s', $a->clock_out)->format('H:i')
                    : '';

                  $breakM = (int) ($a->break_minutes ?? 0);
                  $breakText = $breakM > 0
                    ? sprintf('%d:%02d', intdiv($breakM, 60), $breakM % 60)
                    : '';

                  $totalText = '';
                  if ($a->clock_in && $a->clock_out) {
                    $startText = \Carbon\Carbon::createFromFormat('H:i:s', $a->clock_in)->format('H:i');
                    $endText   = \Carbon\Carbon::createFromFormat('H:i:s', $a->clock_out)->format('H:i');

                    $start = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $a->work_date . ' ' . $startText);
                    $end   = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $a->work_date . ' ' . $endText);

                    $mins = $start->diffInMinutes($end) - $breakM;
                    if ($mins < 0) {
                      $mins = 0;
                    }

                    $totalText = sprintf('%d:%02d', intdiv($mins, 60), $mins % 60);
                  }
                }
              @endphp

              <tr>
                <td class="col-date">{{ $dateText }}</td>
                <td>{{ $in }}</td>
                <td>{{ $out }}</td>
                <td>{{ $breakText }}</td>
                <td>{{ $totalText }}</td>
                <td>
                  @if ($a)
                    <a class="detail-link" href="{{ route('attendance.detail', $a->id) }}">詳細</a>
                  @else
                    <span style="opacity:0;">-</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="empty-row">表示できる日付がありません</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="footer-link">
        <a href="{{ route('attendance.create') }}">勤怠登録へ戻る</a>
      </div>

    </div>
  </div>
@endsection