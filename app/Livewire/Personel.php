<?php

namespace App\Livewire;


use App\Models\Position;
use App\Models\Department;
use App\Models\Level;
use App\Models\MaritalStatus;
use App\Models\Personel as ModelsPersonel;
use App\Models\Religions;
use App\Models\Rank;
use App\Models\Branch;
use App\Models\Gender;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Imports\PersonelsImport;
use Maatwebsite\Excel\Facades\Excel;


class Personel extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['modalClosed' => 'resetForm'];

    #[Layout('components.layouts.app', [
        'title' => 'Positions',
    ])]

    public $keywordNrp = '';
    public $keywordName = '';
    public $keywordReligion = '';
    public $keywordLevelId = '';
    public $keywordDepartment = '';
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
    public $photo;     // untuk file upload baru
    public $oldPhoto;  // untuk path foto lama
    // public $photo;
    // public $photo; // Untuk upload file
    public $is_status; // Use is_status to avoid conflict with Laravel's built-in status
    public $isEdit = false;
    public $importFile;
    public $nik; // National Identification Number
    public $branch_id; // Branch ID for the personel
    public $korps; // Corps or Division
    public $gender_id;
    public $children; // Number of children
    public $date_of_joining;




    public function importExcel()
    {
        $this->validate([
            'importFile' => 'required|file|mimes:xlsx,xls',
        ]);
        try {
            Excel::import(new PersonelsImport, $this->importFile);
            session()->flash('message', 'Import personel berhasil!');
        } catch (\Exception $e) {
            session()->flash('message', 'Import gagal: ' . $e->getMessage());
        }
        $this->reset('importFile');
    }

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
            'date_of_birth' => 'required|date',
            'marital_status' => 'required|integer|exists:marital_statuses,id',
            'position' => 'required|integer|exists:positions,id|unique:personels,position_id',
            'rank' => 'required|integer|exists:ranks,id',
            'actual_department' => 'required|integer|exists:departments,id',
            'nik' => 'required|unique:personels,nik|size:16',
            'branch_id' => 'required|integer|exists:branches,id',
            'gender_id' => 'required|integer|exists:genders,id',
            'date_of_joining' => 'required|date',
            // 'photo' => 'nullable|mimes:jpg,jpeg,png,gif,webp|max:2048',

        ];

        // validasi foto hanya kalau user upload file baru
        if ($this->photo && is_object($this->photo)) {
            $rules['photo'] = 'mimes:jpg,jpeg,png,gif,webp|max:2048';
        }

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
            $rules['nik'] = 'required|unique:personels,nik,' . $this->personelId;
            // $rules['position_id'] = 'required|unique:personels,position_id,' . $this->position;
        }

        $messages = [
            // 'nrp.required' => 'NRP wajib diisi!',
            // 'nrp.unique' => 'NRP sudah terdaftar!',
            'name.required' => 'Nama wajib diisi!',
            'place_of_birth.required' => 'Tempat lahir wajib diisi!',
            'date_of_birth.required' => 'Tanggal lahir wajib diisi!',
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
            'position.unique' => 'Posisi sudah terdaftar untuk personel lain!',
            'rank.required' => 'Pangkat wajib diisi!',
            'actual_department.required' => 'Departemen aktual wajib diisi!',
            // 'photo.required' => 'Foto wajib diupload!',
            'photo.mimes' => 'Foto harus berupa file gambar (jpg, jpeg, png, gif, webp)!',
            'photo.max' => 'Ukuran foto maksimal 2MB!',
            'nik.required' => 'NIK wajib diisi!',
            'nik.unique' => 'NIK sudah terdaftar!',
            'nik.size' => 'NIK harus 16 karakter!',
            'branch_id.required' => 'Branch wajib diisi!',
            'gender_id.required' => 'Jenis kelamin wajib diisi!',
            'date_of_joining.required' => 'Tanggal bergabung wajib diisi!',
        ];

        $this->validate($rules, $messages);

        // Handle upload foto
        if ($this->photo && is_object($this->photo)) {
            $photoPath = $this->photo->store('photos', 'public');
            $this->photo = $photoPath;
        } elseif (!$this->photo || $this->photo === '') {
            // Jika tidak upload, set default
            $this->photo = 'photos/default.png'; // pastikan file ini ada di storage/app/public/photos/default.png
        }
        if ($this->isEdit && $this->personelId) {
            // Update
            $personel = ModelsPersonel::find($this->personelId);
            if ($personel) {

                $oldPositionId = $personel->position_id; // simpan posisi lama
                $personel->update([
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
                    'is_status' => 'active', // Set status to active when updating
                    'nik' => $this->nik,
                    'branch_id' => $this->branch_id,
                    'korps' => $this->korps,
                    'gender_id' =>$this->gender_id,
                    'children' =>$this->children,
                    'date_of_joining' =>$this->date_of_joining,
                ]);

                // kosongkan posisi lama kalau pindah
                if ($oldPositionId && $oldPositionId != $this->position) {
                    Position::where('id', $oldPositionId)->update(['taken' => 'N']);
                }

                // tandai posisi baru jadi terisi
                if ($this->position) {
                    Position::where('id', $this->position)->update(['taken' => 'Y']);
                }

                session()->flash('message', 'Data personel berhasil diperbarui.');
                //  $this->resetForm();
            } else {
                session()->flash('message', 'Data personel tidak ditemukan.');
                //  $this->resetForm();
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
                'is_status' => 'active', // Set default status to active when creating
                'nik' => $this->nik,
                'branch_id' => $this->branch_id,
                'korps' => $this->korps,
                'gender_id' =>$this->gender_id,
                'children' =>$this->children,
                'date_of_joining' =>$this->date_of_joining,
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
            $this->date_of_birth = $personel->date_of_birth;
            $this->religion_id = $personel->religion_id;
            $this->marital_status = $personel->marital_status_id;
            $this->photo = $personel->photo;
            $this->rank = $personel->rank_id;
            $this->position = $personel->position_id;
            $this->actual_department = $personel->actual_department_id;
            // $this->is_status = $personel->is_status;
            $this->nik = $personel->nik;
            $this->branch_id = $personel->branch_id;
            $this->korps = $personel->korps;
            $this->gender_id = $personel->gender_id;
            $this->children = $personel->children;
            $this->date_of_joining = $personel->date_of_joining;

            session()->flash('message_modal', 'Data personel berhasil dimuat.');
            session()->flash('alert-type', 'success');
        } else {
            session()->flash('message_modal', 'Data personel tidak ditemukan.');
            session()->flash('alert-type', 'danger');
        }
    }

    public function resetSearch()
    {
        $this->keywordNrp = '';
        $this->keywordName = '';
        $this->keywordReligion = '';
        $this->keywordLevelId = '';
        $this->keywordDepartment = '';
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
            // Hapus file foto jika bukan default
            if ($personel->photo && $personel->photo !== 'photos/default.png') {
                $photoPath = storage_path('app/public/' . $personel->photo);
                if (file_exists($photoPath)) {
                    @unlink($photoPath);
                }
            }
            $personel->delete();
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
            'address',
            'place_of_birth',
            'date_of_birth',
            'religion_id',
            'marital_status',
            'rank',
            'photo',
            'position',
            'actual_department',
            'is_status',
            'isEdit',
            'oldPhoto', // Reset old photo path
            'importFile', // Reset import file
            'nik',
            'branch_id',
            'korps',
            'gender_id',
            'children',
            'date_of_joining',
        ]);
        $this->resetValidation();
        $this->dispatch('close-modal');
    }

    public function render()
    {
        $query = ModelsPersonel::select([
        'id',
        'nrp',
        'name',
        'branch_id',
        'rank_id',
        'position_id',
        'religion_id',
        'marital_status_id',
        'actual_department_id',
        'date_of_birth',
        'is_status'
    ])
        ->with([
            // 'religion',
            // 'maritalStatus',
            // 'position', 
            // 'actual_department'

        'branch:id,name',
        'rank:id,name',
        'religion:id,name',
        'maritalStatus:id,status',
        'position:id,name,department_id,level_id',
        'position.department:id,name',
        'position.level:id,name',
        'actual_department:id,name'
                
            ])
            ->where(function ($query) {
                if ($this->keywordNrp) {
                    $query->where('nrp', 'like', '%' . $this->keywordNrp . '%');
                }
                if ($this->keywordName) {
                    $query->where('name', 'like', '%' . $this->keywordName . '%');
                }
                if ($this->keywordReligion) {
                    $query->where('religion_id', 'like', '%' . $this->keywordReligion . '%');
                }
                if ($this->keywordLevelId) {
                    $query->whereHas('position.level', function ($q) { //akan melakukan join ke tabel positions lalu ke levels sesuai relasi di model.
                        $q->where('id', 'like', '%' . $this->keywordLevelId . '%');
                    });
                }
                if ($this->keywordDepartment) {
                    $query->whereHas('position.department', function ($q) { //akan melakukan join ke tabel positions lalu ke levels sesuai relasi di model.
                        $q->where('id', 'like', '%' . $this->keywordDepartment . '%');
                    });
                }
            });


        // default ambil posisi kosong
        $positions = Position::where('taken', 'N')->get();

        // kalau lagi edit, tambahkan posisi lama meskipun taken=Y
        if ($this->isEdit && $this->position) {
            $currentPosition = Position::find($this->position);
            if ($currentPosition) {
                $positions->push($currentPosition);
            }
        }



        return view('livewire.personel', [
            'headSlot' => 'Personel',
            'personels' => $query
                ->where('is_status', 'active') // Hanya tampilkan personel dengan status 'active'
                ->orderBy('id', 'desc')
                ->paginate(6),
            'religions' => Religions::all(),
            'maritalStatuses' => MaritalStatus::all(),
            'positions' => Position::all(),
            'ranks' => Rank::where('active', 'Y')->get(),
            'actualDepartments' => Department::all(),
            'levels' => Level::all(), // Assuming you have a Level model and table
            'branches' => Branch::all(), // Assuming you have a Branch model and table
            'availablePositions' => $positions,
            'genders' => Gender::all(), // Assuming you have
        ]);
    }
}
