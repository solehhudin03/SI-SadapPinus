@extends('layouts.app')
@section('title','Manajemen Pengguna')
@section('content')
<div class="page-heading">
<div>
<span class="eyebrow">PENGELOLAAN AKUN</span>
<h1>Manajemen Pengguna</h1>
<p>Asper mengelola akun Mandor. Mandor mengelola Admin TPG di RPH masing-masing.</p>
</div>
</div>
<div class="toolbar-actions">
<a class="secondary-button" href="{{ route('module.export',['module'=>$module]) }}">Ekspor Excel</a>
</div>
<div class="stats-grid">
<article class="stat-card">
<small>Asper BKPH</small>
<strong>{{ $users->where('role','Asper BKPH')->count() }}</strong>
<span class="stat-note">Akun pengawas BKPH</span>
</article>
<article class="stat-card">
<small>Mandor</small>
<strong>{{ $users->where('role','Mandor')->count() }}</strong>
<span class="stat-note">Akun pengelola RPH</span>
</article>
<article class="stat-card">
<small>Admin TPG</small>
<strong>{{ $users->where('role','Admin Wilayah')->count() }}</strong>
<span class="stat-note">Akun pengelola wilayah</span>
</article>
</div>
@if(auth()->user()->canManageUsers())
<section class="panel form-panel">
<div class="panel-head">
<div>
<h3>Tambah {{ auth()->user()->isAsper()?'Mandor':'Admin TPG' }}</h3>
<p>{{ auth()->user()->isAsper()?'Pilih RPH yang akan dikelola oleh Mandor.':'Admin baru otomatis dibatasi pada TPG kerja Anda.' }}</p>
</div>
</div>
<form method="POST" action="{{ route('module.store',['module'=>$module]) }}" class="data-form">
@csrf
<div class="field">
<label>Nama lengkap</label>
<input name="name" required>
</div>
<div class="field">
<label>Username</label>
<input name="username" required>
</div>
<div class="field">
<label>Email</label>
<input type="email" name="email" required>
</div>
<div class="field">
<label>Kata sandi awal</label>
<input type="password" name="password" minlength="8" required>
</div>
@if(auth()->user()->isAsper())<div class="field">
<label>RPH</label>
<input name="rph" placeholder="Contoh: Cibeet" required>
</div>
@else
<div class="field">
<label>TPG</label>
<input name="wilayah" value="{{ auth()->user()->wilayah }}" readonly required>
</div>
@endif
<div class="field full">
<button class="primary-button">Tambah pengguna</button>
</div>
</form>
</section>
@endif
<section class="panel">
<div class="panel-head">
<div>
<h3>Daftar Akun dalam Cakupan</h3>
<p>Asper dapat melihat seluruh akun pada BKPH Banjaran; perubahan akun hanya sesuai kewenangannya.</p>
</div>
</div>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>Username</th>
<th>Email</th>
<th>Role</th>
<th>RPH</th>
<th>TPG</th>
<th>Status</th>
@if(auth()->user()->canManageUsers())<th>Aksi</th>
@endif
</tr>
</thead>
<tbody>
@forelse($users as $i=>$person)<tr>
<td>{{ $i+1 }}</td>
<td>
<b>{{ $person->name }}</b>
</td>
<td>{{ $person->username }}</td>
<td>{{ $person->email }}</td>
<td>
<span class="status done">{{ $person->role === 'Admin Wilayah' ? 'Admin TPG' : $person->role }}</span>
</td>
<td>{{ $person->rph??'—' }}</td>
<td>{{ $person->wilayah??'—' }}</td>
<td>
<span class="status done">Aktif</span>
</td>
@if(auth()->user()->canManageUsers() && ((auth()->user()->isAsper() && $person->role==='Mandor') || (auth()->user()->isMandor() && $person->role==='Admin Wilayah')))
<td>
<details>
<summary>Kelola</summary>
<form method="POST" action="{{ route('module.update',['module'=>$module,'id'=>$person->id]) }}" class="inline-edit">
@csrf @method('PUT')<label>Nama</label>
<input name="name" value="{{ $person->name }}" required>
<label>Username</label>
<input name="username" value="{{ $person->username }}" required>
<label>Email</label>
<input type="email" name="email" value="{{ $person->email }}" required>
<label>Password baru (opsional)</label>
<input type="password" name="password" minlength="8">
<label>{{ $person->role==='Mandor'?'RPH':'TPG' }}</label>
@if($person->role==='Mandor')<input name="rph" value="{{ $person->rph }}" required>
@else
<input name="wilayah" value="{{ $person->wilayah }}" required>
@endif
<button class="primary-button small">Simpan perubahan</button>
</form>
<form method="POST" action="{{ route('module.destroy',['module'=>$module,'id'=>$person->id]) }}" onsubmit="return confirm('Hapus akun {{ addslashes($person->name) }}?')">
@csrf @method('DELETE')<button class="danger-button small">Hapus pengguna</button>
</form>
</details>
</td>
@elseif(auth()->user()->canManageUsers())<td>
<span class="muted">Di luar kewenangan edit</span>
</td>
@endif
</tr>
@empty
<tr>
<td colspan="9" class="empty">Belum ada akun pada cakupan ini.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</section>
@endsection
