<?php

namespace App\Livewire;


use App\Models\Position;
use App\Models\Department;
use App\Models\MaritalStatus;
use App\Models\Personel as ModelsPersonel;
use App\Models\Religions;
use App\Models\Rank;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Personel extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['modalClosed' => 'resetForm'];

    #[Layout('components.layouts.app', [
        'title' => 'Positions',
    ])]

    public $keywordNrp = '';
    public $keywordName = '';
    public $personelId;
    public $nrp;
    public $name;
    public $email;
    public $phone;
    public $address;
    public $place_of_birth;
    public $date_of_birth = null; // Initialize as null to avoid validation issues
    public $religion_id;
    public $marital_status;
    public $position;
    public $rank;
    public $actual_department;
    public $photo;
    public $status;
    public $isEdit = false;


    public function save()
    {

        $rules = [
            'nrp' => 'required|unique:personels,nrp',
            'name' => 'required|string|max:255',
            'religion_id' => 'required|integer|exists:religions,id',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'place_of_birth' => 'required|string|max:255',
            //'date_of_birth' => 'required|date',
            'marital_status' => 'required|integer|exists:marital_statuses,id',
            'position' => 'required|integer|exists:positions,id',
            'rank' => 'required|integer|exists:ranks,id',
            'actual_department' => 'required|integer|exists:departments,id', 
            'status' => 'in:active,inactive',
        ];
        // Pastikan date_of_birth selalu dalam format Y-m-d
        if (!empty($this->date_of_birth)) {
            try {
                $this->date_of_birth = date('Y-m-d', strtotime($this->date_of_birth));
            } catch (\Exception $e) {
                $this->date_of_birth = null;
            }
        }

        if ($this->isEdit && $this->personelId) {
            $rules['nrp'] = 'required|unique:personels,nrp,' . $this->personelId;
            $rules['position'] = 'required|unique:personels,position_id,' . $this->personelId;
            // $rules['position_id'] = 'required|unique:personels,position_id,' . $this->position;
        }

        $messages = [
            // 'nrp.required' => 'NRP wajib diisi!',
            // 'nrp.unique' => 'NRP sudah terdaftar!',
            'name.required' => 'Nama wajib diisi!',
            'place_of_birth.required' => 'Tempat lahir wajib diisi!',
            // 'date_of_birth.required' => 'Tanggal lahir wajib diisi!',
            'religion_id.required' => 'Agama wajib diisi!',
            'email.email' => 'Format email tidak valid!',
            'email.max' => 'Email tidak boleh lebih dari 255 karakter!',
            'email.required' => 'Email wajib diisi!',
            'phone.required' => 'Nomor telepon wajib diisi!',
            'phone.max' => 'Nomor telepon tidak boleh lebih dari 20 karakter!',
            'phone.string' => 'Nomor telepon harus berupa string!',
            'address.required' => 'Alamat wajib diisi!',
            'address.max' => 'Alamat tidak boleh lebih dari 255 karakter!',
            'marital_status.required' => 'Status pernikahan wajib diisi!',
            'position.required' => 'Posisi wajib diisi!',
            'rank.required' => 'Pangkat wajib diisi!',
            'actual_department.required' => 'Departemen aktual wajib diisi!',
        ];

        $this->validate($rules, $messages);
        if ($this->isEdit && $this->personelId) {
            // Update
            $personel = ModelsPersonel::find($this->personelId);
            if ($personel) {
                $personel->update([
                    'nrp' => $this->nrp,
                    'name' => $this->name,
                    'email' => $this->email,
                    'phone' => $this->phone,
                    'address' => $this->address,
                    'place_of_birth' => $this->place_of_birth,
                   // 'date_of_birth' => $this->date_of_birth,
                    'religion_id' => $this->religion_id,
                    'marital_status_id' => $this->marital_status,
                    'photo' => $this->photo,
                    'rank_id' => $this->rank,
                    'position_id' => $this->position,
                    'actual_department_id' => $this->actual_department,
                    'is_status' => $this->status,
                ]);
                session()->flash('message', 'Data personel berhasil diperbarui.');
            } else {
                session()->flash('message', 'Data personel tidak ditemukan.');
            }
        } else {
            // Create
            ModelsPersonel::create([
                'nrp' => $this->nrp,
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
                'place_of_birth' => $this->place_of_birth,
                'date_of_birth' => $this->date_of_birth,
                'religion_id' => $this->religion_id,
                'marital_status_id' => $this->marital_status,
                'photo' => $this->photo,
                'rank_id' => $this->rank,
                'position_id' => $this->position,
                'actual_department_id' => $this->actual_department,
                'is_status' => $this->status,
            ]);
            session()->flash('message', 'Data personel berhasil disimpan.');
        }
        // Reset fields
        $this->resetForm();
    }

    public function getOne($personelId)
    {
        $this->isEdit = true;
       // $this->personelId = $id;

      

        $this->isEdit = true;
        $personel = ModelsPersonel::find($personelId);
        if ($personel) {
            $this->personelId = $personel->id;
            $this->nrp = $personel->nrp;
            $this->name = $personel->name;
            $this->email = $personel->email;
            $this->phone = $personel->phone;
            $this->address = $personel->address;
            $this->place_of_birth = $personel->place_of_birth;
            $this->date_of_birth =$personel->date_of_birth;
            $this->religion_id = $personel->religion_id;
            $this->marital_status = $personel->marital_status_id;
            $this->photo = $personel->photo;
            $this->rank = $personel->rank_id;
            $this->position = $personel->position_id;
            $this->actual_department = $personel->actual_department_id;
            $this->status = $personel->is_status;

            session()->flash('message_modal', 'Data personel berhasil dimuat.');
            session()->flash('alert-type', 'success');
        } else {
            session()->flash('message_modal', 'Data personel tidak ditemukan.');
            session()->flash('alert-type', 'danger');
        }
    }

    public function confirmDelete($personelId)
    {
        $this->personelId = $personelId;
        $this->dispatch('open-modal', 'modal-delete');
    }

    public function delete()
    {
        $personel = ModelsPersonel::find($this->personelId);
        if ($personel) {
            $personel->delete();
            // $this->reset(['nrp', 'name', 'email', 'phone', 'address', 'place_of_birth', 'date_of_birth', 'religion_id', 'marital_status', 'rank', 'photo', 'position', 'actual_department', 'status']);
            // $this->resetValidation();
            session()->flash('message', 'Data personel berhasil dihapus.');
            session()->flash('alert-type', 'success');
        } else {
            session()->flash('message', 'Data personel tidak ditemukan.');
            session()->flash('alert-type', 'danger');
        }
        // Reset form
        $this->resetForm();
    }

    /**
     * Reset form fields and validation.
     */

    public function resetForm()
    {
        $this->reset([
            'personelId',
            'nrp',
            'name',
            'email',
            'phone',
            'place_of_birth',
            'date_of_birth',
            'religion_id',
            'marital_status',
            'rank',
            'photo',
            'position',
            'actual_department',
            'status',
            'isEdit',
        ]);
        $this->resetValidation();
        $this->dispatch('close-modal');
    }

    public function render()
    {
        $query = ModelsPersonel::with(['religion', 'maritalStatus', 'position', 'actual_department'])
            ->where(function ($query) {
                if ($this->keywordNrp) {
                    $query->where('nrp', 'like', '%' . $this->keywordNrp . '%');
                }
                if ($this->keywordName) {
                    $query->where('name', 'like', '%' . $this->keywordName . '%');
                }
            });
        return view('livewire.personel', [
            'headSlot' => 'Position',
            'personels' => $query->orderBy('id', 'desc')->paginate(5),
            'religions' => Religions::all(),
            'maritalStatuses' => MaritalStatus::all(),
            'positions' => Position::where('taken', 'N')->get(),
            'ranks' => Rank::where('active', 'Y')->get(),
            'actualDepartments' => Department::all(),
        ]);
    }
}
