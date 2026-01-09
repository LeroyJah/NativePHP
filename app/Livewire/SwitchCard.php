<?php

namespace App\Livewire;

use Livewire\Component;
use Native\Mobile\Facades\Haptics;

class SwitchCard extends Component
{
    public $role1 = "Placeholder";

    public $role2 = "";

    public $cardFace1 = "front";

    public $cardFace2 = "back";

    public $toggleSwitch = false;

    public function changeRole($role){
        Haptics::vibrate();
        $this->toggleCardFace();
        $this->role2 = $role;
        $this->roleMemory($role);
    }

    public function roleMemory($currentRole){
        $this->role1 = $this->role2;
        $this->role2 = $currentRole;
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

    public function goToGame()
    {
        return redirect('home');
    }

    public function render()
    {
        return view('livewire.switch-card');
    }
}
