<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class LiveUserManagmentProfile extends Component
{
    public function render()
    {
        return view('livewire.admin.live-user-managment-profile')->layout('layouts.dashboard.app');
    }
}
