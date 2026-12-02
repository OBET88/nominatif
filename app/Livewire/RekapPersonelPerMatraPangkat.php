<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;

#[Layout('components.layouts.app', ['title' => 'Rekap Personel per Matra (Pangkat)'])]
class RekapPersonelPerMatraPangkat extends RekapPersonelPerMatra
{
    protected const TITLE = 'Rekap Personel per Matra (Pangkat)';
    protected const FILE_BASENAME = 'rekap-personel-per-matra-pangkat';
    protected const SHOW_CIVIL_RANKS = true;
}
