@extends('layouts.app')

@section('title', '申請一覧')

@section('containerClass', 'container--full')
@section('cardClass', 'card--none')

@push('styles')
<style>
.req-stage{
  background:#f3f3f5;
  min-height: calc(100vh - 70px);
  padding:34px 16px 60px;
  box-sizing:border-box;
}

.req-wrap{
  width:100%;
  max-width:720px;
  margin:0 auto;
}

.req-title{
  display:flex;
  align-items:center;
  gap:10px;
  font-size:18px;
  font-weight:900;
  margin:0 0 16px;
  color:#111;
}

.req-title::before{
  content:"|";
  font-weight:900;
}

.tabs{
  display:flex;
  gap:40px;
  font-size:13px;
  font-weight:800;
  margin-bottom:8px;
}

.tab{
  text-decoration:none;
  color:#888;
  padding-bottom:6px;
}

.tab.active{
  color:#111;
  border-bottom:2px solid #111;
}

.tab-line{
  height:1px;
  background:#ccc;
  margin-bottom:18px;
}

.table-card{
  background:#fff;
  border-radius:6px;
  border:1px solid #e6e6e6;
  overflow:hidden;
}

.req-table{
  width:100%;
  border-collapse:collapse;
  font-size:12px;
}

.req-table th{
  background:#f7f7f7;
  padding:10px;
  font-weight:800;
  text-align:center;
  color:#111;
  white-space:nowrap;
}

.req-table td{
  padding:10px;
  border-bottom:1px solid #eee;
  text-align:center;
  color:#111;
  white-space:nowrap;
}

.req-table tr:last-child td{
  border-bottom:none;
}

.detail-link{
  font-weight:800;
  color:#111;
  text-decoration:none;
}

.detail-link:hover{
  text-decoration:underline;
}

.empty{
  text-align:center;
  padding:20px;
  color:#888;
}

@media (max-width:640px){
  .req-wrap{
    max-width:92vw;
  }

  .req-table{
    font-size:11px;
  }

  .req-table th,
  .req-table td{
    padding:8px 6px;
  }
}
</style>
@endpush


@section('content')
<div class="req-stage">
  <div class="req-wrap">

    <h1 class="req-title">申請一覧</h1>

    <div class="tabs">

      <a
        class="tab {{ ($tab ?? 'pending') === 'pending' ? 'active' : '' }}"
        href="{{ route('stamp_correction_request.list', ['tab' => 'pending']) }}"
      >
        承認待ち
      </a>

      <a
        class="tab {{ ($tab ?? '') === 'approved' ? 'active' : '' }}"
        href="{{ route('stamp_correction_request.list', ['tab' => 'approved']) }}"
      >
        承認済み
      </a>

    </div>

    <div class="tab-line"></div>

    <div class="table-card">
      <table class="req-table">

        <thead>
          <tr>
            <th>状態</th>
            <th>名前</th>
            <th>対象日時</th>
            <th>申請理由</th>
            <th>申請日時</th>
            <th>詳細</th>
          </tr>
        </thead>

        <tbody>

        @forelse($requests as $r)

          @php
            $statusText = $r->status === 'pending' ? '承認待ち' : '承認済み';

            $targetDate = $r->target_date
              ? $r->target_date->format('Y/m/d')
              : '';

            $requestedAt = $r->created_at
              ? $r->created_at->format('Y/m/d')
              : '';

            $reason = \Illuminate\Support\Str::limit($r->reason, 20, '…');
          @endphp

          <tr>
            <td>{{ $statusText }}</td>

            <td>
              {{ optional($r->user)->name }}
            </td>

            <td>
              {{ $targetDate }}
            </td>

            <td>
              {{ $reason }}
            </td>

            <td>
              {{ $requestedAt }}
            </td>

            <td>
              <a class="detail-link"
                 href="{{ route('admin.stamp_correction_request.approve', ['id' => $r->id]) }}">
                詳細
              </a>
            </td>

          </tr>

        @empty

          <tr>
            <td colspan="6" class="empty">
              申請データがありません
            </td>
          </tr>

        @endforelse

        </tbody>

      </table>
    </div>

  </div>
</div>
@endsection