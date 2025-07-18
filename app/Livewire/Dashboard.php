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
        // Logic for the dashboard can be added here
        return view(
            'livewire.dashboard',
            [
                // You can pass any data needed for the dashboard view
                'title' => 'Dashboard dalam $slot',
                'satu' => 'Satu dalam $slot',
            ]
        );
    }
}
