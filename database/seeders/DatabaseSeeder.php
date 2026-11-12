<?php

namespace Database\Seeders;

use App\Models\MonitoringNote;
use App\Models\ProductionTarget;
use App\Models\QuareSchedule;
use App\Models\RubberMovement;
use App\Models\TappingPlot;
use App\Models\TapRecord;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. MEMBUAT AKUN PENGGUNA
        |--------------------------------------------------------------------------
        */

        $asper = User::updateOrCreate(
            ['email' => 'asper@banjaran.local'],
            [
                'name' => 'Hendra Gunawan',
                'username' => 'asper',
                'password' => Hash::make('password'),
                'role' => 'Asper BKPH',
                'work_area' => 'BKPH Banjaran',
                'bkph' => 'Banjaran',
                'rph' => null,
                'wilayah' => null,
            ]
        );

        $mandor = User::updateOrCreate(
            ['email' => 'mandor@cibeet.local'],
            [
                'name' => 'Agus Firmansyah',
                'username' => 'mandor',
                'password' => Hash::make('password'),
                'role' => 'Mandor',
                'work_area' => 'RPH Cibeet',
                'bkph' => 'Banjaran',
                'rph' => 'Cibeet',
                'wilayah' => null,
            ]
        );

        $adminWilayah = User::updateOrCreate(
            ['email' => 'admin.wilayah@cibeet.local'],
            [
                'name' => 'Dede Rahmat',
                'username' => 'adminwilayah',
                'password' => Hash::make('password'),
                'role' => 'Admin Wilayah',
                'work_area' => 'Wilayah 1 • RPH Cibeet',
                'bkph' => 'Banjaran',
                'rph' => 'Cibeet',
                'wilayah' => 'Wilayah 1',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | 2. ID USER DINAMIS
        |--------------------------------------------------------------------------
        */

        // Jangan menggunakan ID user manual seperti angka 2.
        // Gunakan ID Mandor yang benar-benar tersimpan di database.

        $userId = $mandor->id;

        /*
        |--------------------------------------------------------------------------
        | 3. DATA PETAK SADAP
        |--------------------------------------------------------------------------
        */

        $names = [
            'Asep Saepudin',
            'Dede Rahmat',
            'Ujang Sumarna',
            'Eman Sulaeman',
            'Cecep Hidayat',
            'Yayan Nurdin',
            'Maman Suherman',
            'Iwan Setiawan',
            'Dadang Kurnia',
            'Enjang Permana',
            'Tatang Sukarna',
            'Oman Abdurahman',
        ];

        $codes = [
            '42A', '42B', '43A', '43C',
            '44A', '44B', '45A', '45B',
            '46A', '46C', '47A', '47B',
        ];

        foreach ($names as $i => $name) {

            $wilayah = 'Wilayah ' . (intdiv($i, 4) + 1);

            TappingPlot::updateOrCreate(
                ['plot_code' => $codes[$i]],
                [
                    'name' => $name,
                    'rph' => 'Cibeet',
                    'bkph' => 'Banjaran',
                    'wilayah' => $wilayah,
                    'tree_count' => 1200 + ($i * 75),
                    'area_ha' => 8.5 + ($i * 0.4),
                    'is_active' => true,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 4. TARGET PRODUKSI DAN CATATAN PENYADAPAN
        |--------------------------------------------------------------------------
        */

        $year = now()->year;
        $currentMonth = now()->month;

        for ($m = 1; $m <= 12; $m++) {

            $target = 3700 + ($m * 75);

            ProductionTarget::updateOrCreate(
                [
                    'year' => $year,
                    'month' => $m,
                    'rph' => 'Cibeet',
                    'bkph' => 'Banjaran',
                ],
                [
                    'target_kg' => $target,
                    'target_nps_kg' => round($target * 0.6, 2),
                    'target_ro_kg' => round($target * 0.4, 2),
                ]
            );

            foreach ($codes as $i => $code) {

                $plot = TappingPlot::where('plot_code', $code)->first();

                if (!$plot) {
                    continue;
                }

                if ($m <= $currentMonth) {

                    $daysInMonth = cal_days_in_month(
                        CAL_GREGORIAN,
                        $m,
                        $year
                    );

                    $day = min(
                        5 + ($i % 5) * 2,
                        $daysInMonth
                    );

                    TapRecord::firstOrCreate(
                        [
                            'plot_id' => $plot->id,
                            'tapped_at' => sprintf(
                                '%04d-%02d-%02d',
                                $year,
                                $m,
                                $day
                            ),
                            'period' => 1,
                        ],
                        [
                            'user_id' => $userId,
                            'volume_kg' => 28 + ($i * 2) + ($m % 4) * 3,
                            'notes' => 'Data contoh',
                        ]
                    );

                    if ($m < $currentMonth) {

                        $day2 = min(
                            18 + ($i % 5) * 2,
                            $daysInMonth
                        );

                        TapRecord::firstOrCreate(
                            [
                                'plot_id' => $plot->id,
                                'tapped_at' => sprintf(
                                    '%04d-%02d-%02d',
                                    $year,
                                    $m,
                                    $day2
                                ),
                                'period' => 2,
                            ],
                            [
                                'user_id' => $userId,
                                'volume_kg' => 30 + ($i * 2) + ($m % 3) * 4,
                                'notes' => 'Data contoh',
                            ]
                        );
                    }
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 5. JADWAL PEMBAHARUAN QUARE
        |--------------------------------------------------------------------------
        */

        $firstPlot = TappingPlot::where('plot_code', '42A')->first();

        if ($firstPlot) {

            foreach ([3, 8, 13, 18, 23, 28] as $day) {

                $daysInMonth = cal_days_in_month(
                    CAL_GREGORIAN,
                    now()->month,
                    now()->year
                );

                if ($day <= $daysInMonth) {

                    $scheduleDate = now()
                        ->startOfMonth()
                        ->addDays($day - 1)
                        ->toDateString();

                    QuareSchedule::firstOrCreate(
                        [
                            'plot_id' => $firstPlot->id,
                            'scheduled_at' => $scheduleDate,
                            'cycle' => $day % 2 ? 1 : 2,
                        ],
                        [
                            'user_id' => $userId,
                            'status' => $day < now()->day
                                ? 'done'
                                : 'scheduled',
                        ]
                    );
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 6. MUTASI GETAH
        |--------------------------------------------------------------------------
        */

        RubberMovement::firstOrCreate(
            [
                'movement_date' => now()->startOfMonth()->toDateString(),
                'direction' => 'in',
                'description' => 'Penerimaan TPG Cibeet',
            ],
            [
                'user_id' => $userId,
                'volume_kg' => 1728,
                'rph' => 'Cibeet',
                'bkph' => 'Banjaran',
            ]
        );

        RubberMovement::firstOrCreate(
            [
                'movement_date' => now()->startOfMonth()
                    ->addDays(3)
                    ->toDateString(),
                'direction' => 'out',
                'description' => 'Angkut ke PGT — truk 1',
            ],
            [
                'user_id' => $userId,
                'volume_kg' => 1344,
                'rph' => 'Cibeet',
                'bkph' => 'Banjaran',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | 7. CATATAN MONITORING
        |--------------------------------------------------------------------------
        */

        MonitoringNote::firstOrCreate(
            [
                'note_date' => now()->toDateString(),
                'position' => 'Mandor Sadap',
                'note' => 'Periksa kelengkapan pencatatan pemulungan dan jadwal pembaharuan quare.',
            ],
            [
                'user_id' => $userId,
                'signature' => 'Agus Firmansyah',
                'rph' => 'Cibeet',
                'bkph' => 'Banjaran',
            ]
        );
    }
}
