<?php

namespace App\Livewire;
use App\Models\Book;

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

    public function render()
    {
        return view('livewire.scan-history');
    }
}
