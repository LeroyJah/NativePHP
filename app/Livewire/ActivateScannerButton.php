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

    public $barcodes = ['9780593719435']; 

    public $scraps = [];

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

                $title = $responseObject['ISBN:'.$barcode]['details']['title'];

                $name = $responseObject['ISBN:'.$barcode]['details']['authors'][0]['name'];

                $img = $responseObject['ISBN:'.$barcode]['thumbnail_url'];

                $this->datas['isbn'] = $barcode;

                $this->datas['title'] = $title;

                $this->datas['author'] = $name;

                $this->datas['img'] = $img;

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

            foreach ($html->find('p') as $e) {
                $this->scraps[] = explode(" ", strip_tags($e->innertext.'<br>'), 2);
            // arraypush($this->scraps, $e->innertext.'<br>');
            // $this->scraps = [$e->innertext.'<br>'];
            }

            dd($this->scraps);
        }
    }

    public function render()
    {
        return view('livewire.activate-scanner-button');
    }
}
