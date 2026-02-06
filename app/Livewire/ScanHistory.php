<?php

namespace App\Livewire;
use App\Models\Book;
use Native\Mobile\Facades\Dialog;
use Natie\Mobile\Events\Alert\ButtonPressed;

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
    }

    public function deleteAlert($id){
        Dialog::alert('Confirm','Are you sure?',['Delete','Cancel'])->id($id)->event(ButtonPressed::class);
    }

    #[OnNative(ButtonPressed::class)]
    public function delete($index, $label, $id = null){
        dd($id);
        $row = Book::find($id);
        $row->delete();

        return redirect('/');
    }

    public function render()
    {
        return view('livewire.scan-history');
    }
}
