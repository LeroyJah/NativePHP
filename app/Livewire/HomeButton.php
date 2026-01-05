<?php

namespace App\Livewire;

use Livewire\Component;

class HomeButton extends Component
{
    public function goHomeView(){
        return redirect('/');
    }


    public function render()
    {
        return view('livewire.home-button');
    }
}
