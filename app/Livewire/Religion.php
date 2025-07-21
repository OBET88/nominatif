<?php

namespace App\Livewire;

use \App\Models\Religions;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Religion extends Component
{

    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['modalClosed' => 'resetForm'];

    #[Layout('components.layouts.app', [
        'title' => 'Religions',
    ])] //{{-- pengganti ->layout(components.layouts.app) --}}


    // Properti untuk menyimpan data agama
    public $religionsName;
    public $description;
    public $religion_id = null;
    public $isEdit = false;
    public $id;
    //public $cari = '';
    public $keywordReligion = '';
    public $keywordDescription = '';

    public function save()
    {
        $rules = [
            'religionsName' => 'required|string|max:255|unique:religions,name',
            'description' => 'required|string|max:255',
        ];

        // Jika edit, abaikan unique untuk kode_jurusan milik jurusan yang sedang diedit
        if ($this->isEdit && $this->religion_id) {
            $rules['religionsName'] = 'required|string|max:255|unique:religions,name,' . $this->religion_id;
        }

        $messages = [
            'religionsName.required' => 'Nama agama wajib diisi!',
            'religionsName.string' => 'Nama agama harus berupa teks!',
            'religionsName.max' => 'Nama agama tidak boleh lebih dari 255 karakter!',
            'description.required' => 'Deskripsi wajib diisi!',
            'description.string' => 'Deskripsi harus berupa teks!',
            'description.max' => 'Deskripsi tidak boleh lebih dari 255 karakter!',
            'religionsName.unique' => 'Nama agama sudah terdaftar!',
        ];

        $this->validate($rules, $messages);

        if ($this->isEdit && $this->religion_id) {
            // Update
            $religion = Religions::find($this->religion_id);
            if ($religion) {
                $religion->update([
                    'name' => $this->religionsName,
                    'description' => $this->description,
                ]);
                session()->flash('message', 'Data agama berhasil diperbarui.');
            } else {
                session()->flash('message', 'Data agama tidak ditemukan.');
                session()->flash('alert-type', 'danger');
            }
        } else {
            // Create
            Religions::create([
                'name' => $this->religionsName,
                'description' => $this->description,
            ]);
            session()->flash('message', 'Data agama berhasil disimpan.');
        }

        // Reset form
        $this->resetForm();
    }

    public function getOne($id)
    {
        $this->isEdit = true;
        $this->religion_id = $id;

        $religion = Religions::find($id);
        if ($religion) {
            $this->religionsName = $religion->name;
            $this->description = $religion->description;

            session()->flash('message_modal', 'Data jurusan berhasil dimuat.');
            session()->flash('alert-type', 'success');
        } else {
            session()->flash('message_modal', 'Data agama tidak ditemukan.');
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
        $religion = Religions::find($this->id);
        if ($religion) {
            $religion->delete();
            $this->reset(['maritalStatus', 'description', 'isEdit', 'marital_status_id']);
            $this->resetValidation();
            session()->flash('message', 'Data agama berhasil dihapus.');
            session()->flash('alert-type', 'success');
        } else {
            session()->flash('message', 'Data agama tidak ditemukan.');
            session()->flash('alert-type', 'danger');
        }
        // Reset form
        $this->resetForm();
    }

    public function searching()
    {
        $this->resetPage(); // Reset pagination when searching
        // $this->cari = $this->keywordReligion;
    }

    public function resetForm()
    {
        $this->reset([
            'religionsName',
            'description',
            'isEdit',
            'religion_id',
            'keywordReligion',
            'keywordDescription',
        ]);
        $this->resetValidation();
        $this->dispatch('close-modal');
    }
    public function resetSearch()
    {
        $this->reset(['maritalStatus', 'description', 'isEdit', 'marital_status_id', 'keywordReligion', 'keywordDescription']);
        $this->resetValidation();
        $this->resetPage(); // Reset pagination when resetting search
    }


    public function render()
    {
        $query = Religions::query();
        if ($this->keywordReligion) {
            $query->where('name', 'like', '%' . $this->keywordReligion . '%');
        }
        if ($this->keywordDescription) {
            $query->where('description', 'like', '%' . $this->keywordDescription . '%');
        }

        return view(
            'livewire.religion',
            [
                'headSlot' => 'Religions',
                'religions' => $query->orderBy('id', 'desc')->paginate(5)
            ]
        );
    }
}
