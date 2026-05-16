@extends('layouts.app')

@section('title','勤怠一覧（管理者）')

@section('containerClass','container--full')
@section('cardClass','card--none')

@push('styles')
<style>
.admin-att-stage{
  background:#f3f3f5;
  min-height:calc(100vh - 70px);
  padding:34px 16px 60px;
}

.admin-att-wrap{
  width:100%;
  max-width:720px;
  margin:0 auto;
}

.admin-att-title{
  font-size:18px;
  font-weight:900;
  margin-bottom:16px;
}

.admin-att-title::before{
  content:"| ";
  font-weight:900;
}

.date-nav{
  display:flex;
  align-items:center;
  justify-content:space-between;
  background:#fff;
  border:1px solid #e6e6e6;
  border-radius:6px;
  padding:8px 12px;
  margin-bottom:18px;
  font-size:13px;
}

.date-nav a{
  text-decoration:none;
  color:#111;
  font-weight:700;
}

.date-center{
  display:flex;
  align-items:center;
  gap:6px;
  font-weight:800;
}

.table-card{
  background:#fff;
  border:1px solid #e6e6e6;
  border-radius:6px;
  overflow:hidden;
}

table{
  width:100%;
  border-collapse:collapse;
  font-size:12px;
}

thead th{
  background:#f7f7f7;
  padding:10px;
  text-align:center;
  font-weight:800;
}

tbody td{
  padding:10px;
  border-bottom:1px solid #eee;
  text-align:center;
}

tbody tr:last-child td{
  border-bottom:none;
}

.col-name{
  text-align:left;
  padding-left:16px;
}

.detail-link{
  color:#111;
  font-weight:800;
  text-decoration:none;
}

.detail-link:hover{
  text-decoration:underline;
}

.empty{
  padding:20px;
  text-align:center;
  color:#888;
}
</style>
@endpush


@section('content')

<div class="admin-att-stage">
<div class="admin-att-wrap">

<h1 class="admin-att-title">
{{ $date->format('Y年n月j日') }}の勤怠
</h1>

<div class="date-nav">

<a href="{{ route('admin.attendance.list',['date'=>$prevDate]) }}">
← 前日
</a>

<div class="date-center">
📅 {{ $date->format('Y/m/d') }}
</div>

<a href="{{ route('admin.attendance.list',['date'=>$nextDate]) }}">
翌日 →
</a>

</div>


<div class="table-card">

<table>

<thead>
<tr>
<th class="col-name">名前</th>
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

<td class="col-name">
{{ $row['name'] }}
</td>

<td>
{{ $row['clock_in'] ?: '-' }}
</td>

<td>
{{ $row['clock_out'] ?: '-' }}
</td>

<td>
{{ $row['break'] ?: '-' }}
</td>

<td>
{{ $row['total'] ?: '-' }}
</td>

<td>
@if(!empty($row['id']))
  <a class="detail-link" href="{{ route('admin.attendance.detail', ['id' => $row['id']]) }}">
    詳細
  </a>
@else
  -
@endif
</td>

</tr>

@empty

<tr>
<td colspan="6" class="empty">
勤怠データがありません
</td>
</tr>

@endforelse

</tbody>

</table>

</div>

</div>
</div>

@endsection