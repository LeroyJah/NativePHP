<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Native\Mobile\Facades\Scanner;

class ScanController extends Controller
{
    public function open(){
        Scanner::make()->prompt('Scan your Book');
        return redirect('/scannerView');
    }
}
