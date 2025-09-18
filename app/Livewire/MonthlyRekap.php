<?php

namespace App\Livewire;

use App\Models\branch;
use App\Models\Rank;
use App\Models\Personel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;

class MonthlyRekap extends Component
{
    #[Layout('components.layouts.app', [
        'title' => 'Daftar Rank',
    ])]

    // Ambil semua Branch dengan id <= 3
    public function getBranches()
    {
        return branch::where('id','>', 3)
            ->orderBy('id')
            ->get();
    }

    // Ambil semua Rank dengan category_id = 2 TNI
      public function getRanks()
    {
        return Rank::where('category_id', 1)
            ->orderBy('id')
            ->get();
    }

    public function getRekap()
    {
        return Personel::select(
                'branch_id',
                'rank_id',
                'gender_id',
                DB::raw('COUNT(*) as total')
            )
            ->where('is_status', 'active') // kalau perlu filter hanya yg aktif
            ->groupBy('branch_id', 'rank_id','gender_id')
            ->get();
    }

    public function render()
    {
        $branches = $this->getBranches();
        $ranks = $this->getRanks();
        $rekap = $this->getRekap();

         // Hitung total keseluruhan

        return view('livewire.monthly-rekap', [
            'branch' => $branches,
            'ranks' => $ranks,
            'rekap' => $rekap,
            'headSlot' => 'Daftar Rank',
        ]);
    }
}
