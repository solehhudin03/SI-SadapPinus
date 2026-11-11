@extends('layouts.app')
@section('title','Lokasi & Data Penyadap')
@section('content')
<div class="page-heading">
<div>
<span class="eyebrow">DATA INDUK • BKPH BANJARAN</span>
<h1>Lokasi & Data Penyadap</h1>
<p>Pengelolaan lokasi kerja dan identitas penyadap per TPG.</p>
</div>
</div>
<div class="toolbar-actions">
<a class="secondary-button" href="{{ route('module.export',['module'=>$module,'rph'=>$selectedRph ?? request('rph'),'tpg'=>$selectedTpg ?? request('tpg'),'year'=>$year ?? request('year'),'month'=>$month ?? request('month')]) }}">Ekspor Excel</a>
</div>
<form method="GET" class="filter-bar scope-filter-bar">
@include('modules._scope-filters')<button class="primary-button">Tampilkan</button>
<a class="filter-reset" href="{{ url()->current() }}">Reset</a>
</form>
@if(auth()->user()->canManageOperations())<section class="panel form-panel">
<div class="panel-head">
<div>
<h3>Tambah Petak / Penyadap</h3>
<p>Isi identitas petak, TPG, dan kapasitas sadapan.</p>
</div>
</div>
<form method="POST" action="{{ route('module.store',['module'=>$module]) }}" class="data-form">
@csrf<div class="field">
<label>Kode petak</label>
<input name="plot_code" placeholder="Contoh: 42A" required>
</div>
<div class="field">
<label>Nama penyadap</label>
<input name="name" required>
</div>
<div class="field">
<label>TPG</label>
<select name="wilayah" required>
@foreach($tpgOptions as $tpg)<option value="{{ $tpg }}">{{ $tpg }}</option>
@endforeach
</select>
</div>
<div class="field">
<label>Jumlah pohon</label>
<input type="number" name="tree_count" min="0" required>
</div>
<div class="field">
<label>Luas (ha)</label>
<input type="number" name="area_ha" step="0.01" min="0" required>
</div>
<div class="field">
<label>Status</label>
<select name="is_active">
<option value="1">Aktif</option>
<option value="0">Tidak aktif</option>
</select>
</div>
<div class="field full">
<button class="primary-button">+ Simpan data</button>
</div>
</form>
</section>
@else
<div class="alert-success">Mode lihat saja — Asper BKPH tidak mengubah data operasional.</div>
@endif
<section class="panel">
<div class="panel-head">
<div>
<h3>Daftar Petak Sadapan</h3>
<p>{{ $plots->count() }} petak dalam cakupan akses Anda</p>
</div>
</div>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>No</th>
<th>Kode Petak</th>
<th>Nama Penyadap</th>
<th>RPH</th>
<th>TPG</th>
<th>Pohon</th>
<th>Luas (ha)</th>
<th>Status</th>
@if(auth()->user()->canManageOperations())<th>Aksi</th>
@endif
</tr>
</thead>
<tbody>
@forelse($plots as $i=>$plot)<tr>
<td>{{ $i+1 }}</td>
<td>
<b>{{ $plot->plot_code }}</b>
</td>
<td>{{ $plot->name }}</td>
<td>{{ $plot->rph }}</td>
<td>{{ $plot->wilayah }}</td>
<td>{{ number_format($plot->tree_count,0,',','.') }}</td>
<td>{{ $plot->area_ha }}</td>
<td>
<span class="status {{ $plot->is_active?'done':'' }}">{{ $plot->is_active?'Aktif':'Nonaktif' }}</span>
</td>
@if(auth()->user()->canManageOperations())<td>
<details>
<summary>Kelola</summary>
<form method="POST" action="{{ route('module.update',['module'=>$module,'id'=>$plot->id]) }}" class="inline-edit">
@csrf @method('PUT')<label>Kode</label>
<input name="plot_code" value="{{ $plot->plot_code }}" required>
<label>Nama</label>
<input name="name" value="{{ $plot->name }}" required>
<label>TPG</label>
<select name="wilayah">
@foreach($tpgOptions as $tpg)<option value="{{ $tpg }}" @selected($plot->wilayah===$tpg)>{{ $tpg }}</option>
@endforeach
</select>
<label>Pohon</label>
<input type="number" name="tree_count" value="{{ $plot->tree_count }}">
<label>Luas</label>
<input type="number" step="0.01" name="area_ha" value="{{ $plot->area_ha }}">
<label>Status</label>
<select name="is_active">
<option value="1" @selected($plot->is_active)>Aktif</option>
<option value="0" @selected(!$plot->is_active)>Nonaktif</option>
</select>
<button class="primary-button small">Simpan perubahan</button>
</form>
<form method="POST" action="{{ route('module.destroy',['module'=>$module,'id'=>$plot->id]) }}" onsubmit="return confirm('Hapus petak ini beserta data terkait?')">
@csrf @method('DELETE')<button class="danger-button small">Hapus</button>
</form>
</details>
</td>
@endif
</tr>
@empty
<tr>
<td colspan="9" class="empty">Belum ada data petak.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</section>
@endsection
