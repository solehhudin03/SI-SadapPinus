<div class="filter-field">
<label for="filter-rph">RPH</label>
<select id="filter-rph" name="rph" @if(!auth()->user()->isAsper()) disabled @endif>
<option value="">Semua RPH</option>
@foreach($rphOptions as $option)<option value="{{ $option }}" @selected(($selectedRph ?? request('rph')) === $option)>{{ $option }}</option>
@endforeach
</select>
@if(!auth()->user()->isAsper())<input type="hidden" name="rph" value="{{ $selectedRph }}">
@endif
</div>
<div class="filter-field">
<label for="filter-tpg">TPG</label>
<select id="filter-tpg" name="tpg" @if(auth()->user()->isAdminWilayah()) disabled @endif>
<option value="">Semua TPG</option>
@foreach($tpgOptions as $option)<option value="{{ $option }}" @selected(($selectedTpg ?? request('tpg')) === $option)>{{ $option }}</option>
@endforeach
</select>
@if(auth()->user()->isAdminWilayah())<input type="hidden" name="tpg" value="{{ $selectedTpg }}">
@endif
</div>