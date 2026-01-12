<?php

namespace App\Livewire;

use Livewire\Component;
// use Native\Mobile\Facades\Camera;
use Native\Mobile\Facades\Scanner;
use Native\Mobile\Events\Scanner\CodeScanned;
use Native\Mobile\Facades\Dialog;
use Native\Mobile\Attributes\OnNative;


class CameraEvent extends Component
{
    public function camera()
    {
        Scanner::scan()->prompt('Scan your Book');
    }

    #[OnNative(CodeScanned::class)]
    public function handleScan($data, $format, $id = null){
        Dialog::toast("Scanned: {$data}");
    }

    public function render()
    {
        return view('livewire.camera-event');
    }
}
