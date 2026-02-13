<?php

namespace App\Livewire;
use App\Models\Book;
use Native\Mobile\Facades\Dialog;
use App\Events\BarCodeScanned;
use Native\Mobile\Attributes\OnNative;
// use Native\Mobile\Facades\Haptics;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

use Livewire\Component;

class ScanHistory extends Component
{
    public $buttonStatus = false;

    public $books;

    public function mount(){
        $this->books = Book::all();
    }

    public function buttonIsClicked()
    {
        $this->buttonStatus == false ? $this->buttonStatus = true : $this->buttonStatus = false;
        // for( $i = 0; $i <= 4; $i +=1 ){
        //     Haptics::vibrate();
        //     sleep($i);
        // }
    }

    public function deleteAlert($id){
        Dialog::alert('Confirm','Are you sure?',['Delete','Cancel'])->id($id)->event(BarCodeScanned::class);
    }

    #[OnNative(BarcodeScanned::class)]
    public function delete($index, $label, $id = null){
        if($index === 0 ){
            $row = Book::find($id);
            $row->delete();

            $this->books = Book::all();
            Dialog::toast('Book Removed');
        }
    }

    public function createPdf(){
        // try{

        // catch(\Exception $exception){
        //     Dialog::toast('Could not create pdf');
        // }


        try{
            foreach($this->books as $book)
                {
                    $contents = file_get_contents($book->img_url);
                    $name = substr($book->img_url, strrpos($book->img_url,'/') + 1);

                    file_put_contents('covers/'.$name, $contents);
                    // Storage::disk('public')->put('covers/'.$name,$contents);

                }
        }catch(\Exception $exception){
            Dialog::toast('Could not create pdf');
        }


        $pdf = Pdf::loadView('pdf');

        return response()->streamDownload(function () use ($pdf){
            echo $pdf->stream();
        }, 'books.pdf');
    }

    public function render()
    {
        return view('livewire.scan-history');
    }
}
