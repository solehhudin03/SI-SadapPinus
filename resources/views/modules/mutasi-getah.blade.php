@extends('layouts.app')
@section('title','Mutasi Getah')
@section('content')
<div class="page-heading">
<div>
<span class="eyebrow">PERSEDIAAN GETAH</span>
<h1>Mutasi Getah</h1>
<p>Rekap penerimaan, pengeluaran, dan sisa persediaan getah di TPG.</p>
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
<button class="secondary-button">Tampilkan</button>
</form>
@if(auth()->user()->canManageOperations())<section class="panel form-panel">
<div class="panel-head">
<div>
<h3>Catat Mutasi</h3>
<p>Catat setiap penerimaan getah atau pengangkutan ke PGT.</p>
</div>
</div>
<form method="POST" action="{{ route('module.store',['module'=>$module]) }}" class="data-form">
@csrf
<div class="field">
<label>Tanggal</label>
<input type="date" name="movement_date" value="{{ now()->toDateString() }}" required>
</div>
<div class="field">
<label>Jenis mutasi</label>
<select name="direction">
<option value="in">Penerimaan</option>
<option value="out">Pengeluaran / Angkut</option>
</select>
</div>
<div class="field">
<label>Volume (kg)</label>
<input type="number" name="volume_kg" step="0.1" min="0.1" required>
</div>
<div class="field">
<label>Uraian</label>
<input name="description" placeholder="Contoh: Petak 42A–43A / Truk 1" required>
</div>
<div class="field full">
<button class="primary-button">Simpan mutasi</button>
</div>
</form>
</section>
@endif
@php($closing=$stockOpening+$movementIn-$movementOut)
<div class="stats-grid">
<article class="stat-card">
<small>Sisa bulan lalu</small>
<strong>{{ number_format($stockOpening,0,',','.') }} kg</strong>
</article>
<article class="stat-card">
<small>Penerimaan {{ $months[$month-1] }}</small>
<strong>{{ number_format($movementIn,0,',','.') }} kg</strong>
</article>
<article class="stat-card">
<small>Pengeluaran {{ $months[$month-1] }}</small>
<strong>{{ number_format($movementOut,0,',','.') }} kg</strong>
</article>
<article class="stat-card">
<small>Sisa persediaan</small>
<strong>{{ number_format($closing,0,',','.') }} kg</strong>
</article>
</div>
<section class="panel">
<div class="panel-head">
<div>
<h3>Rekap Mutasi {{ $months[$month-1] }} {{ $year }}</h3>
<p>Perhitungan saldo: sisa bulan lalu + penerimaan − pengeluaran.</p>
</div>
</div>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Uraian</th>
<th>Tanggal</th>
<th>Volume (kg)</th>
<th>Keterangan</th>
</tr>
</thead>
<tbody>
<tr>
<td>Sisa s.d. bulan lalu</td>
<td>—</td>
<td>{{ number_format($stockOpening,1,',','.') }}</td>
<td>Saldo awal</td>
</tr>
<tr>
<td>Jumlah penerimaan</td>
<td>{{ $months[$month-1] }}</td>
<td>{{ number_format($movementIn,1,',','.') }}</td>
<td>Penambahan stok</td>
</tr>
<tr>
<td>Jumlah pengurangan</td>
<td>{{ $months[$month-1] }}</td>
<td>{{ number_format($movementOut,1,',','.') }}</td>
<td>Pengangkutan / pengeluaran</td>
</tr>
<tr>
<th>Sisa baru</th>
<th>
</th>
<th>{{ number_format($closing,1,',','.') }}</th>
<th>Saldo akhir bulan</th>
</tr>
</tbody>
</table>
</div>
</section>
<section class="panel">
<div class="panel-head">
<div>
<h3>Matriks Mutasi Getah — {{ $months[$month-1] }} {{ $year }}</h3>
<p>Transaksi dikelompokkan menurut uraian dan periode I (tanggal 1–15) serta II (tanggal 16–akhir bulan).</p>
</div>
</div>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Jenis</th>
<th>Uraian</th>
<th>Tanggal Periode I</th>
<th>Volume I (kg)</th>
<th>Tanggal Periode II</th>
<th>Volume II (kg)</th>
<th>Jumlah (kg)</th>
</tr>
</thead>
<tbody>
@forelse($movementGroups as $g)<tr>
<td>
<span class="status {{ $g->direction==='in'?'done':'' }}">{{ $g->direction==='in'?'Penerimaan':'Pengurangan' }}</span>
</td>
<td>{{ $g->description }}</td>
<td>{{ $g->period1_date?->format('d/m/Y')??'—' }}</td>
<td>{{ number_format($g->period1_volume,1,',','.') }}</td>
<td>{{ $g->period2_date?->format('d/m/Y')??'—' }}</td>
<td>{{ number_format($g->period2_volume,1,',','.') }}</td>
<td>
<b>{{ number_format($g->total,1,',','.') }}</b>
</td>
</tr>
@empty
<tr>
<td colspan="7" class="empty">Belum ada mutasi pada bulan ini.</td>
</tr>
@endforelse
</tbody>
<tfoot>
<tr>
<th colspan="3">JUMLAH PENERIMAAN</th>
<th>{{ number_format($movementGroups->where('direction','in')->sum('period1_volume'),1,',','.') }}</th>
<th>
</th>
<th>{{ number_format($movementGroups->where('direction','in')->sum('period2_volume'),1,',','.') }}</th>
<th>{{ number_format($movementIn,1,',','.') }}</th>
</tr>
<tr>
<th colspan="3">JUMLAH PENGURANGAN</th>
<th>{{ number_format($movementGroups->where('direction','out')->sum('period1_volume'),1,',','.') }}</th>
<th>
</th>
<th>{{ number_format($movementGroups->where('direction','out')->sum('period2_volume'),1,',','.') }}</th>
<th>{{ number_format($movementOut,1,',','.') }}</th>
</tr>
</tfoot>
</table>
</div>
</section>
<section class="panel">
<div class="panel-head">
<div>
<h3>Detail Riwayat Mutasi</h3>
<p>Setiap transaksi dapat diperbaiki atau dihapus oleh petugas berwenang.</p>
</div>
</div>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Tanggal</th>
<th>Jenis</th>
<th>Uraian</th>
<th>Volume</th>
<th>Dicatat oleh</th>
@if(auth()->user()->canManageOperations())<th>Aksi</th>
@endif
</tr>
</thead>
<tbody>
@forelse($movements as $m)<tr>
<td>{{ $m->movement_date->format('d/m/Y') }}</td>
<td>
<span class="status {{ $m->direction==='in'?'done':'' }}">{{ $m->direction==='in'?'Penerimaan':'Pengeluaran' }}</span>
</td>
<td>{{ $m->description }}</td>
<td>
<b>{{ number_format($m->volume_kg,1,',','.') }} kg</b>
</td>
<td>{{ $m->user?->name??'—' }}</td>
@if(auth()->user()->canManageOperations())<td>
<details>
<summary>Kelola</summary>
<form method="POST" action="{{ route('module.update',['module'=>$module,'id'=>$m->id]) }}" class="inline-edit">
@csrf @method('PUT')<label>Tanggal</label>
<input type="date" name="movement_date" value="{{ $m->movement_date->format('Y-m-d') }}">
<label>Jenis</label>
<select name="direction">
<option value="in" @selected($m->direction==='in')>Penerimaan</option>
<option value="out" @selected($m->direction==='out')>Pengeluaran</option>
</select>
<label>Uraian</label>
<input name="description" value="{{ $m->description }}">
<label>Volume</label>
<input type="number" step="0.1" name="volume_kg" value="{{ $m->volume_kg }}">
<button class="primary-button small">Simpan</button>
</form>
<form method="POST" action="{{ route('module.destroy',['module'=>$module,'id'=>$m->id]) }}" onsubmit="return confirm('Hapus mutasi ini?')">
@csrf @method('DELETE')<button class="danger-button small">Hapus</button>
</form>
</details>
</td>
@endif
</tr>
@empty
<tr>
<td colspan="6" class="empty">Belum ada mutasi pada bulan ini.</td>
</tr>
@endforelse
</tbody>
</table>
</div>{{ $movements->links() }}</section>
@endsection
