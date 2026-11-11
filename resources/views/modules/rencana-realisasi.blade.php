@extends('layouts.app')
@section('title','Rencana & Realisasi')
@section('content')
<div class="page-heading">
<div>
<span class="eyebrow">KINERJA PRODUKSI</span>
<h1>Rencana & Realisasi Produksi</h1>
<p>Target produksi dibandingkan realisasi pemulungan per bulan, dalam kilogram.</p>
</div>
</div>
<div class="toolbar-actions">
<a class="secondary-button" href="{{ route('module.export',['module'=>$module,'year'=>$year]) }}">Ekspor Excel</a>
</div>
<form method="GET" class="filter-bar">
<label>Tahun <input type="number" name="year" min="2020" max="2100" value="{{ $year }}">
</label>
<button class="secondary-button">Tampilkan</button>
</form>
@if(auth()->user()->canManageOperations())
<section class="panel form-panel">
<div class="panel-head">
<div>
<h3>Atur Target Produksi</h3>
<p>Target disimpan per bulan untuk cakupan RPH Anda.</p>
</div>
</div>
<form method="POST" action="{{ route('module.store',['module'=>$module]) }}" class="data-form">
@csrf
<div class="field">
<label>Tahun</label>
<input type="number" name="year" min="2020" max="2100" value="{{ $year }}" required>
</div>
<div class="field">
<label>Bulan</label>
<select name="month">
@foreach($months as $i=>$m)<option value="{{ $i+1 }}">{{ $m }}</option>
@endforeach
</select>
</div>
<div class="field">
<label>Target NPS (kg)</label>
<input type="number" name="target_nps_kg" min="0" step="0.1" required>
</div>
<div class="field">
<label>Target RO (kg)</label>
<input type="number" name="target_ro_kg" min="0" step="0.1" required>
</div>
<div class="field">
<button class="primary-button">Simpan target</button>
</div>
</form>
</section>
@endif
@php($grandTarget=array_sum($monthlyTarget)) @php($grandActual=array_sum($monthlyActual)) @php($grandPct=$grandTarget>0?round($grandActual/$grandTarget*100):0)
<div class="stats-grid">
<article class="stat-card">
<small>Target Tahunan</small>
<strong>{{ number_format($grandTarget,0,',','.') }} <i>kg</i>
</strong>
</article>
<article class="stat-card">
<small>Realisasi Tahunan</small>
<strong>{{ number_format($grandActual,0,',','.') }} <i>kg</i>
</strong>
</article>
<article class="stat-card">
<small>Capaian Tahunan</small>
<strong>{{ $grandPct }}%</strong>
<span class="stat-note">Realisasi dibanding target</span>
</article>
</div>
<section class="panel">
<div class="panel-head">
<div>
<h3>Target vs Realisasi {{ $year }}</h3>
<p>Realisasi dihitung otomatis dari transaksi pemulungan yang tercatat.</p>
</div>
</div>
<div class="chart-bars" role="img" aria-label="Grafik target dan realisasi produksi bulanan">
@foreach($months as $i=>$m)@php($max=max(1,$monthlyTarget[$i]??0,$monthlyActual[$i]??0))<div class="chart-month">
<div class="chart-columns">
<span class="chart-bar target-bar" style="height:{{ max(2,($monthlyTarget[$i]??0)/$max*100) }}%" title="Target {{ number_format($monthlyTarget[$i]??0,1) }} kg">
</span>
<span class="chart-bar actual-bar" style="height:{{ max(2,($monthlyActual[$i]??0)/$max*100) }}%" title="Realisasi {{ number_format($monthlyActual[$i]??0,1) }} kg">
</span>
</div>
<small>{{ substr($m,0,3) }}</small>
</div>
@endforeach
</div>
<div class="chart-legend">
<span>
<i class="legend-target">
</i> Target</span>
<span>
<i class="legend-actual">
</i> Realisasi</span>
</div>
</section>
<section class="panel">
<div class="panel-head">
<div>
<h3>Tabel Rencana & Realisasi Bulanan</h3>
<p>Seluruh bulan tetap ditampilkan meskipun target belum diisi.</p>
</div>
</div>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Bulan</th>
<th>Target NPS (kg)</th>
<th>Target RO (kg)</th>
<th>Total Target (kg)</th>
<th>Realisasi Periode I (kg)</th>
<th>Realisasi Periode II (kg)</th>
<th>Jumlah Realisasi (kg)</th>
<th>Capaian</th>
@if(auth()->user()->canManageOperations())<th>Aksi</th>
@endif
</tr>
</thead>
<tbody>
@foreach($months as $i=>$m)@php($targetRow=$monthlyTargetRows->get($i+1))@php($actual=$monthlyActual[$i]??0)@php($target=$monthlyTarget[$i]??0)@php($p1=\App\Models\TapRecord::whereIn('plot_id',$plots->pluck('id'))->whereYear('tapped_at',$year)->whereMonth('tapped_at',$i+1)->where('period',1)->sum('volume_kg'))@php($p2=\App\Models\TapRecord::whereIn('plot_id',$plots->pluck('id'))->whereYear('tapped_at',$year)->whereMonth('tapped_at',$i+1)->where('period',2)->sum('volume_kg'))@php($pct=$target>0?round($actual/$target*100):0)
<tr>
<td>
<b>{{ strtoupper($m) }}</b>
</td>
<td>{{ number_format($monthlyTargetNps[$i]??0,0,',','.') }}</td>
<td>{{ number_format($monthlyTargetRo[$i]??0,0,',','.') }}</td>
<td>{{ number_format($target,0,',','.') }}</td>
<td>{{ number_format($p1,1,',','.') }}</td>
<td>{{ number_format($p2,1,',','.') }}</td>
<td>
<b>{{ number_format($actual,1,',','.') }}</b>
</td>
<td>
<span class="status {{ $pct>=100?'done':'' }}">{{ $target>0?$pct.'%':'—' }}</span>
</td>
@if(auth()->user()->canManageOperations())<td>
@if($targetRow)<details>
<summary>Kelola</summary>
<form method="POST" action="{{ route('module.update',['module'=>$module,'id'=>$targetRow->id]) }}" class="inline-edit">
@csrf @method('PUT')<label>Tahun</label>
<input type="number" name="year" value="{{ $year }}">
<label>Bulan</label>
<input type="number" name="month" min="1" max="12" value="{{ $i+1 }}">
<label>Target NPS kg</label>
<input type="number" name="target_nps_kg" step="0.1" value="{{ $targetRow->target_nps_kg }}">
<label>Target RO kg</label>
<input type="number" name="target_ro_kg" step="0.1" value="{{ $targetRow->target_ro_kg }}">
<button class="primary-button small">Simpan</button>
</form>
<form method="POST" action="{{ route('module.destroy',['module'=>$module,'id'=>$targetRow->id]) }}" onsubmit="return confirm('Hapus target bulan ini?')">
@csrf @method('DELETE')<button class="danger-button small">Hapus</button>
</form>
</details>
@else
<span class="muted">Belum diatur</span>
@endif
</td>
@endif
</tr>
@endforeach
</tbody>
<tfoot>
<tr>
<th>JUMLAH</th>
<th>—</th>
<th>—</th>
<th>{{ number_format($grandTarget,0,',','.') }}</th>
<th colspan="2">—</th>
<th>{{ number_format($grandActual,1,',','.') }}</th>
<th>{{ $grandPct }}%</th>
@if(auth()->user()->canManageOperations())<th>
</th>
@endif
</tr>
</tfoot>
</table>
</div>
</section>
@endsection
