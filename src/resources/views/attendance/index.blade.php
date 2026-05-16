@extends('layouts.app')

@section('title', '勤怠一覧')

@push('styles')
<style>
  .table-wrap{
    max-width: 760px;
    margin: 0 auto;
  }

  .table{
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
  }

  .table th,
  .table td{
    border: 1px solid #cfcfcf;
    padding: 10px 12px;
    text-align: center;
    vertical-align: middle;
  }

  .table th{
    background: #f3f3f3;
    font-weight: 700;
  }

  .empty{
    padding: 14px 12px;
  }

  .page-sub{
    text-align: left;
    margin: 0 0 10px;
  }

  .action-area{
    text-align: right;
    margin-bottom: 15px;
  }

  .btn-small{
    display: inline-block;
    padding: 6px 12px;
    font-size: 13px;
    background: #000;
    color: #fff;
    text-decoration: none;
  }

  .btn-small:hover{
    opacity: .9;
  }
</style>
@endpush

@section('content')

  <p class="screen-label page-sub">勤怠一覧</p>
  <h1 class="page-title">勤怠一覧</h1>

  <div class="table-wrap">

    {{-- 今後の打刻ボタン用スペース --}}
    <div class="action-area">
      {{-- 例: <a href="#" class="btn-small">打刻する</a> --}}
    </div>

    <table class="table">
      <thead>
        <tr>
          <th>日付</th>
          <th>出勤</th>
          <th>退勤</th>
          <th>休憩(分)</th>
          <th>ステータス</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($attendances as $a)
          <tr>
            <td>{{ \Carbon\Carbon::parse($a->work_date)->format('Y-m-d') }}</td>
            <td>{{ $a->clock_in ?? '-' }}</td>
            <td>{{ $a->clock_out ?? '-' }}</td>
            <td>{{ $a->break_minutes }}</td>
            <td>{{ $a->status }}</td>
          </tr>
        @empty
          <tr>
            <td class="empty" colspan="5">
              勤怠データがありません
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <div class="link" style="margin-top:18px;">
      <a href="{{ url('/') }}">ホームへ戻る</a>
    </div>

  </div>

@endsection