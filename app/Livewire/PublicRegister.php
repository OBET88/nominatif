<?php

namespace App\Livewire;

use App\Models\Personel;
use App\Models\QrCampaign;
use App\Models\RegistrationLog;
use App\Models\Religions;
use App\Models\MaritalStatus;
use App\Models\Department;
use App\Models\Rank;
use App\Models\Branch;
use App\Models\Gender;
use App\Models\Level;
use App\Models\Position;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class PublicRegister extends Component
{
    use WithFileUploads;

    #[Layout('components.layouts.public', [
        'title' => 'Registrasi Personel',
    ])]

    public $token = '';
    public $campaign = null;
    public $step = 1; // 1: NRP check, 2: Personal, 3: Organizational, 4: Upload, 5: Review
    public $maxSteps = 5;
    public $progressPercent = 0;
    
    // Step 1: NRP/NIP
    public $nrp = '';
    public $nrpExists = false;
    public $existingPersonel = null;
    
    // Personal Data
    public $name = '';
    public $email = '';
    public $phone = '';
    public $address = '';
    public $place_of_birth = '';
    public $date_of_birth = '';
    public $religion_id = '';
    public $marital_status = '';
    public $gender_id = '';
    public $children = 0;
    public $nik = '';
    public $korps = '';
    public $branch_id = '';
    public $branch_search = '';

    // Organizational Data
    public $rank = '';
    public $rank_search = '';
    public $position = '';
    public $position_search = '';
    public $actual_department = '';
    public $date_of_joining = '';
    
    // Upload
    public $photo;
    public $documents = [];

    // Specific document fields
    public $riwayat_hidup;
    public $kep;
    public $skp;
    public $kk;
    public $bpjs;

    // Track files from session (so step 5 review can show them without re-upload).
    // Public agar blade bisa akses langsung. Nilai di-set di render() dari session,
    // jadi selalu fresh — tidak terpengaruh oleh Livewire snapshot.
    public $photoFromSession = false;
    public $documentsFromSession = [];

    // Session key
    public $sessionKey = '';
    
    // Edit control
    public $canEditExisting = true;
    public $editInfoMessage = '';
    
    // Validation
    public $error = '';
    public $success = '';

    protected $messages = [
        'nrp.required' => 'NRP/NIP wajib diisi!',
        'nrp.unique' => 'NRP sudah terdaftar!',
        'nik.required' => 'NIK wajib diisi!',
        'nik.size' => 'NIK harus 16 karakter!',
        'name.required' => 'Nama wajib diisi!',
        'email.required' => 'Email wajib diisi!',
        'email.email' => 'Format email tidak valid!',
        'email.unique' => 'Email sudah digunakan oleh personel lain. Untuk mengedit data tersebut, kembali ke Langkah 1 dan masukkan NRP yang terdaftar.',
        'date_of_birth.required' => 'Tanggal lahir wajib diisi!',
        'religion_id.required' => 'Agama wajib diisi!',
        'marital_status.required' => 'Status pernikahan wajib diisi!',
        'gender_id.required' => 'Jenis kelamin wajib diisi!',
        'branch_id.required' => 'Cabang wajib diisi!',
        'rank.required' => 'Pangkat wajib diisi!',
        'position.required' => 'Jabatan wajib diisi!',
        'actual_department.required' => 'Departemen aktual wajib diisi!',
        'date_of_joining.required' => 'Tanggal bergabung wajib diisi!',
    ];

    public function mount($token = null)
    {
        $this->token = $token;

        $this->campaign = QrCampaign::where('token', $token)->first();

        if (!$this->campaign) {
            $this->error = 'Token kampanye tidak valid.';
            return;
        }

        if (!$this->campaign->isActive()) {
            $this->error = 'Kampanye tidak aktif atau sudah berakhir.';
            return;
        }

        // Initialize session
        $this->sessionKey = 'qr_registration_' . $this->campaign->token . '_' . session()->getId();

        // Load data dari session JIKA ada NRP tersimpan — artinya user
        // pernah input NRP sebelumnya (navigate antar step).
        // Jika tak ada NRP di session, step 1 harus kosong.
        $savedNrp = Session::get($this->sessionKey . '_nrp');
        if ($savedNrp) {
            $this->loadFromSession();
        }

        // Selalu load flag upload agar step 4 & 5 bisa tampilkan file yang sudah tersimpan
        // (mis. user refresh di step 4/5 tanpa NRP di session utama)
        $this->photoFromSession     = Session::get($this->sessionKey . '_photo', false);
        $this->documentsFromSession = Session::get($this->sessionKey . '_documents', []);

        // Catatan: $step, $photoFromSession, $documentsFromSession sudah di-persist
        // otomatis oleh Livewire snapshot (public properties). Tidak perlu persist manual
        // ke session — itu justru membuat refresh selalu restore ke step lama,
        // padahal user ingin mulai fresh.
        //
        // Yang TIDAK bisa di-persist oleh Livewire snapshot:
        // - Property file upload ($photo, $riwayat_hidup, dll) — harus di-handle manual
        // - Eloquent model ($existingPersonel) — harus re-fetch dari DB
    }

    public function loadFromSession()
    {
        $data = Session::get($this->sessionKey, []);
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }

        // Load upload flags so step 4 & 5 can show previously uploaded files
        $this->photoFromSession     = Session::get($this->sessionKey . '_photo', false);
        $this->documentsFromSession = Session::get($this->sessionKey . '_documents', []);
    }

    public function saveToSession()
    {
        $data = [
            'nrp' => $this->nrp,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'place_of_birth' => $this->place_of_birth,
            'date_of_birth' => $this->date_of_birth,
            'religion_id' => $this->religion_id,
            'marital_status_id' => $this->marital_status,
            'gender_id' => $this->gender_id,
            'children' => $this->children,
            'nik' => $this->nik,
            'korps' => $this->korps,
            'branch_id' => $this->branch_id,
            'rank' => $this->rank,
            'position' => $this->position,
            'actual_department' => $this->actual_department,
            'date_of_joining' => $this->date_of_joining,
            'canEditExisting' => $this->canEditExisting,
            'editInfoMessage' => $this->editInfoMessage,
        ];
        Session::put($this->sessionKey, $data);
        Session::put($this->sessionKey . '_nrp', $this->nrp);
        Session::put($this->sessionKey . '_step', $this->step);
    }

    public function clearSession()
    {
        Session::forget($this->sessionKey);
        Session::forget($this->sessionKey . '_nrp');
        Session::forget($this->sessionKey . '_photo');
        Session::forget($this->sessionKey . '_documents');
        Session::forget($this->sessionKey . '_step');

        // Reset form fields
        $this->reset([
            'nrp', 'nrpExists', 'existingPersonel', 'canEditExisting', 'editInfoMessage',
            'name', 'email', 'phone', 'address', 'place_of_birth', 'date_of_birth',
            'religion_id', 'marital_status', 'gender_id', 'children', 'nik', 'korps', 'branch_id',
            'rank', 'position', 'actual_department', 'date_of_joining',
            'photo', 'documents', 'error', 'success'
        ]);
        $this->step = 1;
    }

    // Step 1: Check NRP
    public function checkNrp()
    {
        $this->validate([
            'nrp' => 'required|string|min:3',
        ]);

        // Jika NRP berbeda dari yang tersimpan di session, reset form
        // supaya data orang sebelumnya tidak ikut terbawa
        $savedNrp = Session::get($this->sessionKey . '_nrp');
        $inputNrp = $this->nrp;
        if ($savedNrp && $savedNrp !== $inputNrp) {
            $this->clearSession();
            $this->nrp = $inputNrp; // clearSession() mereset $this->nrp — kembalikan
        }

        $existing = Personel::where('nrp', $this->nrp)->first();
        
        if ($existing) {
            // Check registration log for 7-day edit rule
            $registrationLog = RegistrationLog::where('qr_campaign_id', $this->campaign->id)
                ->where('nrp', $this->nrp)
                ->where('status', 'submitted')
                ->latest('submitted_at')
                ->first();
            
            $canEdit = false;
            $editMessage = '';
            
            if ($registrationLog && $registrationLog->submitted_at) {
                $daysSinceSubmit = $registrationLog->submitted_at->diffInDays(now());
                if ($daysSinceSubmit < 7) {
                    $canEdit = true;
                    $editMessage = "Data dapat diedit (submit {$daysSinceSubmit} hari lalu).";
                } else {
                    $editMessage = "Data sudah submit {$daysSinceSubmit} hari lalu. Edit hanya via admin.";
                }
            } else {
                // No registration log found, allow edit
                $canEdit = true;
                $editMessage = 'Data dapat diedit.';
            }
            
            $this->nrpExists = true;
            $this->existingPersonel = $existing;
            $this->canEditExisting = $canEdit;
            $this->editInfoMessage = $editMessage;
            
            // Check if campaign allows editing existing
            if (!$this->campaign->allow_edit_existing || !$canEdit) {
                $this->error = $editMessage ?: 'NRP sudah terdaftar dan tidak dapat diedit.';
                return;
            }
            
            // Pre-fill data from existing personel
            $this->name = $existing->name;
            $this->email = $existing->email;
            $this->phone = $existing->phone;
            $this->address = $existing->address;
            $this->place_of_birth = $existing->place_of_birth;
            $this->date_of_birth = $existing->date_of_birth;
            $this->religion_id = $existing->religion_id;
            $this->marital_status = $existing->marital_status_id;
            $this->gender_id = $existing->gender_id;
            $this->children = $existing->children;
            $this->nik = $existing->nik;
            $this->korps = $existing->korps;
            $this->branch_id = $existing->branch_id;
            $this->rank = $existing->rank_id;
            $this->position = $existing->position_id;
            $this->actual_department = $existing->actual_department_id;
            $this->date_of_joining = $existing->date_of_joining;
            
            // Load path foto + dokumen dari DB ke session flag agar step 4
            // tampilkan "tersimpan" dan tidak minta upload ulang
            if ($existing->photo) {
                $this->photoFromSession = $existing->photo;
                Session::put($this->sessionKey . '_photo', $existing->photo);
            }

            $docs = [];
            foreach (['riwayat_hidup', 'kep', 'skp', 'kk', 'bpjs'] as $docKey) {
                $dbCol = $docKey . '_path';
                if ($existing->$dbCol) {
                    $docs[$docKey] = $existing->$dbCol;
                }
            }
            if (!empty($docs)) {
                $this->documentsFromSession = $docs;
                Session::put($this->sessionKey . '_documents', $docs);
            }

            $this->saveToSession();
            $this->nextStep();
        } else {
            $this->nrpExists = false;
            $this->existingPersonel = null;
            $this->canEditExisting = true;
            $this->editInfoMessage = '';
            $this->saveToSession();
            $this->nextStep();
        }
    }

    public function updatedBranchId($value)
    {
        // Reset rank dan position saat branch berubah.
        // Jika data sudah ter-hydrate dari session/DB (rank & position sudah terisi),
        // jangan reset — biarkan user pilih ulang kalau mau.
        if ($this->rank === '' && $this->position === '') {
            $this->rank_search = '';
            $this->position_search = '';
        }
    }

    public function nextStep()
    {
        \Log::info('nextStep called', ['step_before' => $this->step, 'maxSteps' => $this->maxSteps]);
        if ($this->step < $this->maxSteps) {
            $this->step++;
        }
        // Saat masuk ke step 4, hydrate flag upload dari session
        if ($this->step === 4) {
            $this->photoFromSession     = \Illuminate\Support\Facades\Session::get($this->sessionKey . '_photo', false);
            $this->documentsFromSession = \Illuminate\Support\Facades\Session::get($this->sessionKey . '_documents', []);
        }
        \Log::info('nextStep done', ['step_after' => $this->step]);
    }

    public function previousStep()
    {
        if ($this->step > 1) {
            $this->step--;
            // Saat kembali ke step 4, isi flag upload dari session agar blade tampilkan file yang sudah tersimpan
            if ($this->step === 4) {
                $this->photoFromSession     = Session::get($this->sessionKey . '_photo', false);
                $this->documentsFromSession = Session::get($this->sessionKey . '_documents', []);
            }
            // Persist step ke session sudah dihapus — Livewire snapshot handle step
        }
    }

    public function initStep3()
    {
        // Select2 is loaded via inline script in step 3 partial
    }

    public function selectRank($rankId)
    {
        $this->rank = $rankId;
        $this->rank_search = '';
    }

    public function selectPosition($positionId)
    {
        $this->position = $positionId;
        $this->position_search = '';
    }

    public function selectBranch($branchId)
    {
        $this->branch_id = $branchId;
        $this->branch_search = '';
    }

    // Step 2: Personal Data
    public function savePersonal()
    {
        Log::info('savePersonal called', ['step_before' => $this->step, 'nrpExists' => $this->nrpExists]);
        
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:personels,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'place_of_birth' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'religion_id' => 'required|integer|exists:religions,id',
            'marital_status' => 'required|integer|exists:marital_statuses,id',
            'gender_id' => 'required|integer|exists:genders,id',
            'children' => 'nullable|integer|min:0',
            'nik' => 'required|string|size:16|unique:personels,nik',
            'korps' => 'nullable|string|max:255',
            'branch_id' => 'required|integer|exists:branches,id',
        ];

        // If editing existing, adjust unique rules
        if ($this->nrpExists && $this->existingPersonel) {
            $rules['email'] = 'required|email|max:255|unique:personels,email,' . $this->existingPersonel->id . ',id';
            $rules['nik'] = 'required|string|size:16|unique:personels,nik,' . $this->existingPersonel->id . ',id';
        }

        Log::info('savePersonal rules', ['rules' => $rules]);
        Log::info('savePersonal data', [
            'name' => $this->name,
            'email' => $this->email,
            'nik' => $this->nik,
            'religion_id' => $this->religion_id,
            'marital_status_id' => $this->marital_status,
            'gender_id' => $this->gender_id,
            'branch_id' => $this->branch_id,
            'date_of_birth' => $this->date_of_birth,
        ]);

        try {
            $validated = $this->validate($rules);
            Log::info('savePersonal validation passed', ['validated' => $validated]);
            $this->saveToSession();
            $this->nextStep();
            Log::info('savePersonal done', ['step_after' => $this->step]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('savePersonal validation failed', ['errors' => $e->errors()]);
            throw $e;
        } catch (\Throwable $e) {
            Log::error('savePersonal exception', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            throw $e;
        }
    }

    // Step 3: Organizational Data
    public function saveOrganizational()
    {
        \Log::info('saveOrganizational called', [
            'step_before' => $this->step,
            'rank' => $this->rank,
            'position' => $this->position,
            'actual_department' => $this->actual_department,
            'date_of_joining' => $this->date_of_joining,
        ]);
        
        $rules = [
            'rank' => 'required|integer|exists:ranks,id',
            'position' => 'required|integer|exists:positions,id',
            'actual_department' => 'required|integer|exists:departments,id',
            'date_of_joining' => 'required|date',
        ];

        try {
            $this->validate($rules);
            $this->saveToSession();
            $this->nextStep();
            \Log::info('saveOrganizational done', ['step_after' => $this->step]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('saveOrganizational validation failed', ['errors' => $e->errors()]);
            throw $e;
        }
    }

    // Step 4: Upload
    public function saveUpload()
    {
        // Jika sudah ada path di session (user kembali dari step 5), tak perlu re-upload
        $existingPhoto = Session::get($this->sessionKey . '_photo');
        $existingDocs = Session::get($this->sessionKey . '_documents', []);

        // Photo: required jika belum ada di session
        $rules = [];
        if (!$existingPhoto && !$this->photo) {
            $rules['photo'] = 'required|mimes:jpg,jpeg,png|max:2048';
        } elseif ($this->photo) {
            $rules['photo'] = 'mimes:jpg,jpeg,png|max:2048';
        }

        // Dokumen: riwayat_hidup required jika belum ada di session
        if (empty($existingDocs['riwayat_hidup'])) {
            $rules['riwayat_hidup'] = 'required|mimes:pdf,jpg,jpeg,png|max:5120';
        }
        foreach (['kep', 'skp', 'kk', 'bpjs'] as $field) {
            if ($this->$field) {
                $rules[$field] = 'mimes:pdf,jpg,jpeg,png|max:5120';
            }
        }

        if (!empty($rules)) {
            $this->validate($rules);
        }

        // Simpan file baru ke storage & session
        $photoPath = $existingPhoto;
        if ($this->photo) {
            $photoPath = $this->photo->store('qr_registrations/photos', 'public');
            Session::put($this->sessionKey . '_photo', $photoPath);
        }

        $docPaths = $existingDocs;
        foreach (['riwayat_hidup', 'kep', 'skp', 'kk', 'bpjs'] as $field) {
            if ($this->$field) {
                $docPaths[$field] = $this->$field->store('qr_registrations/documents', 'public');
            }
        }
        Session::put($this->sessionKey . '_documents', $docPaths);

        // Reset property upload agar blade step 4 tampilkan data dari session, bukan temporaryUrl()
        $this->photo         = null;
        $this->riwayat_hidup = null;
        $this->kep           = null;
        $this->skp           = null;
        $this->kk            = null;
        $this->bpjs          = null;

        // Set flag dari var lokal (sumber sama yang baru Session::put).
        // Jangan set flag sebelum $this->nextStep(): Livewire hydrate ulang
        // $this->step dari snapshot (masih 4), hook step===4 di nextStep()
        // akan membaca session dan bisa menimpa flag dengan nilai lama.
        $this->photoFromSession     = $photoPath ?: false;
        $this->documentsFromSession = $docPaths;

        $this->nextStep();
    }

    // Step 5: Review & Submit
    public function submitRegistration()
    {
        try {
            DB::beginTransaction();

            // Re-fetch existingPersonel dari DB (Eloquent model tidak bisa di-serialize Livewire)
            if ($this->nrpExists && !$this->existingPersonel) {
                $this->existingPersonel = Personel::where('nrp', $this->nrp)->first();
            }

            $sessionData = Session::get($this->sessionKey, []);
            $photoPath = Session::get($this->sessionKey . '_photo');
            $docPaths = Session::get($this->sessionKey . '_documents', []);

            // Mapping session key → DB column
            $sessionToDb = [
                'rank' => 'rank_id',
                'position' => 'position_id',
                'actual_department' => 'actual_department_id',
                'marital_status' => 'marital_status_id',
            ];
            $dbData = [];
            foreach ($sessionData as $key => $value) {
                if ($value === null || $value === '') continue;
                $dbKey = $sessionToDb[$key] ?? $key;
                $dbData[$dbKey] = $value;
            }

            // Mapping dokumen session → DB column
            $docToDb = [
                'riwayat_hidup' => 'riwayat_hidup_path',
                'kep' => 'kep_path',
                'skp' => 'skp_path',
                'kk' => 'kk_path',
                'bpjs' => 'bpjs_path',
            ];
            $docDbData = [];
            foreach ($docToDb as $sessionKey2 => $dbCol) {
                if (!empty($docPaths[$sessionKey2])) {
                    $docDbData[$dbCol] = $docPaths[$sessionKey2];
                }
            }

            if ($this->nrpExists && $this->existingPersonel) {
                // Edit existing — gabungkan data eksisting DB dengan input baru (non-empty)
                $personelData = array_merge(
                    $this->existingPersonel->only([
                        'name', 'email', 'phone', 'address', 'place_of_birth', 'date_of_birth',
                        'religion_id', 'marital_status_id', 'gender_id', 'children', 'nik', 'korps',
                        'branch_id', 'rank_id', 'position_id', 'actual_department_id',
                        'date_of_joining', 'is_status',
                        'riwayat_hidup_path', 'kep_path', 'skp_path', 'kk_path', 'bpjs_path',
                    ]),
                    $dbData,
                    $docDbData,
                    [
                        'nrp' => $this->nrp,
                        'photo' => $photoPath ?? $this->existingPersonel->photo,
                        'is_status' => 'active',
                    ]
                );

                $this->existingPersonel->update($personelData);
                $personel = $this->existingPersonel;
                $action = 'update';
            } else {
                // Create new
                $personelData = array_merge($dbData, $docDbData, [
                    'nrp' => $this->nrp,
                    'photo' => $photoPath,
                    'is_status' => 'active',
                ]);

                $personel = Personel::create($personelData);
                $action = 'create';
            }

            // Log registration
            RegistrationLog::create([
                'qr_campaign_id' => $this->campaign->id,
                'nrp' => $this->nrp,
                'action' => $action,
                'status' => 'submitted',
                'personel_id' => $personel->id,
                'form_data' => $personelData,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'submitted_at' => now(),
            ]);

            // Increment campaign counter
            $this->campaign->increment('current_registrations');

            DB::commit();

            // Clear session
            Session::forget($this->sessionKey);
            Session::forget($this->sessionKey . '_photo');
            Session::forget($this->sessionKey . '_documents');

            $this->success = 'Registrasi berhasil disimpan!';
            $this->step = 6; // Success step

        } catch (\Exception $e) {
            DB::rollBack();
            $isDuplicate = ($e instanceof \Illuminate\Database\QueryException)
                && (($e->errorInfo[1] ?? null) === 1062);

            if ($isDuplicate && str_contains($e->getMessage(), 'personels_email_unique')) {
                $this->error = 'Email ini sudah terdaftar. Gunakan email lain, atau masukkan NRP yang sudah terdaftar pada langkah pertama untuk mengedit data tersebut.';
            } elseif ($isDuplicate && str_contains($e->getMessage(), 'personels_nrp_unique')) {
                $this->error = 'NRP/NIP ini sudah terdaftar. Kembali ke langkah pertama lalu gunakan NRP/NIP tersebut untuk mengedit data.';
            } elseif ($isDuplicate && str_contains($e->getMessage(), 'personels_nik_unique')) {
                $this->error = 'NIK ini sudah terdaftar pada data personel lain. Periksa kembali NIK yang dimasukkan.';
            } else {
                $this->error = 'Terjadi kesalahan saat menyimpan registrasi. Silakan coba lagi atau hubungi admin.';
            }

            Log::error('QR registration submit failed', [
                'nrp' => $this->nrp,
                'message' => $e->getMessage(),
            ]);

            // Log error
            RegistrationLog::create([
                'qr_campaign_id' => $this->campaign->id,
                'nrp' => $this->nrp,
                'action' => 'create',
                'status' => 'rejected',
                'form_data' => Session::get($this->sessionKey, []),
                'validation_errors' => ['message' => $e->getMessage()],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }
    }

    public function getProgressPercent()
    {
        return ($this->step / $this->maxSteps) * 100;
    }

    public function render()
    {
        $this->progressPercent = $this->getProgressPercent();

        // Load flag upload dari session di SETIAP render.
        // Ini memastikan nilai selalu fresh dari session, tidak terpengaruh
        // oleh Livewire snapshot yang bisa punya nilai lama.
        if ($this->sessionKey) {
            $this->photoFromSession     = Session::get($this->sessionKey . '_photo', false);
            $this->documentsFromSession = Session::get($this->sessionKey . '_documents', []);
        }

        // Jika NRP kosong tapi step > 1 (snapshot restore step lama),
        // load NRP dari session. Kalau tidak ada NRP di session, reset ke step 1.
        if ($this->sessionKey) {
            $sessionNrp = Session::get($this->sessionKey . '_nrp');
            if (!$this->nrp && $sessionNrp) {
                $this->nrp = $sessionNrp;
            }
            if (!$this->nrp && $this->step > 1) {
                $this->step = 1;
            }
        }

        // Re-fetch existingPersonel dari DB (Eloquent model tidak bisa di-serialize snapshot)
        if ($this->nrpExists && $this->nrp && !$this->existingPersonel) {
            $this->existingPersonel = Personel::where('nrp', $this->nrp)->first();
        }

        // Re-load form data dari session — snapshot Livewire bisa punya nilai lama
        // (sebelum checkNrp pre-fill dari DB). Session selalu punya nilai terbaru.
        if ($this->sessionKey && $this->step > 1) {
            $sessionData = Session::get($this->sessionKey, []);
            // Session key → property mapping (session uses DB column names,
            // properties use Livewire names)
            $sessionToProperty = [
                'nrp'                 => 'nrp',
                'name'                => 'name',
                'email'               => 'email',
                'phone'               => 'phone',
                'address'             => 'address',
                'place_of_birth'      => 'place_of_birth',
                'date_of_birth'       => 'date_of_birth',
                'religion_id'         => 'religion_id',
                'marital_status_id'   => 'marital_status',
                'gender_id'           => 'gender_id',
                'children'            => 'children',
                'nik'                 => 'nik',
                'korps'               => 'korps',
                'branch_id'           => 'branch_id',
                'rank'                => 'rank',
                'position'            => 'position',
                'actual_department'   => 'actual_department',
                'date_of_joining'     => 'date_of_joining',
                'canEditExisting'     => 'canEditExisting',
                'editInfoMessage'     => 'editInfoMessage',
            ];
            foreach ($sessionToProperty as $sessionKey2 => $prop) {
                $val = $sessionData[$sessionKey2] ?? null;
                if ($val !== null && $val !== '' && property_exists($this, $prop)) {
                    $this->$prop = $val;
                }
            }
            // Ensure nrpExists is set if NRP was saved to session
            if (!empty($sessionData['nrp'])) {
                $this->nrpExists = true;
            }
        }

        // Debug: log current step
        \Log::info('PublicRegister render', ['step' => $this->step, 'maxSteps' => $this->maxSteps]);
        
        // Get all branches with category
        $branches = Branch::with('category')->get();
        
        // Filter ranks based on selected branch category
        $ranks = Rank::where('active', 'Y');
        if ($this->branch_id) {
            $branch = Branch::find($this->branch_id);
            if ($branch && $branch->category_id) {
                $ranks->where('category_id', $branch->category_id);
            }
        }
        $ranks = $ranks->get();

        // Filter positions based on selected branch
        $positions = Position::where('taken', 'N');
        if ($this->branch_id) {
            $positions->where('branch_id', $this->branch_id);
        }
        $positions = $positions->get();
        
        return view('livewire.public-register', [
            'campaign' => $this->campaign,
            'progressPercent' => $this->progressPercent,
            'religions' => Religions::all(),
            'maritalStatuses' => MaritalStatus::all(),
            'genders' => Gender::all(),
            'branches' => $branches,
            'ranks' => $ranks,
            'positions' => $positions,
            'departments' => Department::all(),
        ]);
    }
}
