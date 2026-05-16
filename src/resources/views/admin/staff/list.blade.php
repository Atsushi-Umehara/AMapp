@extends('layouts.app')

@section('title','スタッフ一覧')

@section('containerClass','container--full')
@section('cardClass','card--none')

@push('styles')
<style>
.staff-stage{
  background:#f3f3f5;
  min-height:calc(100vh - 70px);
  padding:34px 16px 60px;
  box-sizing:border-box;
}

.staff-wrap{
  width:100%;
  max-width:720px;
  margin:0 auto;
}

.staff-title{
  font-size:18px;
  font-weight:900;
  margin:0 0 18px;
  color:#111;
}

.staff-title::before{
  content:"| ";
  font-weight:900;
}

.table-card{
  background:#fff;
  border:1px solid #e6e6e6;
  border-radius:6px;
  overflow:hidden;
}

.staff-table{
  width:100%;
  border-collapse:collapse;
  font-size:12px;
}

.staff-table th,
.staff-table td{
  padding:12px 10px;
  border-bottom:1px solid #eee;
  text-align:center;
  color:#111;
  white-space:nowrap;
}

.staff-table tr:last-child th,
.staff-table tr:last-child td{
  border-bottom:none;
}

.staff-table th{
  background:#f7f7f7;
  font-weight:800;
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
  padding:20px;
  text-align:center;
  color:#888;
}

@media (max-width:640px){
  .staff-wrap{
    max-width:92vw;
  }

  .staff-table{
    font-size:11px;
  }

  .staff-table th,
  .staff-table td{
    padding:10px 6px;
  }
}
</style>
@endpush

@section('content')
<div class="staff-stage">
  <div class="staff-wrap">

    <h1 class="staff-title">スタッフ一覧</h1>

    <div class="table-card">
      <table class="staff-table">
        <thead>
          <tr>
            <th>名前</th>
            <th>メールアドレス</th>
            <th>月次勤怠</th>
          </tr>
        </thead>

        <tbody>
          @forelse($staffs as $staff)
            <tr>
              <td>{{ $staff->name }}</td>
              <td>{{ $staff->email }}</td>
              <td>
                <a class="detail-link" href="{{ route('admin.attendance.staff', ['id' => $staff->id]) }}">
                  詳細
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="empty-row">スタッフがいません</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

  </div>
</div>
@endsection