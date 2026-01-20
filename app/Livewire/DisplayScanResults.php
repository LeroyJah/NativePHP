<?php

namespace App\Livewire;

use Livewire\Component;
use Native\Mobile\Facades\Scanner;
use Native\Mobile\Events\Scanner\CodeScanned; //Event fired
use Native\Mobile\Facades\Dialog; //Toast message on Android
use Native\Mobile\Attributes\OnNative; //NativePHP Listener
// use Livewire\Attributes\On;

class DisplayScanResults extends Component
{
    public $data;

    public function scan(){
        Scanner::make()
        ->prompt('LiveWire')
        ->formats(['all'])
        ->continuous(false);
        sleep(3);
        Scanner::scan()
        ->formats(['all']);
    }

    #[OnNative(CodeScanned::class)]
    public function handleScan($data, $format, $id){
        $this->data = $data;
    }

    // #[On(BarCodeScanned ::class)]
    // public function handleScan($data, $format, $id = null){
    //     Dialog::toast("Scanned: {$data}");
    //     $this->data = $data;
    // }

    public function render()
    {
        return view('livewire.display-scan-results');
    }
}
