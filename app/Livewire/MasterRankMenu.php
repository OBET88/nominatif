<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Rank;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class MasterRankMenu extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['modalClosed' => 'resetForm'];

    #[Layout('components.layouts.app', [
        'title' => 'Master Rank Menu',
    ])]

    // Filter
    public $search = '';
    public $filterCategoryId = '';
    public $activeOnly = true;

    // Form input
    public $code = '';
    public $name = '';
    public $category_id = '';
    public $active = 'Y';

    public $isEdit = false;
    public $rankId = null;
    public $deleteId = null;

    public function mount()
    {
        $this->resetForm();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterCategoryId()
    {
        $this->resetPage();
    }

    public function updatingActiveOnly()
    {
        $this->resetPage();
    }

    public function query()
    {
        $query = Rank::with('category');

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('code', 'like', '%' . $search . '%');
            });
        }

        if ($this->filterCategoryId) {
            $query->where('category_id', $this->filterCategoryId);
        }

        if ($this->activeOnly) {
            $query->where('active', 'Y');
        }

        return $query;
    }

    public function save()
    {
        $rules = [
            'code' => 'required|string|max:50|unique:ranks,code,' . ($this->rankId ?? 'NULL'),
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'active' => 'required|in:Y,N',
        ];

        $messages = [
            'code.required' => 'Kode pangkat wajib diisi!',
            'code.unique' => 'Kode pangkat sudah terdaftar!',
            'name.required' => 'Nama pangkat wajib diisi!',
            'category_id.required' => 'Kategori wajib dipilih!',
            'category_id.exists' => 'Kategori yang dipilih tidak valid!',
            'active.required' => 'Status wajib dipilih!',
            'active.in' => 'Status harus Y atau N.',
        ];

        $this->validate($rules, $messages);

        if ($this->isEdit && $this->rankId) {
            $rank = Rank::find($this->rankId);
            if ($rank) {
                $rank->update([
                    'code' => $this->code,
                    'name' => $this->name,
                    'category_id' => $this->category_id,
                    'active' => $this->active,
                ]);
            }
            session()->flash('message', 'Data pangkat berhasil diperbarui.');
        } else {
            Rank::create([
                'code' => $this->code,
                'name' => $this->name,
                'category_id' => $this->category_id,
                'active' => $this->active,
            ]);
            session()->flash('message', 'Data pangkat berhasil disimpan.');
        }

        $this->resetForm();
    }

    public function getOne($id)
    {
        $this->isEdit = true;
        $this->rankId = $id;

        $rank = Rank::find($id);
        if ($rank) {
            $this->code = $rank->code;
            $this->name = $rank->name;
            $this->category_id = $rank->category_id;
            $this->active = $rank->active;
        }
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->dispatch('open-modal', 'modal-delete');
    }

    public function delete()
    {
        $rank = Rank::find($this->deleteId);
        if ($rank) {
            $rank->delete();
            session()->flash('message', 'Data pangkat berhasil dihapus.');
        } else {
            session()->flash('message', 'Data pangkat tidak ditemukan.');
        }

        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'code',
            'name',
            'category_id',
            'isEdit',
            'rankId',
            'deleteId',
        ]);
        $this->active = 'Y';
        $this->resetValidation();
        $this->dispatch('close-modal');
    }

    public function exportExcel()
    {
        if (!auth()->user()?->hasPermission('export-master-rank')) {
            abort(403, 'Anda tidak memiliki izin untuk export Master Rank.');
        }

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
        $categories = Category::all();

        return view('livewire.master-rank-menu', [
            'ranks' => $ranks,
            'categories' => $categories,
        ]);
    }
}
