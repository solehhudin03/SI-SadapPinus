<?php

namespace App\Http\Controllers;

use App\Models\TapRecord;
use App\Models\TappingPlot;
use App\Models\QuareSchedule;
use App\Models\ProductionTarget;
use App\Models\MonitoringNote;
use App\Models\RubberMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $u = $request->user();

        $month = now()->month;
        $year = now()->year;

        // =====================================
        // 1. FILTER DATA BERDASARKAN HAK AKSES
        // =====================================

        $pq = TappingPlot::query();

        if (!$u->isAsper()) {
            $pq->where('rph', $u->rph)
               ->where('bkph', $u->bkph);

            if ($u->isAdminWilayah()) {
                $pq->where('wilayah', $u->wilayah);
            }
        }

        $plots = (clone $pq)
            ->where('is_active', true)
            ->count();

        $trees = (clone $pq)
            ->where('is_active', true)
            ->sum('tree_count');

        $plotIds = (clone $pq)->pluck('id');

        // =====================================
        // 2. REALISASI PRODUKSI BULAN BERJALAN
        // =====================================

        $realization = TapRecord::whereIn('plot_id', $plotIds)
            ->whereYear('tapped_at', $year)
            ->whereMonth('tapped_at', $month)
            ->sum('volume_kg');

        // =====================================
        // 3. TARGET PRODUKSI
        // =====================================

        $tq = ProductionTarget::where('year', $year)
            ->where('month', $month);

        if (!$u->isAsper()) {
            $tq->where('rph', $u->rph)
               ->where('bkph', $u->bkph);
        }

        $target = $tq->sum('target_kg');

        // =====================================
        // 4. TRANSAKSI PEMULUNGAN TERBARU
        // =====================================

        $recent = TapRecord::with('plot')
            ->whereIn('plot_id', $plotIds)
            ->whereYear('tapped_at', $year)
            ->whereMonth('tapped_at', $month)
            ->latest('tapped_at')
            ->take(8)
            ->get();

        // =====================================
        // 5. JADWAL QUARE BULAN BERJALAN
        // =====================================

        $scheduleQuery = QuareSchedule::whereIn(
            'plot_id',
            $plotIds
        )
        ->whereYear('scheduled_at', $year)
        ->whereMonth('scheduled_at', $month);

        // Jumlah seluruh jadwal Quare
        $scheduleTotal = (clone $scheduleQuery)->count();

        // Jumlah jadwal yang sudah terlaksana
        $scheduleCompleted = (clone $scheduleQuery)
            ->where('status', 'done')
            ->count();

        // Daftar jadwal yang ditampilkan di dashboard
        $schedules = (clone $scheduleQuery)
            ->with('plot')
            ->orderBy('scheduled_at')
            ->take(6)
            ->get();

        // =====================================
        // 6. CATATAN MONITORING
        // =====================================

        $notesQuery = MonitoringNote::query();

        if (!$u->isAsper()) {
            $notesQuery->where('rph', $u->rph)
                       ->where('bkph', $u->bkph);
        }

        $notes = $notesQuery
            ->latest()
            ->take(4)
            ->get();

        // =====================================
        // 7. DATA GRAFIK TARGET VS REALISASI
        // =====================================

        $labels = [];
        $actual = [];
        $targets = [];

        for ($m = 1; $m <= 12; $m++) {

            $labels[] = Carbon::create($year, $m, 1)
                ->translatedFormat('M');

            // Realisasi bulanan
            $actual[] = (float) TapRecord::whereIn(
                'plot_id',
                $plotIds
            )
            ->whereYear('tapped_at', $year)
            ->whereMonth('tapped_at', $m)
            ->sum('volume_kg');

            // Target bulanan
            $q = ProductionTarget::where('year', $year)
                ->where('month', $m);

            if (!$u->isAsper()) {
                $q->where('rph', $u->rph)
                  ->where('bkph', $u->bkph);
            }

            $targets[] = (float) $q->sum('target_kg');
        }

        // =====================================
        // 8. MUTASI GETAH
        // =====================================

        $movementQuery = RubberMovement::query();

        if (!$u->isAsper()) {
            $movementQuery->where('rph', $u->rph)
                           ->where('bkph', $u->bkph);
        }

        $totalIn = (clone $movementQuery)
            ->where('direction', 'in')
            ->sum('volume_kg');

        $totalOut = (clone $movementQuery)
            ->where('direction', 'out')
            ->sum('volume_kg');

        // =====================================
        // 9. KIRIM DATA KE DASHBOARD
        // =====================================

        return view('dashboard', compact(
            'plots',
            'trees',
            'realization',
            'target',
            'recent',
            'schedules',
            'notes',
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
