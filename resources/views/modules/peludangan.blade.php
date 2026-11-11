@extends('layouts.app')
@section('title','Peludangan / Pemulungan')
@section('content')
<div class="page-heading">
<div>
<span class="eyebrow">PENCATATAN PRODUKSI</span>
<h1>Peludangan / Pemulungan</h1>
<p>Volume getah per penyadap dan tanggal pemulungan, dipisahkan menurut periode I dan II.</p>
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
 <label>Periode <select name="period">
<option value="1" @selected($period===1)>I (tanggal 1–15)</option>
<option value="2" @selected($period===2)>II (tanggal 16–akhir bulan)</option>
</select>
</label>
 @include('modules._scope-filters')
 <button class="secondary-button">Tampilkan</button>
</form>
@if(auth()->user()->canManageOperations())
<section class="panel form-panel">
<div class="panel-head">
<div>
<h3>Input Volume Pemulungan</h3>
<p>Masukkan volume sesuai tanggal dan periode yang dipilih.</p>
</div>
</div>
<form method="POST" action="{{ route('module.store',['module'=>$module,'rph'=>$selectedRph ?? request('rph'),'tpg'=>$selectedTpg ?? request('tpg'),'year'=>$year ?? request('year'),'month'=>$month ?? request('month')]) }}" class="data-form">
@csrf
 <div class="field">
<label>Petak / Penyadap</label>
<select name="plot_id" required>
<option value="">Pilih petak</option>
@foreach($plots as $p)<option value="{{ $p->id }}">{{ $p->plot_code }} — {{ $p->name }}</option>
@endforeach
</select>
</div>
 <div class="field">
<label>Tanggal pemulungan</label>
<input type="date" name="tapped_at" value="{{ now()->toDateString() }}" required>
</div>
 <div class="field">
<label>Periode</label>
<select name="period">
<option value="1">Periode I (1–15)</option>
<option value="2">Periode II (16–akhir bulan)</option>
</select>
</div>
 <div class="field">
<label>Volume (kg)</label>
<input type="number" name="volume_kg" min="0.1" step="0.1" required>
</div>
 <div class="field full">
<label>Catatan</label>
<input name="notes" placeholder="Catatan opsional">
</div>
 <div class="field full">
<button class="primary-button">Simpan volume</button>
</div>
</form>
</section>
@endif
<section class="panel">
 <div class="panel-head">
<div>
<h3>Matriks Pemulungan — Periode {{ $period }}</h3>
<p>{{ $months[$month-1] }} {{ $year }} • Volume dalam kilogram (kg)</p>
</div>
<strong>{{ number_format($matrixRecords->sum('volume_kg'),1,',','.') }} kg</strong>
</div>
 <div class="table-wrap">
<table class="matrix-table">
<thead>
<tr>
<th>No</th>
<th>Petak</th>
<th>Nama Penyadap</th>
<th colspan="{{ count($days) }}">PELUDANGAN / PEMUPULAN</th>
<th>JUMLAH</th>
</tr>
<tr>
<th>
</th>
<th>
</th>
<th>
</th>
@foreach($days as $day)<th>{{ $day }}</th>
@endforeach
<th>
</th>
</tr>
</thead>
 <tbody>
@foreach($plotMatrix as $i=>$p)<tr>
<td>{{ $i+1 }}</td>
<td>
<b>{{ $p->plot_code }}</b>
</td>
<td>{{ $p->name }}</td>
@foreach($days as $day)<td>{{ $p->matrix_cells[$day]>0?number_format($p->matrix_cells[$day],0,',','.'):'' }}</td>
@endforeach
<td>
<b>{{ number_format($p->matrix_total,0,',','.') }}</b>
</td>
</tr>
@endforeach
</tbody>
 <tfoot>
<tr>
<th colspan="3">JUMLAH</th>
@foreach($days as $day)<th>{{ number_format($matrixTotals[$day]??0,0,',','.') }}</th>
@endforeach
<th>{{ number_format($matrixRecords->sum('volume_kg'),0,',','.') }}</th>
</tr>
</tfoot>
</table>
</div>
 <p class="form-hint">Catatan: isi volume sesuai tanggal pemulungan. Sel kosong berarti belum ada catatan pada tanggal tersebut.</p>
</section>
<section class="panel">
<div class="panel-head">
<div>
<h3>Detail Transaksi</h3>
<p>Gunakan bagian ini untuk memeriksa, mengubah, atau menghapus catatan tertentu.</p>
</div>
</div>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Tanggal</th>
<th>Petak</th>
<th>Penyadap</th>
<th>Periode</th>
<th>Volume</th>
<th>Petugas</th>
@if(auth()->user()->canManageOperations())<th>Aksi</th>
@endif
</tr>
</thead>
<tbody>
@forelse($records as $r)<tr>
<td>{{ $r->tapped_at->format('d/m/Y') }}</td>
<td>{{ $r->plot?->plot_code }}</td>
<td>{{ $r->plot?->name }}</td>
<td>{{ $r->period===1?'I':'II' }}</td>
<td>{{ number_format($r->volume_kg,1,',','.') }} kg</td>
<td>{{ $r->user?->name??'—' }}</td>
@if(auth()->user()->canManageOperations())<td>
<details>
<summary>Kelola</summary>
<form method="POST" action="{{ route('module.update',['module'=>$module,'id'=>$r->id]) }}" class="inline-edit">
@csrf @method('PUT')<label>Petak</label>
<select name="plot_id">
@foreach($plots as $p)<option value="{{ $p->id }}" @selected($r->plot_id==$p->id)>{{ $p->plot_code }} — {{ $p->name }}</option>
@endforeach
</select>
<label>Tanggal</label>
<input type="date" name="tapped_at" value="{{ $r->tapped_at->format('Y-m-d') }}">
<label>Periode</label>
<select name="period">
<option value="1" @selected($r->period==1)>I</option>
<option value="2" @selected($r->period==2)>II</option>
</select>
<label>Volume kg</label>
<input type="number" step="0.1" name="volume_kg" value="{{ $r->volume_kg }}">
<label>Catatan</label>
<input name="notes" value="{{ $r->notes }}">
<button class="primary-button small">Simpan</button>
</form>
<form method="POST" action="{{ route('module.destroy',['module'=>$module,'id'=>$r->id]) }}" onsubmit="return confirm('Hapus catatan ini?')">
@csrf @method('DELETE')<button class="danger-button small">Hapus</button>
</form>
</details>
</td>
@endif
</tr>
@empty
<tr>
<td colspan="7" class="empty">Belum ada transaksi pada bulan dan tahun ini.</td>
</tr>
@endforelse
</tbody>
</table>
</div>{{ $records->links() }}</section>
@endsection
