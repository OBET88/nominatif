<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

class Dashboard extends Component
{

    #[Layout('components.layouts.app', [
        'title' => 'Dashboard',
    ])] //{{-- pengganti ->layout(components.layouts.app) --}}


    public function render()
{
    return view('livewire.dashboard', [
        'title' => 'Dashboard',
        'satu'  => 'Satu dalam $slot',
        'jam'   => now()->format('Y-m-d H:i:s'),
    ]);
}

}
