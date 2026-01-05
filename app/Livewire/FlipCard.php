<?php

namespace App\Livewire;

use Livewire\Component;

class FlipCard extends Component
{
    public $count = 0;

    public $role = ['Senior','Junior'];

    public $buttonStatus = false;

    public function toggleStatus() {
        $this->addition(); //adds 1 to the counter

        if($this->buttonStatus === false){
            $this->buttonStatus = true;
        }else{
            $this->buttonStatus = false;
        }
    }

    public function addition()
    {
        $this->count++;
    }

    public function render()
    {
        return view('livewire.flip-card');
    }
}
