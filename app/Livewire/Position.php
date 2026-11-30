<?php

namespace App\Livewire;

use App\Models\Department;
use App\Models\Level;
use App\Models\Position as ModelsPosition;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PositionsImport;

class Position extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['modalClosed' => 'resetForm'];

    #[Layout('components.layouts.app', [
        'title' => 'Positions',
    ])]

    // Form input
    public $positioncode = '';
    public $position = '';
    public $description = '';
    public $department_id = '';
    public $level_id = '';
    public $status = '';

    public $isEdit = false;
    public $positionId = null;
    public $deleteId = null;

    // Keyword pencarian
    public $keywordPositionCode = '';
    public $keywordPosition = '';
    public $keywordDescription = '';
    public $keywordDepartmentId = '';
    public $keywordLevel = '';
    public $keywordStatus = '';
    public $importFile;

    public function mount()
    {
        $this->resetForm();
    }


    public function importExcel()
    {
        // This function can be implemented if needed for importing positions
        $this->validate([
            'importFile' => 'required|file|mimes:xlsx,xls',
        ]);
        try {
            Excel::import(new PositionsImport, $this->importFile);
            session()->flash('success', 'Import departments berhasil!');
        } catch (\Exception $e) {
            session()->flash('import_error', $e->getMessage());
        }
        $this->reset('importFile');
    }
    public function save()
    {
        $rules = [
            'positioncode' => 'required|string|max:50|unique:positions,code,' . ($this->positionId ?? 'NULL'),
            'position' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'level_id' => 'nullable|exists:levels,id',
            'status' => 'nullable|in:P,M,-',
        ];

        if ($this->isEdit && $this->positionId) {
            $rules['positioncode'] = 'required|string|max:50|unique:positions,code,' . $this->positionId;
        }

        $messages = [
            'positioncode.required' => 'Position Code wajib diisi!',
            'positioncode.string' => 'Position Code harus berupa teks!',
            'positioncode.max' => 'Position Code tidak boleh lebih dari 50 karakter!',
            'positioncode.unique' => 'Position Code sudah terdaftar!',
            'position.required' => 'Position wajib diisi!',
            'position.string' => 'Position harus berupa teks!',
            'position.max' => 'Position tidak boleh lebih dari 255 karakter!',
            'description.string' => 'Deskripsi harus berupa teks!',
            'description.max' => 'Deskripsi tidak boleh lebih dari 255 karakter!',
            'department_id.exists' => 'Departemen yang dipilih tidak valid!',
            'level_id.exists' => 'Level yang dipilih tidak valid!',
            'status.in' => 'Status harus salah satu dari: P, M, -',
        ];

        $this->validate($rules, $messages);

        if ($this->isEdit && $this->positionId) {
            // Update
            $position = ModelsPosition::find($this->positionId);
            if ($position) {
                $position->update([
                    'code' => $this->positioncode,
                    'name' => $this->position,
                    'description' => $this->description ?: null,
                    'department_id' => $this->department_id ?: null,
                    'level_id' => $this->level_id ?: null,
                    'status' => $this->status ?: null,
                ]);
            }
            session()->flash('message', 'Data posisi berhasil diperbaharui.');
        } else {
            // Create
            ModelsPosition::create([
                'code' => $this->positioncode,
                'name' => $this->position,
                'description' => $this->description ?: null,
                'department_id' => $this->department_id ?: null,
                'level_id' => $this->level_id ?: null,
                'status' => $this->status ?: null,
            ]);
            session()->flash('message', 'Data posisi berhasil disimpan.');
        }

        $this->resetForm();
    }

    public function getOne($id)
    {
        $this->isEdit = true;
        $this->positionId = $id;

        $position = ModelsPosition::find($id);

        if ($position) {
            $this->positioncode = $position->code;
            $this->position = $position->name;
            $this->description = $position->description;
            $this->department_id = $position->department_id;
            $this->level_id = $position->level_id;
            $this->status = $position->status;

            session()->flash('message_modal', 'Data posisi berhasil dimuat.');
            session()->flash('alert-type', 'success');
        } else {
            session()->flash('message_modal', 'Data posisi tidak ditemukan.');
            session()->flash('alert-type', 'danger');
        }
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->dispatch('open-modal', 'modal-delete');
    }

    public function delete()
    {
        $position = ModelsPosition::find($this->deleteId);

        if ($position) {
            $position->delete();
            session()->flash('message', 'Data posisi berhasil dihapus.');
        } else {
            session()->flash('message', 'Data posisi tidak ditemukan.');
        }

        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'positioncode',
            'position',
            'description',
            'department_id',
            'level_id',
            'status',
            'isEdit',
            'positionId',
            'deleteId',
        ]);
        $this->resetValidation();
        $this->dispatch('close-modal');
    }

    public function resetSearch()
    {
        $this->reset([
            'keywordPositionCode',
            'keywordPosition',
            'keywordDescription',
            'keywordDepartmentId',
            'keywordLevel',
            'keywordStatus',
        ]);
    }

    public function render()
    {
        $query = ModelsPosition::with(['department', 'level']);

        if ($this->keywordPositionCode) {
            $query->where('code', 'like', '%' . $this->keywordPositionCode . '%');
        }

        if ($this->keywordPosition) {
            $query->where('name', 'like', '%' . $this->keywordPosition . '%');
        }

        if ($this->keywordDescription) {
            $query->where('description', 'like', '%' . $this->keywordDescription . '%');
        }

        if ($this->keywordDepartmentId) {
            $query->whereHas('department', function ($q) {
                $q->where('name', 'like', '%' . $this->keywordDepartmentId . '%');
            });
        }

        if ($this->keywordLevel !== '' && $this->keywordLevel !== null) {
            $query->where('level_id', $this->keywordLevel);
        }

        if ($this->keywordStatus !== '' && $this->keywordStatus !== null) {
            $query->where('status', $this->keywordStatus);
        }

        // 🔍 Debug sementara
        // \Log::info('Filter Level:', [$this->keywordLevel]);
        // \Log::info('Filter Status:', [$this->keywordStatus]);

        return view('livewire.position', [
            'headSlot' => 'Position',
            'positions' => $query->orderBy('id', 'asc')->paginate(5),
            'departments' => Department::all(),
            'levels' => Level::all(),
        ]);
    }
}
