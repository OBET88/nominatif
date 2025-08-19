<?php

namespace App\Livewire;

use App\Models\Department as DepartmentModel;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DepartmentsImport;

class Department extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['modalClosed' => 'resetForm'];

    #[Layout('components.layouts.app', [
        'title' => 'Religions',
    ])] //{{-- pengganti ->layout(components.layouts.app) --}}

    // Properti untuk menyimpan data departemen
    public $department;
    public $departmentcode;
    public $description;
    public $department_id = null;
    public $isEdit = false;
    public $id;
    public $keywordDepartmentCode = '';
    public $keywordDepartment = '';
    public $keywordDescription = '';
    public $importFile;

    public function importExcel()
    {
        $this->validate([
            'importFile' => 'required|file|mimes:xlsx,xls',
        ]);
        try {
            Excel::import(new DepartmentsImport, $this->importFile);
            session()->flash('success', 'Import departments berhasil!');
        } catch (\Exception $e) {
            session()->flash('import_error', $e->getMessage());
        }
        $this->reset('importFile');
    }

    // Method untuk menyimpan data departemen
    public function save()
    {
        $rules = [
            'department' => 'required|string|max:255|unique:departments,name',
            'departmentcode' => 'required|string|max:50|unique:departments,code',
            'description' => 'required|string|max:255',
        ];
        if ($this->isEdit && $this->department_id) {
            $rules['department'] = 'required|string|max:255|unique:departments,name,' . $this->department_id;
            $rules['departmentcode'] = 'required|string|max:50|unique:departments,code,' . $this->department_id;
        }
        $messages = [
            'department.required' => 'Department wajib diisi!',
            'department.string' => 'Department harus berupa teks!',
            'department.max' => 'Department tidak boleh lebih dari 255 karakter!',
            'department.unique' => 'Department sudah terdaftar!',
            'departmentcode.required' => 'Department Code wajib diisi!',
            'departmentcode.string' => 'Department Code harus berupa teks!',
            'departmentcode.max' => 'Department Code tidak boleh lebih dari 50 karakter!',
            'departmentcode.unique' => 'Department Code sudah terdaftar!',
            'description.required' => 'Deskripsi wajib diisi!',
            'description.string' => 'Deskripsi harus berupa teks!',
            'description.max' => 'Deskripsi tidak boleh lebih dari 255 karakter!',


        ];
        $this->validate($rules, $messages);
        if ($this->isEdit && $this->department_id) {
            // Update
            $dept = DepartmentModel::find($this->department_id);
            if ($dept) {
                $dept->update([
                    'name' => $this->department,
                    'code' => $this->departmentcode,
                    'description' => $this->description,
                ]);
            }
            session()->flash('message', 'Data departemen berhasil diperbaharui.');
            session()->flash('alert-type', 'success');
        } else {
            // Create
            DepartmentModel::create([
                'name' => $this->department,
                'code' => $this->departmentcode,
                'description' => $this->description,
            ]);
            session()->flash('message', 'Data departemen berhasil disimpan.');
            session()->flash('alert-type', 'success');
        }

        // Reset fields
        $this->resetForm();
    }

    public function getOne($id)
    {
        $dept = DepartmentModel::find($id);
        if ($dept) {
            $this->department = $dept->name;
            $this->departmentcode = $dept->code;
            $this->description = $dept->description;
            $this->department_id = $dept->id;
            $this->isEdit = true;
            session()->flash('message_modal', 'Data departement berhasil dimuat.');
            session()->flash('alert-type', 'success');
        } else {
            session()->flash('message_modal', 'Data departement tidak ditemukan.');
            session()->flash('alert-type', 'alert');
        }
    }

    public function confirmDelete($id)
    {
        $this->id = $id;
        $this->dispatch('open-modal', 'modal-delete');
    }

    public function delete()
    {
        $dept = DepartmentModel::find($this->id);
        if ($dept) {
            $dept->delete();
            session()->flash('message', 'Data departemen ' . $dept->name . ' berhasil dihapus.');
            session()->flash('alert-type', 'success');
        } else {
            session()->flash('message', 'Data departemen tidak ditemukan.');
            session()->flash('alert-type', 'danger');
        }

        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'department',
            'departmentcode',
            'description',
            'department_id',
            'isEdit',
        ]);
        $this->resetValidation();
        $this->dispatch('close-modal');
    }
    public function render()
    {
        $query = DepartmentModel::query();
        if ($this->keywordDepartmentCode) {
            $query->where('code', 'like', '%' . $this->keywordDepartmentCode . '%');
        }
        if ($this->keywordDepartment) {
            $query->where('name', 'like', '%' . $this->keywordDepartment . '%');
        }
        if ($this->keywordDescription) {
            $query->where('description', 'like', '%' . $this->keywordDescription . '%');
        }

        return view(
            'livewire.department',
            [
                'headSlot' => 'Departments',
                'departments' => $query->orderBy('id', 'desc')->paginate(5)
            ]
        );
    }
}