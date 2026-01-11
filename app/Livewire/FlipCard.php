<?php

namespace App\Livewire;

use Livewire\Component;
use Native\Mobile\Facades\Dialog;

class FlipCard extends Component
{
    public $count = 0;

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
        if($this->count === 9 || $this->count === 19){
            Dialog::toast('Senior level!');
        }
    }

    public function render()
    {
        return view('livewire.flip-card');
    }
}
