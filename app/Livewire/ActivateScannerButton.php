<?php

namespace App\Livewire;

use Livewire\Component;
use Native\Mobile\Facades\Scanner;
use Native\Mobile\Events\Scanner\CodeScanned; //Event fired
use Native\Mobile\Facades\Dialog; //Toast message on Android
use Native\Mobile\Attributes\OnNative; //NativePHP Listener
use Illuminate\Support\Facades\Http;

use voku\helper\HtmlDomParser;

class ActivateScannerButton extends Component
{

    public $books= []; //the finished product

    public $datas = [];

    public $barcodes = []; 

    public $scraps = [];

    public $images = [];

    public function scan(){
        Scanner::scan()->prompt('Scan Your Book')
        ->formats(['ean13']);
    }

    public function dump(){
        dd($this->books);
    }

    #[OnNative(CodeScanned::class)]
    public function handleScan($data, $format, $id = null){
        $this->barcodes[$data] = $data; 
    }

    public function fetch(){
        foreach($this->barcodes as $barcode){

            
            // $response = Http::get('https://images.isbndb.com/covers/'.$barcode.'.jpg'); for finding cover images

            // $response = Http::get('http://www.directtextbook.com/isbn/'.$barcode.); another endpoint however page needs to be scraped, no api available

            $response = Http::get('http://openlibrary.org/api/books?bibkeys=ISBN:'.$barcode.'&jscmd=details&format=json');

            if($response->json()){

                $responseObject = $response->json();

                $this->datas['isbn'] = $barcode;

                $this->datas['title'] = $responseObject['ISBN:'.$barcode]['details']['title'];

                $this->datas['author'] = $responseObject['ISBN:'.$barcode]['details']['authors'][0]['name'];

                if($responseObject['ISBN:'.$barcode]['thumbnail_url']){
                    $this->datas['img'] = $responseObject['ISBN:'.$barcode]['thumbnail_url'];
                }

                $this->books[$barcode] = $this->datas;

            }else{
                $this->datas['isbn'] = $barcode;

                $this->datas['title'] = '-';

                $this->datas['author'] = '-';

                $this->datas['img'] = '-';

                $this->books[$barcode] = $this->datas;
            }

            // array_push($this->books,$this->datas); //for 0-9 array key's instead
        }
    }

    public function scrape(){
        foreach($this->barcodes as $barcode){
            $html = HtmlDomParser::file_get_html('https://isbnsearch.org/isbn/'.$barcode);

            foreach($html->find('h1') as $e){
               $this->books['title'] = $e->innertext;
            }

            foreach($html->find('img') as $e){
                $this->images[] = $e->src;
            }

            foreach ($html->find('p') as $e) {
                $strip = explode(" ", strip_tags($e->innertext.'<br>'), 2);
                if(isset($strip[1])){
                    $this->scraps[$strip[0]] = $strip[1];
                }
            }

            $this->books['isbn'] = $barcode;

            if(isset($this->scraps['Author:'])){
                $this->books['author'] = $this->scraps['Author:'];
            }

            $this->books['img'] = $this->images[0];

            dd($this->books);
        }
    }

    public function render()
    {
        return view('livewire.activate-scanner-button');
    }
}
