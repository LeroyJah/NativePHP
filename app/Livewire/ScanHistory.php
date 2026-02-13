<?php

namespace App\Livewire;
use App\Models\Book;
use Native\Mobile\Facades\Dialog;
use App\Events\BarCodeScanned;
use Native\Mobile\Attributes\OnNative;
// use Native\Mobile\Facades\Haptics;
use Barryvdh\DomPDF\Facade\Pdf;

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
        dd(storage_path('IMG/Student.png'));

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
