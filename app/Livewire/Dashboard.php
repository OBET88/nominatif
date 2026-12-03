<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Personel;
use App\Models\Position;
use App\Models\Department;
use App\Models\Rank;
use App\Models\Branch;
use App\Models\Level;

class Dashboard extends Component
{

    #[Layout('components.layouts.app', [
        'title' => 'Dashboard',
    ])]

    public function render()
    {
        // Statistik Personel
        $totalPersonel = Personel::count();
        $personelPerJenis = Personel::whereIn('strength_type', ['bp', 'luar_formasi'])
            ->selectRaw('strength_type, count(*) as total')
            ->groupBy('strength_type')
            ->pluck('total', 'strength_type');
        $aktifPersonel = Personel::where('is_status', 'active')->count();
        $nonaktifPersonel = Personel::where('is_status', 'inactive')->count();

        // Statistik Posisi
        $totalPosisi = Position::count();
        $posisiTerisi = Position::where('taken', 'Y')->count();
        $posisiKosong = Position::where('taken', 'N')->count();

        // Statistik Departemen
        $totalDepartemen = Department::count();

        // Statistik Pangkat
        $totalPangkat = Rank::where('active', 'Y')->count();

        // Statistik Cabang
        $totalCabang = Branch::count();

        // Personel per Departemen (berdasarkan actual_department)
        $personelPerDepartemen = Department::withCount(['personels_actual' => function ($q) {
            $q->where('is_status', 'active');
        }])->get()->map(function ($d) {
            return [
                'name' => $d->name,
                'count' => $d->personels_actual_count,
            ];
        });

        // Personel per Pangkat
        $personelPerPangkat = Rank::where('active', 'Y')
            ->withCount(['personels' => function ($q) {
                $q->where('is_status', 'active');
            }])
            ->get()
            ->map(function ($r) {
                return [
                    'name' => $r->name,
                    'count' => $r->personels_count,
                ];
            });

        // Personel per Cabang
        $personelPerCabang = Branch::withCount(['personels' => function ($q) {
            $q->where('is_status', 'active');
        }])->get()->map(function ($b) {
            return [
                'name' => $b->name,
                'count' => $b->personels_count,
            ];
        });

        // Personel per Level (via Position) - Level has position() relationship
        $personelPerLevel = Level::withCount(['position' => function ($q) {
            $q->whereHas('personels', function ($q2) {
                $q2->where('is_status', 'active');
            });
        }])->get()->map(function ($l) {
            // Count active personels in this level's positions
            $count = Position::where('level_id', $l->id)
                ->whereHas('personels', function ($q) {
                    $q->where('is_status', 'active');
                })
                ->withCount(['personels' => function ($q) {
                    $q->where('is_status', 'active');
                }])
                ->get()
                ->sum('personels_count');
            return [
                'name' => $l->name,
                'count' => $count,
            ];
        });

        // Recent personel (5 terbaru)
        $recentPersonel = Personel::with(['position.department', 'rank', 'branch'])
            ->where('is_status', 'active')
            ->latest()
            ->limit(5)
            ->get();

        $user = Auth::user();
        $isAdmin = $user ? ($user->role === 'admin' || $user->hasRole('admin')) : false;

        return view('livewire.dashboard', [
            'title' => 'Dashboard',
            'jam' => now()->format('Y-m-d H:i:s'),
            'isAdmin' => $isAdmin,
            // Stats
            'totalPersonel' => $totalPersonel,
            'totalPersonelBp' => $personelPerJenis->get('bp', 0),
            'totalPersonelLf' => $personelPerJenis->get('luar_formasi', 0),
            'aktifPersonel' => $aktifPersonel,
            'nonaktifPersonel' => $nonaktifPersonel,
            'totalPosisi' => $totalPosisi,
            'posisiTerisi' => $posisiTerisi,
            'posisiKosong' => $posisiKosong,
            'totalDepartemen' => $totalDepartemen,
            'totalPangkat' => $totalPangkat,
            'totalCabang' => $totalCabang,
            // Charts data
            'personelPerDepartemen' => $personelPerDepartemen,
            'personelPerPangkat' => $personelPerPangkat,
            'personelPerCabang' => $personelPerCabang,
            'personelPerLevel' => $personelPerLevel,
            'recentPersonel' => $recentPersonel,
        ]);
    }

}
