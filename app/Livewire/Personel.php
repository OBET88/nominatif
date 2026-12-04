<?php

namespace App\Livewire;


use App\Models\Position;
use App\Models\Department;
use App\Models\Level;
use App\Models\MaritalStatus;
use App\Models\Personel as ModelsPersonel;
use App\Models\PersonelDocument;
use App\Models\Religions;
use App\Models\Rank;
use App\Models\Branch;
use App\Models\Gender;
use App\Models\StrengthType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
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
    public $viewPersonelId;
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
    public $notes;
    public $kep_pangkat;
    public $tmt_pangkat;
    public $kep_jabatan;
    public $tmt_jabatan;
    public $photo;     // untuk file upload baru
    public $oldPhoto;  // untuk path foto lama
    // public $photo;
    // public $photo; // Untuk upload file
    public $is_status; // Use is_status to avoid conflict with Laravel's built-in status
    public $isEdit = false;
    public $importFile;
    public $nik; // National Identification Number
    public $npwp;
    public $no_bpjs;
    public $branch_id; // Branch ID for the personel
    public $strength_type;
    public $korps; // Corps or Division
    public const DOCUMENT_PRESETS = [
        'Riwayat Hidup',
        'KEP',
        'SKP',
        'KK',
        'BPJS',
        'NPWP',
        'KTP',
        'Ijazah',
    ];


    public $gender_id;
    public $blood_type;
    public $children; // Number of children
    public $spouse_name;
    public $marriage_certificate_number;
    public $father_name;
    public $mother_name;
    public $date_of_joining;
    public array $documentUploads = [];

    public function mount()
    {
        $this->initDocumentUploads();
    }

    private function initDocumentUploads(): void
    {
        $this->documentUploads = [
            ['uid' => uniqid('doc_', true), 'preset' => '', 'custom_name' => '', 'file' => null],
        ];
    }

    public function addDocumentRow(): void
    {
        $this->documentUploads[] = [
            'uid' => uniqid('doc_', true),
            'preset' => '',
            'custom_name' => '',
            'file' => null,
        ];
    }

    public function removeDocumentRow(int $index): void
    {
        unset($this->documentUploads[$index]);
        $this->documentUploads = array_values($this->documentUploads);
    }




    public function updatedBranchId($value): void
    {
        $branch = $value ? Branch::find($value) : null;

        if ($this->rank && ! Rank::selectableForBranch($branch)->whereKey($this->rank)->exists()) {
            $this->reset('rank');
        }
        $this->resetValidation('rank');
    }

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
        $savedPersonel = $this->isEdit && $this->personelId ? ModelsPersonel::find($this->personelId) : null;
        $currentStrengthType = $savedPersonel?->strength_type;
        $branch = $this->branch_id ? Branch::find($this->branch_id) : null;
        $savedRankId = (string) $savedPersonel?->branch_id === (string) $this->branch_id
            ? $savedPersonel?->rank_id
            : null;

        $rules = [
            'nrp' => 'required|unique:personels,nrp',
            'name' => 'required|string|max:255',
            'religion_id' => 'required|integer|exists:religions,id',
            'email' => 'required|email|max:255|unique:personels,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'place_of_birth' => 'required|string|max:255',
            'date_of_birth' => 'required|date_format:Y-m-d',
            'marital_status' => 'required|integer|exists:marital_statuses,id',
            'position' => 'required|integer|exists:positions,id|unique:personels,position_id',
            'rank' => ['bail', 'required', 'integer', function ($attribute, $value, $fail) use ($branch, $savedRankId) {
                if (! Rank::selectableForBranch($branch, $savedRankId)->whereKey($value)->exists()) {
                    $fail('Pangkat tidak sesuai dengan kategori Branch yang dipilih.');
                }
            }],
            'actual_department' => 'required|integer|exists:departments,id',
            'notes' => 'nullable|string|max:10000',
            'kep_pangkat' => 'nullable|string|max:255',
            'tmt_pangkat' => 'nullable|date_format:Y-m-d',
            'kep_jabatan' => 'nullable|string|max:255',
            'tmt_jabatan' => 'nullable|date_format:Y-m-d',
            'nik' => 'required|unique:personels,nik|size:16',
            'npwp' => 'nullable|string|max:30',
            'no_bpjs' => 'nullable|string|max:30',
            'branch_id' => 'required|integer|exists:branches,id',
            'strength_type' => [
                'required',
                'string',
                Rule::exists('strength_types', 'code')->where(function ($query) use ($currentStrengthType) {
                    $query->where(fn ($eligible) => $eligible->where('is_active', true)->orWhere('code', $currentStrengthType));
                }),
            ],
            'gender_id' => 'required|integer|exists:genders,id',
            'blood_type' => 'nullable|string|max:10',
            'spouse_name' => 'nullable|string|max:255',
            'marriage_certificate_number' => 'nullable|string|max:100',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'date_of_joining' => 'required|date',
            // 'photo' => 'nullable|mimes:jpg,jpeg,png,gif,webp|max:2048',

        ];

        // validasi foto hanya kalau user upload file baru
        if ($this->photo && is_object($this->photo)) {
            $rules['photo'] = 'mimes:jpg,jpeg,png,gif,webp|max:2048';
        }

        if ($this->isEdit && $this->personelId) {
            $rules['nrp'] = 'required|unique:personels,nrp,' . $this->personelId;
            $rules['email'] = 'required|email|max:255|unique:personels,email,' . $this->personelId;
            $rules['position'] = 'required|integer|exists:positions,id|unique:personels,position_id,' . $this->personelId;
            $rules['nik'] = 'required|size:16|unique:personels,nik,' . $this->personelId;
            // $rules['position_id'] = 'required|unique:personels,position_id,' . $this->position;
        }

        $messages = [
            'nrp.required' => 'NRP wajib diisi!',
            'nrp.unique' => 'NRP sudah terdaftar!',
            'name.required' => 'Nama wajib diisi!',
            'place_of_birth.required' => 'Tempat lahir wajib diisi!',
            'date_of_birth.required' => 'Tanggal lahir wajib diisi!',
            'date_of_birth.date_format' => 'Tanggal lahir tidak valid.',
            'religion_id.required' => 'Agama wajib diisi!',
            'email.email' => 'Format email tidak valid!',
            'email.max' => 'Email tidak boleh lebih dari 255 karakter!',
            'email.required' => 'Email wajib diisi!',
            'email.unique' => 'Email sudah terdaftar!',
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
            'kep_jabatan.max' => 'Nomor KEP jabatan maksimal 255 karakter.',
            'tmt_jabatan.date_format' => 'Tanggal TMT jabatan tidak valid.',
            'kep_pangkat.max' => 'Nomor KEP pangkat maksimal 255 karakter.',
            'tmt_pangkat.date_format' => 'Tanggal TMT pangkat tidak valid.',
            // 'photo.required' => 'Foto wajib diupload!',
            'photo.mimes' => 'Foto harus berupa file gambar (jpg, jpeg, png, gif, webp)!',
            'photo.max' => 'Ukuran foto maksimal 2MB!',
            'nik.required' => 'NIK wajib diisi!',
            'nik.unique' => 'NIK sudah terdaftar!',
            'nik.size' => 'NIK harus 16 karakter!',
            'npwp.max' => 'No. NPWP maksimal 30 karakter!',
            'no_bpjs.max' => 'No. BPJS maksimal 30 karakter!',
            'branch_id.required' => 'Branch wajib diisi!',
            'strength_type.required' => 'Jenis kekuatan wajib diisi!',
            'strength_type.exists' => 'Jenis kekuatan tidak valid!',
            'gender_id.required' => 'Jenis kelamin wajib diisi!',
            'blood_type.max' => 'Golongan darah maksimal 10 karakter!',
            'spouse_name.max' => 'Nama istri maksimal 255 karakter!',
            'marriage_certificate_number.max' => 'No. surat nikah maksimal 100 karakter!',
            'father_name.max' => 'Nama ayah maksimal 255 karakter!',
            'mother_name.max' => 'Nama ibu maksimal 255 karakter!',
            'date_of_joining.required' => 'Tanggal bergabung wajib diisi!',
        ];

        foreach ($this->documentUploads as $index => $doc) {
            $hasFile = !empty($doc['file']) && is_object($doc['file']);
            $preset = $doc['preset'] ?? '';
            $customName = trim((string) ($doc['custom_name'] ?? ''));

            if ($hasFile || ($preset === '__custom__' && $customName !== '')) {
                $rules["documentUploads.{$index}.file"] = 'required|file|mimes:pdf,jpg,jpeg,png|max:5120';
                $rules["documentUploads.{$index}.preset"] = 'required|string';
                if ($preset === '__custom__') {
                    $rules["documentUploads.{$index}.custom_name"] = 'required|string|max:100';
                }

                $messages["documentUploads.{$index}.file.required"] = 'File dokumen wajib dipilih!';
                $messages["documentUploads.{$index}.file.mimes"] = 'Dokumen harus berupa PDF, JPG, JPEG, atau PNG!';
                $messages["documentUploads.{$index}.file.max"] = 'Ukuran dokumen maksimal 5MB!';
                $messages["documentUploads.{$index}.preset.required"] = 'Nama dokumen wajib dipilih!';
                $messages["documentUploads.{$index}.custom_name.required"] = 'Nama dokumen manual wajib diisi!';
                $messages["documentUploads.{$index}.custom_name.max"] = 'Nama dokumen maksimal 100 karakter!';
            }
        }

        $validated = $this->validate($rules, $messages);

        $decreeData = [
            'kep_pangkat' => trim($validated['kep_pangkat'] ?? ''),
            'tmt_pangkat' => $validated['tmt_pangkat'] ?? null,
            'kep_jabatan' => trim($validated['kep_jabatan'] ?? ''),
            'tmt_jabatan' => $validated['tmt_jabatan'] ?? null,
        ];

        $decreeData = array_map(fn ($value) => $value === '' ? null : $value, $decreeData);

        DB::transaction(function () use ($savedPersonel, $decreeData) {
            $position = Position::lockForUpdate()->find($this->position);
            if (! $position || ! Position::availableFor($savedPersonel?->id)->whereKey($position->id)->exists()) {
                throw ValidationException::withMessages(['position' => 'Jabatan sudah digunakan. Pilih jabatan lain.']);
            }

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
                $personel = ModelsPersonel::lockForUpdate()->find($this->personelId);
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
                        'notes' => $this->notes,
                        ...$decreeData,
                        'is_status' => 'active', // Set status to active when updating
                        'nik' => $this->nik,
                        'npwp' => $this->npwp ?: null,
                        'no_bpjs' => $this->no_bpjs ?: null,
                        'branch_id' => $this->branch_id,
                        'strength_type' => $this->strength_type,
                        'korps' => $this->korps,
                        'gender_id' =>$this->gender_id,
                        'blood_type' => $this->blood_type ?: null,
                        'children' =>$this->children,
                        'spouse_name' => $this->spouse_name ?: null,
                        'marriage_certificate_number' => $this->marriage_certificate_number ?: null,
                        'father_name' => $this->father_name ?: null,
                        'mother_name' => $this->mother_name ?: null,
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

                    $this->storeUploadedDocuments($personel);

                    session()->flash('message', 'Data personel berhasil diperbarui.');
                    //  $this->resetForm();
                } else {
                    session()->flash('message', 'Data personel tidak ditemukan.');
                    //  $this->resetForm();
                }
            } else {
                // Create
                $newPersonel = ModelsPersonel::create([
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
                    'notes' => $this->notes,
                    ...$decreeData,
                    'is_status' => 'active', // Set default status to active when creating
                    'nik' => $this->nik,
                    'npwp' => $this->npwp ?: null,
                    'no_bpjs' => $this->no_bpjs ?: null,
                    'branch_id' => $this->branch_id,
                    'strength_type' => $this->strength_type,
                    'korps' => $this->korps,
                    'gender_id' =>$this->gender_id,
                    'blood_type' => $this->blood_type ?: null,
                    'children' =>$this->children,
                    'spouse_name' => $this->spouse_name ?: null,
                    'marriage_certificate_number' => $this->marriage_certificate_number ?: null,
                    'father_name' => $this->father_name ?: null,
                    'mother_name' => $this->mother_name ?: null,
                    'date_of_joining' =>$this->date_of_joining,
                ]);
                if ($this->position) {
                    Position::where('id', $this->position)->update(['taken' => 'Y']);
                }
                $this->storeUploadedDocuments($newPersonel);
                session()->flash('message', 'Data personel berhasil disimpan.');
            }
        });

        // Reset fields
        $this->resetForm();
    }

    private function storeUploadedDocuments(ModelsPersonel $personel): void
    {
        foreach ($this->documentUploads as $doc) {
            if (empty($doc['file']) || !is_object($doc['file'])) {
                continue;
            }

            $docName = ($doc['preset'] ?? '') === '__custom__'
                ? trim((string) ($doc['custom_name'] ?? ''))
                : trim((string) ($doc['preset'] ?? ''));

            if ($docName === '') {
                continue;
            }

            $path = $doc['file']->store('personel_documents', 'local');

            PersonelDocument::create([
                'personel_id' => $personel->id,
                'document_name' => $docName,
                'file_path' => $path,
                'original_name' => $doc['file']->getClientOriginalName(),
            ]);
        }
    }

    public function deleteDocument(int $docId): void
    {
        $doc = PersonelDocument::where('id', $docId)
            ->where('personel_id', $this->personelId)
            ->first();

        if ($doc) {
            Storage::disk('local')->delete($doc->file_path);
            $doc->delete();
        }
    }

    public function deleteLegacyDocument(string $column): void
    {
        if (!array_key_exists($column, ModelsPersonel::LEGACY_DOCUMENT_COLUMNS) || !$this->personelId) {
            return;
        }

        $personel = ModelsPersonel::find($this->personelId);
        if ($personel && $personel->{$column}) {
            Storage::disk('local')->delete($personel->{$column});
            $personel->update([$column => null]);
        }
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
            $this->rank = Rank::selectableForBranch($personel->branch, $personel->rank_id)
                ->whereKey($personel->rank_id)->value('id');
            $this->position = $personel->position_id;
            $this->actual_department = $personel->actual_department_id;
            $this->notes = $personel->notes;
            $this->kep_pangkat = $personel->kep_pangkat;
            $this->tmt_pangkat = $personel->tmt_pangkat?->format('Y-m-d');
            $this->kep_jabatan = $personel->kep_jabatan;
            $this->tmt_jabatan = $personel->tmt_jabatan?->format('Y-m-d');
            // $this->is_status = $personel->is_status;
            $this->nik = $personel->nik;
            $this->npwp = $personel->npwp;
            $this->no_bpjs = $personel->no_bpjs;
            $this->branch_id = $personel->branch_id;
            $this->strength_type = $personel->strength_type;
            $this->korps = $personel->korps;
            $this->gender_id = $personel->gender_id;
            $this->blood_type = $personel->blood_type;
            $this->children = $personel->children;
            $this->spouse_name = $personel->spouse_name;
            $this->marriage_certificate_number = $personel->marriage_certificate_number;
            $this->father_name = $personel->father_name;
            $this->mother_name = $personel->mother_name;
            $this->date_of_joining = $personel->date_of_joining;
            $this->initDocumentUploads();

            session()->flash('message_modal', 'Data personel berhasil dimuat.');
            session()->flash('alert-type', 'success');
        } else {
            session()->flash('message_modal', 'Data personel tidak ditemukan.');
            session()->flash('alert-type', 'danger');
        }
    }

    public function viewPersonel($personelId): void
    {
        $this->viewPersonelId = $personelId;
    }

    public function updating(string $property): void
    {
        if (in_array($property, ['keywordNrp', 'keywordName', 'keywordReligion', 'keywordLevelId', 'keywordDepartment'], true)) {
            $this->resetPage();
        }
    }

    public function resetSearch()
    {
        $this->keywordNrp = '';
        $this->keywordName = '';
        $this->keywordReligion = '';
        $this->keywordLevelId = '';
        $this->keywordDepartment = '';
        $this->resetPage();
    }

    public function confirmDelete($personelId)
    {
        $this->personelId = $personelId;
        $this->dispatch('open-modal', 'modal-delete');
    }

    public function deletePersonel()
    {
        $personel = ModelsPersonel::find($this->personelId);
        if ($personel) {
            if ($personel->photo && $personel->photo !== 'photos/default.png') {
                $photoPath = storage_path('app/public/' . $personel->photo);
                if (file_exists($photoPath)) {
                    @unlink($photoPath);
                }
            }
            foreach ($personel->documents as $doc) {
                Storage::disk('local')->delete($doc->file_path);
            }
            foreach (array_keys(ModelsPersonel::LEGACY_DOCUMENT_COLUMNS) as $col) {
                if ($personel->{$col}) {
                    Storage::disk('local')->delete($personel->{$col});
                }
            }
            if ($personel->position_id) {
                Position::where('id', $personel->position_id)->update(['taken' => 'N']);
            }
            $personel->delete();
            session()->flash('message', 'Data personel berhasil dihapus.');
            session()->flash('alert-type', 'success');
        } else {
            session()->flash('message', 'Data personel tidak ditemukan.');
            session()->flash('alert-type', 'danger');
        }
        $this->dispatch('close-modal');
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
            'notes',
            'kep_pangkat',
            'tmt_pangkat',
            'kep_jabatan',
            'tmt_jabatan',
            'is_status',
            'isEdit',
            'oldPhoto', // Reset old photo path
            'importFile', // Reset import file
            'nik',
            'npwp',
            'no_bpjs',
            'branch_id',
            'strength_type',
            'korps',
            'gender_id',
            'blood_type',
            'children',
            'spouse_name',
            'marriage_certificate_number',
            'father_name',
            'mother_name',
            'date_of_joining',
        ]);
        $this->initDocumentUploads();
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
        'strength_type',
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
        'strengthType:code,name',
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
                    $query->where('religion_id', $this->keywordReligion);
                }
                if ($this->keywordLevelId) {
                    $query->whereHas('position.level', function ($q) {
                        $q->whereKey($this->keywordLevelId);
                    });
                }
                if ($this->keywordDepartment) {
                    $query->whereHas('position.department', function ($q) {
                        $q->whereKey($this->keywordDepartment);
                    });
                }
            });


        $savedDocuments = collect();
        $legacyDocuments = [];
        $editingPersonel = null;
        if ($this->isEdit && $this->personelId) {
            $savedDocuments = PersonelDocument::where('personel_id', $this->personelId)
                ->latest()
                ->get();

            $editingPersonel = ModelsPersonel::find($this->personelId);
            if ($editingPersonel) {
                foreach (ModelsPersonel::LEGACY_DOCUMENT_COLUMNS as $col => $label) {
                    if (!empty($editingPersonel->{$col})) {
                        $legacyDocuments[] = [
                            'column' => $col,
                            'label' => $label,
                            'path' => $editingPersonel->{$col},
                        ];
                    }
                }
            }
        }

        $branches = Branch::all();
        $selectedBranch = $branches->find($this->branch_id);
        $savedRankId = (string) $editingPersonel?->branch_id === (string) $this->branch_id
            ? $editingPersonel?->rank_id
            : null;
        $ranks = $selectedBranch?->category_id
            ? Rank::selectableForBranch($selectedBranch, $savedRankId)->orderBy('id')->get()
            : collect();

        $viewingPersonel = $this->viewPersonelId
            ? ModelsPersonel::with(['branch', 'strengthType', 'rank.category', 'position.department', 'actual_department', 'religion', 'maritalStatus', 'gender', 'documents'])
                ->find($this->viewPersonelId)
            : null;

        // Keep the current position in the edit options even if its ownership
        // data is temporarily out of sync with the availability scope.
        $positions = Position::availableFor($editingPersonel?->id)
            ->with('department')
            ->orderBy('name')
            ->get();
        if ($editingPersonel?->position_id && ! $positions->contains('id', $editingPersonel->position_id)) {
            $currentPosition = Position::with('department')->find($editingPersonel->position_id);
            if ($currentPosition) {
                $positions->push($currentPosition);
                $positions = $positions->sortBy('name')->values();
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
            'positions' => $positions,
            'ranks' => $ranks,
            'actualDepartments' => Department::all(),
            'levels' => Level::all(), // Assuming you have a Level model and table
            'branches' => $branches,
            'branchHasCategory' => (bool) $selectedBranch?->category_id,
            'genders' => Gender::all(), // Assuming you have
            'strengthOptions' => StrengthType::options($editingPersonel?->strength_type),
            'documentPresets' => self::DOCUMENT_PRESETS,
            'savedDocuments' => $savedDocuments,
            'legacyDocuments' => $legacyDocuments,
            'viewingPersonel' => $viewingPersonel,
        ]);
    }
}
