<?php

namespace App\Livewire;

use App\Models\Personel;
use App\Models\PersonelDocument;
use App\Models\QrCampaign;
use App\Models\RegistrationLog;
use App\Models\Religions;
use App\Models\MaritalStatus;
use App\Models\Department;
use App\Models\Rank;
use App\Models\Branch;
use App\Models\Gender;
use App\Models\Level;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;

class PublicRegister extends Component
{
    use WithFileUploads;

    private const DECREE_RULES = [
        'kep_pangkat' => 'nullable|string|max:255',
        'tmt_pangkat' => 'nullable|date_format:Y-m-d',
        'kep_jabatan' => 'nullable|string|max:255',
        'tmt_jabatan' => 'nullable|date_format:Y-m-d',
    ];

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
    public $blood_type = '';
    public $children = 0;
    public $spouse_name = '';
    public $marriage_certificate_number = '';
    public $father_name = '';
    public $mother_name = '';
    public $nik = '';
    public $npwp = '';
    public $no_bpjs = '';
    public $korps = '';
    public $branch_id = '';
    public $branch_search = '';

    // Organizational Data
    public $rank = '';
    public $rank_search = '';
    public $temporaryPosition = '';
    public $kep_pangkat = '';
    public $tmt_pangkat = '';
    public $kep_jabatan = '';
    public $tmt_jabatan = '';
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
    public $npwp_doc;

    // Track files from session (so step 5 review can show them without re-upload).
    // Public agar blade bisa akses langsung. Nilai di-set di render() dari session,
    // jadi selalu fresh — tidak terpengaruh oleh Livewire snapshot.
    public $photoFromSession = false;
    public $documentsFromSession = [];
    public array $extraDocuments = [];
    public array $extraDocumentsFromSession = [];

    // Session key
    #[Locked]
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
        'kep_pangkat.max' => 'Nomor KEP pangkat maksimal 255 karakter.',
        'kep_jabatan.max' => 'Nomor KEP jabatan maksimal 255 karakter.',
        'tmt_pangkat.date_format' => 'Tanggal TMT pangkat tidak valid.',
        'tmt_jabatan.date_format' => 'Tanggal TMT jabatan tidak valid.',
        'temporaryPosition.required' => 'Jabatan sementara wajib diisi!',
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
        $this->sessionKey = $this->campaign->registrationSessionKey();

        // Load data dari session JIKA ada NRP tersimpan — artinya user
        // pernah input NRP sebelumnya (navigate antar step).
        // Jika tak ada NRP di session, step 1 harus kosong.
        $savedNrp = Session::get($this->sessionKey . '_nrp');
        if ($savedNrp) {
            $existing = Personel::where('nrp', $savedNrp)->first();
            if (! $existing || $this->campaign->canEditPersonel($existing)) {
                $this->loadFromSession();
            } else {
                $this->nrp = $savedNrp;
                $this->clearSession();
                $this->nrp = $savedNrp;
            }
        }

        // Selalu load flag upload agar step 4 & 5 bisa tampilkan file yang sudah tersimpan
        // (mis. user refresh di step 4/5 tanpa NRP di session utama)
        $this->photoFromSession          = Session::get($this->sessionKey . '_photo', false);
        $this->documentsFromSession      = Session::get($this->sessionKey . '_documents', []);
        $this->extraDocumentsFromSession = Session::get($this->sessionKey . '_extra_documents', []);
        $this->initExtraDocuments();

        // Catatan: $step, $photoFromSession, $documentsFromSession sudah di-persist
        // otomatis oleh Livewire snapshot (public properties). Tidak perlu persist manual
        // ke session — itu justru membuat refresh selalu restore ke step lama,
        // padahal user ingin mulai fresh.
        //
        // Yang TIDAK bisa di-persist oleh Livewire snapshot:
        // - Property file upload ($photo, $riwayat_hidup, dll) — harus di-handle manual
        // - Eloquent model ($existingPersonel) — harus re-fetch dari DB
    }

    private function loadFromSession()
    {
        $data = Session::get($this->sessionKey, []);
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }

        $this->marital_status = $data['marital_status_id'] ?? $this->marital_status;
        $this->temporaryPosition = $data['temporary_position'] ?? $this->temporaryPosition;

        // Load upload flags so step 4 & 5 can show previously uploaded files
        $this->photoFromSession          = Session::get($this->sessionKey . '_photo', false);
        $this->documentsFromSession      = Session::get($this->sessionKey . '_documents', []);
        $this->extraDocumentsFromSession = Session::get($this->sessionKey . '_extra_documents', []);
        $this->initExtraDocuments();
    }

    private function initExtraDocuments(): void
    {
        $this->extraDocuments = [
            ['uid' => uniqid('qrdoc_', true), 'preset' => '', 'custom_name' => '', 'file' => null],
        ];
    }

    public function addExtraDocumentRow(): void
    {
        $this->extraDocuments[] = [
            'uid' => uniqid('qrdoc_', true),
            'preset' => '',
            'custom_name' => '',
            'file' => null,
        ];
    }

    public function removeExtraDocumentRow(int $index): void
    {
        unset($this->extraDocuments[$index]);
        $this->extraDocuments = array_values($this->extraDocuments);
    }

    public function removeSessionExtraDocument(int $index): void
    {
        $extraDocs = Session::get($this->sessionKey . '_extra_documents', []);
        if (isset($extraDocs[$index])) {
            unset($extraDocs[$index]);
            $extraDocs = array_values($extraDocs);
            Session::put($this->sessionKey . '_extra_documents', $extraDocs);
            $this->extraDocumentsFromSession = $extraDocs;
        }
    }

    public function deleteExistingSavedDocument(int $docId): void
    {
        $campaign = $this->campaign?->fresh();
        if (! $this->existingPersonel || ! $campaign?->canEditPersonel($this->existingPersonel)) {
            return;
        }

        $doc = PersonelDocument::where('id', $docId)
            ->where('personel_id', $this->existingPersonel->id)
            ->first();

        if ($doc) {
            Storage::disk('local')->delete($doc->file_path);
            $doc->delete();
        }
    }

    private function saveToSession()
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
            'blood_type' => $this->blood_type,
            'children' => $this->children,
            'spouse_name' => $this->spouse_name,
            'marriage_certificate_number' => $this->marriage_certificate_number,
            'father_name' => $this->father_name,
            'mother_name' => $this->mother_name,
            'nik' => $this->nik,
            'npwp' => $this->npwp,
            'no_bpjs' => $this->no_bpjs,
            'korps' => $this->korps,
            'branch_id' => $this->branch_id,
            'rank' => $this->rank,
            'kep_pangkat' => $this->kep_pangkat,
            'tmt_pangkat' => $this->tmt_pangkat,
            'kep_jabatan' => $this->kep_jabatan,
            'tmt_jabatan' => $this->tmt_jabatan,
            'temporary_position' => $this->temporaryPosition,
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
        Session::forget($this->sessionKey . '_extra_documents');
        Session::forget([
            $this->sessionKey . '_step', $this->sessionKey . '_receipt', $this->sessionKey . '_review_ready',
        ]);

        // Reset form fields
        $this->reset([
            'nrp', 'nrpExists', 'existingPersonel', 'canEditExisting', 'editInfoMessage',
            'name', 'email', 'phone', 'address', 'place_of_birth', 'date_of_birth',
            'religion_id', 'marital_status', 'gender_id', 'children', 'nik', 'npwp', 'no_bpjs', 'korps', 'branch_id',
            'rank', 'temporaryPosition', 'actual_department', 'date_of_joining',
            'kep_pangkat', 'tmt_pangkat', 'kep_jabatan', 'tmt_jabatan',
            'photo', 'documents', 'npwp_doc', 'extraDocumentsFromSession', 'error', 'success'
        ]);
        $this->initExtraDocuments();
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
        $rateKey = 'qr-nrp-lookup:' . request()->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 10)) {
            $this->error = 'Terlalu banyak pencarian NRP/NIP. Coba lagi dalam satu menit.';
            return;
        }
        RateLimiter::hit($rateKey, 60);

        $savedNrp = Session::get($this->sessionKey . '_nrp');
        $inputNrp = $this->nrp;
        if ($savedNrp && $savedNrp !== $inputNrp) {
            $this->clearSession();
            $this->nrp = $inputNrp; // clearSession() mereset $this->nrp — kembalikan
        }

        $campaign = $this->campaign?->fresh();
        if (! $campaign || ! $campaign->isActive()) {
            $this->error = 'Kampanye tidak aktif atau kuota sudah penuh.';
            return;
        }

        $existing = Personel::where('nrp', $this->nrp)->first();

        if ($existing) {
            if (! $campaign->canEditPersonel($existing)) {
                $this->error = 'Perubahan lewat QR hanya tersedia untuk data yang dibuat kurang dari ' . $campaign->edit_window_days . ' hari saat izin edit aktif. Hubungi admin.';
                return;
            }

            $this->error = '';
            $this->nrpExists = true;
            $this->existingPersonel = $existing;
            $this->canEditExisting = true;
            $this->editInfoMessage = 'Data bisa diedit sampai ' . $existing->created_at->copy()
                ->addDays($campaign->edit_window_days)->timezone('Asia/Jakarta')->format('d-m-Y H:i') . ' WIB.';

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
            $this->blood_type = $existing->blood_type ?? '';
            $this->children = $existing->children;
            $this->spouse_name = $existing->spouse_name ?? '';
            $this->marriage_certificate_number = $existing->marriage_certificate_number ?? '';
            $this->father_name = $existing->father_name ?? '';
            $this->mother_name = $existing->mother_name ?? '';
            $this->nik = $existing->nik;
            $this->npwp = $existing->npwp ?? '';
            $this->no_bpjs = $existing->no_bpjs ?? '';
            $this->korps = $existing->korps;
            $this->branch_id = $existing->branch_id;
            $this->rank = $existing->rank_id;
            $this->kep_pangkat = $existing->kep_pangkat ?? '';
            $this->tmt_pangkat = $existing->tmt_pangkat?->format('Y-m-d') ?? '';
            $this->kep_jabatan = $existing->kep_jabatan ?? '';
            $this->tmt_jabatan = $existing->tmt_jabatan?->format('Y-m-d') ?? '';
            $this->temporaryPosition = $existing->temporary_position ?? $existing->position?->name ?? '';
            $this->actual_department = $existing->actual_department_id;
            $this->date_of_joining = $existing->date_of_joining;
            
            // Load path foto + dokumen dari DB ke session flag agar step 4
            // tampilkan "tersimpan" dan tidak minta upload ulang
            if ($existing->photo) {
                $this->photoFromSession = $existing->photo;
                Session::put($this->sessionKey . '_photo', $existing->photo);
            }

            $docs = [];
            foreach (['riwayat_hidup', 'kep', 'skp', 'kk', 'bpjs', 'npwp_doc'] as $docKey) {
                $dbCol = $docKey === 'npwp_doc' ? 'npwp_path' : $docKey . '_path';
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

    public function updatedBranchId($value): void
    {
        $branch = $value ? Branch::find($value) : null;
        if ($this->rank && ! $this->registrationRanks($branch)->whereKey($this->rank)->exists()) {
            $this->rank = '';
        }
        $this->rank_search = '';
    }

    private function registrationRanks(?Branch $branch)
    {
        $savedRankId = $branch && (string) $this->existingPersonel?->branch_id === (string) $branch->id
            ? $this->existingPersonel?->rank_id
            : null;

        return Rank::selectableForBranch($branch, $savedRankId);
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

    public function selectBranch($branchId)
    {
        $this->branch_id = $branchId;
        $this->updatedBranchId($branchId);
        $this->branch_search = '';
    }

    // Step 2: Personal Data
    public function savePersonal()
    {
        Log::info('savePersonal called', ['step_before' => $this->step, 'nrpExists' => $this->nrpExists]);
        
        try {
            $this->validate($this->personalRules());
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
    private function personalRules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:personels,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'place_of_birth' => 'required|string|max:255',
            'date_of_birth' => 'required|date_format:Y-m-d',
            'religion_id' => 'required|integer|exists:religions,id',
            'marital_status' => 'required|integer|exists:marital_statuses,id',
            'gender_id' => 'required|integer|exists:genders,id',
            'blood_type' => 'nullable|string|max:10',
            'children' => 'nullable|integer|min:0',
            'spouse_name' => 'nullable|string|max:255',
            'marriage_certificate_number' => 'nullable|string|max:100',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'nik' => 'required|string|size:16|unique:personels,nik',
            'npwp' => 'nullable|string|max:30',
            'no_bpjs' => 'nullable|string|max:30',
            'korps' => 'nullable|string|max:255',
            'branch_id' => 'required|integer|exists:branches,id',
        ];

        // If editing existing, adjust unique rules
        if ($this->nrpExists && $this->existingPersonel) {
            $rules['email'] = 'required|email|max:255|unique:personels,email,' . $this->existingPersonel->id . ',id';
            $rules['nik'] = 'required|string|size:16|unique:personels,nik,' . $this->existingPersonel->id . ',id';
        }

        return $rules;
    }

    public function saveOrganizational()
    {
        \Log::info('saveOrganizational called', [
            'step_before' => $this->step,
            'rank' => $this->rank,
            'actual_department' => $this->actual_department,
            'date_of_joining' => $this->date_of_joining,
        ]);
        
        $this->temporaryPosition = is_string($this->temporaryPosition) ? trim($this->temporaryPosition) : $this->temporaryPosition;
        $branch = $this->branch_id ? Branch::find($this->branch_id) : null;
        $rules = [
            'rank' => ['bail', 'required', 'integer', function ($attribute, $value, $fail) use ($branch) {
                if (! $this->registrationRanks($branch)->whereKey($value)->exists()) {
                    $fail('Pangkat atau golongan tidak sesuai dengan Branch yang dipilih.');
                }
            }],
            'temporaryPosition' => 'required|string|max:255',
            ...self::DECREE_RULES,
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
        $campaign = $this->campaign?->fresh();
        $existing = Personel::where('nrp', $this->nrp)->first();
        if (! $campaign?->isActive() || $this->step !== 4
            || Session::get($this->sessionKey . '_nrp') !== $this->nrp
            || ($existing && ! $campaign->canEditPersonel($existing))) {
            $this->error = 'Sesi unggah sudah berakhir. Kembali ke Langkah 1.';
            return;
        }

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
        } elseif ($this->riwayat_hidup) {
            $rules['riwayat_hidup'] = 'mimes:pdf,jpg,jpeg,png|max:5120';
        }
        foreach (['kep', 'skp', 'kk', 'bpjs', 'npwp_doc'] as $field) {
            if ($this->$field) {
                $rules[$field] = 'mimes:pdf,jpg,jpeg,png|max:5120';
            }
        }

        $extraMessages = [];
        foreach ($this->extraDocuments as $index => $doc) {
            $hasFile = !empty($doc['file']) && is_object($doc['file']);
            $preset = $doc['preset'] ?? '';
            $customName = trim((string) ($doc['custom_name'] ?? ''));

            if ($hasFile || ($preset === '__custom__' && $customName !== '')) {
                $rules["extraDocuments.{$index}.file"] = 'required|file|mimes:pdf,jpg,jpeg,png|max:5120';
                $rules["extraDocuments.{$index}.preset"] = 'required|string';
                if ($preset === '__custom__') {
                    $rules["extraDocuments.{$index}.custom_name"] = 'required|string|max:100';
                }

                $extraMessages["extraDocuments.{$index}.file.required"] = 'File dokumen wajib dipilih!';
                $extraMessages["extraDocuments.{$index}.file.mimes"] = 'Dokumen harus berupa PDF, JPG, JPEG, atau PNG!';
                $extraMessages["extraDocuments.{$index}.file.max"] = 'Ukuran dokumen maksimal 5MB!';
                $extraMessages["extraDocuments.{$index}.preset.required"] = 'Nama dokumen wajib dipilih!';
                $extraMessages["extraDocuments.{$index}.custom_name.required"] = 'Nama dokumen manual wajib diisi!';
                $extraMessages["extraDocuments.{$index}.custom_name.max"] = 'Nama dokumen maksimal 100 karakter!';
            }
        }

        if (!empty($rules)) {
            $this->validate($rules, $extraMessages);
        }

        // Simpan file baru ke storage & session
        $photoPath = $existingPhoto;
        if ($this->photo) {
            $photoPath = $this->photo->store('qr_registrations/photos', 'public');
            Session::put($this->sessionKey . '_photo', $photoPath);
        }

        $docPaths = $existingDocs;
        foreach (['riwayat_hidup', 'kep', 'skp', 'kk', 'bpjs', 'npwp_doc'] as $field) {
            if ($this->$field) {
                $docPaths[$field] = $this->$field->store('qr_registrations/documents', 'local');
            }
        }
        Session::put($this->sessionKey . '_documents', $docPaths);

        $extraDocs = Session::get($this->sessionKey . '_extra_documents', []);
        foreach ($this->extraDocuments as $doc) {
            if (empty($doc['file']) || !is_object($doc['file'])) {
                continue;
            }
            $docName = ($doc['preset'] ?? '') === '__custom__'
                ? trim((string) ($doc['custom_name'] ?? ''))
                : trim((string) ($doc['preset'] ?? ''));

            if ($docName === '') {
                continue;
            }

            $extraDocs[] = [
                'document_name' => $docName,
                'file_path' => $doc['file']->store('qr_registrations/documents', 'local'),
                'original_name' => $doc['file']->getClientOriginalName(),
            ];
        }
        Session::put($this->sessionKey . '_extra_documents', $extraDocs);

        if (! $photoPath || empty($docPaths['riwayat_hidup'])) {
            $this->error = 'Foto atau riwayat hidup belum tersimpan. Silakan unggah kembali.';
            return;
        }

        Session::put($this->sessionKey . '_review_ready', $this->nrp);

        // Reset property upload agar blade step 4 tampilkan data dari session, bukan temporaryUrl()
        $this->photo         = null;
        $this->riwayat_hidup = null;
        $this->kep           = null;
        $this->skp           = null;
        $this->kk            = null;
        $this->bpjs          = null;
        $this->npwp_doc      = null;
        $this->initExtraDocuments();

        // Set flag dari var lokal (sumber sama yang baru Session::put).
        // Jangan set flag sebelum $this->nextStep(): Livewire hydrate ulang
        // $this->step dari snapshot (masih 4), hook step===4 di nextStep()
        // akan membaca session dan bisa menimpa flag dengan nilai lama.
        $this->photoFromSession          = $photoPath ?: false;
        $this->documentsFromSession      = $docPaths;
        $this->extraDocumentsFromSession = $extraDocs;

        $this->nextStep();
    }

    // Step 5: Review & Submit
    public function submitRegistration()
    {
        try {
            DB::beginTransaction();

            // Re-fetch campaign dengan lock untuk cegah race condition kuota
            $campaign = QrCampaign::whereKey($this->campaign->id)->lockForUpdate()->first();
            if (!$campaign || !$campaign->isActive()) {
                DB::rollBack();
                $this->error = 'Kampanye tidak aktif atau kuota sudah penuh. Silakan hubungi admin.';
                return;
            }

            $sessionData = Session::get($this->sessionKey, []);
            if ($this->step !== 5 || ($sessionData['nrp'] ?? null) !== $this->nrp
                || Session::get($this->sessionKey . '_nrp') !== $this->nrp
                || Session::get($this->sessionKey . '_review_ready') !== $this->nrp) {
                DB::rollBack();
                $this->error = 'Draf registrasi tidak ditemukan. Mulai kembali dari Langkah 1.';
                return;
            }

            $this->existingPersonel = Personel::where('nrp', $this->nrp)->lockForUpdate()->first();
            $this->nrpExists = $this->existingPersonel !== null;
            if ($this->existingPersonel && ! $campaign->canEditPersonel($this->existingPersonel)) {
                DB::rollBack();
                $this->error = 'Izin atau masa edit sudah berakhir. Hubungi admin.';
                return;
            }

            if (! $this->existingPersonel) {
                $emailTaken = Personel::where('email', $this->email)->exists();
                $nikTaken  = Personel::where('nik', $this->nik)->exists();
                $nrpTaken  = Personel::where('nrp', $this->nrp)->exists();
                if ($emailTaken) {
                    DB::rollBack();
                    $this->error = 'Email ini sudah terdaftar. Kembali ke langkah 1 dan masukkan NRP yang terdaftar untuk mengedit.';
                    return;
                }
                if ($nikTaken) {
                    DB::rollBack();
                    $this->error = 'NIK ini sudah terdaftar pada data personel lain. Periksa kembali NIK yang dimasukkan.';
                    return;
                }
                if ($nrpTaken) {
                    DB::rollBack();
                    $this->error = 'NRP/NIP ini sudah terdaftar. Kembali ke langkah 1 lalu gunakan NRP/NIP tersebut untuk mengedit data.';
                    return;
                }
            }

            $personalData = $sessionData;
            $personalData['marital_status'] = $personalData['marital_status_id'] ?? null;
            $personalValidator = Validator::make($personalData, $this->personalRules(), $this->messages);
            if ($personalValidator->fails()) {
                DB::rollBack();
                $this->step = 2;
                $this->setErrorBag($personalValidator->errors());
                return;
            }

            $organizationValidator = Validator::make($sessionData, [
                'actual_department' => 'required|integer|exists:departments,id',
                'date_of_joining' => 'required|date',
            ], $this->messages);
            if ($organizationValidator->fails()) {
                DB::rollBack();
                $this->step = 3;
                $this->setErrorBag($organizationValidator->errors());
                return;
            }

            $branch = Branch::find($sessionData['branch_id'] ?? null);
            if (empty($sessionData['rank']) || ! $this->registrationRanks($branch)->whereKey($sessionData['rank'])->exists()) {
                DB::rollBack();
                $this->step = 3;
                $this->rank = '';
                Session::forget($this->sessionKey . '.rank');
                $this->addError('rank', 'Pilih pangkat atau golongan yang sesuai dengan Branch.');
                return;
            }

            $temporaryPosition = $sessionData['temporary_position'] ?? null;
            if (! is_string($temporaryPosition) || trim($temporaryPosition) === '' || mb_strlen($temporaryPosition) > 255) {
                DB::rollBack();
                $this->step = 3;
                $this->addError('temporaryPosition', 'Isi jabatan sementara sebelum mengirim registrasi.');
                return;
            }

            $decreeValidator = Validator::make($sessionData, self::DECREE_RULES, $this->messages);
            if ($decreeValidator->fails()) {
                DB::rollBack();
                $this->step = 3;
                $this->setErrorBag($decreeValidator->errors());

                return;
            }

            // Draf lama bisa memuat ID jabatan. Hanya admin yang menetapkan jabatan resmi.
            unset($sessionData['position'], $sessionData['position_id'], $sessionData['notes']);

            $photoPath = Session::get($this->sessionKey . '_photo');
            $docPaths = Session::get($this->sessionKey . '_documents', []);

            // Mapping session key → DB column
            $sessionToDb = [
                'rank' => 'rank_id',
                'actual_department' => 'actual_department_id',
                'marital_status' => 'marital_status_id',
            ];
            $dbData = [];
            foreach ($sessionData as $key => $value) {
                if ($value === null || $value === '') continue;
                $dbKey = $sessionToDb[$key] ?? $key;
                $dbData[$dbKey] = $value;
            }

            foreach ($decreeValidator->validated() as $field => $value) {
                $value = is_string($value) ? trim($value) : $value;
                $dbData[$field] = $value === '' ? null : $value;
            }

            // Mapping dokumen session → DB column
            $docToDb = [
                'riwayat_hidup' => 'riwayat_hidup_path',
                'kep' => 'kep_path',
                'skp' => 'skp_path',
                'kk' => 'kk_path',
                'bpjs' => 'bpjs_path',
                'npwp_doc' => 'npwp_path',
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
                        'religion_id', 'marital_status_id', 'gender_id', 'blood_type', 'children',
                        'spouse_name', 'marriage_certificate_number', 'father_name', 'mother_name',
                        'nik', 'npwp', 'no_bpjs', 'korps',
                        'branch_id', 'rank_id', 'position_id', 'actual_department_id',
                        'date_of_joining', 'is_status',
                        'riwayat_hidup_path', 'kep_path', 'skp_path', 'kk_path', 'bpjs_path', 'npwp_path',
                    ]),
                    $dbData,
                    $docDbData,
                    [
                        'nrp' => $this->nrp,
                        'photo' => $photoPath ?? $this->existingPersonel->photo,
                        'is_status' => $this->existingPersonel->is_status ?: 'inactive',
                    ]
                );

                $this->existingPersonel->update($personelData);
                $personel = $this->existingPersonel;
                $action = 'update';
            } else {
                // Create new — status non aktif sampai diaktifkan admin di /personel/activation
                $personelData = array_merge($dbData, $docDbData, [
                    'nrp' => $this->nrp,
                    'photo' => $photoPath,
                    'is_status' => 'inactive',
                ]);

                $personel = Personel::create($personelData);
                $action = 'create';

                // Increment campaign counter DI DALAM transaksi agar konsisten
                $campaign->increment('current_registrations');
            }

            // Simpan dokumen fleksibel tambahan ke tabel personel_documents
            $extraDocs = Session::get($this->sessionKey . '_extra_documents', []);
            foreach ($extraDocs as $extraDoc) {
                if (!empty($extraDoc['file_path']) && !empty($extraDoc['document_name'])) {
                    PersonelDocument::create([
                        'personel_id' => $personel->id,
                        'document_name' => $extraDoc['document_name'],
                        'file_path' => $extraDoc['file_path'],
                        'original_name' => $extraDoc['original_name'] ?? null,
                    ]);
                }
            }

            // Log registration
            RegistrationLog::create([
                'qr_campaign_id' => $campaign->id,
                'nrp' => $this->nrp,
                'action' => $action,
                'status' => 'submitted',
                'personel_id' => $personel->id,
                'form_data' => $personelData,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'submitted_at' => now(),
            ]);

            DB::commit();

            Session::put($this->sessionKey . '_receipt', [
                'personel_id' => $personel->id,
                'expires' => now()->addHour()->timestamp,
            ]);

            // Clear session
            Session::forget($this->sessionKey);
            Session::forget($this->sessionKey . '_photo');
            Session::forget($this->sessionKey . '_documents');
            Session::forget($this->sessionKey . '_review_ready');

            $this->success = 'Registrasi berhasil disimpan!';
            $this->step = 6; // Success step

        } catch (\Exception $e) {
            DB::rollBack();

            // Catat log error di DB secara aman — jangan biarkan exception kedua
            // menimpa pesan error asli
            try {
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
            } catch (\Throwable $logEx) {
                Log::warning('Failed to write rejected RegistrationLog', ['error' => $logEx->getMessage()]);
            }

            Log::error('QR registration submit failed', [
                'nrp' => $this->nrp,
                'message' => $e->getMessage(),
            ]);

            $this->error = 'Terjadi kesalahan saat menyimpan registrasi. Silakan coba lagi atau hubungi admin.';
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
            $this->photoFromSession          = Session::get($this->sessionKey . '_photo', false);
            $this->documentsFromSession      = Session::get($this->sessionKey . '_documents', []);
            $this->extraDocumentsFromSession = Session::get($this->sessionKey . '_extra_documents', []);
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

        if ($this->sessionKey && $this->step > 1 && $this->step <= $this->maxSteps) {
            $savedNrp = Session::get($this->sessionKey . '_nrp');
            $existing = $savedNrp ? Personel::where('nrp', $savedNrp)->first() : null;
            if ($existing && ! $this->campaign?->canEditPersonel($existing)) {
                $nrp = $this->nrp;
                $this->clearSession();
                $this->nrp = $nrp;
                $this->error = 'Izin atau masa edit sudah berakhir. Hubungi admin.';
            } else {
                $this->existingPersonel = $existing;
                $this->nrpExists = $existing !== null;
            }
        }

        // Debug: log current step
        \Log::info('PublicRegister render', ['step' => $this->step, 'maxSteps' => $this->maxSteps]);
        
        // Get all branches with category
        $branches = Branch::with('category')->get();
        
        $branch = $branches->find($this->branch_id);
        $ranks = $this->registrationRanks($branch)->orderBy('id')->get();

        $existingSavedDocuments = ($this->nrpExists && $this->existingPersonel)
            ? PersonelDocument::where('personel_id', $this->existingPersonel->id)->latest()->get()
            : collect();

        $showStepFiveDownloads = false;
        if ($this->step === 5 && $this->campaign && $this->nrp
            && Session::get($this->sessionKey . '_review_ready') === $this->nrp) {
            $personelStatus = Personel::where('nrp', $this->nrp)->value('is_status');
            $showStepFiveDownloads = $this->campaign->showsStepFiveDownloads($personelStatus);
        }

        return view('livewire.public-register', [
            'campaign' => $this->campaign,
            'progressPercent' => $this->progressPercent,
            'religions' => Religions::all(),
            'maritalStatuses' => MaritalStatus::all(),
            'genders' => Gender::all(),
            'branches' => $branches,
            'ranks' => $ranks,
            'departments' => Department::all(),
            'documentPresets' => \App\Livewire\Personel::DOCUMENT_PRESETS,
            'existingSavedDocuments' => $existingSavedDocuments,
            'showStepFiveDownloads' => $showStepFiveDownloads,
        ]);
    }
}
