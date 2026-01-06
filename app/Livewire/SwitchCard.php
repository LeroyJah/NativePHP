<?php

namespace App\Livewire;

use Livewire\Component;

class SwitchCard extends Component
{
    public $role = "Placeholder";

    public $cardFace1 = "front";

    public $cardFace2 = "back";

    public $toggleSwitch = false;

    public function changeRole($role){
        $this->role = $role;
    }

    public function toggleCardFace(){
        if($this->toggleSwitch === false){
            $this->cardFace1 = "back";
            $this->cardFace2 = "front";
            $this->toggleSwitch = true;

        }elseif($this->toggleSwitch === true){
            $this->cardFace1 = "front";
            $this->cardFace2 = "back";
            $this->toggleSwitch = false;
        }   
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
