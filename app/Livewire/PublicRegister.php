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
        
        // Load from session if exists (will be loaded when needed)
        // Don't auto-load here - let checkNrp handle session validation
    }

    public function loadFromSession()
    {
        $data = Session::get($this->sessionKey, []);
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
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
            'marital_status' => $this->marital_status,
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
    }

    public function clearSession()
    {
        Session::forget($this->sessionKey);
        Session::forget($this->sessionKey . '_nrp');
        Session::forget($this->sessionKey . '_photo');
        Session::forget($this->sessionKey . '_documents');
        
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

        // Check if NRP changed from session - if so, clear session
        $savedNrp = Session::get($this->sessionKey . '_nrp');
        if ($savedNrp && $savedNrp !== $this->nrp) {
            $this->clearSession();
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
        // Reset rank and position when branch changes
        $this->reset(['rank', 'position']);
    }

    public function nextStep()
    {
        \Log::info('nextStep called', ['step_before' => $this->step, 'maxSteps' => $this->maxSteps]);
        if ($this->step < $this->maxSteps) {
            $this->step++;
        }
        \Log::info('nextStep done', ['step_after' => $this->step]);
    }

    public function previousStep()
    {
        if ($this->step > 1) {
            $this->step--;
        }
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

    // Step 2: Personal Data
    public function savePersonal()
    {
        Log::info('savePersonal called', ['step_before' => $this->step, 'nrpExists' => $this->nrpExists]);
        
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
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
            $rules['nik'] = 'required|string|size:16|unique:personels,nik,' . $this->existingPersonel->id . ',id';
        }

        Log::info('savePersonal rules', ['rules' => $rules]);
        Log::info('savePersonal data', [
            'name' => $this->name,
            'email' => $this->email,
            'nik' => $this->nik,
            'religion_id' => $this->religion_id,
            'marital_status' => $this->marital_status,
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
        $rules = [];
        
        // Photo is required
        $rules['photo'] = 'required|mimes:jpg,jpeg,png|max:2048';

        // Validate specific document fields
        $docFields = ['riwayat_hidup', 'kep', 'skp', 'kk', 'bpjs'];
        foreach ($docFields as $field) {
            if ($this->$field) {
                $rules[$field] = 'mimes:pdf,jpg,jpeg,png|max:5120';
            }
        }

        // Riwayat Hidup is required
        $rules['riwayat_hidup'] = 'required|mimes:pdf,jpg,jpeg,png|max:5120';

        // Only validate if there are rules to validate
        if (!empty($rules)) {
            $this->validate($rules);
        }

        // Handle photo upload
        if ($this->photo) {
            $photoPath = $this->photo->store('qr_registrations/photos', 'public');
            Session::put($this->sessionKey . '_photo', $photoPath);
        }

        // Handle specific documents
        $docPaths = [];
        $docFields = ['riwayat_hidup', 'kep', 'skp', 'kk', 'bpjs'];
        foreach ($docFields as $field) {
            if ($this->$field) {
                $docPaths[$field] = $this->$field->store('qr_registrations/documents', 'public');
            }
        }
        Session::put($this->sessionKey . '_documents', $docPaths);

        $this->nextStep();
    }

    // Step 5: Review & Submit
    public function submitRegistration()
    {
        try {
            DB::beginTransaction();

            $sessionData = Session::get($this->sessionKey, []);
            $photoPath = Session::get($this->sessionKey . '_photo');
            $docPaths = Session::get($this->sessionKey . '_documents', []);

            $personelData = array_merge($sessionData, [
                'nrp' => $this->nrp,
                'photo' => $photoPath,
                'is_status' => 'active',
            ]);

            if ($this->nrpExists && $this->existingPersonel) {
                // Update existing
                $this->existingPersonel->update($personelData);
                $personel = $this->existingPersonel;
                $action = 'update';
            } else {
                // Create new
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
            $this->error = 'Terjadi kesalahan: ' . $e->getMessage();
            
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
        
        // Filter positions based on selected branch
        $positions = Position::where('taken', 'N');
        if ($this->branch_id) {
            $positions->where('branch_id', $this->branch_id);
        }
        
        return view('livewire.public-register', [
            'campaign' => $this->campaign,
            'progressPercent' => $this->progressPercent,
            'religions' => Religions::all(),
            'maritalStatuses' => MaritalStatus::all(),
            'genders' => Gender::all(),
            'branches' => $branches,
            'ranks' => $ranks->get(),
            'positions' => $positions->get(),
            'departments' => Department::all(),
        ]);
    }
}