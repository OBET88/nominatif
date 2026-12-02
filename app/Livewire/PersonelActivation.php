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
use Livewire\Attributes\Layout;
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
    public $personelId;
    public $positionId;


    public function mount()
    {
        $nrp = request()->query('nrp');
        if ($nrp) {
            $this->keywordNrp = $nrp;
        }
    }


    public function activate($personelId)
    {
        $this->personelId = $personelId;
        $personel = ModelsPersonel::Find($this->personelId);
        if ($personel) {
            $personel->is_status = 'active';
            $personel->save();

            RegistrationLog::where('nrp', $personel->nrp)
                ->whereNull('verified_at')
                ->update([
                    'verified_at' => now(),
                    'verified_by' => auth()->id(),
                ]);

            session()->flash('message', 'Personel ' . $personel->name . ' berhasil diaktifkan.');
            session()->flash('alert-type', 'success');
        } else {
            session()->flash('message', 'Personel tidak ditemukan.');
            session()->flash('alert-type', 'danger');
        }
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
        return view('livewire.personel-activation', [
            'headSlot' => 'Activation',
            'personels' => $query->orderBy('updated_at', 'desc')->paginate(5),
            'religions' => Religions::all(),
            'maritalStatuses' => MaritalStatus::all(),
            'positions' => Position::where('taken', 'N')->get(),
            'ranks' => Rank::where('active', 'Y')->get(),
            'actualDepartments' => Department::all(),
            'levels' => Level::all(), // Assuming you have a Level model and table
        ]);
    }
}
