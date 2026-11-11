@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="page-heading">
<div>
<span class="eyebrow">RINGKASAN OPERASIONAL • {{ auth()->user()->bkph ?? 'Banjaran' }}</span>
<h1>Dashboard</h1>
<p>Monitoring produksi getah pinus, target, realisasi, dan kegiatan lapangan.</p>
</div>
<div class="date-chip">◷ {{ now()->translatedFormat('l, d F Y') }}</div>
</div>
<div class="stats-grid">
 <article class="stat-card">
<small>Petak Sadapan Aktif</small>
<strong>{{ number_format($plots,0,',','.') }}</strong>
<span class="stat-note">Petak dalam cakupan akses</span>
</article>
 <article class="stat-card">
<small>Jumlah Pohon Disadap</small>
<strong>{{ number_format($trees,0,',','.') }}</strong>
<span class="stat-note">Total pohon terdata</span>
</article>
 @if(!auth()->user()->isAdminWilayah())<article class="stat-card">
<small>Target Produksi Bulan Ini</small>
<strong>{{ number_format($target,0,',','.') }} <i>kg</i>
</strong>
<span class="stat-note">{{ now()->translatedFormat('F Y') }}</span>
</article>
@endif
 <article class="stat-card">
<small>Realisasi s.d. Hari Ini</small>
<strong>{{ number_format($realization,0,',','.') }} <i>kg</i>
</strong>
<span class="stat-note">{{ !auth()->user()->isAdminWilayah() && $target>0?round($realization/$target*100).'%' : 'Cakupan wilayah Anda' }}</span>
</article>
</div>
@if(!auth()->user()->isAdminWilayah())<section class="panel workflow-panel">
<div class="panel-head">
<div>
<h3>Alur Kegiatan Sadapan — {{ now()->translatedFormat('F Y') }}</h3>
<p>Ringkasan proses utama kegiatan sadapan.</p>
</div>
</div>
<div class="workflow-grid">
<article>
<span>01</span>
<small>Pembaharuan Quare</small>
<strong>{{ $scheduleCompleted }} / {{ $scheduleTotal }}</strong>
<em>jadwal terlaksana</em>
</article>
<article>
<span>02</span>
<small>Pemulungan Getah</small>
<strong>{{ number_format($realization,0,',','.') }} kg</strong>
<em>realisasi bulan berjalan</em>
</article>
<article>
<span>03</span>
<small>Penerimaan & Penimbangan</small>
<strong>{{ number_format($totalIn,0,',','.') }} kg</strong>
<em>total penerimaan tercatat</em>
</article>
<article>
<span>04</span>
<small>Kepok & Angkut ke PGT</small>
<strong>{{ number_format($totalOut,0,',','.') }} kg</strong>
<em>total pengeluaran tercatat</em>
</article>
</div>
</section>
@endif
<div class="content-grid">
<section class="panel wide-panel">
<div class="panel-head">
<div>
<h3>Target vs Realisasi Produksi</h3>
<p>Perbandingan produksi bulanan tahun {{ now()->year }} (kg)</p>
</div>
</div>
<div class="chart-bars" role="img" aria-label="Grafik target dan realisasi produksi bulanan">
@foreach($labels as $i=>$label)@php($max=max(1,$targets[$i]??0,$actual[$i]??0))<div class="chart-month">
<div class="chart-columns">
@if(!auth()->user()->isAdminWilayah())<span class="chart-bar target-bar" style="height:{{ max(2,($targets[$i]??0)/$max*100) }}%" title="Target {{ number_format($targets[$i]??0,1) }} kg">
</span>
@endif
<span class="chart-bar actual-bar" style="height:{{ max(2,($actual[$i]??0)/$max*100) }}%" title="Realisasi {{ number_format($actual[$i]??0,1) }} kg">
</span>
</div>
<small>{{ $label }}</small>
</div>
@endforeach
</div>
<div class="chart-legend">
@if(!auth()->user()->isAdminWilayah())<span>
<i class="legend-target">
</i> Target</span>
@endif
<span>
<i class="legend-actual">
</i> Realisasi</span>
</div>
</section>
@if(!auth()->user()->isAdminWilayah())<section class="panel">
<div class="panel-head">
<div>
<h3>Posisi Persediaan Getah</h3>
<p>Akumulasi penerimaan dan pengeluaran</p>
</div>
</div>
<div class="stat-card">
<small>Total Penerimaan</small>
<strong>{{ number_format($totalIn,1,',','.') }} kg</strong>
</div>
<div class="stat-card" style="margin-top:12px">
<small>Total Pengeluaran</small>
<strong>{{ number_format($totalOut,1,',','.') }} kg</strong>
</div>
<div class="stat-card" style="margin-top:12px">
<small>Estimasi Sisa</small>
<strong>{{ number_format($totalIn-$totalOut,1,',','.') }} kg</strong>
</div>
</section>
@endif
</div>
<div class="content-grid lower-grid">
<section class="panel">
<div class="panel-head">
<div>
<h3>Pemulungan Terakhir</h3>
<p>Catatan pencatatan terbaru</p>
</div>
<a class="text-link" href="{{ url('/peludangan') }}">Lihat semua →</a>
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
</tr>
</thead>
<tbody>
@forelse($recent as $r)<tr>
<td>{{ $r->tapped_at->format('d/m/Y') }}</td>
<td>
<b>{{ $r->plot->plot_code }}</b>
</td>
<td>{{ $r->plot->name }}</td>
<td>{{ $r->period }}</td>
<td>
<b>{{ number_format($r->volume_kg,1,',','.') }} kg</b>
</td>
</tr>
@empty
<tr>
<td colspan="5" class="empty">Belum ada data pemulungan.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</section>
<section class="panel">
<div class="panel-head">
<div>
<h3>Jadwal Quare</h3>
<p>Agenda pembaharuan terdekat</p>
</div>
<a class="text-link" href="{{ url('/jadwal-quare') }}">Semua →</a>
</div>
@forelse($schedules as $s)<div class="activity-item">
<div class="activity-date">
<b>{{ $s->scheduled_at->format('d') }}</b>
<small>{{ $s->scheduled_at->format('M') }}</small>
</div>
<div>
<b>Petak {{ $s->plot->plot_code }}</b>
<small>{{ $s->plot->name }} • Quare {{ $s->cycle }}</small>
</div>
<span class="status {{ $s->status==='done'?'done':'' }}">{{ $s->status==='done'?'Selesai':'Terjadwal' }}</span>
</div>
@empty
<div class="empty">Belum ada jadwal quare.</div>
@endforelse
</section>
</div>

@endsection
