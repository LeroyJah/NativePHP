<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Native\Mobile\Facades\Scanner;

class ScanController extends Controller
{
    public function open(){
        Scanner::scan()->prompt('Scan your Book2');
        return redirect('/scannerView');
    }
}
