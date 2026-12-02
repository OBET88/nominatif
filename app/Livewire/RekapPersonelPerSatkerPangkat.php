<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;

#[Layout('components.layouts.app', ['title' => 'Rekap Personel per Satker (Pangkat)'])]
class RekapPersonelPerSatkerPangkat extends RekapPersonelPerSatker
{
    protected const TITLE = 'Rekap Personel per Satker (Pangkat)';

    protected const FILE_BASENAME = 'rekap-personel-per-satker-pangkat';

    protected const SHOW_CIVIL_BRANCHES = true;
}
