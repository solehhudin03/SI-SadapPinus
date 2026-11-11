<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/png" href="{{ asset('images/logo-sisadap-pinus.png') }}">
<title>Masuk — SI-Sadap Pinus</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body class="login-page">
<div class="login-wrap">
<section class="login-story">
<a class="login-brand" href="/">
<img src="{{ asset('images/logo-sisadap-pinus.png') }}" alt="Logo SI-Sadap Pinus">
</a>
<span class="eyebrow">KPH BANDUNG SELATAN • PERUM PERHUTANI</span>
<h1>Kelola sadapan,<br>
<em>jaga kelestarian.</em>
</h1>
<p>Platform terpadu untuk pencatatan produksi getah pinus, jadwal quare, mutasi getah, dan monitoring kegiatan sadapan.</p>
<div class="story-points">
<span>♧ Data sadapan terpusat</span>
<span>⌁ Monitoring produksi</span>
<span>▣ Jadwal kerja terarah</span>
</div>
<div class="story-footer">SI-Sadap Pinus <span>•</span> Sistem Informasi Monitoring Sadapan</div>
</section>
<section class="login-panel">
<div class="login-card">
<div class="mobile-logo">
<img src="{{ asset('images/logo-sisadap-pinus.png') }}" alt="">
</div>
<span class="login-kicker">SELAMAT DATANG KEMBALI</span>
<h2>Masuk ke akun</h2>
<p class="login-sub">Gunakan akun yang diberikan oleh Admin KPH.</p>
@if($errors->any())<div class="alert-error">{{ $errors->first() }}</div>
@endif
<form method="POST" action="{{ route('login.store') }}">
@csrf<label>Username atau email</label>
<input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
<label>Kata sandi</label>
<input type="password" name="password" placeholder="Masukkan kata sandi" required>
<div class="login-options">
<label class="check">
<input type="checkbox" name="remember"> Ingat saya</label>
<span>Akses resmi KPH</span>
</div>
<button class="login-button" type="submit">Masuk ke dashboard <span>→</span>
</button>
</form>
<div class="login-help">Butuh akses? Hubungi Admin KPH untuk mendapatkan akun.</div>
</div>
<div class="copyright">© {{ date('Y') }} Perum Perhutani • KPH Bandung Selatan</div>
</section>
</div>
</body>
</html>