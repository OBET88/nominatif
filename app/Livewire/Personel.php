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
    public $date_of_birth;
    public $religion_id;
    public $marital_status;
    public $position;
    public $rank;
    public $actual_department;
    public $photo;
    public $status = 'active';
    public $isEdit = false;


    public function save()
    {

        $rules = [
            'nrp' => 'required|unique:personels,nrp',
            'name' => 'required|string|max:255',

            'religion_id' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'place_of_birth' => 'required|string|max:255',
            // 'date_of_birth' => 'required',
            'marital_status' => 'required|string|max:255',
            // 'photo' => 'nullable|image|max:2048', // Assuming photo is an image file
            'position' => 'required|string|max:255',
            'rank' => 'required|string|max:255',
            'actual_department' => 'required|exists:departments,id',
            'status' => 'in:active,inactive',
        ];

        if ($this->isEdit && $this->personelId) {
            $rules['nrp'] = 'required|unique:personels,nrp,' . $this->personelId;
            // $rules['position_id'] = 'required|unique:personels,position_id,' . $this->position;
        }

        $messages = [
            'nrp.required' => 'NRP wajib diisi!',
            'nrp.unique' => 'NRP sudah terdaftar!',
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
                    'rank' => $this->rank,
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
                // 'date_of_birth' => $this->date_of_birth,
                'religion_id' => $this->religion_id,
                'marital_status_id' => $this->marital_status,
                'photo' => $this->photo,
                'rank' => $this->rank,
                'position_id' => $this->position,
                'actual_department_id' => $this->actual_department,
                'is_status' => $this->status,
            ]);
            session()->flash('message', 'Data personel berhasil disimpan.');
        }
        // Reset fields
        $this->resetForm();
    }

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
