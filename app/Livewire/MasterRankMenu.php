<?php

namespace App\Livewire;

use App\Models\Rank;
use Livewire\Component;
use Livewire\WithPagination;

class MasterRankMenu extends Component
{
    use WithPagination;

    public $search = '';
    public $category_id = null; // Filter by category
    public $activeOnly = true; // Only show active ranks

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->resetPagination();
    }

    public function query()
    {
        $query = Rank::query();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('code', 'like', '%' . $this->search . '%');
        }

        if ($this->category_id) {
            $query->where('category_id', $this->category_id);
        }

        if ($this->activeOnly) {
            $query->where('active', 'Y');
        }

        return $query;
    }

    public function exportExcel()
    {
        $query = $this->query();
        $masterRanks = $query->get();

        // Prepare grand totals for export (similar to MasterRankExport)
        $grandTotals = [
            'dsp_ad' => $masterRanks->sum('dsp_ad'),
            'male1' => $masterRanks->sum('male1'),
            'female1' => $masterRanks->sum('female1'),
            'nyata1' => $masterRanks->sum('nyata1'),
            'plusminus1' => $masterRanks->sum('plusminus1'),
            'dsp_al' => $masterRanks->sum('dsp_al'),
            'male2' => $masterRanks->sum('male2'),
            'female2' => $masterRanks->sum('female2'),
            'nyata2' => $masterRanks->sum('nyata2'),
            'plusminus2' => $masterRanks->sum('plusminus2'),
            'dsp_au' => $masterRanks->sum('dsp_au'),
            'male3' => $masterRanks->sum('male3'),
            'female3' => $masterRanks->sum('female3'),
            'nyata3' => $masterRanks->sum('nyata3'),
            'plusminus3' => $masterRanks->sum('plusminus3'),
            'tall' => $masterRanks->sum(fn($r) => ($r->nyata1 ?? 0) + ($r->nyata2 ?? 0) + ($r->nyata3 ?? 0)),
        ];

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\MasterRankExport($masterRanks, $grandTotals),
            'master-rank-menu.xlsx'
        );
    }

    public function render()
    {
        $ranks = $this->query()->paginate(10);
        $categories = \App\Models\Category::all();

        return view('livewire.master-rank-menu', [
            'ranks' => $ranks,
            'categories' => $categories,
        ]);
    }
}