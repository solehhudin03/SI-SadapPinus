@extends('layouts.app')
@section('title','Jadwal Pembaharuan Quare')
@section('content')
<div class="page-heading">
<div>
<span class="eyebrow">PERENCANAAN LAPANGAN</span>
<h1>Jadwal Pembaharuan Quare</h1>
<p>Jadwal pembaharuan quare per petak dan tanggal, dengan penanda Quare I dan II.</p>
</div>
</div>
<div class="toolbar-actions">
<a class="secondary-button" href="{{ route('module.export',['module'=>$module,'year'=>$year,'month'=>$month]) }}">Ekspor Excel</a>
</div>
<form method="GET" class="filter-bar">
<label>Bulan <input type="number" name="month" min="1" max="12" value="{{ $month }}">
</label>
<label>Tahun <input type="number" name="year" min="2020" max="2100" value="{{ $year }}">
</label>
@include('modules._scope-filters')
 <button class="secondary-button">Tampilkan</button>
</form>
@if(auth()->user()->canManageOperations())
<section class="panel form-panel">
<div class="panel-head">
<div>
<h3>Tambah Jadwal Quare</h3>
<p>Tentukan petak, tanggal, siklus, dan status pelaksanaan.</p>
</div>
</div>
<form method="POST" action="{{ route('module.store',['module'=>$module,'rph'=>$selectedRph ?? request('rph'),'tpg'=>$selectedTpg ?? request('tpg'),'year'=>$year ?? request('year'),'month'=>$month ?? request('month')]) }}" class="data-form">
@csrf
<div class="field">
<label>Petak</label>
<select name="plot_id" required>
<option value="">Pilih petak</option>
@foreach($plots as $p)<option value="{{ $p->id }}">{{ $p->plot_code }} — {{ $p->name }}</option>
@endforeach
</select>
</div>
<div class="field">
<label>Tanggal</label>
<input type="date" name="scheduled_at" required>
</div>
<div class="field">
<label>Siklus</label>
<select name="cycle">
<option value="1">Quare I</option>
<option value="2">Quare II</option>
</select>
</div>
<div class="field">
<label>Status</label>
<select name="status">
<option value="scheduled">Terjadwal</option>
<option value="done">Terlaksana</option>
</select>
</div>
<div class="field full">
<button class="primary-button">Simpan jadwal</button>
</div>
</form>
</section>
@endif
<section class="panel">
<div class="panel-head">
<div>
<h3>Matriks Jadwal Pembaharuan Quare</h3>
<p>{{ $months[$month-1] }} {{ $year }} • I = Quare I, II = Quare II</p>
</div>
<div class="status-legend">
<span class="status done">Terlaksana</span>
<span class="status">Terjadwal</span>
</div>
</div>
<div class="table-wrap">
<table class="matrix-table">
<thead>
<tr>
<th>No</th>
<th>Petak</th>
<th>Nama Penyadap</th>
<th colspan="{{ $daysInMonth }}">TANGGAL PEMBAHARUAN QUARE KE ...</th>
</tr>
<tr>
<th>
</th>
<th>
</th>
<th>
</th>
@for($d=1;$d<=$daysInMonth;$d++)<th>{{ $d }}</th>
@endfor</tr>
</thead>
<tbody>
@foreach($scheduleMatrix as $i=>$p)<tr>
<td>{{ $i+1 }}</td>
<td>
<b>{{ $p->plot_code }}</b>
</td>
<td>{{ $p->name }}</td>
@for($d=1;$d<=$daysInMonth;$d++)@php($event=$p->schedule_cells[$d]??null)<td class="{{ $event?($event->status==='done'?'quare-done':'quare-planned'):'' }}">{{ $event?($event->cycle===1?'I':'II'):'' }}</td>
@endfor</tr>
@endforeach
</tbody>
</table>
</div>
<p class="form-hint">Hijau = quare terlaksana • Kuning = quare terjadwal • Sel kosong = belum ada jadwal.</p>
</section>
<section class="panel">
<div class="panel-head">
<div>
<h3>Detail Jadwal</h3>
<p>Daftar agenda untuk pengubahan status dan tanggal.</p>
</div>
</div>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Tanggal</th>
<th>Petak</th>
<th>Penyadap</th>
<th>Quare</th>
<th>Status</th>
<th>Penanggung jawab</th>
@if(auth()->user()->canManageOperations())<th>Aksi</th>
@endif
</tr>
</thead>
<tbody>
@forelse($schedules as $s)<tr>
<td>{{ $s->scheduled_at->format('d/m/Y') }}</td>
<td>{{ $s->plot?->plot_code }}</td>
<td>{{ $s->plot?->name }}</td>
<td>{{ $s->cycle===1?'I':'II' }}</td>
<td>
<span class="status {{ $s->status==='done'?'done':'' }}">{{ $s->status==='done'?'Terlaksana':'Terjadwal' }}</span>
</td>
<td>{{ $s->user?->name??'—' }}</td>
@if(auth()->user()->canManageOperations())<td>
<details>
<summary>Kelola</summary>
<form method="POST" action="{{ route('module.update',['module'=>$module,'id'=>$s->id]) }}" class="inline-edit">
@csrf @method('PUT')<label>Petak</label>
<select name="plot_id">
@foreach($plots as $p)<option value="{{ $p->id }}" @selected($s->plot_id==$p->id)>{{ $p->plot_code }} — {{ $p->name }}</option>
@endforeach
</select>
<label>Tanggal</label>
<input type="date" name="scheduled_at" value="{{ $s->scheduled_at->format('Y-m-d') }}">
<label>Quare</label>
<select name="cycle">
<option value="1" @selected($s->cycle==1)>I</option>
<option value="2" @selected($s->cycle==2)>II</option>
</select>
<label>Status</label>
<select name="status">
<option value="scheduled" @selected($s->status==='scheduled')>Terjadwal</option>
<option value="done" @selected($s->status==='done')>Terlaksana</option>
</select>
<button class="primary-button small">Simpan</button>
</form>
<form method="POST" action="{{ route('module.destroy',['module'=>$module,'id'=>$s->id]) }}" onsubmit="return confirm('Hapus jadwal?')">
@csrf @method('DELETE')<button class="danger-button small">Hapus</button>
</form>
</details>
</td>
@endif
</tr>
@empty
<tr>
<td colspan="7" class="empty">Belum ada jadwal pada bulan ini.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</section>
@endsection
