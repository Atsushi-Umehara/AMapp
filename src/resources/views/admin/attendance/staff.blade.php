@extends('layouts.app')

@section('title','スタッフ別勤怠一覧')

@section('containerClass','container--full')
@section('cardClass','card--none')

@push('styles')
<style>
  .staff-att-stage{
    background:#f3f3f5;
    min-height:calc(100vh - 70px);
    padding:34px 16px 60px;
    box-sizing:border-box;
  }

  .staff-att-wrap{
    width:100%;
    max-width:720px;
    margin:0 auto;
  }

  .staff-att-title{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:18px;
    font-weight:900;
    margin:0 0 18px;
    color:#111;
  }

  .staff-att-title::before{
    content:"|";
    font-weight:900;
    color:#111;
  }

  .month-bar{
    background:#fff;
    border:1px solid #e6e6e6;
    border-radius:6px;
    padding:10px 14px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    margin-bottom:22px;
  }

  .month-btn{
    display:inline-flex;
    align-items:center;
    gap:6px;
    font-size:12px;
    font-weight:700;
    color:#666;
    text-decoration:none;
    line-height:1;
  }

  .month-btn:hover{
    opacity:.8;
  }

  .month-center{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:12px;
    font-weight:800;
    color:#111;
    line-height:1;
  }

  .month-center .icon{
    font-size:13px;
    opacity:.9;
  }

  .table-card{
    background:#fff;
    border:1px solid #e6e6e6;
    border-radius:6px;
    overflow:hidden;
  }

  .staff-att-table{
    width:100%;
    border-collapse:collapse;
    font-size:12px;
  }

  .staff-att-table th,
  .staff-att-table td{
    padding:8px 10px;
    border-bottom:1px solid #efefef;
    text-align:center;
    color:#111;
    white-space:nowrap;
  }

  .staff-att-table thead th{
    background:#f7f7f7;
    font-weight:800;
    color:#666;
    font-size:11px;
  }

  .staff-att-table tr:last-child td{
    border-bottom:none;
  }

  .col-date{
    text-align:left;
    padding-left:28px !important;
    width:120px;
  }

  .detail-link{
    color:#111;
    font-weight:800;
    text-decoration:none;
  }

  .detail-link:hover{
    text-decoration:underline;
  }

  .empty-row{
    padding:22px 16px;
    text-align:center;
    color:#888;
  }

  .action-area{
    margin-top:28px;
    display:flex;
    justify-content:flex-end;
  }

  .csv-btn{
    min-width:92px;
    height:38px;
    border:none;
    background:#000;
    color:#fff;
    font-size:14px;
    font-weight:800;
    border-radius:4px;
    cursor:pointer;
    padding:0 18px;
    box-sizing:border-box;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
  }

  .csv-btn:hover{
    opacity:.92;
  }

  @media (max-width:640px){
    .staff-att-wrap{
      max-width:92vw;
    }

    .staff-att-table{
      font-size:11px;
    }

    .staff-att-table th,
    .staff-att-table td{
      padding:8px 6px;
    }

    .col-date{
      padding-left:10px !important;
      width:auto;
    }
  }
</style>
@endpush

@section('content')
<div class="staff-att-stage">
  <div class="staff-att-wrap">

    <h1 class="staff-att-title">{{ $staff->name }}さんの勤怠</h1>

    <div class="month-bar">
      <a class="month-btn" href="{{ route('admin.attendance.staff', ['id' => $staff->id, 'month' => $prevMonth]) }}">
        ← 前月
      </a>

      <div class="month-center">
        <span class="icon">📅</span>
        <span>{{ $month->format('Y/m') }}</span>
      </div>

      <a class="month-btn" href="{{ route('admin.attendance.staff', ['id' => $staff->id, 'month' => $nextMonth]) }}">
        翌月 →
      </a>
    </div>

    <div class="table-card">
      <table class="staff-att-table">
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
          @forelse($rows as $row)
            <tr>
              <td class="col-date">{{ $row['date_text'] }}</td>
              <td>{{ $row['clock_in'] }}</td>
              <td>{{ $row['clock_out'] }}</td>
              <td>{{ $row['break'] }}</td>
              <td>{{ $row['total'] }}</td>
              <td>
                @if($row['id'])
                  <a class="detail-link" href="{{ route('admin.attendance.detail', ['id' => $row['id']]) }}">
                    詳細
                  </a>
                @else
                  <span style="opacity:0;">詳細</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="empty-row">勤怠データがありません</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="action-area">
      <a
        href="{{ route('admin.attendance.staff.csv', ['id' => $staff->id, 'month' => $month->format('Y-m')]) }}"
        class="csv-btn"
        download
      >
        CSV出力
      </a>
    </div>

  </div>
</div>
@endsection