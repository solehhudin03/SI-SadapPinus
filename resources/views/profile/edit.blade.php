@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">PENGATURAN AKUN</span>
        <h1>Edit Profil</h1>
        <p>Perbarui informasi akun yang digunakan untuk masuk ke SI-Sadap Pinus.</p>
    </div>
</div>

<div class="profile-layout">
    <section class="panel profile-summary">
        <div class="profile-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <h2>{{ $user->name }}</h2>
        <p>{{ $user->role }}</p>
        <span class="soft-tag">{{ $user->work_area ?: 'BKPH Banjaran' }}</span>
        <div class="mini-divider">
</div>
        <dl>
            <div>
<dt>Username</dt>
<dd>{{ $user->username }}</dd>
</div>
            <div>
<dt>RPH</dt>
<dd>{{ $user->rph ?: '—' }}</dd>
</div>
            <div>
<dt>TPG</dt>
<dd>{{ $user->wilayah ?: '—' }}</dd>
</div>
        </dl>
    </section>

    <section class="panel">
        <div class="panel-head">
            <div>
<h3>Informasi Pribadi</h3>
<p>Nama dan email digunakan pada identitas akun.</p>
</div>
        </div>
        <form method="POST" action="{{ route('profile.update') }}" class="data-form single">
            @csrf
            @method('PUT')
            <div class="field">
                <label for="name">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="120" required>
            </div>
            <div class="field">
                <label for="email">Alamat email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="mini-divider">
</div>
            <div class="panel-head">
<div>
<h3>Ganti Kata Sandi</h3>
<p>Kosongkan bagian ini jika tidak ingin mengganti kata sandi.</p>
</div>
</div>
            <div class="field">
                <label for="current_password">Kata sandi saat ini</label>
                <input id="current_password" type="password" name="current_password" autocomplete="current-password">
            </div>
            <div class="field">
                <label for="password">Kata sandi baru</label>
                <input id="password" type="password" name="password" minlength="8" autocomplete="new-password">
            </div>
            <div class="field">
                <label for="password_confirmation">Ulangi kata sandi baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password">
            </div>
            <div class="field full">
                <button class="primary-button" type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </section>
</div>
@endsection
