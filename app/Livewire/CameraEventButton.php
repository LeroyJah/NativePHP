<?php

namespace App\Livewire;

use Livewire\Component;
use Native\Mobile\Facades\Camera;


class CameraEventButton extends Component
{
    public function camera()
    {
        Camera::getPhoto();
    }

    public function render()
    {
        return view('livewire.camera-event-button');
    }
}
