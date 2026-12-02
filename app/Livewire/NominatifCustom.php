<?php

namespace App\Livewire;

use App\Livewire\Concerns\DownloadsReportPdf;

use App\Exports\NominatifCustomExport;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Gender;
use App\Models\MaritalStatus;
use App\Models\Rank;
use App\Models\Religions;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class NominatifCustom extends Component
{
    use DownloadsReportPdf;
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
    public array $keywordDepartmentIds = [];
    public array $keywordBranchIds = [];
    public array $keywordRankIds = [];
    public $keywordFilter = '';

    // Filter tambahan sesuai checklist
    public array $keywordReligionIds = [];
    public array $keywordMaritalStatusIds = [];
    public $keywordGender = '';
    public $keywordBloodType = '';
    public $keywordAgeMin = '';
    public $keywordAgeMax = '';
    public $keywordBirthMonth = '';
    public $keywordJoinFrom = '';
    public $keywordJoinTo = '';

    public function updatedKeywordBranchIds(): void
    {
        if ($this->keywordRankIds) {
            $validIds = $this->availableRanks()->whereKey($this->keywordRankIds)->pluck('id')->all();
            $this->keywordRankIds = array_values(array_intersect($this->keywordRankIds, $validIds));
        }
    }

    private function availableRanks()
    {
        $ranks = Rank::where('active', 'Y');

        if ($this->keywordBranchIds) {
            $branches = Branch::whereIn('id', $this->keywordBranchIds)->get();

            if ($branches->isNotEmpty() && $branches->every(fn (Branch $branch) => $branch->category_id !== null)) {
                $ranks->where(function ($query) use ($branches) {
                    foreach ($branches as $branch) {
                        $query->orWhere(fn ($branchRanks) => $branchRanks->forBranch($branch));
                    }
                });
            }
        }

        return $ranks;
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
            'keywordDepartmentIds',
            'keywordBranchIds',
            'keywordRankIds',
            'keywordFilter',
            'keywordReligionIds',
            'keywordMaritalStatusIds',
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
            || $this->keywordReligionIds
            || $this->keywordRankIds
            || $this->keywordBranchIds
            || $this->keywordMaritalStatusIds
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
        if ($this->keywordReligionIds) {
            $query->whereIn('religion_id', $this->keywordReligionIds);
        }
        if ($this->keywordRankIds) {
            $query->whereIn('rank_id', $this->keywordRankIds);
        }
        if ($this->keywordBranchIds) {
            $query->whereIn('branch_id', $this->keywordBranchIds);
        }
        if ($this->keywordMaritalStatusIds) {
            $query->whereIn('marital_status_id', $this->keywordMaritalStatusIds);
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

    private function clearHiddenFilters(): void
    {
        $filtersByColumn = [
            'nik' => ['keywordNik'],
            'npwp' => ['keywordNpwp'],
            'no_bpjs' => ['keywordBpjs'],
            'religion' => ['keywordReligionIds'],
            'marital_status' => ['keywordMaritalStatusIds'],
            'gender' => ['keywordGender'],
            'age' => ['keywordAgeMin', 'keywordAgeMax'],
            'date_of_birth' => ['keywordBirthMonth'],
            'date_of_joining' => ['keywordJoinFrom', 'keywordJoinTo'],
            'blood_type' => ['keywordBloodType'],
        ];

        foreach (array_diff_key($filtersByColumn, array_flip($this->orderedSelectedColumns())) as $filters) {
            $this->reset($filters);
        }
    }

    private function baseQuery()
    {
        $this->clearHiddenFilters();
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
            ->when($this->keywordDepartmentIds, fn ($q) => $q->whereIn('id', $this->keywordDepartmentIds))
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

        return $this->downloadReportPdf(
            'pdf.nominatif_custom_pdf',
            compact('departments', 'selectedColumns', 'columnOptions'),
            'nominatif-custom.pdf',
            memoryBudget: count($selectedColumns) > 1 ? 1024 : 512,
            renderTime: 120,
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
        return view('livewire.nominatif-custom', [
            'headSlot' => 'Nominatif Custom',
            'columnOptions' => self::COLUMN_OPTIONS,
            'orderedSelectedColumns' => $this->orderedSelectedColumns(),
            'departments' => $this->baseQuery()->get(),
            'allDepartments' => Department::all(),
            'religions' => Religions::all(),
            'ranks' => $this->availableRanks()->get(),
            'branches' => Branch::all(),
            'maritalStatuses' => MaritalStatus::all(),
            'genders' => Gender::all(),
        ]);
    }
}
