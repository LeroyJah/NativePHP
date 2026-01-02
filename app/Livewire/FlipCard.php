<?php

namespace App\Livewire;

use Livewire\Component;

class FlipCard extends Component
{
    public $buttonStatus = false;

    public function toggleStatus() {
        if($this->buttonStatus === false){
            $this->buttonStatus = true;
        }else{
            $this->buttonStatus = false;
        }
    }


    public function render()
    {
        return view('livewire.flip-card');
    }
}
