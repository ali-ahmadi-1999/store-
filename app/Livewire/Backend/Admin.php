<?php

namespace App\Livewire\Backend;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Admin extends Component
{
    #[Layout('backend.master')]
    public function render():View
    {
        return view('livewire.backend.admin');
    }
}
