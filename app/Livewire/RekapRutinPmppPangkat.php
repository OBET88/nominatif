<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;

#[Layout('components.layouts.app', ['title' => 'Rekap Rutin PMPP (Pangkat)'])]
class RekapRutinPmppPangkat extends RekapRutinPmpp
{
    protected const TITLE = 'Rekap Rutin PMPP (Pangkat)';

    protected const FILE_BASENAME = 'rekap-rutin-pmpp-pangkat';

    protected const SHOW_CIVIL_RANKS = true;
}
