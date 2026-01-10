<?php

namespace App\Livewire;

use Livewire\Component;
use Native\Mobile\Facades\Camera;
use Native\Mobile\Facades\Scanner;


class CameraEvent extends Component
{
    public function camera()
    {
        Camera::getPhoto();
        sleep(3);
        Scanner::scan();
    }

    public function render()
    {
        return view('livewire.camera-event');
    }
}
