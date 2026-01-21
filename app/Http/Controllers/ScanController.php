<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Native\Mobile\Facades\Scanner;

class ScanController extends Controller
{
    public function open(){
        return redirect('/');
    }
}
