<?php

namespace App\Livewire;


use App\Models\Position;
use App\Models\Department;
use App\Models\Level;
use App\Models\MaritalStatus;
use App\Models\Personel as ModelsPersonel;
use App\Models\Religions;
use App\Models\Rank;
use App\Models\RegistrationLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;



class PersonelActivation extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['modalClosed' => 'resetForm'];

    #[Layout('components.layouts.app', [
        'title' => 'Personel Activation',
    ])]

    public $keywordNrp = '';
    public $keywordName = '';
    public $keywordReligion = '';
    public $keywordLevelId = '';
    public $keywordDepartment = '';
    public $keywordStatus = 'inactive';
    #[Locked]
    public $personelId;
    public $positionId;


    public function boot(): void
    {
        abort_unless(auth()->user()?->hasPermission('manage-activation'), 403);
    }

    public function mount()
    {
        $nrp = request()->query('nrp');
        if ($nrp) {
            $this->keywordNrp = $nrp;
            if (ModelsPersonel::where('nrp', $nrp)->whereNotNull('temporary_position')->exists()) {
                $this->keywordStatus = '';
            }
        }
    }


    public function selectActivation(int $personelId): void
    {
        $personel = ModelsPersonel::findOrFail($personelId);
        $this->personelId = $personel->id;
        $this->positionId = $personel->position_id;
        $this->resetValidation();
    }

    public function activate(): void
    {
        abort_if(! $this->personelId, 404);
        $this->validate(['positionId' => 'required|integer'], [
            'positionId.required' => 'Pilih jabatan resmi.',
        ]);

        $personel = DB::transaction(function () {
            $position = Position::lockForUpdate()->find($this->positionId);
            $personel = ModelsPersonel::lockForUpdate()->findOrFail($this->personelId);

            if (! $position || ! Position::availableFor($personel->id)->whereKey($position->id)->exists()) {
                throw ValidationException::withMessages(['positionId' => 'Jabatan sudah digunakan. Pilih jabatan lain.']);
            }

            $notes = $personel->notes;
            if (filled($personel->temporary_position)) {
                $date = now('Asia/Jakarta')->format('d/m/Y H:i');
                $entry = "[$date WIB] Jabatan sementara (QR): {$personel->temporary_position}\n"
                    . "Jabatan resmi: {$position->name}";
                $notes = filled($notes) ? $notes . "\n\n" . $entry : $entry;
            }

            $oldPositionId = $personel->position_id;
            $personel->update([
                'position_id' => $position->id,
                'actual_department_id' => $personel->actual_department_id ?? $position->department_id,
                'temporary_position' => null,
                'notes' => $notes,
                'is_status' => 'active',
            ]);
            $position->update(['taken' => 'Y']);

            if ($oldPositionId && $oldPositionId !== $position->id) {
                Position::availableFor()->whereKey($oldPositionId)->update(['taken' => 'N']);
            }

            RegistrationLog::where('nrp', $personel->nrp)
                ->whereNull('verified_at')
                ->update(['verified_at' => now(), 'verified_by' => auth()->id()]);

            return $personel;
        });

        session()->flash('message', 'Jabatan resmi ' . $personel->name . ' berhasil disimpan.');
        session()->flash('alert-type', 'success');
        $this->resetForm();
    }

    public function deactivate($personelId)
    {
        $this->personelId = $personelId;
        $personel = ModelsPersonel::Find($this->personelId);
        if ($personel) {

            // simpan dulu sebelum di-nullkan
            $positionId = $personel->position_id;

            // update personel
            $personel->is_status = 'inactive';
            $personel->position_id = null;
            $personel->actual_department_id = null;
            $personel->save();

            // update posisi agar jadi tidak terisi
            if ($positionId) {
                Position::where('id', $positionId)->update(['taken' => 'N']);
            }

            session()->flash('message', 'Personel ' . $personel->position_id . ' berhasil dinonaktifkan.');
            session()->flash('alert-type', 'success');
        } else {
            session()->flash('message', 'Personel tidak ditemukan.');
            session()->flash('alert-type', 'danger');
        }
        $this->resetForm();
    }

    /**
     * Reset form fields and validation.
     */

    public function resetForm()
    {
        $this->reset([
            'personelId',
            'positionId',
        ]);
        $this->resetValidation();
        $this->dispatch('close-modal');
    }

    public function updating(string $property): void
    {
        if (in_array($property, ['keywordNrp', 'keywordName', 'keywordReligion', 'keywordLevelId', 'keywordDepartment', 'keywordStatus'], true)) {
            $this->resetPage();
        }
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
                if ($this->keywordReligion) {
                    $query->where('religion_id', $this->keywordReligion);
                }
                if ($this->keywordLevelId) {
                    $query->whereHas('position.level', function ($q) {
                        $q->whereKey($this->keywordLevelId);
                    });
                }
                // if ($this->keywordDepartment) {
                //     $query->where('actual_department_id', 'like', '%' . $this->keywordDepartment . '%');
                // }

                // jika mau actual department pakai actual_department
                if ($this->keywordDepartment) {
                    $query->whereHas('position.department', function ($q) { //akan melakukan join ke tabel positions lalu ke levels sesuai relasi di model.
                        $q->where('name', 'like', '%' . $this->keywordDepartment . '%');
                    });
                }

                if ($this->keywordStatus) {
                    $query->where('is_status', $this->keywordStatus);
                }
            });
        $selectedPersonel = $this->personelId ? ModelsPersonel::find($this->personelId) : null;

        return view('livewire.personel-activation', [
            'selectedPersonel' => $selectedPersonel,
            'headSlot' => 'Activation',
            'personels' => $query->orderBy('updated_at', 'desc')->paginate(5),
            'religions' => Religions::all(),
            'maritalStatuses' => MaritalStatus::all(),
            'positions' => $selectedPersonel
                ? Position::availableFor($selectedPersonel->id)->with('department')->orderBy('name')->get()
                : collect(),
            'ranks' => Rank::where('active', 'Y')->get(),
            'actualDepartments' => Department::all(),
            'levels' => Level::all(), // Assuming you have a Level model and table
        ]);
    }
}
