<?php

namespace App\Livewire;

use App\Models\Religions;
use App\Models\Department;
use App\Models\Branch;
use App\Models\Rank;
use Livewire\Component;
use App\Models\NominatifDownloadLink;
use App\Services\NominatifReportDownload;


class PrintNominatif extends Component
{
    public $keywordNrp = '';
    public $keywordName = '';
    public $keywordReligion = '';
    public $keywordRankId = '';
    public $keywordBranchId = '';
    public $keywordFilter = '';
    public $downloadDurationMinutes = 60;



    private function baseQuery()
    {
        return Department::with([
            'position' => function ($q) {
                if ($this->keywordFilter === 'filled') {
                    $q->whereHas('personel');
                }
                if ($this->keywordFilter === 'empty') {
                    $q->whereDoesntHave('personel');
                }

                // kalau ada filter personel
                if ($this->keywordNrp || $this->keywordName || $this->keywordReligion || $this->keywordRankId || $this->keywordBranchId) {
                    $q->whereHas('personel', function ($p) {
                        if ($this->keywordNrp) $p->where('nrp', 'like', '%' . $this->keywordNrp . '%');
                        if ($this->keywordName) $p->where('name', 'like', '%' . $this->keywordName . '%');
                        if ($this->keywordReligion) $p->where('religion_id', $this->keywordReligion);
                        if ($this->keywordRankId) $p->where('rank_id', $this->keywordRankId);
                        if ($this->keywordBranchId) $p->where('branch_id', $this->keywordBranchId);
                    });

                    // eager load personel sesuai filter
                    $q->with(['personel' => function ($p) {
                        if ($this->keywordNrp) $p->where('nrp', 'like', '%' . $this->keywordNrp . '%');
                        if ($this->keywordName) $p->where('name', 'like', '%' . $this->keywordName . '%');
                        if ($this->keywordReligion) $p->where('religion_id', $this->keywordReligion);
                        if ($this->keywordRankId) $p->where('rank_id', $this->keywordRankId);
                        if ($this->keywordBranchId) $p->where('branch_id', $this->keywordBranchId);
                    }]);
                } else {
                    // default → tampilkan semua personel + relasinya
                    $q->with(['personel.branch', 'personel.rank.category']);
                }
            }
        ])
            ->when(
                $this->keywordNrp || $this->keywordName || $this->keywordReligion || $this->keywordRankId || $this->keywordBranchId,
                function ($query) {
                    $query->whereHas('position.personel', function ($q) {
                        if ($this->keywordNrp) $q->where('nrp', 'like', '%' . $this->keywordNrp . '%');
                        if ($this->keywordName) $q->where('name', 'like', '%' . $this->keywordName . '%');
                        if ($this->keywordReligion) $q->where('religion_id', $this->keywordReligion);
                        if ($this->keywordRankId) $q->where('rank_id', $this->keywordRankId);
                        if ($this->keywordBranchId) $q->where('branch_id', $this->keywordBranchId);
                    });
                }
            );
    }



    public function download()
    {
        return app(NominatifReportDownload::class)->pdf($this->baseQuery());
    }

    public function exportExcel()
    {
        return app(NominatifReportDownload::class)->excel($this->baseQuery());
    }

    public function activateDownloadLink(): void
    {
        $this->authorizeDownloadSettings();
        $this->validate(['downloadDurationMinutes' => 'required|integer|min:1|max:525600']);

        NominatifDownloadLink::updateOrCreate(
            ['id' => NominatifDownloadLink::CURRENT_ID],
            [
                'token' => bin2hex(random_bytes(32)),
                'expires_at' => now()->addMinutes((int) $this->downloadDurationMinutes),
            ],
        );
    }

    public function revokeDownloadLink(): void
    {
        $this->authorizeDownloadSettings();
        NominatifDownloadLink::whereKey(NominatifDownloadLink::CURRENT_ID)->update(['expires_at' => null]);
    }

    private function authorizeDownloadSettings(): void
    {
        abort_unless($this->canManageDownloadSettings(), 403);
    }

    private function canManageDownloadSettings(): bool
    {
        $user = auth()->user();

        return $user?->hasPermission('view-report-nominatif') && $user->hasPermission('edit-reports');
    }

    public function render()
    {
        $canManageDownload = $this->canManageDownloadSettings();
        $link = $canManageDownload ? NominatifDownloadLink::find(NominatifDownloadLink::CURRENT_ID) : null;

        return view('livewire.nominatif', [
            'canManageDownload' => $canManageDownload,
            'activeDownloadLink' => $link?->isActive() ? $link : null,
            'headSlot' => 'Departments',
            'departments' => $this->baseQuery()->get(),
            'actualDepartments' => Department::all(),
            'religions' => Religions::all(),
            'ranks' => Rank::all(),
            'branches' => Branch::all(),
        ]);
    }
}
