<?php

namespace App\Livewire;

use Livewire\Component;
use Native\Mobile\Facades\Camera;


class ClickEvent extends Component
{
    public function camera()
    {
        Camera::getPhoto();
    }

    public function render()
    {
        return view('livewire.click-event');
    }
}
