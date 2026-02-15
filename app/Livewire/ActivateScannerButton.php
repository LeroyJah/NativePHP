<?php

namespace App\Livewire;

use Livewire\Component;
use Native\Mobile\Facades\Scanner;
use Native\Mobile\Events\Scanner\CodeScanned; //Event fired
use Native\Mobile\Facades\Dialog; //Toast message on Android
use Native\Mobile\Attributes\OnNative; //NativePHP Listener
use Illuminate\Support\Facades\Http;
use App\Models\Book;

use voku\helper\HtmlDomParser;

class ActivateScannerButton extends Component
{

    public $books= []; //the finished product

    public $barcodes = ['9780143111726']; 

    public $scraps = []; //all scraped <p> tags on the page and placed into an array

    public $images = []; //scraped all <img> on the page and placed into an array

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
        try{
            foreach($this->barcodes as $barcode){

            
            // $response = Http::get('https://images.isbndb.com/covers/'.$barcode.'.jpg'); for finding cover images

            // $response = Http::get('http://www.directtextbook.com/isbn/'.$barcode.); another endpoint however page needs to be scraped, no api available

            $response = Http::get('http://openlibrary.org/api/books?bibkeys=ISBN:'.$barcode.'&jscmd=details&format=json');

            //since a false response is also status code 200, this is used instead
            if($response->json()){

                $responseObject = $response->json();

                $this->books[$barcode]['isbn'] = $barcode;

                $this->books[$barcode]['title'] = $responseObject['ISBN:'.$barcode]['details']['title'];

                $this->books[$barcode]['author'] = $responseObject['ISBN:'.$barcode]['details']['authors'][0]['name'];

                if(isset($responseObject['ISBN:'.$barcode]['thumbnail_url'])){
                    $this->books[$barcode]['img_url'] = $responseObject['ISBN:'.$barcode]['thumbnail_url'];
                }else{
                    $this->books[$barcode]['img_url'] = null;
                }

            }else{
                $this->books[$barcode]['isbn'] = $barcode;

                $this->books[$barcode]['title'] = null;

                $this->books[$barcode]['author'] = null;

                $this->books[$barcode]['img_url'] = null;

                Dialog::toast('Could not find Book');
            }

            // array_push($this->books,$this->datas); //for 0-9 array key's instead
        }

        }catch(\Exception $exception){
            Dialog::toast('Fetch Failed');
        }
        
    }

    public function scrape(){
        foreach($this->barcodes as $barcode){
            try{
                $html = HtmlDomParser::file_get_html('https://isbnsearch.org/isbn/'.$barcode);

                $this->books[$barcode]['isbn'] = $barcode;

                foreach($html->find('h1') as $e){
                $this->books[$barcode]['title'] = $e->innertext;
                }

                foreach($html->find('img') as $e){
                    $this->images[$barcode][] = $e->src;
                }

                foreach ($html->find('p') as $e) {
                    $strip = explode(" ", strip_tags($e->innertext.'<br>'), 2);
                    if(isset($strip[1])){
                        $this->scraps[$strip[0]] = $strip[1];
                    }
                }

                if(isset($this->scraps['Author:'])){
                    $this->books[$barcode]['author'] = $this->scraps['Author:'];
                }elseif(isset($this->scraps['Authors:'])){
                    $this->books[$barcode]['author'] = $this->scraps['Authors:'];
                }

                $this->books[$barcode]['img_url'] = $this->images[$barcode][0];
            }catch(\Exception $exception){
                Dialog::toast('Scrape Failed');
            };
           
        }
    }

    public function save($barcode){

        if(isset($this->books[$barcode]['isbn'],$this->books[$barcode]['title'],$this->books[$barcode]['author'],$this->books[$barcode]['img_url'])){
            Book::create([
                'isbn' => $this->books[$barcode]['isbn'],
                'title' => $this->books[$barcode]['title'],
                'author' => $this->books[$barcode]['author'],
                'img_url' => $this->books[$barcode]['img_url'],
                'completed' => true
            ]);

            unset($this->books[$barcode]);
            unset($this->barcodes[$barcode]);

            Dialog::toast('Save Completed');
        }else{
            Book::create([
                'isbn' => $barcode,
                'completed' => false
            ]);
            Dialog::toast('Save Incomplete');
        }

    }

    public function render()
    {
        return view('livewire.activate-scanner-button');
    }
}
