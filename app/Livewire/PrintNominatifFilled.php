<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;

#[Layout('components.layouts.app', ['title' => 'Unduh Nominatif Terisi'])]
class PrintNominatifFilled extends PrintNominatif
{
    protected const FILLED_ONLY = true;

    public function boot(): void
    {
        abort_unless(auth()->user()?->hasPermission('view-report-nominatif'), 403);
    }

    public function render()
    {
        return view('livewire.nominatif-filled-download');
    }
}
