<?php

namespace App\Livewire\Concerns;

use App\Models\Personel;
use App\Models\StrengthType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

trait FiltersReportStrengthTypes
{
    public array $strengthTypes = [];

    public function mountFiltersReportStrengthTypes(): void
    {
        $this->strengthTypes = StrengthType::active()->ordered()
            ->where('included_by_default', true)
            ->pluck('code')
            ->all();
    }

    private function countedPersonel(bool $includePppk = false): Builder
    {
        return Personel::query()->countedInReport($this->strengthTypes, $includePppk);
    }

    private function strengthFilterData(): array
    {
        $options = StrengthType::options();

        return [
            'strengthOptions' => $options,
            'filterLabel' => $this->filterLabel($options),
            'unclassifiedCount' => Personel::where('is_status', 'active')->whereNull('strength_type')->count(),
        ];
    }

    private function filterLabel(?Collection $options = null): string
    {
        $labels = ($options ?? StrengthType::options())->only($this->strengthTypes);

        return $labels->isEmpty() ? 'tidak ada jenis kekuatan' : $labels->join(', ');
    }
}
