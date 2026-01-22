<?php

namespace App\Livewire;

use Livewire\Component;
use Native\Mobile\Facades\Scanner;
use Native\Mobile\Events\Scanner\CodeScanned; //Event fired
use Native\Mobile\Facades\Dialog; //Toast message on Android
use Native\Mobile\Attributes\OnNative; //NativePHP Listener
use Illuminate\Support\Facades\Http;

class ActivateScannerButton extends Component
{
    public $datas = [];

    public $barcode; //the delay could just be another variable, that is selected once filled properly

    // public $delay = false;

    public function scan(){
        Scanner::scan()->prompt('Scan Your Book')
        ->formats(['all']);
    }

    public function dump(){
        dd($this->datas);
    }

    #[OnNative(CodeScanned::class)]
    public function handleScan($data, $format, $id = null){
        $this->datas['isbn'] = $data; 
        // array_push($this->datas, $data);
    }

    public function fetch(){
        foreach($this->datas as $data)
        $response = Http::get('http://openlibrary.org/api/books?bibkeys=ISBN:'.$data.'&jscmd=details&format=json');

        $responseObject = $response->json();

        $title = $responseObject['ISBN:'.$data]['details']['title'];

        $name = $responseObject['ISBN:'.$data]['details']['authors'][0]['name'];

        $this->datas['title'] = $title;

        $this->datas['author'] = $name;

        // $this->delay = true;

        // array_push($this->datas['title'], $title);
    }

    public function render()
    {
        return view('livewire.activate-scanner-button');
    }
}
