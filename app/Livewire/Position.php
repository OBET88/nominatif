<?php

namespace App\Livewire;

use App\Models\Department;
use App\Models\Level;
use App\Models\Position as ModelsPosition;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Position extends Component
{
    use WithPagination;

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

    public function mount()
    {
        $this->resetForm();
    }

    public function rules()
    {
        return [
            'positioncode' => 'required|unique:positions,code,' . ($this->positionId ?? 'NULL'),
            'position' => 'required',
            'description' => 'nullable',
            'department_id' => 'nullable|exists:departments,id',
            'level_id' => 'nullable',
            'status' => 'nullable|in:P,M,-',
        ];
    }

    public function messages()
    {
        return [
            'positioncode.required' => 'Kode posisi wajib diisi!',
            'positioncode.unique' => 'Kode posisi sudah terdaftar!',
            'position.required' => 'Nama posisi wajib diisi!',
            'department_id.exists' => 'Departemen tidak valid!',
            'status.in' => 'Status harus P, M, atau -',
        ];
    }

    public function save()
    {
        $this->validate();

        $data = [
            'code' => $this->positioncode,
            'name' => $this->position,
            'description' => $this->description,
            'department_id' => $this->department_id,
            'level_id' => $this->level_id,
            'status' => $this->status,
        ];

        if ($this->isEdit && $this->positionId) {
            ModelsPosition::findOrFail($this->positionId)->update($data);
            session()->flash('message', 'Data posisi berhasil diperbarui.');
        } else {
            ModelsPosition::create($data);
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

        if ($this->keywordLevel) {
            $query->where('level_id', 'like', '%' . $this->keywordLevel . '%');
        }

        if ($this->keywordStatus) {
            $query->where('status', 'like', '%' . $this->keywordStatus . '%');
        }

        return view('livewire.position', [
            'headSlot' => 'Position',
            'positions' => $query->orderBy('id', 'desc')->paginate(5),
            'departments' => Department::all(),
            'levels' => Level::all(),
        ]);
    }
}
