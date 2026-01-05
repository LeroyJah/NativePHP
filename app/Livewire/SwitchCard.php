<?php

namespace App\Livewire;

use Livewire\Component;

class SwitchCard extends Component
{
    public $role = "";

    public function changeRole($role){
        $this->role = $role;
    }

    public function goHome()
    {
        return redirect('home');
    }

    public function render()
    {
        return view('livewire.switch-card');
    }
}
