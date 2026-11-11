@extends('layouts.app')
@section('title','Monitoring')
@section('content')
<div class="page-heading">
<div>
<span class="eyebrow">CATATAN LAPANGAN</span>
<h1>Monitoring & Arahan</h1>
<p>Catatan pemantauan, arahan kerja, penanggung jawab, dan tindak lanjut.</p>
</div>
</div>
<div class="toolbar-actions">
<a class="secondary-button" href="{{ route('module.export',['module'=>$module,'year'=>$year]) }}">Ekspor Excel</a>
</div>
<div class="content-grid">
<section class="panel">
<div class="panel-head">
<div>
<h3>Riwayat Monitoring</h3>
<p>Catatan berdasarkan tahun yang dipilih.</p>
</div>
</div>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Tanggal</th>
<th>Nama</th>
<th>Jabatan</th>
<th>Catatan / Arahan</th>
<th>Tanda tangan</th>
@if(auth()->user()->canManageOperations())<th>Aksi</th>
@endif
</tr>
</thead>
<tbody>
@forelse($notes as $n)<tr>
<td>{{ $n->note_date->format('d/m/Y') }}</td>
<td>{{ $n->user?->name??'—' }}</td>
<td>{{ $n->position }}</td>
<td>{{ $n->note }}</td>
<td>
<em>{{ $n->signature??'—' }}</em>
</td>
@if(auth()->user()->canManageOperations())<td>
<details>
<summary>Kelola</summary>
<form method="POST" action="{{ route('module.update',['module'=>$module,'id'=>$n->id]) }}" class="inline-edit">
@csrf @method('PUT')<label>Tanggal</label>
<input type="date" name="note_date" value="{{ $n->note_date->format('Y-m-d') }}">
<label>Jabatan</label>
<input name="position" value="{{ $n->position }}">
<label>Catatan</label>
<textarea name="note" rows="4">{{ $n->note }}</textarea>
<button class="primary-button small">Simpan</button>
</form>
<form method="POST" action="{{ route('module.destroy',['module'=>$module,'id'=>$n->id]) }}" onsubmit="return confirm('Hapus catatan ini?')">
@csrf @method('DELETE')<button class="danger-button small">Hapus</button>
</form>
</details>
</td>
@endif
</tr>
@empty
<tr>
<td colspan="6" class="empty">Belum ada catatan monitoring.</td>
</tr>
@endforelse
</tbody>
</table>
</div>{{ $notes->links() }}</section>
@if(auth()->user()->canManageOperations())<section class="panel form-panel">
<div class="panel-head">
<div>
<h3>Tambah Catatan / Arahan</h3>
<p>Catatan akan mencantumkan nama petugas yang sedang login.</p>
</div>
</div>
<form method="POST" action="{{ route('module.store',['module'=>'monitoring']) }}" class="data-form single">
@csrf<div class="field">
<label>Tanggal</label>
<input type="date" name="note_date" value="{{ now()->toDateString() }}" required>
</div>
<div class="field">
<label>Jabatan / TPG</label>
<input name="position" value="{{ auth()->user()->work_area }}" required>
</div>
<div class="field">
<label>Catatan / Arahan</label>
<textarea name="note" rows="5" placeholder="Tuliskan hasil pengamatan atau arahan..." required>
</textarea>
</div>
<button class="primary-button">Simpan arahan</button>
</form>
</section>
@endif
</div>
@endsection
