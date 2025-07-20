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
        'title' => 'Religions',
    ])] //{{-- pengganti ->layout(components.layouts.app) --}}

    // Properti untuk menyimpan data posisi

    public $positioncode = '';
    public $position = '';
    public $description = '';
    public $department_id = '';
    public $level_id = '';
    public $status = '';
    public $isEdit = false; // Untuk menentukan apakah sedang dalam mode edit
    public $positionId = null; // Untuk menyimpan ID posisi yang sedang diedit
    public $id; // Untuk menyimpan ID posisi yang akan dihapus
    // public $department = ''; // Untuk menyimpan nama departemen yang dipilih


    // Properti untuk menyimpan keyword pencarian
    public $keywordPositionCode = '';
    public $keywordPosition = '';
    public $keywordDescription = '';
    public $keywordDepartmentId = '';
    public $keywordLevel = '';
    public $keywordStatus = '';


    public function save()
    {
        // Validasi input
        $rules = [
            'positioncode' => 'required|unique:positions,code,' . $this->positionId,
            'position' => 'required',
            'description' => 'nullable',
            'department_id' => 'nullable|exists:departments,id',
            'level_id' => 'nullable',
            'status' => 'nullable|in:P,M,-',
        ];
        if ($this->isEdit && $this->positionId) {
            $rules['positioncode'] = 'required|unique:positions,code,' . $this->positionId;
        }
        $messages = [
            'positioncode.required' => 'Kode posisi wajib diisi!',
            'positioncode.unique' => 'Kode posisi sudah terdaftar!',
            'position.required' => 'Nama posisi wajib diisi!',
            'description.string' => 'Deskripsi harus berupa teks!',
            'department_id.exists' => 'Departemen yang dipilih tidak valid!',
            'status.in' => 'Status harus salah satu dari P, M, atau -',
        ];
        $this->validate($rules, $messages);
        if ($this->isEdit && $this->positionId) {
            // Update
            $position = ModelsPosition::find($this->positionId);
            if ($position) {
                $position->update([
                    'code' => $this->positioncode,
                    'name' => $this->position,
                    'description' => $this->description,
                    'department_id' => $this->department_id,
                    'level_id' => $this->level_id,
                    'status' => $this->status,
                ]);
            }
        } else {
            // Create
            ModelsPosition::create([
                'code' => $this->positioncode,
                'name' => $this->position,
                'description' => $this->description,
                'department_id' => $this->department_id,
                'level_id' => $this->level_id,
                'status' => $this->status,
            ]);
        }
        session()->flash('message', $this->isEdit ? 'Data posisi berhasil diperbarui.' : 'Data posisi berhasil disimpan.');
        // Reset form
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
            $this->level_id = $position->level_id; // Assuming level_id is the foreign key in positions table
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
        $this->id = $id;
        $this->dispatch('open-modal', 'modal-delete');
    }


    public function delete()
    {
        $position = ModelsPosition::find($this->id);
        if ($position) {
            $position->delete();
            session()->flash('message', 'Data posisi berhasil dihapus.');
            session()->flash('alert-type', 'success');
        } else {
            session()->flash('message', 'Data posisi tidak ditemukan.');
            session()->flash('alert-type', 'danger');
        }
        $this->resetForm();
    }


    public function resetForm()
    {
        dd('resetForm terpanggil');
        $this->reset(['positioncode', 'position', 'description', 'department_id', 'level_id', 'status', 'isEdit', 'positionId']);
        $this->resetValidation();
        $this->dispatch('close-modal');
    }

    public function render()
    {
        $query = ModelsPosition::query();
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


        return view(
            'livewire.position',
            [
                'headSlot' => 'Position',
                'positions' => $query->orderBy('id', 'desc')->paginate(5),
                'departments' => Department::all(),
                'levels' => Level::all(),
            ]
        );
    }
}
