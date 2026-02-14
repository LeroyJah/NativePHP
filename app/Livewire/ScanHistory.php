<?php

namespace App\Livewire;
use App\Models\Book;
use Native\Mobile\Facades\Dialog;
use App\Events\BarCodeScanned;
use Native\Mobile\Attributes\OnNative;
// use Native\Mobile\Facades\Haptics;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Native\Mobile\Facades\Share;

use Livewire\Component;

class ScanHistory extends Component
{
    public $buttonStatus = false;

    public $books;

    public $covers = [];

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
        try{
            foreach($this->books as $book)
                {
                    //using the DB string to both name and save the image
                    $contents = file_get_contents($book->img_url);

                    if(is_dir(public_path('COVERS'))){
                        Storage::deleteDirectory(public_path('COVERS'));
                    }

                    if(!is_dir(public_path('COVERS'))){
                        mkdir(public_path('COVERS'));
                    }

                    file_put_contents(public_path('COVERS/'.$book->isbn.'.jpg'), $contents);
                    // Storage::disk('public')->put('covers/'.$book->isbn.'.jpg',$contents);

                    // File::move(storage_path('app/public/covers/'.$book->isbn.'.jpg'),public_path('COVERS/'.$book->isbn.'.jpg'));
                }
        }catch(\Exception $exception){
            dd($exception->getMessage());
            Dialog::toast('Could not create pdf');
        }

        $pdf = Pdf::loadView('pdf');

        if(!is_dir(public_path('PDF'))){
            mkdir(public_path('PDF'));
        }

        $pdf->save(public_path('PDF/books.pdf'));

        Share::file(title: 'Share', text: 'Do you wish to share this book list?', filePath: public_path('PDF/books.pdf'));

        // return response()->streamDownload(function () use ($pdf){
        //     echo $pdf->stream();
        // }, 'books.pdf');
    }

    public function render()
    {
        return view('livewire.scan-history');
    }
}
