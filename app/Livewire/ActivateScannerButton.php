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

    // public $titles = [];

    public function scan(){
        Scanner::scan()->prompt('Scan Your Book')
        ->formats(['all']);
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

        $this->datas['title'] = $title;

        // array_push($this->datas['title'], $title);

        dd($this->datas);
    }

    public function render()
    {
        return view('livewire.activate-scanner-button');
    }
}
