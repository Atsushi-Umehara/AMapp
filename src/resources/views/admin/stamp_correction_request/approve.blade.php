@extends('layouts.app')

@section('title', '修正申請承認')

@section('containerClass', 'container--full')
@section('cardClass', 'card--none')

@push('styles')
<style>
  .approve-stage{
    background:#f3f3f5;
    min-height:calc(100vh - 70px);
    padding:34px 16px 60px;
    box-sizing:border-box;
  }

  .approve-wrap{
    width:100%;
    max-width:720px;
    margin:0 auto;
  }

  .approve-title{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:18px;
    font-weight:900;
    margin:0 0 18px;
    color:#111;
  }

  .approve-title::before{
    content:"|";
    font-weight:900;
  }

  .approve-card{
    background:#fff;
    border:1px solid #e6e6e6;
    border-radius:6px;
    overflow:hidden;
  }

  .approve-table{
    width:100%;
    border-collapse:collapse;
    font-size:13px;
  }

  .approve-table th,
  .approve-table td{
    border-bottom:1px solid #eee;
    padding:18px 16px;
    vertical-align:middle;
  }

  .approve-table tr:last-child th,
  .approve-table tr:last-child td{
    border-bottom:none;
  }

  .approve-table th{
    width:140px;
    background:#fafafa;
    text-align:left;
    font-weight:700;
    color:#666;
  }

  .inline-fields{
    display:flex;
    align-items:center;
    gap:20px;
    flex-wrap:wrap;
  }

  .inline-value{
    min-width:70px;
    text-align:center;
    font-weight:700;
    color:#111;
  }

  .memo-text{
    font-weight:700;
    color:#111;
    white-space:pre-wrap;
    word-break:break-word;
  }

  .action-area{
    display:flex;
    justify-content:flex-end;
    margin-top:26px;
  }

  .approve-btn{
    min-width:66px;
    height:38px;
    border:none;
    background:#000;
    color:#fff;
    font-size:14px;
    font-weight:800;
    border-radius:4px;
    cursor:pointer;
    padding:0 18px;
  }

  .approve-btn:hover{
    opacity:.92;
  }

  .approve-btn:disabled{
    opacity:.6;
    cursor:not-allowed;
  }

  @media (max-width:640px){
    .approve-wrap{
      max-width:92vw;
    }

    .approve-table th,
    .approve-table td{
      padding:14px 10px;
    }

    .approve-table th{
      width:110px;
    }
  }
</style>
@endpush

@section('content')
<div class="approve-stage">
  <div class="approve-wrap">

    <h1 class="approve-title">勤怠詳細</h1>

    <div class="approve-card">
      <table class="approve-table">
        <tr>
          <th>名前</th>
          <td>{{ $userName }}</td>
        </tr>

        <tr>
          <th>日付</th>
          <td>
            <div class="inline-fields">
              <div class="inline-value">{{ $yearText }}</div>
              <div class="inline-value">{{ $dateText }}</div>
            </div>
          </td>
        </tr>

        <tr>
          <th>出勤・退勤</th>
          <td>
            <div class="inline-fields">
              <div class="inline-value">{{ $clockIn }}</div>
              <span>〜</span>
              <div class="inline-value">{{ $clockOut }}</div>
            </div>
          </td>
        </tr>

        <tr>
          <th>休憩</th>
          <td>
            <div class="inline-fields">
              <div class="inline-value">{{ $breakStart }}</div>
              <span>〜</span>
              <div class="inline-value">{{ $breakEnd }}</div>
            </div>
          </td>
        </tr>

        <tr>
          <th>休憩2</th>
          <td>
            <div class="inline-fields">
              <div class="inline-value"></div>
              <span>〜</span>
              <div class="inline-value"></div>
            </div>
          </td>
        </tr>

        <tr>
          <th>備考</th>
          <td>
            <div class="memo-text">
              {{ $requestData->reason }}
            </div>
          </td>
        </tr>
      </table>
    </div>

    <div class="action-area">
      <form method="POST" action="{{ route('admin.stamp_correction_request.approve.update', ['id' => $requestData->id]) }}">
        @csrf
        <button
          type="submit"
          class="approve-btn"
          {{ $requestData->status === 'approved' ? 'disabled' : '' }}
        >
          {{ $requestData->status === 'approved' ? '承認済み' : '承認' }}
        </button>
      </form>
    </div>

  </div>
</div>
@endsection