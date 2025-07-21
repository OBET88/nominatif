<?php

namespace App\Livewire;


use App\Models\MaritalStatus as MaritalStatusModel;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class MaritalStatus extends Component
{

    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['modalClosed' => 'resetForm'];

    #[Layout('components.layouts.app', [
        'title' => 'Religions',
    ])] //{{-- pengganti ->layout(components.layouts.app) --}}


    public $maritalStatus;
    public $description;
    public $marital_status_id = null;
    public $isEdit = false;
    public $id;
    public $keywordMaritalStatus = '';
    public $keywordDescription = '';

    public function save()
    {
        $rules = [
            'maritalStatus' => 'required|string|max:255|unique:marital_statuses,status',
            'description' => 'required|string|max:255',
        ];

        if ($this->isEdit && $this->marital_status_id) {
            $rules['maritalStatus'] = 'required|string|max:255|unique:marital_statuses,status,' . $this->marital_status_id;
        }

        $messages = [
            'maritalStatus.required' => 'Status pernikahan wajib diisi!',
            'maritalStatus.string' => 'Status pernikahan harus berupa teks!',
            'maritalStatus.max' => 'Status pernikahan tidak boleh lebih dari 255 karakter!',
            'description.required' => 'Deskripsi wajib diisi!',
            'description.string' => 'Deskripsi harus berupa teks!',
            'description.max' => 'Deskripsi tidak boleh lebih dari 255 karakter!',
            'maritalStatus.unique' => 'Status pernikahan sudah terdaftar!',
        ];

        $this->validate($rules, $messages);

        if ($this->isEdit && $this->marital_status_id) {
            // Update
            $status = MaritalStatusModel::find($this->marital_status_id);
            if ($status) {
                $status->update([
                    'status' => $this->maritalStatus,
                    'description' => $this->description,
                ]);
            }
            session()->flash('message', 'Data status pernikahan berhasil diperbarui.');
            session()->flash('alert-type', 'success');
        } else {
            // Create
            MaritalStatusModel::create([
                'status' => $this->maritalStatus,
                'description' => $this->description,
            ]);
            session()->flash('message', 'Data status pernikahan ditambahkan.');
            session()->flash('alert-type', 'success');
        }

        // Reset fields
        $this->resetForm();
    }

    public function getOne($id)
    {
        $status = MaritalStatusModel::find($id);
        if ($status) {
            $this->maritalStatus = $status->status;
            $this->description = $status->description;
            $this->marital_status_id = $status->id;
            $this->isEdit = true;
            session()->flash('message_modal', 'Data status pernikahan ditemukan.');
            session()->flash('alert-type', 'success');
        } else {
            session()->flash('message_modal', 'Data status pernikahan tidak ditemukan.');
            session()->flash('alert-type', 'danger');
        }
    }

    public function confirmDelete($id)
    {

        $this->id = $id;
        $this->dispatch('open-modal', 'modal-delete');
        // 'message' => 'Apakah Anda yakin ingin menghapus data ini?',
        // 'action' => 'delete',

    }

    public function delete()
    {
        $status = MaritalStatusModel::find($this->id);
        if ($status) {
            $status->delete();
            $this->reset(['maritalStatus', 'description', 'isEdit', 'marital_status_id']);
            $this->resetValidation();
            session()->flash('message', 'Data status pernikahan berhasil dihapus.');
            session()->flash('alert-type', 'success');
        } else {
            session()->flash('message', 'Data status pernikahan tidak ditemukan.');
            session()->flash('alert-type', 'danger');
        }
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'maritalStatus',
            'description',
            'isEdit',
            'marital_status_id',
        ]);
        $this->resetValidation();
        $this->dispatch('close-modal');
    }
    public function render()
    {
        $query = MaritalStatusModel::query();
        if ($this->keywordMaritalStatus) {
            $query->where('status', 'like', '%' . $this->keywordMaritalStatus . '%');
        }
        if ($this->keywordDescription) {
            $query->where('description', 'like', '%' . $this->keywordDescription . '%');
        }

        return view(
            'livewire.marital-status',
            [
                'headSlot' => 'Marital Status',
                'marital' => $query->orderBy('id', 'desc')->paginate(5)
            ]
        );
    }
}
