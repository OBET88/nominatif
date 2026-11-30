<?php

namespace App\Livewire;

use App\Exports\NominatifCustomExport;
use App\Models\Branch;
use App\Models\Department;
use App\Models\gender as Gender;
use App\Models\MaritalStatus;
use App\Models\Rank;
use App\Models\Religions;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class NominatifCustom extends Component
{
    #[Layout('components.layouts.app', [
        'title' => 'Nominatif Custom',
    ])]

    public const COLUMN_OPTIONS = [
        'nik' => 'NIK',
        'npwp' => 'No. NPWP',
        'no_bpjs' => 'No. BPJS',
        'marital_status' => 'Status Pernikahan',
        'religion' => 'Agama',
        'gender' => 'Jenis Kelamin',
        'blood_type' => 'Golongan Darah',
        'children' => 'Jlh Anak',
        'spouse_name' => 'Nama Istri',
        'marriage_certificate_number' => 'No. Surat Nikah',
        'father_name' => 'Nama Ayah',
        'mother_name' => 'Nama Ibu',
        'age' => 'Umur',
        'place_of_birth' => 'Tempat Lahir',
        'date_of_birth' => 'Tanggal Lahir',
        'date_of_joining' => 'Tgl Bergabung',
    ];

    // Checklist kolom tambahan yang dipilih user
    public array $selectedColumns = ['nik'];

    // Filter dasar
    public $keywordNrp = '';
    public $keywordName = '';
    public $keywordNik = '';
    public $keywordNpwp = '';
    public $keywordBpjs = '';
    public $keywordDepartment = '';
    public $keywordBranchId = '';
    public $keywordRankId = '';
    public $keywordFilter = '';

    // Filter tambahan sesuai checklist
    public $keywordReligion = '';
    public $keywordMaritalStatus = '';
    public $keywordGender = '';
    public $keywordBloodType = '';
    public $keywordAgeMin = '';
    public $keywordAgeMax = '';
    public $keywordBirthMonth = '';
    public $keywordJoinFrom = '';
    public $keywordJoinTo = '';

    public function updatedKeywordBranchId($value): void
    {
        if (!$value) {
            return;
        }

        $branch = Branch::find($value);
        if ($branch && $branch->category_id && $this->keywordRankId) {
            $valid = Rank::where('id', $this->keywordRankId)
                ->where('active', 'Y')
                ->where('category_id', $branch->category_id)
                ->exists();
            if (!$valid) {
                $this->keywordRankId = '';
            }
        }
    }

    public function selectAllColumns(): void
    {
        $this->selectedColumns = array_keys(self::COLUMN_OPTIONS);
    }

    public function clearAllColumns(): void
    {
        $this->selectedColumns = [];
    }

    public function resetFilters(): void
    {
        $this->reset([
            'keywordNrp',
            'keywordName',
            'keywordNik',
            'keywordNpwp',
            'keywordBpjs',
            'keywordDepartment',
            'keywordBranchId',
            'keywordRankId',
            'keywordFilter',
            'keywordReligion',
            'keywordMaritalStatus',
            'keywordGender',
            'keywordBloodType',
            'keywordAgeMin',
            'keywordAgeMax',
            'keywordBirthMonth',
            'keywordJoinFrom',
            'keywordJoinTo',
        ]);
    }

    /**
     * Mengembalikan daftar key kolom terpilih sesuai urutan kanonik COLUMN_OPTIONS.
     */
    public function orderedSelectedColumns(): array
    {
        return array_values(array_intersect(
            array_keys(self::COLUMN_OPTIONS),
            $this->selectedColumns
        ));
    }

    /**
     * Format nilai kolom tambahan untuk tampilan web, PDF, dan Excel.
     */
    public static function formatColumnValue($personel, string $key): string
    {
        if (!$personel) {
            return '-';
        }

        return match ($key) {
            'nik' => $personel->nik ?: '-',
            'npwp' => $personel->npwp ?: '-',
            'no_bpjs' => $personel->no_bpjs ?: '-',
            'marital_status' => $personel->maritalStatus?->status ?: '-',
            'religion' => $personel->religion?->name ?: '-',
            'gender' => $personel->gender?->name ?: '-',
            'blood_type' => $personel->blood_type ?: '-',
            'children' => ($personel->children !== null && $personel->children !== '')
                ? (string) $personel->children
                : '-',
            'spouse_name' => $personel->spouse_name ?: '-',
            'marriage_certificate_number' => $personel->marriage_certificate_number ?: '-',
            'father_name' => $personel->father_name ?: '-',
            'mother_name' => $personel->mother_name ?: '-',
            'age' => $personel->date_of_birth
                ? Carbon::parse($personel->date_of_birth)->age . ' thn'
                : '-',
            'place_of_birth' => $personel->place_of_birth ?: '-',
            'date_of_birth' => $personel->date_of_birth
                ? Carbon::parse($personel->date_of_birth)->format('d-m-Y')
                : '-',
            'date_of_joining' => $personel->date_of_joining
                ? Carbon::parse($personel->date_of_joining)->format('d-m-Y')
                : '-',
            default => '-',
        };
    }

    private function hasPersonelFilter(): bool
    {
        return (bool) (
            $this->keywordNrp
            || $this->keywordName
            || $this->keywordNik
            || $this->keywordNpwp
            || $this->keywordBpjs
            || $this->keywordReligion
            || $this->keywordRankId
            || $this->keywordBranchId
            || $this->keywordMaritalStatus
            || $this->keywordGender
            || $this->keywordBloodType
            || $this->keywordAgeMin !== ''
            || $this->keywordAgeMax !== ''
            || $this->keywordBirthMonth
            || $this->keywordJoinFrom
            || $this->keywordJoinTo
        );
    }

    private function applyPersonelFilters($query): void
    {
        if ($this->keywordNrp) {
            $query->where('nrp', 'like', '%' . $this->keywordNrp . '%');
        }
        if ($this->keywordName) {
            $query->where('name', 'like', '%' . $this->keywordName . '%');
        }
        if ($this->keywordNik) {
            $query->where('nik', 'like', '%' . $this->keywordNik . '%');
        }
        if ($this->keywordNpwp) {
            $query->where('npwp', 'like', '%' . $this->keywordNpwp . '%');
        }
        if ($this->keywordBpjs) {
            $query->where('no_bpjs', 'like', '%' . $this->keywordBpjs . '%');
        }
        if ($this->keywordReligion) {
            $query->where('religion_id', $this->keywordReligion);
        }
        if ($this->keywordRankId) {
            $query->where('rank_id', $this->keywordRankId);
        }
        if ($this->keywordBranchId) {
            $query->where('branch_id', $this->keywordBranchId);
        }
        if ($this->keywordMaritalStatus) {
            $query->where('marital_status_id', $this->keywordMaritalStatus);
        }
        if ($this->keywordGender) {
            $query->where('gender_id', $this->keywordGender);
        }
        if ($this->keywordBloodType) {
            $query->where('blood_type', $this->keywordBloodType);
        }
        if ($this->keywordAgeMin !== '' && is_numeric($this->keywordAgeMin)) {
            $maxBirthDate = Carbon::today()->subYears((int) $this->keywordAgeMin)->toDateString();
            $query->whereDate('date_of_birth', '<=', $maxBirthDate);
        }
        if ($this->keywordAgeMax !== '' && is_numeric($this->keywordAgeMax)) {
            $minBirthDate = Carbon::today()->subYears((int) $this->keywordAgeMax + 1)->addDay()->toDateString();
            $query->whereDate('date_of_birth', '>=', $minBirthDate);
        }
        if ($this->keywordBirthMonth) {
            $query->whereMonth('date_of_birth', (int) $this->keywordBirthMonth);
        }
        if ($this->keywordJoinFrom) {
            $query->whereDate('date_of_joining', '>=', $this->keywordJoinFrom);
        }
        if ($this->keywordJoinTo) {
            $query->whereDate('date_of_joining', '<=', $this->keywordJoinTo);
        }
    }

    private function baseQuery()
    {
        $hasPersonelFilter = $this->hasPersonelFilter();

        return Department::with([
            'position' => function ($q) use ($hasPersonelFilter) {
                if ($this->keywordFilter === 'filled') {
                    $q->whereHas('personel');
                } elseif ($this->keywordFilter === 'empty') {
                    $q->whereDoesntHave('personel');
                }

                if ($hasPersonelFilter) {
                    $q->whereHas('personel', fn ($p) => $this->applyPersonelFilters($p));
                }

                $q->with(['personel' => function ($p) use ($hasPersonelFilter) {
                    if ($hasPersonelFilter) {
                        $this->applyPersonelFilters($p);
                    }
                    $p->with(['branch', 'rank.category', 'religion', 'maritalStatus', 'gender']);
                }]);
            },
        ])
            ->when($this->keywordDepartment, fn ($q) => $q->where('id', $this->keywordDepartment))
            ->when($hasPersonelFilter, function ($q) {
                $q->whereHas('position.personel', fn ($p) => $this->applyPersonelFilters($p));
            })
            ->when($this->keywordFilter === 'filled', fn ($q) => $q->whereHas('position.personel'))
            ->when($this->keywordFilter === 'empty', fn ($q) => $q->whereHas('position', fn ($pos) => $pos->whereDoesntHave('personel')));
    }

    public function download()
    {
        $departments = $this->baseQuery()->get();
        $selectedColumns = $this->orderedSelectedColumns();
        $columnOptions = self::COLUMN_OPTIONS;

        $departments->each(function ($department) {
            $department->position->each(function ($position) {
                if ($position->personel) {
                    $p = $position->personel;
                    $p->name = $this->cleanUtf8($p->name);
                    $p->nrp = $this->cleanUtf8($p->nrp);
                    $p->nik = $this->cleanUtf8($p->nik);
                    $p->npwp = $this->cleanUtf8($p->npwp);
                    $p->no_bpjs = $this->cleanUtf8($p->no_bpjs);
                    $p->korps = $this->cleanUtf8($p->korps);
                    $p->place_of_birth = $this->cleanUtf8($p->place_of_birth);
                    $p->blood_type = $this->cleanUtf8($p->blood_type);
                    $p->spouse_name = $this->cleanUtf8($p->spouse_name);
                    $p->marriage_certificate_number = $this->cleanUtf8($p->marriage_certificate_number);
                    $p->father_name = $this->cleanUtf8($p->father_name);
                    $p->mother_name = $this->cleanUtf8($p->mother_name);
                    if ($p->branch) {
                        $p->branch->name = $this->cleanUtf8($p->branch->name);
                    }
                    if ($p->rank) {
                        $p->rank->name = $this->cleanUtf8($p->rank->name);
                        if ($p->rank->category) {
                            $p->rank->category->name = $this->cleanUtf8($p->rank->category->name);
                        }
                    }
                    if ($p->religion) {
                        $p->religion->name = $this->cleanUtf8($p->religion->name);
                    }
                    if ($p->maritalStatus) {
                        $p->maritalStatus->status = $this->cleanUtf8($p->maritalStatus->status);
                    }
                    if ($p->gender) {
                        $p->gender->name = $this->cleanUtf8($p->gender->name);
                    }
                }
            });
        });

        $pdf = PDF::loadView('pdf.nominatif_custom_pdf', compact('departments', 'selectedColumns', 'columnOptions'))
            ->setPaper('a4', 'landscape');

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'nominatif-custom.pdf'
        );
    }

    public function exportExcel()
    {
        $query = $this->baseQuery();
        $selectedColumns = $this->orderedSelectedColumns();

        return Excel::download(
            new NominatifCustomExport($query, $selectedColumns),
            'nominatif_custom.xlsx'
        );
    }

    private function cleanUtf8($string)
    {
        if (!$string) {
            return $string;
        }

        $string = mb_convert_encoding($string, 'UTF-8', 'UTF-8');

        return preg_replace('/[\x00-\x1F\x7F]/u', '', $string);
    }

    public function render()
    {
        $ranksQuery = Rank::where('active', 'Y');
        if ($this->keywordBranchId) {
            $branch = Branch::find($this->keywordBranchId);
            if ($branch && $branch->category_id) {
                $ranksQuery->where('category_id', $branch->category_id);
            }
        }

        return view('livewire.nominatif-custom', [
            'headSlot' => 'Nominatif Custom',
            'columnOptions' => self::COLUMN_OPTIONS,
            'orderedSelectedColumns' => $this->orderedSelectedColumns(),
            'departments' => $this->baseQuery()->get(),
            'allDepartments' => Department::all(),
            'religions' => Religions::all(),
            'ranks' => $ranksQuery->get(),
            'branches' => Branch::all(),
            'maritalStatuses' => MaritalStatus::all(),
            'genders' => Gender::all(),
        ]);
    }
}
