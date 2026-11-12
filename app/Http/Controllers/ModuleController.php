<?php

namespace App\Http\Controllers;

use App\Models\MonitoringNote;
use App\Models\ProductionTarget;
use App\Models\QuareSchedule;
use App\Models\RubberMovement;
use App\Models\TappingPlot;
use App\Models\TapRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;

class ModuleController extends Controller
{
    private function plotsQuery(Request $r)
    {
        $q = TappingPlot::query();
        $u = $r->user();
        if ($u->isAsper()) {
            $q->where('bkph', 'Banjaran');
        } else {
            $q->where('rph', $u->rph ?? '')->where('bkph', $u->bkph ?? 'Banjaran');
            if ($u->isAdminWilayah()) {
                $q->where('wilayah', $u->wilayah ?? '');
            }
        }

return $q;
    }

    private function assertWrite(Request $r, string $module): void
    {
        if ($r->user()->isAsper()) {
            abort(403, 'Asper BKPH memiliki akses pemantauan saja.');
        }if ($r->user()->isAdminWilayah() && in_array($module, ['mutasi-getah', 'rencana-realisasi'], true)) {
            abort(403, 'Modul ini dikelola pada tingkat RPH oleh Mandor.');
        }if ($module === 'manajemen-pengguna' && ! $r->user()->canManageUsers()) {
            abort(403);
        }
    }

    private function usersQuery(Request $r)
    {
        $q = User::query();
        $u = $r->user();
        if ($u->isAsper()) {
            return $q->whereIn('role', ['Mandor', 'Admin Wilayah']);
        }if ($u->isMandor()) {
            return $q->where('rph', $u->rph)->where('bkph', $u->bkph)->where('role', 'Admin Wilayah');
        }

return $q->whereKey($u->id);
    }

    public function export(Request $request, string $module)
    {
        $u = $request->user();
        if ($u->isAdminWilayah() && in_array($module, ['mutasi-getah', 'rencana-realisasi'], true)) {
            abort(403);
        }
        $year = max(2020, min(2100, (int) $request->query('year', now()->year)));
        $month = max(1, min(12, (int) $request->query('month', now()->month)));
        $exportPlots = $this->plotsQuery($request);
        if ($u->isAsper() && $request->filled('rph')) {
            $exportPlots->where('rph', $request->query('rph'));
        }
        if (! $u->isAdminWilayah() && $request->filled('tpg')) {
            $exportPlots->where('wilayah', $request->query('tpg'));
        }
        $exportPlotIds = $exportPlots->pluck('id');
        $filename = 'si-sadap-pinus-'.$module.'-'.$year.'-'.$month.'.csv';

        return response()->streamDownload(function () use ($request, $module, $u, $year, $month, $exportPlotIds) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            if (in_array($module, ['profil-sadapan', 'lokasi-penyadap'])) {
                fputcsv($out, ['Kode Petak', 'Nama Penyadap', 'BKPH', 'RPH', 'TPG', 'Jumlah Pohon', 'Luas Ha', 'Status']);
                TappingPlot::whereIn('id', $exportPlotIds)->orderBy('plot_code')->get()->each(fn ($p) => fputcsv($out, [$p->plot_code, $p->name, $p->bkph, $p->rph, $p->wilayah, $p->tree_count, $p->area_ha, $p->is_active ? 'Aktif' : 'Nonaktif']));
            } elseif ($module === 'peludangan') {
                fputcsv($out, ['Tanggal', 'Periode', 'Kode Petak', 'Nama Penyadap', 'Volume Kg', 'Catatan', 'Petugas']);
                TapRecord::with(['plot', 'user'])->whereIn('plot_id', $exportPlotIds)->whereYear('tapped_at', $year)->whereMonth('tapped_at', $month)->orderBy('tapped_at')->get()->each(fn ($v) => fputcsv($out, [$v->tapped_at->format('Y-m-d'), $v->period, $v->plot?->plot_code, $v->plot?->name, $v->volume_kg, $v->notes, $v->user?->name]));
            } elseif ($module === 'jadwal-quare') {
                fputcsv($out, ['Tanggal', 'Kode Petak', 'Nama Penyadap', 'Siklus Quare', 'Status', 'Petugas']);
                QuareSchedule::with(['plot', 'user'])->whereIn('plot_id', $exportPlotIds)->whereYear('scheduled_at', $year)->whereMonth('scheduled_at', $month)->orderBy('scheduled_at')->get()->each(fn ($v) => fputcsv($out, [$v->scheduled_at->format('Y-m-d'), $v->plot?->plot_code, $v->plot?->name, $v->cycle, $v->status, $v->user?->name]));
            } elseif ($module === 'mutasi-getah') {
                fputcsv($out, ['Tanggal', 'Jenis', 'Uraian', 'Volume Kg', 'RPH', 'BKPH']);
                RubberMovement::whereYear('movement_date', $year)->whereMonth('movement_date', $month)->when(! $u->isAsper(), fn ($q) => $q->where('rph', $u->rph)->where('bkph', $u->bkph))->orderBy('movement_date')->get()->each(fn ($v) => fputcsv($out, [$v->movement_date->format('Y-m-d'), $v->direction, $v->description, $v->volume_kg, $v->rph, $v->bkph]));
            } elseif ($module === 'rencana-realisasi') {
                fputcsv($out, ['Tahun', 'Bulan', 'Target NPS Kg', 'Target RO Kg', 'Total Target Kg']);
                ProductionTarget::where('year', $year)->when(! $u->isAsper(), fn ($q) => $q->where('rph', $u->rph)->where('bkph', $u->bkph))->orderBy('month')->get()->each(fn ($v) => fputcsv($out, [$v->year, $v->month, $v->target_nps_kg, $v->target_ro_kg, $v->target_kg]));
            } elseif ($module === 'monitoring') {
                fputcsv($out, ['Tanggal', 'Nama Petugas', 'Jabatan', 'Catatan/Arahan', 'Tanda Tangan']);
                MonitoringNote::with('user')->whereYear('note_date', $year)->when(! $u->isAsper(), fn ($q) => $q->where('rph', $u->rph)->where('bkph', $u->bkph))->orderBy('note_date')->get()->each(fn ($v) => fputcsv($out, [$v->note_date->format('Y-m-d'), $v->user?->name, $v->position, $v->note, $v->signature]));
            } elseif ($module === 'manajemen-pengguna') {
                abort_unless($u->canManageUsers(), 403);
                fputcsv($out, ['Nama', 'Username', 'Email', 'Role', 'RPH', 'TPG', 'Area Kerja']);
                $this->usersQuery($request)->orderBy('name')->get()->each(fn ($v) => fputcsv($out, [$v->name, $v->username, $v->email, $v->role, $v->rph, $v->wilayah, $v->work_area]));
            } else {
                abort(404);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function index(Request $request, string $module)
    {
        $u = $request->user();
        if ($u->isAdminWilayah() && in_array($module, ['mutasi-getah', 'rencana-realisasi'], true)) {
            abort(403, 'Modul ini dikelola pada tingkat RPH oleh Mandor.');
        }
        // Filter choices are derived only from the user's authorized BKPH/RPH scope.
        $scopedPlots = $this->plotsQuery($request);
        $rphOptions = (clone $scopedPlots)->whereNotNull('rph')->distinct()->orderBy('rph')->pluck('rph');
        $selectedRph = $request->query('rph');
        if (! $u->isAsper()) {
            $selectedRph = $u->rph;
        } elseif ($selectedRph && ! $rphOptions->contains($selectedRph)) {
            $selectedRph = null;
        }
        $tpgBase = (clone $scopedPlots);
        if ($selectedRph) {
            $tpgBase->where('rph', $selectedRph);
        }
        $tpgOptions = $tpgBase->whereNotNull('wilayah')->distinct()->orderBy('wilayah')->pluck('wilayah');
        $selectedTpg = $request->query('tpg');
        if ($u->isAdminWilayah()) {
            $selectedTpg = $u->wilayah;
        } elseif ($selectedTpg && ! $tpgOptions->contains($selectedTpg)) {
            $selectedTpg = null;
        }
        $plotsQuery = (clone $scopedPlots);
        if ($selectedRph) {
            $plotsQuery->where('rph', $selectedRph);
        }
        if ($selectedTpg) {
            $plotsQuery->where('wilayah', $selectedTpg);
        }
        $plots = $plotsQuery
            ->orderBy('plot_code')
            ->get();
        $plotIds = $plots->pluck('id');
        $year = max(2020, min(2100, (int) $request->query('year', now()->year)));
        $month = max(1, min(12, (int) $request->query('month', now()->month)));
        $period = (int) $request->query('period', 1);
        if (! in_array($period, [1, 2], true)) {
            $period = 1;
        }
        $daysInMonth = Carbon::create($year, $month, 1)->daysInMonth;
        $startDay = $period === 1 ? 1 : 16;
        $endDay = $period === 1 ? min(15, $daysInMonth) : $daysInMonth;
        $days = range($startDay, $endDay);
        $monthStart = sprintf('%04d-%02d-01', $year, $month);
        $monthEnd = sprintf('%04d-%02d-%02d', $year, $month, $daysInMonth);
        $recordsQuery = TapRecord::with('plot', 'user')->whereIn('plot_id', $plotIds)->whereBetween('tapped_at', [$monthStart, $monthEnd])->where('period', $period);
        $matrixRecords = (clone $recordsQuery)->get();
        $records = (clone $recordsQuery)->latest('tapped_at')->paginate(100)->withQueryString();
        $schedules = QuareSchedule::with('plot', 'user')->whereIn('plot_id', $plotIds)->whereBetween('scheduled_at', [$monthStart, $monthEnd])->orderBy('scheduled_at')->get();
        $movementBase = RubberMovement::with('user')->when(! $u->isAsper(), fn ($q) => $q->where('rph', $u->rph)->where('bkph', $u->bkph))->whereYear('movement_date', $year)->whereMonth('movement_date', $month);
        $movementRows = (clone $movementBase)->orderBy('movement_date')->get();
        $movementGroups = $movementRows->groupBy(fn ($m) => $m->direction.'|'.$m->description)->map(function ($items) {
            $first = $items->first();
            $p1 = $items->filter(fn ($m) => (int) $m->movement_date->format('d') <= 15);
            $p2 = $items->filter(fn ($m) => (int) $m->movement_date->format('d') > 15);

            return (object) ['direction' => $first->direction, 'description' => $first->description, 'period1_date' => $p1->min('movement_date'), 'period1_volume' => (float) $p1->sum('volume_kg'), 'period2_date' => $p2->min('movement_date'), 'period2_volume' => (float) $p2->sum('volume_kg'), 'total' => (float) $items->sum('volume_kg')];
        })->values();
        $movements = (clone $movementBase)->latest('movement_date')->paginate(100)->withQueryString();
        $notes = MonitoringNote::with('user')->when(! $u->isAsper(), fn ($q) => $q->where('rph', $u->rph)->where('bkph', $u->bkph))->whereYear('note_date', $year)->latest('note_date')->paginate(100)->withQueryString();
        $targets = ProductionTarget::when(! $u->isAsper(), fn ($q) => $q->where('rph', $u->rph)->where('bkph', $u->bkph))->where('year', $year)->orderBy('month')->get();
        $users = $this->usersQuery($request)->orderBy('name')->get();
        $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $monthlyActual = [];
        $monthlyTarget = [];
        $monthlyTargetNps = [];
        $monthlyTargetRo = [];
        $monthlyTargetRows = $targets->keyBy('month');

        // Ambil realisasi 12 bulan dalam SATU query, bukan 12 query terpisah.
        $actualRows = TapRecord::query()
            ->whereIn('plot_id', $plotIds)
            ->whereBetween('tapped_at', [
                sprintf('%04d-01-01', $year),
                sprintf('%04d-12-31', $year),
            ])
            ->selectRaw('MONTH(tapped_at) AS month_number')
            ->selectRaw('SUM(volume_kg) AS total_volume')
            ->groupByRaw('MONTH(tapped_at)')
            ->pluck('total_volume', 'month_number');

        for ($m = 1; $m <= 12; $m++) {
            $monthlyTarget[] = (float) $targets->where('month', $m)->sum('target_kg');
            $monthlyTargetNps[] = (float) $targets->where('month', $m)->sum('target_nps_kg');
            $monthlyTargetRo[] = (float) $targets->where('month', $m)->sum('target_ro_kg');
            $monthlyActual[] = (float) ($actualRows[$m] ?? 0);
        }
        $movementIn = RubberMovement::where('direction', 'in')->whereYear('movement_date', $year)->whereMonth('movement_date', $month)->when(! $u->isAsper(), fn ($q) => $q->where('rph', $u->rph)->where('bkph', $u->bkph))->sum('volume_kg');
        $movementOut = RubberMovement::where('direction', 'out')->whereYear('movement_date', $year)->whereMonth('movement_date', $month)->when(! $u->isAsper(), fn ($q) => $q->where('rph', $u->rph)->where('bkph', $u->bkph))->sum('volume_kg');
        $stockOpening = (float) RubberMovement::whereDate('movement_date', '<', $monthStart)->when(! $u->isAsper(), fn ($q) => $q->where('rph', $u->rph)->where('bkph', $u->bkph))->selectRaw("COALESCE(SUM(CASE WHEN direction='in' THEN volume_kg ELSE -volume_kg END),0) as balance")->value('balance');
        // Bentuk peta data sekali agar matriks tidak memfilter seluruh koleksi
        // berulang kali untuk setiap petak dan setiap tanggal.
        $recordMap = [];
        $matrixTotals = array_fill_keys($days, 0.0);

        foreach ($matrixRecords as $record) {
            $date = $record->tapped_at->format('Y-m-d');
            $volume = (float) $record->volume_kg;

            $recordMap[$record->plot_id][$date] =
                ($recordMap[$record->plot_id][$date] ?? 0) + $volume;
            $dayNumber = (int) $record->tapped_at->format('j');
            if (array_key_exists($dayNumber, $matrixTotals)) {
                $matrixTotals[$dayNumber] += $volume;
            }
        }

        $plotMatrix = $plots->map(function ($plot) use ($recordMap, $days, $year, $month) {
            $cells = [];
            foreach ($days as $day) {
                $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
                $cells[$day] = (float) ($recordMap[$plot->id][$date] ?? 0);
            }
            $plot->matrix_cells = $cells;
            $plot->matrix_total = array_sum($cells);

            return $plot;
        });

        $calendarDays = range(1, $daysInMonth);
        $scheduleMap = [];
        foreach ($schedules as $schedule) {
            $date = $schedule->scheduled_at->format('Y-m-d');
            $scheduleMap[$schedule->plot_id][$date] = $schedule;
        }

        $scheduleMatrix = $plots->map(function ($plot) use ($scheduleMap, $calendarDays, $year, $month) {
            $cells = [];
            foreach ($calendarDays as $day) {
                $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
                $cells[$day] = $scheduleMap[$plot->id][$date] ?? null;
            }
            $plot->schedule_cells = $cells;

            return $plot;
        });

        return view('modules.'.$module, compact('module', 'plots', 'rphOptions', 'tpgOptions', 'selectedRph', 'selectedTpg', 'records', 'matrixRecords', 'plotMatrix', 'matrixTotals', 'days', 'calendarDays', 'daysInMonth', 'period', 'schedules', 'scheduleMatrix', 'movements', 'movementRows', 'movementGroups', 'notes', 'targets', 'users', 'months', 'year', 'month', 'monthlyActual', 'monthlyTarget', 'monthlyTargetNps', 'monthlyTargetRo', 'monthlyTargetRows', 'movementIn', 'movementOut', 'stockOpening'));
    }

    public function store(Request $request, string $module)
    {
        $this->assertWrite($request, $module);
        $u = $request->user();
        if (in_array($module, ['profil-sadapan', 'lokasi-penyadap'])) {
            $d = $request->validate(['plot_code' => ['required', 'string', 'max:30', Rule::unique('tapping_plots', 'plot_code')->where('rph', $u->rph)->where('bkph', $u->bkph ?? 'Banjaran')], 'name' => 'required|string|max:120', 'wilayah' => 'required|string|max:100', 'tree_count' => 'required|integer|min:0', 'area_ha' => 'required|numeric|min:0', 'is_active' => 'required|boolean']);
            if ($u->isAdminWilayah()) {
                $d['wilayah'] = $u->wilayah;
            }TappingPlot::create($d + ['rph' => $u->rph, 'bkph' => $u->bkph ?? 'Banjaran']);

            return back()->with('success', 'Data petak dan penyadap ditambahkan.');
        }
        if ($module === 'peludangan') {
            $d = $request->validate(['plot_id' => 'required|exists:tapping_plots,id', 'tapped_at' => 'required|date', 'period' => 'required|in:1,2', 'volume_kg' => 'required|numeric|min:0.1', 'notes' => 'nullable|string|max:500']);
            abort_unless($this->plotsQuery($request)->whereKey($d['plot_id'])->exists(), 403);
            TapRecord::updateOrCreate(['plot_id' => $d['plot_id'], 'tapped_at' => $d['tapped_at'], 'period' => $d['period']], $d + ['user_id' => $u->id]);

            return back()->with('success', 'Volume pemulungan disimpan.');
        }
        if ($module === 'jadwal-quare') {
            $d = $request->validate(['plot_id' => 'required|exists:tapping_plots,id', 'scheduled_at' => 'required|date', 'cycle' => 'required|in:1,2', 'status' => 'required|in:scheduled,done']);
            abort_unless($this->plotsQuery($request)->whereKey($d['plot_id'])->exists(), 403);
            QuareSchedule::updateOrCreate(['plot_id' => $d['plot_id'], 'scheduled_at' => $d['scheduled_at'], 'cycle' => $d['cycle']], $d + ['user_id' => $u->id]);

            return back()->with('success', 'Jadwal quare disimpan.');
        }
        if ($module === 'mutasi-getah') {
            $d = $request->validate(['movement_date' => 'required|date', 'direction' => 'required|in:in,out', 'description' => 'required|string|max:160', 'volume_kg' => 'required|numeric|min:0.1']);
            RubberMovement::create($d + ['user_id' => $u->id, 'rph' => $u->rph, 'bkph' => $u->bkph ?? 'Banjaran']);

            return back()->with('success', 'Mutasi getah dicatat.');
        }
        if ($module === 'monitoring') {
            $d = $request->validate(['note_date' => 'required|date', 'position' => 'required|string|max:100', 'note' => 'required|string|max:2000']);
            MonitoringNote::create($d + ['user_id' => $u->id, 'signature' => $u->name, 'rph' => $u->rph ?? 'Semua RPH', 'bkph' => $u->bkph ?? 'Banjaran']);

            return back()->with('success', 'Catatan monitoring disimpan.');
        }
        if ($module === 'rencana-realisasi') {
            $d = $request->validate(['year' => 'required|integer|min:2020|max:2100', 'month' => 'required|integer|min:1|max:12', 'target_nps_kg' => 'required|numeric|min:0', 'target_ro_kg' => 'required|numeric|min:0']);
            $total = (float) $d['target_nps_kg'] + (float) $d['target_ro_kg'];
            ProductionTarget::updateOrCreate(['year' => $d['year'], 'month' => $d['month'], 'rph' => $u->rph, 'bkph' => $u->bkph ?? 'Banjaran'], ['target_nps_kg' => $d['target_nps_kg'], 'target_ro_kg' => $d['target_ro_kg'], 'target_kg' => $total]);

            return back()->with('success', 'Target produksi diperbarui.');
        }
        if ($module === 'manajemen-pengguna') {
            $role = $u->isAsper() ? 'Mandor' : 'Admin Wilayah';
            $d = $request->validate(['name' => 'required|string|max:120', 'username' => 'required|string|max:60|unique:users,username', 'email' => 'required|email|max:150|unique:users,email', 'password' => 'required|string|min:8', 'rph' => 'nullable|string|max:100', 'wilayah' => 'nullable|string|max:100']);
            if ($u->isAsper()) {
                $d['rph'] = $request->validate(['rph' => 'required|string|max:100'])['rph'];
                $d['wilayah'] = null;
            } else {
                $d['rph'] = $u->rph;
                $d['wilayah'] = $request->validate(['wilayah' => 'required|string|max:100'])['wilayah'];
            }$d['role'] = $role;
            $d['bkph'] = $u->bkph ?? 'Banjaran';
            $d['work_area'] = $role === 'Mandor' ? 'RPH '.$d['rph'] : 'TPG '.$d['wilayah'].' • RPH '.$d['rph'];
            $d['password'] = Hash::make($d['password']);
            User::create($d);

            return back()->with('success', 'Akun '.$role.' berhasil dibuat.');
        }
        abort(404);
    }

    public function update(Request $request, string $module, int $id)
    {
        $this->assertWrite($request, $module);
        $u = $request->user();
        $exportPlotIds = $this->plotsQuery($request)->pluck('id');
        if (in_array($module, ['profil-sadapan', 'lokasi-penyadap'])) {
            $p = $this->plotsQuery($request)->findOrFail($id);
            $d = $request->validate(['plot_code' => ['required', 'string', 'max:30', Rule::unique('tapping_plots', 'plot_code')->where('rph', $u->rph)->where('bkph', $u->bkph ?? 'Banjaran')->ignore($p->id)], 'name' => 'required|string|max:120', 'wilayah' => 'required|string|max:100', 'tree_count' => 'required|integer|min:0', 'area_ha' => 'required|numeric|min:0', 'is_active' => 'required|boolean']);
            if ($u->isAdminWilayah()) {
                $d['wilayah'] = $u->wilayah;
            }$p->update($d);

            return back()->with('success', 'Data petak diperbarui.');
        }
        if ($module === 'peludangan') {
            $x = TapRecord::whereIn('plot_id', $exportPlotIds)->findOrFail($id);
            $d = $request->validate(['plot_id' => 'required|exists:tapping_plots,id', 'tapped_at' => 'required|date', 'period' => 'required|in:1,2', 'volume_kg' => 'required|numeric|min:0.1', 'notes' => 'nullable|string|max:500']);
            abort_unless($this->plotsQuery($request)->whereKey($d['plot_id'])->exists(), 403);
            $x->update($d);

            return back()->with('success', 'Catatan pemulungan diperbarui.');
        }
        if ($module === 'jadwal-quare') {
            $x = QuareSchedule::whereIn('plot_id', $exportPlotIds)->findOrFail($id);
            $d = $request->validate(['plot_id' => 'required|exists:tapping_plots,id', 'scheduled_at' => 'required|date', 'cycle' => 'required|in:1,2', 'status' => 'required|in:scheduled,done']);
            abort_unless($this->plotsQuery($request)->whereKey($d['plot_id'])->exists(), 403);
            $x->update($d);

            return back()->with('success', 'Jadwal quare diperbarui.');
        }
        if ($module === 'mutasi-getah') {
            $x = RubberMovement::when(! $u->isAsper(), fn ($q) => $q->where('rph', $u->rph)->where('bkph', $u->bkph))->findOrFail($id);
            $x->update($request->validate(['movement_date' => 'required|date', 'direction' => 'required|in:in,out', 'description' => 'required|string|max:160', 'volume_kg' => 'required|numeric|min:0.1']));

            return back()->with('success', 'Mutasi diperbarui.');
        }
        if ($module === 'monitoring') {
            $x = MonitoringNote::when(! $u->isAsper(), fn ($q) => $q->where('rph', $u->rph)->where('bkph', $u->bkph))->findOrFail($id);
            $x->update($request->validate(['note_date' => 'required|date', 'position' => 'required|string|max:100', 'note' => 'required|string|max:2000']));

            return back()->with('success', 'Catatan monitoring diperbarui.');
        }
        if ($module === 'rencana-realisasi') {
            $x = ProductionTarget::when(! $u->isAsper(), fn ($q) => $q->where('rph', $u->rph)->where('bkph', $u->bkph))->findOrFail($id);
            $d = $request->validate(['year' => 'required|integer|min:2020|max:2100', 'month' => 'required|integer|min:1|max:12', 'target_nps_kg' => 'required|numeric|min:0', 'target_ro_kg' => 'required|numeric|min:0']);
            $d['target_kg'] = (float) $d['target_nps_kg'] + (float) $d['target_ro_kg'];
            $x->update($d);

            return back()->with('success', 'Target diperbarui.');
        }
        if ($module === 'manajemen-pengguna') {
            $x = $this->usersQuery($request)->findOrFail($id);
            abort_if($u->isAsper() && $x->role !== 'Mandor', 403, 'Asper hanya dapat mengubah akun Mandor.');
            $d = $request->validate(['name' => 'required|string|max:120', 'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($x->id)], 'username' => ['required', Rule::unique('users', 'username')->ignore($x->id)], 'password' => 'nullable|string|min:8', 'wilayah' => 'nullable|string|max:100', 'rph' => 'nullable|string|max:100']);
            $x->name = $d['name'];
            $x->email = $d['email'];
            $x->username = $d['username'];
            if (! empty($d['password'])) {
                $x->password = Hash::make($d['password']);
            }if ($u->isAsper() && $x->role === 'Mandor') {
                $x->rph = $d['rph'] ?? $x->rph;
                $x->work_area = 'RPH '.$x->rph;
            } elseif ($u->isMandor()) {
                $x->wilayah = $d['wilayah'] ?? $x->wilayah;
                $x->work_area = 'TPG '.$x->wilayah.' • RPH '.$x->rph;
            } $x->save();

            return back()->with('success', 'Akun diperbarui.');
        }
        abort(404);
    }

    public function destroy(Request $request, string $module, int $id)
    {
        $this->assertWrite($request, $module);
        $u = $request->user();
        $exportPlotIds = $this->plotsQuery($request)->pluck('id');
        if (in_array($module, ['profil-sadapan', 'lokasi-penyadap'])) {
            $this->plotsQuery($request)->findOrFail($id)->delete();
        } elseif ($module === 'peludangan') {
            TapRecord::whereIn('plot_id', $exportPlotIds)->findOrFail($id)->delete();
        } elseif ($module === 'jadwal-quare') {
            QuareSchedule::whereIn('plot_id', $exportPlotIds)->findOrFail($id)->delete();
        } elseif ($module === 'mutasi-getah') {
            RubberMovement::when(! $u->isAsper(), fn ($q) => $q->where('rph', $u->rph)->where('bkph', $u->bkph))->findOrFail($id)->delete();
        } elseif ($module === 'monitoring') {
            MonitoringNote::when(! $u->isAsper(),fn ($q) => $q->where('rph',$u->rph)->where('bkph',$u->bkph))->findOrFail($id)->delete();
        } elseif ($module === 'rencana-realisasi') {
            ProductionTarget::when(! $u->isAsper(),fn ($q) => $q->where('rph',$u->rph)->where('bkph',$u->bkph))->findOrFail($id)->delete();
        } elseif ($module === 'manajemen-pengguna') {
            $x = $this->usersQuery($request)->findOrFail($id);
            abort_if($u->isAsper() && $x->role !== 'Mandor',403,'Asper hanya dapat menghapus akun Mandor.');
            abort_if($u->isMandor() && $x->role !== 'Admin Wilayah',403,'Mandor hanya dapat menghapus akun Admin Wilayah.');
            abort_if($x->id === $u->id,422,'Akun yang sedang digunakan tidak dapat dihapus.');
            $x->delete();
        } else {
            abort(404);
        }

        return back()->with('success','Data berhasil dihapus.');
    }
}
