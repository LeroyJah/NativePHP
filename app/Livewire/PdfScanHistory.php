<?php

namespace App\Livewire;
use App\Models\Book;

use Livewire\Component;

class PdfScanHistory extends Component
{

    public $books;

    public function mount(){
        $this->books = Book::all();
    }

    public function render()
    {
        return view('livewire.pdf-scan-history');
    }
}
