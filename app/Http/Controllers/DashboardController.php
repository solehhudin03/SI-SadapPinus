<?php

namespace App\Http\Controllers;

use App\Models\TapRecord;
use App\Models\TappingPlot;
use App\Models\QuareSchedule;
use App\Models\ProductionTarget;
use App\Models\RubberMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $u = $request->user();
        $now = now();
        $year = $now->year;
        $month = $now->month;

        $yearStart = $now->copy()->startOfYear();
        $nextYearStart = $yearStart->copy()->addYear();
        $monthStart = $now->copy()->startOfMonth();
        $nextMonthStart = $monthStart->copy()->addMonth();

        // Batasi data petak sesuai hak akses pengguna.
        $plotQuery = TappingPlot::query();

        if (! $u->isAsper()) {
            $plotQuery->where('rph', $u->rph)
                ->where('bkph', $u->bkph);

            if ($u->isAdminWilayah()) {
                $plotQuery->where('wilayah', $u->wilayah);
            }
        }

        $activePlotQuery = (clone $plotQuery)->where('is_active', true);

        $plots = (clone $activePlotQuery)->count();
        $trees = (clone $activePlotQuery)->sum('tree_count');
        $plotIds = (clone $plotQuery)->select('id')->pluck('id');

        // Ambil realisasi setahun sekali, lalu kelompokkan per bulan.
        // Rentang tanggal lebih ramah indeks daripada YEAR()/MONTH() pada kolom.
        $actualByMonth = array_fill(1, 12, 0.0);

        $actualRows = TapRecord::query()
            ->whereIn('plot_id', $plotIds)
            ->where('tapped_at', '>=', $yearStart->toDateString())
            ->where('tapped_at', '<', $nextYearStart->toDateString())
            ->selectRaw('MONTH(tapped_at) as month_number, SUM(volume_kg) as total_volume')
            ->groupByRaw('MONTH(tapped_at)')
            ->get();

        foreach ($actualRows as $row) {
            $actualByMonth[(int) $row->month_number] = (float) $row->total_volume;
        }

        $actual = [];
        $labels = [];

        for ($m = 1; $m <= 12; $m++) {
            $labels[] = Carbon::create($year, $m, 1)->translatedFormat('M');
            $actual[] = $actualByMonth[$m];
        }

        $realization = $actualByMonth[$month];

        // Ambil seluruh target tahun berjalan dalam satu query.
        $targetQuery = ProductionTarget::query()->where('year', $year);

        if (! $u->isAsper()) {
            $targetQuery->where('rph', $u->rph)
                ->where('bkph', $u->bkph);
        }

        $targetByMonth = array_fill(1, 12, 0.0);

        foreach ($targetQuery->get(['month', 'target_kg']) as $row) {
            $targetByMonth[(int) $row->month] = (float) $row->target_kg;
        }

        $targets = [];
        for ($m = 1; $m <= 12; $m++) {
            $targets[] = $targetByMonth[$m];
        }

        $target = $targetByMonth[$month];

        // Data pemulungan bulan berjalan.
        $recent = TapRecord::with('plot')
            ->whereIn('plot_id', $plotIds)
            ->where('tapped_at', '>=', $monthStart->toDateString())
            ->where('tapped_at', '<', $nextMonthStart->toDateString())
            ->latest('tapped_at')
            ->take(8)
            ->get();

        // Statistik jadwal quare dihitung sekaligus.
        $scheduleQuery = QuareSchedule::query()
            ->whereIn('plot_id', $plotIds)
            ->where('scheduled_at', '>=', $monthStart->toDateString())
            ->where('scheduled_at', '<', $nextMonthStart->toDateString());

        $scheduleStats = (clone $scheduleQuery)
            ->selectRaw(
                'COUNT(*) as total, SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as completed',
                ['done']
            )
            ->first();

        $scheduleTotal = (int) ($scheduleStats->total ?? 0);
        $scheduleCompleted = (int) ($scheduleStats->completed ?? 0);

        $schedules = (clone $scheduleQuery)
            ->with('plot')
            ->orderBy('scheduled_at')
            ->take(6)
            ->get();

        // Total mutasi masuk dan keluar dalam satu query.
        $movementQuery = RubberMovement::query();

        if (! $u->isAsper()) {
            $movementQuery->where('rph', $u->rph)
                ->where('bkph', $u->bkph);
        }

        $movementStats = $movementQuery
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN direction = ? THEN volume_kg ELSE 0 END), 0) as total_in,
                 COALESCE(SUM(CASE WHEN direction = ? THEN volume_kg ELSE 0 END), 0) as total_out',
                ['in', 'out']
            )
            ->first();

        $totalIn = (float) ($movementStats->total_in ?? 0);
        $totalOut = (float) ($movementStats->total_out ?? 0);

        return view('dashboard', compact(
            'plots',
            'trees',
            'realization',
            'target',
            'recent',
            'schedules',
            'labels',
            'actual',
            'targets',
            'totalIn',
            'totalOut',
            'scheduleTotal',
            'scheduleCompleted'
        ));
    }
}
