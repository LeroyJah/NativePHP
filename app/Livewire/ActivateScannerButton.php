<?php

namespace App\Livewire;

use Livewire\Component;
use Native\Mobile\Facades\Scanner;
use Native\Mobile\Events\Scanner\CodeScanned; //Event fired
use Native\Mobile\Facades\Dialog; //Toast message on Android
use Native\Mobile\Attributes\OnNative; //NativePHP Listener

class ActivateScannerButton extends Component
{
    public $datas = [];

    public function scan(){
        Scanner::scan()->prompt('Scan Your Book')
        ->formats(['all']);
    }

    #[OnNative(CodeScanned::class)]
    public function handleScan($data, $format, $id = null){
        array_push($this->datas, $data);
    }

    public function render()
    {
        return view('livewire.activate-scanner-button');
    }
}
